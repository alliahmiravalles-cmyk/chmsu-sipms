<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FeedbackController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $query = Feedback::query()->orderByDesc('created_at');

        // Students only see their own submitted inquiries
        if ($user->role === User::ROLE_STUDENT) {
            $query->where('user_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('sender_name', 'like', "%{$search}%")
                    ->orWhere('context_title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($category = $request->query('category')) {
            if ($category !== 'all') {
                $query->where('category', $category);
            }
        }

        $items = $query->get();

        $total = $items->count();
        $addressed = $items->where('status', 'Addressed')->count();
        $pending = $items->where('status', 'Pending Review')->count();
        $positive = $items->where('sentiment', 'Positive')->count();
        $satisfactionPct = $total > 0 ? round(($positive / $total) * 100) : 0;

        $stats = [
            'total' => $total,
            'addressed' => $addressed,
            'pending' => $pending,
            'satisfactionPct' => $satisfactionPct,
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $items->map->toFrontendArray(),
                'stats' => $stats,
            ]);
        }

        return view('feedback.index', [
            'feedbackList' => $items,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'publication_id' => ['nullable', 'exists:publications,id'],
            'sender_name' => [$user ? 'nullable' : 'required', 'string', 'max:255'],
            'sender_email' => [$user ? 'nullable' : 'required', 'email', 'max:255'],
            'context' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Clarity,Suggestion,Access,General'],
            'message' => ['required', 'string', 'max:3000'],
            'sentiment' => ['nullable', 'in:Positive,Neutral,Negative'],
        ]);

        $feedback = Feedback::create([
            'feedback_code' => Feedback::generateCode(),
            'user_id' => $user?->id,
            'publication_id' => $validated['publication_id'] ?? null,
            'sender_name' => $validated['sender_name'] ?? $user->name,
            'sender_email' => $validated['sender_email'] ?? $user->email,
            'context_title' => $validated['context'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'sentiment' => $validated['sentiment'] ?? 'Positive',
            'status' => 'Pending Review',
        ]);

        // Notify editorial staff & admins
        $staff = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_PERSONNEL])
            ->where('status', 'Active')
            ->get();

        Notification::send($staff, new SystemAlertNotification(
            title: 'New Reader Feedback Received',
            message: "{$feedback->sender_name} submitted feedback regarding '{$feedback->context_title}'.",
            category: 'Feedback',
            icon: 'fa-comment-dots',
            level: 'info',
            actionUrl: '/feedback'
        ));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Feedback submitted successfully.',
                'data' => $feedback->toFrontendArray(),
            ], 201);
        }

        return back()->with('success', 'Your inquiry/feedback has been submitted.');
    }

    public function resolve(Request $request, Feedback $feedback): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'response' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'in:Pending Review,Addressed'],
        ]);

        $nextStatus = $validated['status'] ?? 'Addressed';

        $feedback->update([
            'status' => $nextStatus,
            'editorial_response' => $validated['response'] ?? $feedback->editorial_response,
            'addressed_by' => $nextStatus === 'Addressed' ? $request->user()->id : null,
            'addressed_at' => $nextStatus === 'Addressed' ? now() : null,
        ]);

        if ($feedback->user && $nextStatus === 'Addressed') {
            $feedback->user->notify(new SystemAlertNotification(
                title: 'Your Feedback Has Been Addressed',
                message: "Editorial response on '{$feedback->context_title}': " . ($feedback->editorial_response ?: 'Marked as resolved.'),
                category: 'Feedback',
                icon: 'fa-check-double',
                level: 'success',
                actionUrl: '/feedback'
            ));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Feedback {$feedback->feedback_code} updated to {$nextStatus}.",
                'data' => $feedback->fresh()->toFrontendArray(),
            ]);
        }

        return back()->with('success', 'Feedback status updated.');
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'SIPMS_Feedback_Log_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Sender', 'Email', 'Context', 'Category', 'Message', 'Date', 'Status', 'Response']);

            Feedback::orderByDesc('created_at')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $fb) {
                    fputcsv($out, [
                        $fb->feedback_code,
                        $fb->sender_name,
                        $fb->sender_email,
                        $fb->context_title,
                        $fb->category,
                        $fb->message,
                        $fb->created_at?->format('Y-m-d'),
                        $fb->status,
                        $fb->editorial_response,
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
