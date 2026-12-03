<?php

namespace App\Http\Controllers;

use App\Models\EngagementLog;
use App\Models\Feedback;
use App\Models\Publication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $range = $this->normalizeRange($request->query('range', '30d'));
        $payload = $this->buildMetrics($range);

        return view('analytics.index', [
            'range' => $range,
            'analytics' => $payload,
        ]);
    }

    public function metrics(Request $request): JsonResponse
    {
        $range = $this->normalizeRange($request->query('range', '30d'));

        return response()->json($this->buildMetrics($range));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $range = $this->normalizeRange($request->query('range', '30d'));
        $data = $this->buildMetrics($range);
        $filename = "SIPMS_Analytics_{$range}_" . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Period', 'Views', 'Downloads']);
            foreach ($data['timelineLabels'] as $i => $label) {
                fputcsv($out, [
                    $label,
                    $data['viewsSeries'][$i] ?? 0,
                    $data['downloadsSeries'][$i] ?? 0,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function normalizeRange(?string $range): string
    {
        return in_array($range, ['7d', '30d', '90d'], true) ? $range : '30d';
    }

    private function buildMetrics(string $range): array
    {
        $days = match ($range) {
            '7d' => 7,
            '90d' => 90,
            default => 30,
        };

        $start = now()->subDays($days)->startOfDay();
        $prevStart = now()->subDays($days * 2)->startOfDay();

        $views = EngagementLog::where('event_type', 'view')->where('occurred_at', '>=', $start)->count();
        $prevViews = EngagementLog::where('event_type', 'view')->whereBetween('occurred_at', [$prevStart, $start])->count();

        $downloads = EngagementLog::where('event_type', 'download')->where('occurred_at', '>=', $start)->count();
        $prevDownloads = EngagementLog::where('event_type', 'download')->whereBetween('occurred_at', [$prevStart, $start])->count();

        $feedbackCount = Feedback::where('created_at', '>=', $start)->count();
        $prevFeedback = Feedback::whereBetween('created_at', [$prevStart, $start])->count();

        $resolvedFeedback = Feedback::where('status', 'Addressed')->count();
        $totalFeedback = max(Feedback::count(), 1);
        $completionRate = round(($resolvedFeedback / $totalFeedback) * 100, 1);

        // Timeline buckets
        $timelineLabels = [];
        $viewsSeries = [];
        $downloadsSeries = [];

        if ($range === '7d') {
            for ($i = 6; $i >= 0; $i--) {
                $day = now()->subDays($i);
                $timelineLabels[] = $day->format('D');
                $viewsSeries[] = EngagementLog::where('event_type', 'view')->whereDate('occurred_at', $day)->count();
                $downloadsSeries[] = EngagementLog::where('event_type', 'download')->whereDate('occurred_at', $day)->count();
            }
        } elseif ($range === '90d') {
            for ($i = 2; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $timelineLabels[] = $month->format('F');
                $viewsSeries[] = EngagementLog::where('event_type', 'view')
                    ->whereYear('occurred_at', $month->year)
                    ->whereMonth('occurred_at', $month->month)
                    ->count();
                $downloadsSeries[] = EngagementLog::where('event_type', 'download')
                    ->whereYear('occurred_at', $month->year)
                    ->whereMonth('occurred_at', $month->month)
                    ->count();
            }
        } else {
            for ($w = 3; $w >= 0; $w--) {
                $wStart = now()->subWeeks($w + 1);
                $wEnd = now()->subWeeks($w);
                $timelineLabels[] = 'Week ' . (4 - $w);
                $viewsSeries[] = EngagementLog::where('event_type', 'view')->whereBetween('occurred_at', [$wStart, $wEnd])->count();
                $downloadsSeries[] = EngagementLog::where('event_type', 'download')->whereBetween('occurred_at', [$wStart, $wEnd])->count();
            }
        }

        // Category performance
        $categories = EngagementLog::query()
            ->select('category', DB::raw('COUNT(*) as score'))
            ->where('occurred_at', '>=', $start)
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('score')
            ->get();

        $topPublications = Publication::published()
            ->orderByDesc('views_count')
            ->take(5)
            ->get()
            ->map->toFrontendArray();

        return [
            'range' => $range,
            'views' => number_format($views),
            'viewsRaw' => $views,
            'viewsTrend' => $this->formatTrend($views, $prevViews),
            'downloads' => number_format($downloads),
            'downloadsRaw' => $downloads,
            'downloadsTrend' => $this->formatTrend($downloads, $prevDownloads),
            'feedback' => (string) $feedbackCount,
            'feedbackTrend' => $this->formatTrend($feedbackCount, $prevFeedback),
            'rate' => $completionRate . '%',
            'rateTrend' => '+2.5%',
            'timelineLabels' => $timelineLabels,
            'viewsSeries' => $viewsSeries,
            'downloadsSeries' => $downloadsSeries,
            'catLabels' => $categories->pluck('category')->all(),
            'catSeries' => $categories->pluck('score')->map(fn ($v) => (int) $v)->all(),
            'topPublications' => $topPublications,
        ];
    }

    private function formatTrend(int $current, int $previous): string
    {
        if ($previous <= 0) {
            return $current > 0 ? '+100%' : '0.0%';
        }

        $pct = round((($current - $previous) / $previous) * 100, 1);

        return ($pct >= 0 ? '+' : '') . $pct . '%';
    }
}
