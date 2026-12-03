<?php
/**
 * Dashboard Metrics & Charts API (api/dashboard.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$user = require_api_auth();
$pdo = get_db();

$publishedCount = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Published'")->fetchColumn();
$pendingCount = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Pending Approval'")->fetchColumn();
$totalPubs = (int) $pdo->query("SELECT COUNT(*) FROM publications")->fetchColumn();
$totalViews = (int) $pdo->query("SELECT COALESCE(SUM(views_count), 0) FROM publications")->fetchColumn();
$totalDownloads = (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM publications")->fetchColumn()
    + (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM resources")->fetchColumn();
$pendingFeedback = (int) $pdo->query("SELECT COUNT(*) FROM feedback WHERE status = 'Pending Review'")->fetchColumn();
$activeUsers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'Active'")->fetchColumn();
$resourcesCount = (int) $pdo->query("SELECT COUNT(*) FROM resources WHERE is_archived = 0")->fetchColumn();

// Role-specific KPIs
$stmtMyPubs = $pdo->prepare("SELECT COUNT(*) FROM publications WHERE author_id = ?");
$stmtMyPubs->execute([$user['db_id']]);
$myTotalSubs = (int) $stmtMyPubs->fetchColumn();

$stmtMyPubViews = $pdo->prepare("SELECT COALESCE(SUM(views_count), 0) FROM publications WHERE author_id = ?");
$stmtMyPubViews->execute([$user['db_id']]);
$myTotalViews = (int) $stmtMyPubViews->fetchColumn();

$stmtMyFb = $pdo->prepare("SELECT COUNT(*) FROM feedback WHERE user_id = ?");
$stmtMyFb->execute([$user['db_id']]);
$myInquiries = (int) $stmtMyFb->fetchColumn();

// Pending approvals list
$pendingRows = $pdo->query("
    SELECT * FROM publications
    WHERE status = 'Pending Approval'
    ORDER BY COALESCE(submitted_at, created_at) DESC
    LIMIT 10
")->fetchAll();

$pendingFormatted = array_map(fn ($p) => [
    'id' => $p['pub_code'],
    'db_id' => (int) $p['id'],
    'title' => $p['title'],
    'category' => $p['category'],
    'author' => $p['author_display'],
    'date' => substr((string) ($p['submitted_at'] ?: $p['created_at']), 0, 10),
    'status' => $p['status'],
    'summary' => $p['summary'],
], $pendingRows);

// Monthly publication chart (last 6 months)
$freqLabels = [];
$publishedSeries = [];
$submittedSeries = [];
for ($i = 5; $i >= 0; $i--) {
    $monthTs = strtotime("-{$i} months");
    $ym = date('Y-m', $monthTs);
    $freqLabels[] = date('M', $monthTs);

    $stmtP = $pdo->prepare("SELECT COUNT(*) FROM publications WHERE status = 'Published' AND strftime('%Y-%m', COALESCE(published_at, created_at)) = ?");
    $stmtP->execute([$ym]);
    $publishedSeries[] = (int) $stmtP->fetchColumn();

    $stmtS = $pdo->prepare("SELECT COUNT(*) FROM publications WHERE strftime('%Y-%m', created_at) = ?");
    $stmtS->execute([$ym]);
    $submittedSeries[] = (int) $stmtS->fetchColumn();
}

// Category doughnut chart
$catRows = $pdo->query("
    SELECT category, COUNT(*) AS total
    FROM publications
    GROUP BY category
    ORDER BY total DESC
")->fetchAll();

json_response([
    'stats' => [
        'totalPublications' => $totalPubs,
        'publishedCount' => $publishedCount,
        'pendingApproval' => $pendingCount,
        'totalViews' => $totalViews,
        'totalDownloads' => $totalDownloads,
        'pendingFeedback' => $pendingFeedback,
        'activeUsers' => $activeUsers,
        'resourcesCount' => $resourcesCount,
        'myTotalSubmissions' => $myTotalSubs,
        'myTotalViews' => $myTotalViews,
        'myInquiries' => $myInquiries,
    ],
    'pendingPublications' => $pendingFormatted,
    'charts' => [
        'frequency' => [
            'labels' => $freqLabels,
            'published' => $publishedSeries,
            'submitted' => $submittedSeries,
        ],
        'categories' => [
            'labels' => array_column($catRows, 'category'),
            'counts' => array_map('intval', array_column($catRows, 'total')),
        ],
    ],
]);
