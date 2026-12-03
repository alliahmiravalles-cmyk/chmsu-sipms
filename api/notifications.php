<?php
/**
 * Notifications Center API (api/notifications.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$user = require_api_auth();
$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $filter = $_GET['filter'] ?? 'all';
    $sql = "SELECT * FROM notifications WHERE (user_id = ? OR target_role = ? OR target_role = 'all')";
    $params = [$user['db_id'], $user['roleKey']];

    if ($filter === 'unread') {
        $sql .= " AND is_read = 0";
    } elseif ($filter !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $filter;
    }

    $sql .= " ORDER BY is_read ASC, id DESC LIMIT 50";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $items = array_map(fn ($n) => [
        'id' => $n['notif_code'],
        'db_id' => (int) $n['id'],
        'title' => $n['title'],
        'message' => $n['message'],
        'category' => $n['category'],
        'icon' => $n['icon'],
        'type' => $n['type'],
        'actionUrl' => $n['action_url'] ?: 'dashboard.php',
        'read' => (bool) $n['is_read'],
        'timestamp' => time_ago($n['created_at']),
    ], $stmt->fetchAll());

    $stmtUnread = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE is_read = 0 AND (user_id = ? OR target_role = ? OR target_role = 'all')");
    $stmtUnread->execute([$user['db_id'], $user['roleKey']]);

    json_response([
        'data' => $items,
        'unreadCount' => (int) $stmtUnread->fetchColumn(),
    ]);
}

if ($method === 'POST') {
    verify_csrf();
    $body = read_json_body();
    $action = $action ?: ($body['action'] ?? '');

    if ($action === 'read_all') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE (user_id = ? OR target_role = ? OR target_role = 'all')");
        $stmt->execute([$user['db_id'], $user['roleKey']]);
        json_response(['message' => 'All notifications marked as read.', 'unreadCount' => 0]);
    }

    if ($action === 'read') {
        $code = trim((string) ($body['id'] ?? ''));
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE (notif_code = ? OR id = ?) AND (user_id = ? OR target_role = ? OR target_role = 'all')");
        $stmt->execute([$code, (int) $code, $user['db_id'], $user['roleKey']]);

        $stmtUnread = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE is_read = 0 AND (user_id = ? OR target_role = ? OR target_role = 'all')");
        $stmtUnread->execute([$user['db_id'], $user['roleKey']]);
        json_response(['message' => 'Notification marked as read.', 'unreadCount' => (int) $stmtUnread->fetchColumn()]);
    }

    if ($action === 'test_alert') {
        create_notification(
            $pdo,
            $user['db_id'],
            null,
            'System Audit Alert Triggered',
            'A verified test alert was logged to the database at ' . date('h:i A') . '.',
            'Approval',
            'fa-bell',
            'info',
            'approval-queue.php'
        );
        json_response(['message' => 'New system notification created in database.'], 201);
    }
}

json_response(['error' => 'Method not allowed.'], 405);
