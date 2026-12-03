<?php

namespace App\Http\Controllers;

use App\Models\ApprovalLog;
use App\Models\Feedback;
use App\Models\Publication;
use App\Models\Resource;
use App\Models\SystemSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $report = $this->compileDossier();

        if ($request->expectsJson()) {
            return response()->json($report);
        }

        return view('reports.index', ['report' => $report]);
    }

    public function exportCsv(): StreamedResponse
    {
        $dossier = $this->compileDossier();
        $filename = 'CHMSU_SIPMS_Executive_Dossier_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($dossier) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Category', 'Publications Count', 'Total Views', 'Total Downloads']);

            foreach ($dossier['categorySummary'] as $row) {
                fputcsv($out, [
                    $row['category'],
                    $row['count'],
                    $row['views'],
                    $row['downloads'],
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function compileDossier(): array
    {
        $totalSubmissions = Publication::count();
        $publishedCount = Publication::published()->count();
        $approvalRate = $totalSubmissions > 0
            ? round(($publishedCount / $totalSubmissions) * 100, 1)
            : 0.0;

        // Average editorial turnaround (in days) between submitted_at and approval decided_at
        $approvedLogs = ApprovalLog::with('publication')
            ->where('decision', 'Approved')
            ->get()
            ->filter(fn ($log) => $log->publication && $log->publication->submitted_at && $log->decided_at);

        $avgTurnaroundDays = $approvedLogs->isNotEmpty()
            ? round($approvedLogs->avg(fn ($log) => $log->publication->submitted_at->diffInHours($log->decided_at) / 24), 1)
            : 0.0;

        $categorySummary = Publication::query()
            ->select(
                'category',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(views_count) as views'),
                DB::raw('SUM(downloads_count) as downloads')
            )
            ->groupBy('category')
            ->orderByDesc('views')
            ->get()
            ->map(fn ($row) => [
                'category' => $row->category,
                'count' => (int) $row->count,
                'views' => (int) $row->views,
                'downloads' => (int) $row->downloads,
            ])
            ->all();

        return [
            'dossierRef' => 'CHMSU-SIPMS-REP-' . now()->format('Y') . '-Q' . now()->quarter,
            'generatedAt' => now()->format('F d, Y'),
            'academicYear' => SystemSetting::getValue('academic_year', '2026-2027'),
            'institutionName' => SystemSetting::getValue('institution_name', 'Carlos Hilado Memorial State University'),
            'kpis' => [
                'totalSubmissions' => $totalSubmissions,
                'publishedCount' => $publishedCount,
                'approvalRate' => $approvalRate,
                'avgTurnaroundDays' => $avgTurnaroundDays,
                'totalViews' => (int) Publication::sum('views_count'),
                'totalDownloads' => (int) Publication::sum('downloads_count') + (int) Resource::sum('downloads_count'),
                'feedbackResolved' => Feedback::where('status', 'Addressed')->count(),
                'feedbackTotal' => Feedback::count(),
            ],
            'categorySummary' => $categorySummary,
        ];
    }
}
