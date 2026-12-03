<?php

namespace App\Http\Controllers;

use App\Models\ApprovalLog;
use App\Models\Publication;
use App\Models\SystemSetting;
use App\Notifications\SystemAlertNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalQueueController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $pending = Publication::pending()
            ->with('author')
            ->orderByDesc('submitted_at')
            ->get();

        $maxSimilarity = (float) SystemSetting::getValue('max_similarity_index', 15);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $pending->map->toFrontendArray(),
                'max_similarity_index' => $maxSimilarity,
            ]);
        }

        return view('approval-queue.index', [
            'pendingPublications' => $pending,
            'maxSimilarity' => $maxSimilarity,
        ]);
    }

    public function approve(Request $request, Publication $publication): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $publication->update([
            'status' => Publication::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        ApprovalLog::create([
            'publication_id' => $publication->id,
            'reviewer_id' => $request->user()->id,
            'decision' => 'Approved',
            'notes' => $validated['notes'] ?? 'Approved for public portal release.',
            'similarity_index' => $publication->similarity_index,
            'decided_at' => now(),
        ]);

        if ($publication->author) {
            $publication->author->notify(new SystemAlertNotification(
                title: 'Manuscript Approved & Published',
                message: "Your submission '{$publication->title}' ({$publication->pub_code}) has been approved and published.",
                category: 'Approval',
                icon: 'fa-circle-check',
                level: 'success',
                actionUrl: '/publications'
            ));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Publication approved and published to the public portal.',
                'data' => $publication->fresh()->toFrontendArray(),
            ]);
        }

        return back()->with('success', 'Publication approved and published.');
    }

    public function decide(Request $request, Publication $publication): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:Revision,Reject,Rejected'],
            'notes' => ['required', 'string', 'max:2000'],
        ]);

        $isRevision = $validated['decision'] === 'Revision';
        $nextStatus = $isRevision ? Publication::STATUS_DRAFT : Publication::STATUS_REJECTED;
        $logDecision = $isRevision ? 'Revision' : 'Rejected';

        $publication->update(['status' => $nextStatus]);

        ApprovalLog::create([
            'publication_id' => $publication->id,
            'reviewer_id' => $request->user()->id,
            'decision' => $logDecision,
            'notes' => $validated['notes'],
            'similarity_index' => $publication->similarity_index,
            'decided_at' => now(),
        ]);

        if ($publication->author) {
            $publication->author->notify(new SystemAlertNotification(
                title: $isRevision ? 'Editorial Revision Requested' : 'Manuscript Rejected',
                message: "Editorial remarks for '{$publication->title}': {$validated['notes']}",
                category: 'Approval',
                icon: $isRevision ? 'fa-rotate-left' : 'fa-circle-xmark',
                level: $isRevision ? 'warning' : 'danger',
                actionUrl: '/publications'
            ));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Editorial decision '{$logDecision}' recorded.",
                'data' => $publication->fresh()->toFrontendArray(),
            ]);
        }

        return back()->with('success', "Editorial decision '{$logDecision}' recorded.");
    }
}
