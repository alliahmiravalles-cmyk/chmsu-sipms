<?php
/**
 * System Settings & Database Maintenance API (api/settings.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

require_api_auth(['admin']);
$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $dbPath = SIPMS_ROOT . '/database/sipms.sqlite';
    $dbSizeKb = is_file($dbPath) ? round(filesize($dbPath) / 1024, 2) : 0;

    json_response([
        'data' => get_all_settings($pdo),
        'database' => [
            'driver' => $pdo->getAttribute(PDO::ATTR_DRIVER_NAME),
            'sizeKb' => $dbSizeKb,
            'counts' => [
                'users' => (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
                'publications' => (int) $pdo->query("SELECT COUNT(*) FROM publications")->fetchColumn(),
                'resources' => (int) $pdo->query("SELECT COUNT(*) FROM resources")->fetchColumn(),
                'feedback' => (int) $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn(),
            ],
        ],
    ]);
}

if ($method === 'POST') {
    verify_csrf();
    $body = read_json_body();
    $action = $action ?: ($body['action'] ?? 'save');

    if ($action === 'reset_seed') {
        $pdo->exec("DELETE FROM approval_logs");
        $pdo->exec("DELETE FROM engagement_logs");
        $pdo->exec("DELETE FROM feedback");
        $pdo->exec("DELETE FROM notifications");
        $pdo->exec("DELETE FROM resources");
        $pdo->exec("DELETE FROM publications");
        $pdo->exec("DELETE FROM system_settings");

        require_once SIPMS_ROOT . '/database/init.php';
        sipms_seed_database($pdo);

        json_response(['message' => 'Database restored to clean initial institutional seed records.']);
    }

    $allowedKeys = [
        'institution_name' => 'general',
        'academic_year' => 'general',
        'default_license' => 'general',
        'desk_email' => 'general',
        'max_similarity_index' => 'automation',
        'turnaround_target_days' => 'automation',
        'auto_archive_superseded' => 'automation',
        'auto_route_feedback' => 'automation',
        'maintenance_mode' => 'governance',
    ];

    $stmt = $pdo->prepare("
        INSERT INTO system_settings (setting_key, setting_value, setting_group, updated_at)
        VALUES (?, ?, ?, ?)
        ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value, updated_at = excluded.updated_at
    ");

    $now = date('Y-m-d H:i:s');
    foreach ($allowedKeys as $key => $group) {
        if (array_key_exists($key, $body)) {
            $val = is_bool($body[$key]) ? ($body[$key] ? '1' : '0') : trim((string) $body[$key]);
            $stmt->execute([$key, $val, $group, $now]);
        }
    }

    json_response([
        'message' => 'System configuration saved to database.',
        'data' => get_all_settings($pdo),
    ]);
}

json_response(['error' => 'Method not allowed.'], 405);
