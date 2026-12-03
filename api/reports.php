<?php
/**
 * Executive Reports & Decision Support Dossier API (api/reports.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

require_api_auth(['admin', 'personnel']);
$pdo = get_db();

$totalSubmissions = (int) $pdo->query("SELECT COUNT(*) FROM publications")->fetchColumn();
$publishedCount = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Published'")->fetchColumn();
$approvalRate = $totalSubmissions > 0 ? round(($publishedCount / $totalSubmissions) * 100, 1) : 0;

$logs = $pdo->query("
    SELECT a.decided_at, p.submitted_at
    FROM approval_logs a
    INNER JOIN publications p ON p.id = a.publication_id
    WHERE a.decision = 'Approved' AND p.submitted_at IS NOT NULL
")->fetchAll();

$avgDays = 0.0;
if (!empty($logs)) {
    $sumHours = 0.0;
    foreach ($logs as $l) {
        $diff = max(0, strtotime($l['decided_at']) - strtotime($l['submitted_at']));
        $sumHours += $diff / 3600;
    }
    $avgDays = round(($sumHours / count($logs)) / 24, 1);
}

$catRows = $pdo->query("
    SELECT category,
           COUNT(*) AS total,
           SUM(CASE WHEN status = 'Published' THEN 1 ELSE 0 END) AS published,
           COALESCE(SUM(views_count), 0) AS views,
           COALESCE(SUM(downloads_count), 0) AS downloads
    FROM publications
    GROUP BY category
    ORDER BY views DESC
")->fetchAll();

$totalViews = (int) $pdo->query("SELECT COALESCE(SUM(views_count), 0) FROM publications")->fetchColumn();
$totalDownloads = (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM publications")->fetchColumn()
    + (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM resources")->fetchColumn();
$fbTotal = (int) $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();
$fbAddressed = (int) $pdo->query("SELECT COUNT(*) FROM feedback WHERE status = 'Addressed'")->fetchColumn();

if (($_GET['action'] ?? '') === 'export') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="CHMSU_SIPMS_Executive_Dossier_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Category', 'Total Submissions', 'Published', 'Total Views', 'Total Downloads']);
    foreach ($catRows as $r) {
        fputcsv($out, [$r['category'], $r['total'], $r['published'], $r['views'], $r['downloads']]);
    }
    fclose($out);
    exit;
}

json_response([
    'dossierRef' => 'CHMSU-SIPMS-REP-' . date('Y') . '-Q' . ceil((int) date('n') / 3),
    'generatedAt' => date('F d, Y'),
    'kpis' => [
        'totalSubmissions' => $totalSubmissions,
        'publishedCount' => $publishedCount,
        'approvalRate' => $approvalRate,
        'avgTurnaroundDays' => $avgDays,
        'totalViews' => $totalViews,
        'totalDownloads' => $totalDownloads,
        'feedbackTotal' => $fbTotal,
        'feedbackAddressed' => $fbAddressed,
    ],
    'categorySummary' => $catRows,
]);
