<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $query = Publication::query()->withCount('feedbackEntries');

        // Contributors only manage their own manuscripts unless admin/personnel
        if ($user->role === User::ROLE_CONTRIBUTOR) {
            $query->where('author_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author_display', 'like', "%{$search}%")
                    ->orWhere('pub_code', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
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

        $allowedSorts = [
            'id' => 'pub_code',
            'title' => 'title',
            'category' => 'category',
            'author' => 'author_display',
            'date' => 'created_at',
        ];
        $sortField = $allowedSorts[$request->query('sort', 'date')] ?? 'created_at';
        $sortOrder = $request->query('order', 'desc') === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortField, $sortOrder);

        if ($request->expectsJson()) {
            $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
            $paginator = $query->paginate($perPage);

            return response()->json([
                'data' => $paginator->getCollection()->map->toFrontendArray(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ]);
        }

        $publications = $query->paginate(10)->withQueryString();

        return view('publications.index', compact('publications'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'in:Draft,Pending Approval,Published,Rejected,Archived'],
            'featured' => ['nullable', 'boolean'],
            'manuscript' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ]);

        // Contributors cannot directly publish; force Draft or Pending Approval
        $requestedStatus = $validated['status'] ?? Publication::STATUS_PENDING;
        if ($user->role === User::ROLE_CONTRIBUTOR && ! in_array($requestedStatus, [Publication::STATUS_DRAFT, Publication::STATUS_PENDING], true)) {
            $requestedStatus = Publication::STATUS_PENDING;
        }

        $filePath = null;
        if ($request->hasFile('manuscript')) {
            $filePath = $request->file('manuscript')->store('publications', 'public');
        }

        $publication = Publication::create([
            'pub_code' => Publication::generateCode(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'author_id' => $user->id,
            'author_display' => $validated['author'] ?: $user->name,
            'summary' => $validated['summary'],
            'content' => $validated['content'] ?? null,
            'file_path' => $filePath,
            'status' => $requestedStatus,
            'featured' => $user->hasRole([User::ROLE_ADMIN, User::ROLE_PERSONNEL]) ? (bool) ($validated['featured'] ?? false) : false,
            'submitted_at' => $requestedStatus === Publication::STATUS_PENDING ? now() : null,
            'published_at' => $requestedStatus === Publication::STATUS_PUBLISHED ? now() : null,
        ]);

        if ($publication->status === Publication::STATUS_PENDING) {
            $reviewers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_PERSONNEL])
                ->where('status', 'Active')
                ->get();

            Notification::send($reviewers, new SystemAlertNotification(
                title: 'New Publication Pending Your Approval',
                message: "{$publication->author_display} submitted '{$publication->title}' for editorial verification.",
                category: 'Approval',
                icon: 'fa-file-shield',
                level: 'warning',
                actionUrl: '/approval-queue'
            ));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Publication created successfully.',
                'data' => $publication->toFrontendArray(),
            ], 201);
        }

        return redirect()->route('publications.index')->with('success', 'Publication saved successfully.');
    }

    public function show(Request $request, Publication $publication): JsonResponse
    {
        $this->authorizeAccess($request->user(), $publication);

        return response()->json([
            'data' => $publication->loadCount('feedbackEntries')->toFrontendArray(),
        ]);
    }

    public function update(Request $request, Publication $publication): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $this->authorizeAccess($user, $publication);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'author' => ['sometimes', 'nullable', 'string', 'max:255'],
            'summary' => ['sometimes', 'required', 'string'],
            'content' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:Draft,Pending Approval,Published,Rejected,Archived'],
            'featured' => ['sometimes', 'boolean'],
            'manuscript' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ]);

        if (isset($validated['status']) && $user->role === User::ROLE_CONTRIBUTOR) {
            if (! in_array($validated['status'], [Publication::STATUS_DRAFT, Publication::STATUS_PENDING], true)) {
                unset($validated['status']);
            }
        }

        if ($request->hasFile('manuscript')) {
            if ($publication->file_path) {
                Storage::disk('public')->delete($publication->file_path);
            }
            $publication->file_path = $request->file('manuscript')->store('publications', 'public');
        }

        $publication->fill([
            'title' => $validated['title'] ?? $publication->title,
            'category' => $validated['category'] ?? $publication->category,
            'author_display' => $validated['author'] ?? $publication->author_display,
            'summary' => $validated['summary'] ?? $publication->summary,
            'content' => array_key_exists('content', $validated) ? $validated['content'] : $publication->content,
            'status' => $validated['status'] ?? $publication->status,
            'featured' => $user->hasRole([User::ROLE_ADMIN, User::ROLE_PERSONNEL]) && array_key_exists('featured', $validated)
                ? (bool) $validated['featured']
                : $publication->featured,
        ]);

        if ($publication->isDirty('status')) {
            if ($publication->status === Publication::STATUS_PENDING && ! $publication->submitted_at) {
                $publication->submitted_at = now();
            }
            if ($publication->status === Publication::STATUS_PUBLISHED && ! $publication->published_at) {
                $publication->published_at = now();
            }
        }

        $publication->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Publication updated successfully.',
                'data' => $publication->fresh()->toFrontendArray(),
            ]);
        }

        return redirect()->route('publications.index')->with('success', 'Publication updated.');
    }

    public function toggleArchive(Request $request, Publication $publication): JsonResponse|RedirectResponse
    {
        $this->authorizeAccess($request->user(), $publication);

        $publication->status = $publication->status === Publication::STATUS_ARCHIVED
            ? Publication::STATUS_PUBLISHED
            : Publication::STATUS_ARCHIVED;
        $publication->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Publication status changed to {$publication->status}.",
                'data' => $publication->toFrontendArray(),
            ]);
        }

        return back()->with('success', "Publication status changed to {$publication->status}.");
    }

    public function destroy(Request $request, Publication $publication): JsonResponse|RedirectResponse
    {
        $this->authorizeAccess($request->user(), $publication);

        if ($publication->file_path) {
            Storage::disk('public')->delete($publication->file_path);
        }

        $publication->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Publication deleted successfully.']);
        }

        return redirect()->route('publications.index')->with('success', 'Publication deleted.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $query = Publication::query()->orderByDesc('created_at');
        if ($user->role === User::ROLE_CONTRIBUTOR) {
            $query->where('author_id', $user->id);
        }

        $filename = 'SIPMS_Publications_Export_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Title', 'Category', 'Author', 'Date', 'Status', 'Views', 'Downloads']);

            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $pub) {
                    fputcsv($out, [
                        $pub->pub_code,
                        $pub->title,
                        $pub->category,
                        $pub->author_display,
                        ($pub->published_at ?? $pub->created_at)?->format('Y-m-d'),
                        $pub->status,
                        $pub->views_count,
                        $pub->downloads_count,
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function authorizeAccess(User $user, Publication $publication): void
    {
        if ($user->hasRole([User::ROLE_ADMIN, User::ROLE_PERSONNEL])) {
            return;
        }

        if ($publication->author_id !== $user->id) {
            abort(403, 'You can only manage your own manuscripts.');
        }
    }
}
