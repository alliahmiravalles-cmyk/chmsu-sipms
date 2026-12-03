<?php
/**
 * Reader Feedback & Student Inquiries API (api/feedback.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

function format_feedback_row(array $f): array
{
    return [
        'id' => $f['feedback_code'],
        'db_id' => (int) $f['id'],
        'sender' => $f['sender_name'],
        'email' => $f['sender_email'],
        'context' => $f['context_title'],
        'category' => $f['category'],
        'message' => $f['message'],
        'sentiment' => $f['sentiment'],
        'date' => substr((string) $f['created_at'], 0, 10),
        'status' => $f['status'],
        'response' => $f['editorial_response'] ?: '',
    ];
}

// Public or authenticated feedback submission
if ($method === 'POST' && ($action === '' || $action === 'submit')) {
    $user = current_auth_user();
    if ($user) {
        verify_csrf();
    }

    $body = read_json_body();
    $senderName = trim((string) ($body['sender_name'] ?? ($user['name'] ?? '')));
    $senderEmail = trim((string) ($body['sender_email'] ?? ($user['email'] ?? '')));
    $context = trim((string) ($body['context'] ?? 'General Institutional Inquiry'));
    $category = trim((string) ($body['category'] ?? 'General'));
    $message = trim((string) ($body['message'] ?? ''));

    if ($senderName === '' || $senderEmail === '' || $message === '') {
        json_response(['error' => 'Name, email, and message are required.'], 422);
    }

    $validCats = ['Clarity', 'Suggestion', 'Access', 'General'];
    if (!in_array($category, $validCats, true)) {
        $category = 'General';
    }

    $next = ((int) $pdo->query("SELECT COALESCE(MAX(id), 0) FROM feedback")->fetchColumn()) + 101;
    $code = sprintf('FB-%d', $next);
    $now = date('Y-m-d H:i:s');

    $pdo->prepare("
        INSERT INTO feedback
        (feedback_code, user_id, sender_name, sender_email, context_title, category, message, sentiment, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Positive', 'Pending Review', ?)
    ")->execute([$code, $user['db_id'] ?? null, $senderName, $senderEmail, $context, $category, $message, $now]);

    create_notification(
        $pdo,
        null,
        'admin',
        'New Reader Feedback Received',
        "{$senderName} submitted feedback regarding '{$context}'.",
        'Feedback',
        'fa-comment-dots',
        'info',
        'feedback.php'
    );
    create_notification(
        $pdo,
        null,
        'personnel',
        'New Reader Feedback Received',
        "{$senderName} submitted feedback regarding '{$context}'.",
        'Feedback',
        'fa-comment-dots',
        'info',
        'feedback.php'
    );

    $fresh = $pdo->prepare("SELECT * FROM feedback WHERE feedback_code = ?");
    $fresh->execute([$code]);
    json_response([
        'message' => "Thank you! Your feedback ({$code}) has been logged.",
        'data' => format_feedback_row($fresh->fetch()),
    ], 201);
}

$user = require_api_auth();

if ($method === 'GET' && $action === 'export') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="SIPMS_Feedback_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Sender', 'Email', 'Context', 'Category', 'Message', 'Date', 'Status', 'Response']);
    foreach ($pdo->query("SELECT * FROM feedback ORDER BY created_at DESC") as $f) {
        fputcsv($out, [$f['feedback_code'], $f['sender_name'], $f['sender_email'], $f['context_title'], $f['category'], $f['message'], substr((string) $f['created_at'], 0, 10), $f['status'], $f['editorial_response']]);
    }
    fclose($out);
    exit;
}

if ($method === 'GET') {
    $search = trim((string) ($_GET['search'] ?? ''));
    $status = $_GET['status'] ?? 'all';
    $category = $_GET['category'] ?? 'all';

    $sql = "SELECT * FROM feedback WHERE 1=1";
    $params = [];

    if ($user['roleKey'] === 'student') {
        $sql .= " AND (user_id = ? OR LOWER(sender_email) = LOWER(?))";
        $params[] = $user['db_id'];
        $params[] = $user['email'];
    }
    if ($status !== '' && $status !== 'all') {
        $sql .= " AND status = ?";
        $params[] = $status;
    }
    if ($category !== '' && $category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    if ($search !== '') {
        $sql .= " AND (sender_name LIKE ? OR context_title LIKE ? OR message LIKE ?)";
        $like = "%{$search}%";
        array_push($params, $like, $like, $like);
    }

    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // Compute stats scoped cleanly
    $statsSql = $user['roleKey'] === 'student'
        ? "SELECT status, sentiment FROM feedback WHERE user_id = " . (int) $user['db_id']
        : "SELECT status, sentiment FROM feedback";
    $allForStats = $pdo->query($statsSql)->fetchAll();

    $total = count($allForStats);
    $addressed = count(array_filter($allForStats, fn ($r) => $r['status'] === 'Addressed'));
    $pending = $total - $addressed;
    $positive = count(array_filter($allForStats, fn ($r) => $r['sentiment'] === 'Positive'));
    $satisfaction = $total > 0 ? round(($positive / $total) * 100) : 100;

    json_response([
        'data' => array_map('format_feedback_row', $rows),
        'stats' => [
            'total' => $total,
            'addressed' => $addressed,
            'pending' => $pending,
            'satisfaction' => $satisfaction . '%',
            'resolutionRate' => $total > 0 ? round(($addressed / $total) * 100) : 0,
        ],
    ]);
}

if ($method === 'POST' && $action === 'resolve') {
    verify_csrf();
    require_api_auth(['admin', 'personnel']);

    $body = read_json_body();
    $code = trim((string) ($body['id'] ?? ''));
    $responseText = trim((string) ($body['response'] ?? ''));
    $nextStatus = trim((string) ($body['status'] ?? 'Addressed'));

    $stmt = $pdo->prepare("SELECT * FROM feedback WHERE feedback_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $fb = $stmt->fetch();
    if (!$fb) {
        json_response(['error' => 'Feedback record not found.'], 404);
    }

    if ($nextStatus === 'toggle') {
        $nextStatus = $fb['status'] === 'Addressed' ? 'Pending Review' : 'Addressed';
    }

    $now = date('Y-m-d H:i:s');
    $pdo->prepare("
        UPDATE feedback
        SET status = ?, editorial_response = COALESCE(NULLIF(?, ''), editorial_response), addressed_by = ?, addressed_at = ?
        WHERE id = ?
    ")->execute([
        $nextStatus,
        $responseText,
        $nextStatus === 'Addressed' ? $user['db_id'] : null,
        $nextStatus === 'Addressed' ? $now : null,
        $fb['id'],
    ]);

    if ($nextStatus === 'Addressed' && !empty($fb['user_id'])) {
        create_notification(
            $pdo,
            (int) $fb['user_id'],
            null,
            'Your Inquiry Has Been Addressed',
            "Editorial response on '{$fb['context_title']}': " . ($responseText ?: 'Marked as resolved.'),
            'Feedback',
            'fa-check-double',
            'success',
            'feedback.php'
        );
    }

    $fresh = $pdo->prepare("SELECT * FROM feedback WHERE id = ?");
    $fresh->execute([$fb['id']]);
    json_response([
        'message' => "Feedback {$fb['feedback_code']} updated to '{$nextStatus}'.",
        'data' => format_feedback_row($fresh->fetch()),
    ]);
}

json_response(['error' => 'Method not allowed.'], 405);
