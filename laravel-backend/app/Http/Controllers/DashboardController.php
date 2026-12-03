<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Publication;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $data = $this->buildDashboardData($user);

        return view('dashboard.index', [
            'user' => $user,
            'stats' => $data['stats'],
            'pendingPublications' => $data['pendingPublications'],
            'recentPublications' => $data['recentPublications'],
            'charts' => $data['charts'],
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        return response()->json($this->buildDashboardData($request->user()));
    }

    private function buildDashboardData(User $user): array
    {
        $publishedCount = Publication::published()->count();
        $pendingCount = Publication::pending()->count();
        $totalViews = (int) Publication::sum('views_count');
        $totalDownloads = (int) Publication::sum('downloads_count') + (int) Resource::sum('downloads_count');

        $stats = match ($user->role) {
            User::ROLE_STUDENT => [
                'activeAdvisories' => Publication::published()->whereIn('category', ['Announcements', 'Policy & Governance'])->count(),
                'handbooksCount' => Resource::where('is_archived', false)->count(),
                'publishedCatalog' => $publishedCount,
                'myInquiries' => Feedback::where('user_id', $user->id)->count(),
                'myResolvedInquiries' => Feedback::where('user_id', $user->id)->where('status', 'Addressed')->count(),
            ],
            User::ROLE_CONTRIBUTOR => [
                'myTotalSubmissions' => Publication::where('author_id', $user->id)->count(),
                'myPublished' => Publication::where('author_id', $user->id)->published()->count(),
                'myPending' => Publication::where('author_id', $user->id)->pending()->count(),
                'myTotalViews' => (int) Publication::where('author_id', $user->id)->sum('views_count'),
            ],
            default => [
                'totalPublications' => Publication::count(),
                'publishedCount' => $publishedCount,
                'pendingApproval' => $pendingCount,
                'totalViews' => $totalViews,
                'totalDownloads' => $totalDownloads,
                'pendingFeedback' => Feedback::where('status', 'Pending Review')->count(),
                'activeUsers' => User::where('status', 'Active')->count(),
            ],
        };

        $pendingPublications = Publication::pending()
            ->latest('submitted_at')
            ->take(10)
            ->get()
            ->map->toFrontendArray();

        $recentQuery = Publication::query()->latest();
        if ($user->role === User::ROLE_CONTRIBUTOR) {
            $recentQuery->where('author_id', $user->id);
        } elseif ($user->role === User::ROLE_STUDENT) {
            $recentQuery->published();
        }
        $recentPublications = $recentQuery->take(6)->get()->map->toFrontendArray();

        // Monthly publication trend (last 6 months)
        $months = collect(range(5, 0))->map(fn (int $offset) => now()->subMonths($offset));
        $freqLabels = $months->map(fn ($m) => $m->format('M'))->values()->all();
        $publishedSeries = $months->map(function ($m) {
            return Publication::published()
                ->whereYear('published_at', $m->year)
                ->whereMonth('published_at', $m->month)
                ->count();
        })->values()->all();
        $draftedSeries = $months->map(function ($m) {
            return Publication::whereYear('created_at', $m->year)
                ->whereMonth('created_at', $m->month)
                ->count();
        })->values()->all();

        // Category breakdown
        $categoryRows = Publication::query()
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return [
            'stats' => $stats,
            'pendingPublications' => $pendingPublications,
            'recentPublications' => $recentPublications,
            'charts' => [
                'frequency' => [
                    'labels' => $freqLabels,
                    'published' => $publishedSeries,
                    'submitted' => $draftedSeries,
                ],
                'categories' => [
                    'labels' => $categoryRows->pluck('category')->all(),
                    'counts' => $categoryRows->pluck('total')->map(fn ($v) => (int) $v)->all(),
                ],
            ],
        ];
    }
}
