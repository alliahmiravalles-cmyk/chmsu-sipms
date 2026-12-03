<?php
/**
 * Institutional Users & RBAC Governance API (api/users.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$admin = require_api_auth(['admin']);
$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'export') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="SIPMS_Users_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Name', 'Email', 'Role', 'Department', 'Status', 'Publications']);
    $rows = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM publications p WHERE p.author_id = u.id) AS publications_count FROM users u ORDER BY u.id ASC")->fetchAll();
    foreach ($rows as $u) {
        fputcsv($out, [$u['user_code'], $u['name'], $u['email'], role_label($u['role']), $u['department'], $u['status'], $u['publications_count']]);
    }
    fclose($out);
    exit;
}

if ($method === 'GET') {
    $search = trim((string) ($_GET['search'] ?? ''));
    $role = $_GET['role'] ?? 'all';
    $status = $_GET['status'] ?? 'all';

    $sql = "SELECT u.*, (SELECT COUNT(*) FROM publications p WHERE p.author_id = u.id) AS publications_count
            FROM users u WHERE 1=1";
    $params = [];

    if ($role !== '' && $role !== 'all') {
        $sql .= " AND u.role = ?";
        $params[] = map_role_input($role);
    }
    if ($status !== '' && $status !== 'all') {
        $sql .= " AND u.status = ?";
        $params[] = $status;
    }
    if ($search !== '') {
        $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.department LIKE ?)";
        $like = "%{$search}%";
        array_push($params, $like, $like, $like);
    }
    $sql .= " ORDER BY u.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = array_map('format_user_record', $stmt->fetchAll());

    $roleCounts = [
        'admin' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(),
        'personnel' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'personnel'")->fetchColumn(),
        'contributor' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'contributor'")->fetchColumn(),
        'student' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    ];

    json_response(['data' => $rows, 'roleCounts' => $roleCounts]);
}

verify_csrf();
$body = read_json_body();

if ($method === 'POST' && $action === 'toggle_status') {
    $code = trim((string) ($body['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $u = $stmt->fetch();
    if (!$u) {
        json_response(['error' => 'User not found.'], 404);
    }
    if ((int) $u['id'] === $admin['db_id']) {
        json_response(['error' => 'You cannot deactivate your own administrator account.'], 422);
    }

    $nextStatus = $u['status'] === 'Active' ? 'Inactive' : 'Active';
    $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$nextStatus, $u['id']]);
    $u['status'] = $nextStatus;
    json_response(['message' => "Account status updated to {$nextStatus}.", 'data' => format_user_record($u)]);
}

if ($method === 'POST') {
    $name = trim((string) ($body['name'] ?? ''));
    $email = trim((string) ($body['email'] ?? ''));
    $role = map_role_input((string) ($body['role'] ?? 'contributor'));
    $department = trim((string) ($body['department'] ?? ''));
    $password = trim((string) ($body['password'] ?? 'password123'));

    if ($name === '' || $email === '' || $department === '') {
        json_response(['error' => 'Name, email, and department are required.'], 422);
    }

    $exists = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1");
    $exists->execute([$email]);
    if ($exists->fetch()) {
        json_response(['error' => 'An account with this institutional email already exists.'], 422);
    }

    $next = ((int) $pdo->query("SELECT COALESCE(MAX(id), 0) FROM users")->fetchColumn()) + 1;
    $userCode = sprintf('USR-%03d', $next);
    $now = date('Y-m-d H:i:s');

    $pdo->prepare("
        INSERT INTO users (user_code, name, short_name, email, password_hash, role, department, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Active', ?)
    ")->execute([$userCode, $name, $name, $email, password_hash($password, PASSWORD_DEFAULT), $role, $department, $now]);

    $fresh = $pdo->prepare("SELECT * FROM users WHERE user_code = ?");
    $fresh->execute([$userCode]);
    json_response([
        'message' => "Registered user '{$name}' (default password: {$password}).",
        'data' => format_user_record($fresh->fetch()),
    ], 201);
}

if ($method === 'PUT' || $method === 'PATCH') {
    $code = trim((string) ($body['id'] ?? $_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $u = $stmt->fetch();
    if (!$u) {
        json_response(['error' => 'User not found.'], 404);
    }

    $name = trim((string) ($body['name'] ?? $u['name']));
    $email = trim((string) ($body['email'] ?? $u['email']));
    $role = isset($body['role']) ? map_role_input((string) $body['role']) : $u['role'];
    $department = trim((string) ($body['department'] ?? $u['department']));

    $dup = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?) AND id != ? LIMIT 1");
    $dup->execute([$email, $u['id']]);
    if ($dup->fetch()) {
        json_response(['error' => 'Another account already uses that email.'], 422);
    }

    $pdo->prepare("UPDATE users SET name = ?, short_name = ?, email = ?, role = ?, department = ? WHERE id = ?")
        ->execute([$name, $name, $email, $role, $department, $u['id']]);

    $fresh = $pdo->prepare("SELECT u.*, (SELECT COUNT(*) FROM publications p WHERE p.author_id = u.id) AS publications_count FROM users u WHERE u.id = ?");
    $fresh->execute([$u['id']]);
    json_response(['message' => 'User account updated.', 'data' => format_user_record($fresh->fetch())]);
}

if ($method === 'DELETE') {
    $code = trim((string) ($body['id'] ?? $_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $u = $stmt->fetch();
    if (!$u) {
        json_response(['error' => 'User not found.'], 404);
    }
    if ((int) $u['id'] === $admin['db_id']) {
        json_response(['error' => 'You cannot delete your own administrator account.'], 422);
    }

    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$u['id']]);
    json_response(['message' => "User {$u['user_code']} deleted."]);
}

json_response(['error' => 'Method not allowed.'], 405);
