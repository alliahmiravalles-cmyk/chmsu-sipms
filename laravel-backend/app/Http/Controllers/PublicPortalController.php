<?php

namespace App\Http\Controllers;

use App\Models\EngagementLog;
use App\Models\Publication;
use App\Models\Resource;
use App\Models\SystemSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function index(Request $request): View
    {
        $query = Publication::published()->withCount('feedbackEntries');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author_display', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('pub_code', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            if ($category !== 'all') {
                $query->where('category', $category);
            }
        }

        $publications = $query->orderByDesc('published_at')->paginate(12);
        $featured = Publication::published()->where('featured', true)->latest('published_at')->take(3)->get();
        $resources = Resource::where('is_archived', false)->latest()->take(6)->get();
        $settings = SystemSetting::allAsMap();

        return view('public.index', compact('publications', 'featured', 'resources', 'settings'));
    }

    public function listPublications(Request $request): JsonResponse
    {
        $query = Publication::published()->withCount('feedbackEntries');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author_display', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            if ($category !== 'all') {
                $query->where('category', $category);
            }
        }

        $items = $query->orderByDesc('published_at')->get()->map->toFrontendArray();

        return response()->json(['data' => $items]);
    }

    public function recordView(Request $request, Publication $publication): JsonResponse
    {
        if ($publication->status !== Publication::STATUS_PUBLISHED) {
            return response()->json(['message' => 'Publication is not publicly available.'], 404);
        }

        $publication->increment('views_count');

        EngagementLog::create([
            'publication_id' => $publication->id,
            'user_id' => $request->user()?->id,
            'event_type' => 'view',
            'category' => $publication->category,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'occurred_at' => now(),
        ]);

        return response()->json([
            'publication' => $publication->fresh()->toFrontendArray(),
        ]);
    }
}
