<?php
/**
 * Authentication API (api/auth.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $user = current_auth_user();
    json_response([
        'authenticated' => $user !== null,
        'user' => $user,
        'csrf_token' => csrf_token(),
    ]);
}

if ($method === 'POST') {
    $body = read_json_body();
    $action = $action ?: ($body['action'] ?? 'login');

    if ($action === 'logout') {
        verify_csrf();
        $_SESSION = [];
        session_destroy();
        json_response(['message' => 'Signed out successfully.', 'redirect' => 'login.php']);
    }

    if ($action === 'switch_persona') {
        verify_csrf();
        $role = map_role_input((string) ($body['role'] ?? 'admin'));
        $stmt = $pdo->prepare("SELECT * FROM users WHERE role = ? AND status = 'Active' ORDER BY id ASC LIMIT 1");
        $stmt->execute([$role]);
        $userRow = $stmt->fetch();
        if (!$userRow) {
            json_response(['error' => 'No active account found for that role.'], 404);
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $userRow['id'];
        $_SESSION['user_role'] = $userRow['role'];
        $pdo->prepare("UPDATE users SET last_active_at = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), $userRow['id']]);
        json_response([
            'message' => 'Switched active session to ' . $userRow['name'],
            'user' => format_user_record($userRow),
        ]);
    }

    // Standard email + password login
    $email = trim((string) ($body['email'] ?? ''));
    $password = (string) ($body['password'] ?? '');

    if ($email === '' || $password === '') {
        json_response(['error' => 'Please enter both your institutional email and password.'], 422);
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1");
    $stmt->execute([$email]);
    $userRow = $stmt->fetch();

    if (!$userRow || !password_verify($password, $userRow['password_hash'])) {
        json_response(['error' => 'Invalid institutional email or password.'], 401);
    }

    if ($userRow['status'] !== 'Active') {
        json_response(['error' => 'Your institutional account is currently inactive. Contact the administrator.'], 403);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $userRow['id'];
    $_SESSION['user_role'] = $userRow['role'];
    $pdo->prepare("UPDATE users SET last_active_at = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), $userRow['id']]);

    json_response([
        'message' => 'Signed in successfully.',
        'user' => format_user_record($userRow),
        'redirect' => 'dashboard.php',
    ]);
}

json_response(['error' => 'Method not allowed.'], 405);
