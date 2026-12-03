<?php

namespace App\Http\Controllers;

use App\Models\EngagementLog;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Resource::query()->where('is_archived', false)->orderByDesc('created_at');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('uploaded_by_office', 'like', "%{$search}%")
                    ->orWhere('resource_code', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            if ($category !== 'all') {
                $query->where('category', $category);
            }
        }

        $resources = $query->get();
        $totalDownloads = (int) $resources->sum('downloads_count');
        $totalSizeLabel = Resource::formatBytes((int) $resources->sum('file_size_bytes'));

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $resources->map->toFrontendArray(),
                'stats' => [
                    'totalDocuments' => $resources->count(),
                    'totalDownloads' => $totalDownloads,
                    'storageAllocated' => $totalSizeLabel,
                ],
            ]);
        }

        return view('resources.index', compact('resources', 'totalDownloads', 'totalSizeLabel'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'uploaded_by' => ['nullable', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,csv,png,jpg,jpeg,zip', 'max:51200'],
        ]);

        $file = $request->file('file');
        $storedPath = $file->store('resources', 'public');
        $ext = strtolower($file->getClientOriginalExtension());
        $fileType = match (true) {
            in_array($ext, ['doc', 'docx'], true) => 'docx',
            in_array($ext, ['xls', 'xlsx', 'csv'], true) => 'xlsx',
            in_array($ext, ['png', 'jpg', 'jpeg'], true) => 'image',
            default => $ext ?: 'pdf',
        };

        $sizeBytes = (int) $file->getSize();
        $resource = Resource::create([
            'resource_code' => Resource::generateCode(),
            'name' => $validated['name'],
            'category' => $validated['category'],
            'file_type' => $fileType,
            'file_path' => $storedPath,
            'file_size_bytes' => $sizeBytes,
            'file_size_label' => Resource::formatBytes($sizeBytes),
            'uploaded_by_user_id' => $request->user()->id,
            'uploaded_by_office' => $validated['uploaded_by'] ?: ($request->user()->department ?? $request->user()->name),
            'downloads_count' => 0,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Resource uploaded successfully.',
                'data' => $resource->toFrontendArray(),
            ], 201);
        }

        return redirect()->route('resources.index')->with('success', 'Resource uploaded to institutional catalog.');
    }

    public function download(Request $request, Resource $resource): StreamedResponse|JsonResponse
    {
        $resource->increment('downloads_count');

        EngagementLog::create([
            'resource_id' => $resource->id,
            'user_id' => $request->user()?->id,
            'event_type' => 'download',
            'category' => $resource->category,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'occurred_at' => now(),
        ]);

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            return Storage::disk('public')->download($resource->file_path, $resource->name);
        }

        return response()->json([
            'message' => 'Download recorded. (Seeded demo entry has no physical file uploaded yet.)',
            'downloads' => $resource->fresh()->downloads_count,
        ]);
    }

    public function archive(Request $request, Resource $resource): JsonResponse|RedirectResponse
    {
        $resource->update(['is_archived' => ! $resource->is_archived]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $resource->is_archived ? 'Resource archived.' : 'Resource restored.',
                'data' => $resource->toFrontendArray(),
            ]);
        }

        return back()->with('success', 'Resource archival state updated.');
    }

    public function destroy(Request $request, Resource $resource): JsonResponse|RedirectResponse
    {
        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Resource deleted successfully.']);
        }

        return redirect()->route('resources.index')->with('success', 'Resource deleted.');
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'SIPMS_Digital_Resources_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Filename', 'Category', 'UploadedBy', 'UploadDate', 'Size', 'Downloads']);

            Resource::orderByDesc('created_at')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $res) {
                    fputcsv($out, [
                        $res->resource_code,
                        $res->name,
                        $res->category,
                        $res->uploaded_by_office,
                        $res->created_at?->format('Y-m-d'),
                        $res->file_size_label,
                        $res->downloads_count,
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
