<?php
/**
 * CHMSU SIPMS - Authentication, RBAC, CSRF & Shared Helpers (includes/auth.php)
 */

require_once dirname(__DIR__) . '/config/database.php';

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    $sessionDir = SIPMS_ROOT . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0775, true);
    }
    if (is_dir($sessionDir) && is_writable($sessionDir)) {
        session_save_path($sessionDir);
    }
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
        return;
    }

    $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $bodyToken = $_POST['csrf_token'] ?? '';
    $token = $headerToken ?: $bodyToken;

    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        json_response(['error' => 'Invalid or missing CSRF token. Please refresh the page.'], 419);
    }
}

function role_label(string $role): string
{
    return match ($role) {
        'admin' => 'Administrator',
        'personnel' => 'Publication Personnel',
        'contributor' => 'Faculty/Staff Contributor',
        default => 'Student/Information User',
    };
}

function role_badge(string $role): string
{
    return match ($role) {
        'admin' => 'Administrator',
        'personnel' => 'Editorial Staff',
        'contributor' => 'Faculty Author',
        default => 'Student User',
    };
}

function map_role_input(string $input): string
{
    $v = strtolower(trim($input));
    return match ($v) {
        'admin', 'administrator' => 'admin',
        'personnel', 'publication personnel', 'editorial staff' => 'personnel',
        'contributor', 'faculty contributor', 'faculty/staff contributor' => 'contributor',
        default => 'student',
    };
}

function format_user_record(array $u): array
{
    return [
        'db_id' => (int) $u['id'],
        'id' => $u['user_code'],
        'name' => $u['name'],
        'shortName' => $u['short_name'] ?: $u['name'],
        'email' => $u['email'],
        'roleKey' => $u['role'],
        'role' => role_label($u['role']),
        'badge' => role_badge($u['role']),
        'department' => $u['department'] ?: 'Unassigned',
        'studentOrEmployeeId' => $u['student_or_employee_id'] ?: '',
        'avatar' => $u['avatar_url'] ?: '',
        'status' => $u['status'],
        'lastActive' => time_ago($u['last_active_at'] ?? null),
        'publicationsCount' => isset($u['publications_count']) ? (int) $u['publications_count'] : 0,
    ];
}

function current_auth_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }

    $pdo = get_db();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([(int) $_SESSION['user_id']]);
    $row = $stmt->fetch();

    if (!$row || $row['status'] !== 'Active') {
        unset($_SESSION['user_id'], $_SESSION['user_role']);
        $cached = null;
        return null;
    }

    $cached = format_user_record($row);
    return $cached;
}

function require_web_auth(array $allowedRoles = []): array
{
    $user = current_auth_user();
    if (!$user) {
        header('Location: login.php');
        exit;
    }

    if (!empty($allowedRoles) && !in_array($user['roleKey'], $allowedRoles, true)) {
        http_response_code(403);
        echo '<!DOCTYPE html><html><head><title>403 Forbidden</title><link rel="stylesheet" href="assets/css/style.css"></head><body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8fafc;"><div class="card" style="max-width:460px;text-align:center;padding:36px;"><h2 style="color:#991b1b;">Access Restricted</h2><p style="color:#475569;margin:12px 0 20px;">Your institutional role (<strong>' . htmlspecialchars($user['badge']) . '</strong>) does not have permission to access this module.</p><a href="dashboard.php" class="btn btn-primary">Return to Dashboard</a></div></body></html>';
        exit;
    }

    return $user;
}

function require_api_auth(array $allowedRoles = []): array
{
    $user = current_auth_user();
    if (!$user) {
        json_response(['error' => 'Unauthenticated. Please sign in.'], 401);
    }

    if (!empty($allowedRoles) && !in_array($user['roleKey'], $allowedRoles, true)) {
        json_response(['error' => 'Forbidden: insufficient institutional role privileges.'], 403);
    }

    return $user;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if (!$raw) {
        return $_POST;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $_POST;
}

function time_ago(?string $datetime): string
{
    if (!$datetime) {
        return 'Never';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return $datetime;
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        $m = (int) floor($diff / 60);
        return $m . ' min' . ($m > 1 ? 's' : '') . ' ago';
    }
    if ($diff < 86400) {
        $h = (int) floor($diff / 3600);
        return $h . ' hour' . ($h > 1 ? 's' : '') . ' ago';
    }
    if ($diff < 604800) {
        $d = (int) floor($diff / 86400);
        return $d . ' day' . ($d > 1 ? 's' : '') . ' ago';
    }
    return date('M d, Y', $ts);
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' MB';
    }
    if ($bytes >= 1024) {
        return round($bytes / 1024) . ' KB';
    }
    return $bytes . ' B';
}

function create_notification(
    PDO $pdo,
    ?int $userId,
    ?string $targetRole,
    string $title,
    string $message,
    string $category = 'System',
    string $icon = 'fa-circle-info',
    string $type = 'info',
    string $actionUrl = 'dashboard.php'
): void {
    $next = ((int) $pdo->query("SELECT COALESCE(MAX(id), 0) FROM notifications")->fetchColumn()) + 1;
    $code = sprintf('NOTIF-%03d', $next);
    $stmt = $pdo->prepare("
        INSERT INTO notifications (notif_code, user_id, target_role, title, message, category, icon, type, action_url, is_read, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)
    ");
    $stmt->execute([$code, $userId, $targetRole, $title, $message, $category, $icon, $type, $actionUrl, date('Y-m-d H:i:s')]);
}

function get_nav_counts(PDO $pdo, array $user): array
{
    $pubCount = $user['roleKey'] === 'contributor'
        ? (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE author_id = " . (int) $user['db_id'])->fetchColumn()
        : (int) $pdo->query("SELECT COUNT(*) FROM publications")->fetchColumn();

    $pendingApprovals = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Pending Approval'")->fetchColumn();
    $pendingFeedback = (int) $pdo->query("SELECT COUNT(*) FROM feedback WHERE status = 'Pending Review'")->fetchColumn();

    $stmtNotif = $pdo->prepare("
        SELECT COUNT(*) FROM notifications
        WHERE is_read = 0 AND (user_id = ? OR target_role = ? OR target_role = 'all')
    ");
    $stmtNotif->execute([$user['db_id'], $user['roleKey']]);
    $unreadNotifs = (int) $stmtNotif->fetchColumn();

    $stmtRecent = $pdo->prepare("
        SELECT * FROM notifications
        WHERE (user_id = ? OR target_role = ? OR target_role = 'all')
        ORDER BY is_read ASC, id DESC
        LIMIT 4
    ");
    $stmtRecent->execute([$user['db_id'], $user['roleKey']]);
    $recentNotifs = $stmtRecent->fetchAll();

    return [
        'publications' => $pubCount,
        'pendingApprovals' => $pendingApprovals,
        'pendingFeedback' => $pendingFeedback,
        'unreadNotifications' => $unreadNotifs,
        'recentNotifications' => $recentNotifs,
    ];
}

function get_all_settings(PDO $pdo): array
{
    $rows = $pdo->query("SELECT setting_key, setting_value FROM system_settings")->fetchAll();
    $map = [];
    foreach ($rows as $row) {
        $map[$row['setting_key']] = $row['setting_value'];
    }
    return $map;
}
