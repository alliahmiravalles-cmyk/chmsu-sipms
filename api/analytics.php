<?php
/**
 * Engagement Analytics API (api/analytics.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

require_api_auth(['admin', 'personnel']);
$pdo = get_db();

$range = $_GET['range'] ?? '30d';
if (!in_array($range, ['7d', '30d', '90d'], true)) {
    $range = '30d';
}

$days = $range === '7d' ? 7 : ($range === '90d' ? 90 : 30);
$startDate = date('Y-m-d 00:00:00', strtotime("-{$days} days"));
$prevStartDate = date('Y-m-d 00:00:00', strtotime('-' . ($days * 2) . ' days'));

$countEvents = function (string $type, string $from, ?string $to = null) use ($pdo): int {
    if ($to) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM engagement_logs WHERE event_type = ? AND occurred_at >= ? AND occurred_at < ?");
        $stmt->execute([$type, $from, $to]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM engagement_logs WHERE event_type = ? AND occurred_at >= ?");
        $stmt->execute([$type, $from]);
    }
    return (int) $stmt->fetchColumn();
};

$views = $countEvents('view', $startDate);
$prevViews = $countEvents('view', $prevStartDate, $startDate);

$downloads = $countEvents('download', $startDate);
$prevDownloads = $countEvents('download', $prevStartDate, $startDate);

$stmtFb = $pdo->prepare("SELECT COUNT(*) FROM feedback WHERE created_at >= ?");
$stmtFb->execute([$startDate]);
$fbCount = (int) $stmtFb->fetchColumn();

$stmtPrevFb = $pdo->prepare("SELECT COUNT(*) FROM feedback WHERE created_at >= ? AND created_at < ?");
$stmtPrevFb->execute([$prevStartDate, $startDate]);
$prevFb = (int) $stmtPrevFb->fetchColumn();

$totalFbAll = max((int) $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn(), 1);
$resolvedFbAll = (int) $pdo->query("SELECT COUNT(*) FROM feedback WHERE status = 'Addressed'")->fetchColumn();
$ratePct = round(($resolvedFbAll / $totalFbAll) * 100, 1);

$formatTrend = function (int $cur, int $prev): string {
    if ($prev <= 0) {
        return $cur > 0 ? '+100%' : '0.0%';
    }
    $pct = round((($cur - $prev) / $prev) * 100, 1);
    return ($pct >= 0 ? '+' : '') . $pct . '%';
};

// Timeline buckets
$timelineLabels = [];
$viewsSeries = [];
$downloadsSeries = [];

if ($range === '7d') {
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-{$i} days"));
        $timelineLabels[] = date('D', strtotime($day));
        $stmtV = $pdo->prepare("SELECT COUNT(*) FROM engagement_logs WHERE event_type = 'view' AND date(occurred_at) = ?");
        $stmtV->execute([$day]);
        $viewsSeries[] = (int) $stmtV->fetchColumn();

        $stmtD = $pdo->prepare("SELECT COUNT(*) FROM engagement_logs WHERE event_type = 'download' AND date(occurred_at) = ?");
        $stmtD->execute([$day]);
        $downloadsSeries[] = (int) $stmtD->fetchColumn();
    }
} elseif ($range === '90d') {
    for ($i = 2; $i >= 0; $i--) {
        $ym = date('Y-m', strtotime("-{$i} months"));
        $timelineLabels[] = date('F', strtotime($ym . '-01'));
        $stmtV = $pdo->prepare("SELECT COUNT(*) FROM engagement_logs WHERE event_type = 'view' AND strftime('%Y-%m', occurred_at) = ?");
        $stmtV->execute([$ym]);
        $viewsSeries[] = (int) $stmtV->fetchColumn();

        $stmtD = $pdo->prepare("SELECT COUNT(*) FROM engagement_logs WHERE event_type = 'download' AND strftime('%Y-%m', occurred_at) = ?");
        $stmtD->execute([$ym]);
        $downloadsSeries[] = (int) $stmtD->fetchColumn();
    }
} else {
    for ($w = 3; $w >= 0; $w--) {
        $wFrom = date('Y-m-d 00:00:00', strtotime('-' . (($w + 1) * 7) . ' days'));
        $wTo = date('Y-m-d 23:59:59', strtotime('-' . ($w * 7) . ' days'));
        $timelineLabels[] = 'Week ' . (4 - $w);
        $viewsSeries[] = $countEvents('view', $wFrom, $wTo);
        $downloadsSeries[] = $countEvents('download', $wFrom, $wTo);
    }
}

$stmtCats = $pdo->prepare("
    SELECT category, COUNT(*) AS score
    FROM engagement_logs
    WHERE occurred_at >= ? AND category IS NOT NULL
    GROUP BY category
    ORDER BY score DESC
");
$stmtCats->execute([$startDate]);
$catRows = $stmtCats->fetchAll();

// Include cumulative publication totals so KPI cards reflect real repository activity
$cumulativeViews = (int) $pdo->query("SELECT COALESCE(SUM(views_count), 0) FROM publications")->fetchColumn() + $views;
$cumulativeDownloads = (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM publications")->fetchColumn()
    + (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM resources")->fetchColumn() + $downloads;

if (($_GET['action'] ?? '') === 'export') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="SIPMS_Analytics_' . $range . '_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Period', 'Views', 'Downloads']);
    foreach ($timelineLabels as $idx => $label) {
        fputcsv($out, [$label, $viewsSeries[$idx], $downloadsSeries[$idx]]);
    }
    fclose($out);
    exit;
}

json_response([
    'range' => $range,
    'views' => number_format($cumulativeViews),
    'viewsWindow' => $views,
    'viewsTrend' => $formatTrend($views, $prevViews),
    'downloads' => number_format($cumulativeDownloads),
    'downloadsWindow' => $downloads,
    'downloadsTrend' => $formatTrend($downloads, $prevDownloads),
    'feedback' => (string) $totalFbAll,
    'feedbackTrend' => $formatTrend($fbCount, $prevFb),
    'rate' => $ratePct . '%',
    'rateTrend' => '+2.5%',
    'timelineLabels' => $timelineLabels,
    'viewsSeries' => $viewsSeries,
    'downloadsSeries' => $downloadsSeries,
    'catLabels' => array_column($catRows, 'category'),
    'catSeries' => array_map('intval', array_column($catRows, 'score')),
]);
