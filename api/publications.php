<?php
/**
 * Publications CRUD, Search, Public Feed & CSV Export API (api/publications.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

function format_publication_row(array $p): array
{
    return [
        'id' => $p['pub_code'],
        'db_id' => (int) $p['id'],
        'title' => $p['title'],
        'category' => $p['category'],
        'author' => $p['author_display'],
        'author_id' => $p['author_id'] ? (int) $p['author_id'] : null,
        'date' => substr((string) ($p['published_at'] ?: $p['created_at']), 0, 10),
        'status' => $p['status'],
        'views' => (int) $p['views_count'],
        'downloads' => (int) $p['downloads_count'],
        'comments' => isset($p['comments_count']) ? (int) $p['comments_count'] : 0,
        'featured' => (bool) $p['featured'],
        'similarityIndex' => (float) $p['similarity_index'],
        'deanVerified' => (bool) $p['dean_verified'],
        'readershipScore' => (float) $p['readership_score'],
        'summary' => $p['summary'],
        'filePath' => $p['file_path'],
    ];
}

// Public catalog endpoints (no login required)
if ($method === 'GET' && $action === 'public') {
    $search = trim((string) ($_GET['search'] ?? ''));
    $category = $_GET['category'] ?? 'all';

    $sql = "SELECT p.*, (SELECT COUNT(*) FROM feedback f WHERE f.publication_id = p.id) AS comments_count
            FROM publications p WHERE p.status = 'Published'";
    $params = [];

    if ($category !== '' && $category !== 'all') {
        $sql .= " AND p.category = ?";
        $params[] = $category;
    }
    if ($search !== '') {
        $sql .= " AND (p.title LIKE ? OR p.author_display LIKE ? OR p.summary LIKE ? OR p.pub_code LIKE ?)";
        $like = "%{$search}%";
        array_push($params, $like, $like, $like, $like);
    }
    $sql .= " ORDER BY COALESCE(p.published_at, p.created_at) DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = array_map('format_publication_row', $stmt->fetchAll());
    json_response(['data' => $rows]);
}

if ($method === 'POST' && $action === 'view') {
    $body = read_json_body();
    $code = trim((string) ($body['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $pub = $stmt->fetch();
    if (!$pub) {
        json_response(['error' => 'Publication not found.'], 404);
    }

    $pdo->prepare("UPDATE publications SET views_count = views_count + 1 WHERE id = ?")->execute([$pub['id']]);
    $user = current_auth_user();
    $pdo->prepare("INSERT INTO engagement_logs (publication_id, user_id, event_type, category, ip_address, occurred_at) VALUES (?, ?, 'view', ?, ?, ?)")
        ->execute([$pub['id'], $user['db_id'] ?? null, $pub['category'], $_SERVER['REMOTE_ADDR'] ?? null, date('Y-m-d H:i:s')]);

    $pub['views_count'] = (int) $pub['views_count'] + 1;
    json_response(['data' => format_publication_row($pub)]);
}

if ($method === 'GET' && $action === 'download') {
    $code = trim((string) ($_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $pub = $stmt->fetch();
    if (!$pub) {
        http_response_code(404);
        exit('Publication not found.');
    }

    $pdo->prepare("UPDATE publications SET downloads_count = downloads_count + 1 WHERE id = ?")->execute([$pub['id']]);
    $dlUser = current_auth_user();
    $pdo->prepare("INSERT INTO engagement_logs (publication_id, user_id, event_type, category, ip_address, occurred_at) VALUES (?, ?, 'download', ?, ?, ?)")
        ->execute([$pub['id'], $dlUser['db_id'] ?? null, $pub['category'], $_SERVER['REMOTE_ADDR'] ?? null, date('Y-m-d H:i:s')]);

    $fullPath = !empty($pub['file_path']) ? SIPMS_ROOT . '/' . $pub['file_path'] : '';
    if ($fullPath && is_file($fullPath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($fullPath) . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $pub['pub_code'] . '_abstract.txt"');
    echo "CHMSU SIPMS — Official Institutional Publication Copy\n";
    echo "=====================================================\n";
    echo "Publication Code : {$pub['pub_code']}\n";
    echo "Title            : {$pub['title']}\n";
    echo "Category         : {$pub['category']}\n";
    echo "Author / Office  : {$pub['author_display']}\n";
    echo "Status           : {$pub['status']}\n";
    echo "Downloaded At    : " . date('Y-m-d H:i:s') . "\n\n";
    echo "Executive Summary:\n{$pub['summary']}\n";
    exit;
}

// Authenticated endpoints
$user = require_api_auth();

if ($method === 'GET' && $action === 'export') {
    $sql = "SELECT * FROM publications";
    $params = [];
    if ($user['roleKey'] === 'contributor') {
        $sql .= " WHERE author_id = ?";
        $params[] = $user['db_id'];
    }
    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="SIPMS_Publications_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Title', 'Category', 'Author', 'Date', 'Status', 'Views', 'Downloads']);
    foreach ($stmt->fetchAll() as $p) {
        fputcsv($out, [
            $p['pub_code'],
            $p['title'],
            $p['category'],
            $p['author_display'],
            substr((string) ($p['published_at'] ?: $p['created_at']), 0, 10),
            $p['status'],
            $p['views_count'],
            $p['downloads_count'],
        ]);
    }
    fclose($out);
    exit;
}

if ($method === 'GET') {
    $search = trim((string) ($_GET['search'] ?? ''));
    $status = $_GET['status'] ?? 'all';
    $category = $_GET['category'] ?? 'all';
    $sort = $_GET['sort'] ?? 'date';
    $order = strtolower((string) ($_GET['order'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';

    $sortMap = [
        'id' => 'p.pub_code',
        'title' => 'p.title',
        'category' => 'p.category',
        'author' => 'p.author_display',
        'date' => 'COALESCE(p.published_at, p.created_at)',
    ];
    $sortCol = $sortMap[$sort] ?? 'COALESCE(p.published_at, p.created_at)';

    $sql = "SELECT p.*, (SELECT COUNT(*) FROM feedback f WHERE f.publication_id = p.id) AS comments_count
            FROM publications p WHERE 1=1";
    $params = [];

    if ($user['roleKey'] === 'contributor') {
        $sql .= " AND p.author_id = ?";
        $params[] = $user['db_id'];
    } elseif ($user['roleKey'] === 'student') {
        $sql .= " AND p.status = 'Published'";
    }

    if ($status !== '' && $status !== 'all') {
        $sql .= " AND p.status = ?";
        $params[] = $status;
    }
    if ($category !== '' && $category !== 'all') {
        $sql .= " AND p.category = ?";
        $params[] = $category;
    }
    if ($search !== '') {
        $sql .= " AND (p.title LIKE ? OR p.author_display LIKE ? OR p.summary LIKE ? OR p.pub_code LIKE ?)";
        $like = "%{$search}%";
        array_push($params, $like, $like, $like, $like);
    }

    $sql .= " ORDER BY {$sortCol} {$order}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = array_map('format_publication_row', $stmt->fetchAll());

    json_response(['data' => $rows, 'total' => count($rows)]);
}

// Mutations require CSRF & non-student role
verify_csrf();
require_api_auth(['admin', 'personnel', 'contributor']);

$body = read_json_body();

if ($method === 'POST' && $action === 'archive') {
    $code = trim((string) ($body['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $pub = $stmt->fetch();
    if (!$pub) {
        json_response(['error' => 'Publication not found.'], 404);
    }
    if ($user['roleKey'] === 'contributor' && (int) $pub['author_id'] !== $user['db_id']) {
        json_response(['error' => 'You can only modify your own manuscripts.'], 403);
    }

    $nextStatus = $pub['status'] === 'Archived' ? 'Published' : 'Archived';
    $pdo->prepare("UPDATE publications SET status = ?, updated_at = ? WHERE id = ?")
        ->execute([$nextStatus, date('Y-m-d H:i:s'), $pub['id']]);
    $pub['status'] = $nextStatus;

    json_response(['message' => "Publication status changed to {$nextStatus}.", 'data' => format_publication_row($pub)]);
}

if ($method === 'POST') {
    $title = trim((string) ($body['title'] ?? $_POST['title'] ?? ''));
    $category = trim((string) ($body['category'] ?? $_POST['category'] ?? 'Academic & Research'));
    $author = trim((string) ($body['author'] ?? $_POST['author'] ?? '')) ?: $user['name'];
    $summary = trim((string) ($body['summary'] ?? $_POST['summary'] ?? ''));
    $status = trim((string) ($body['status'] ?? $_POST['status'] ?? 'Pending Approval'));

    if ($title === '' || $summary === '') {
        json_response(['error' => 'Title and summary are required.'], 422);
    }

    $validStatuses = ['Draft', 'Pending Approval', 'Published', 'Rejected', 'Archived'];
    if (!in_array($status, $validStatuses, true)) {
        $status = 'Pending Approval';
    }
    if ($user['roleKey'] === 'contributor' && !in_array($status, ['Draft', 'Pending Approval'], true)) {
        $status = 'Pending Approval';
    }

    $storedFilePath = null;
    if (!empty($_FILES['manuscript']) && $_FILES['manuscript']['error'] === UPLOAD_ERR_OK) {
        if ((int) $_FILES['manuscript']['size'] > 26214400) {
            json_response(['error' => 'Manuscript file exceeds maximum size of 25 MB.'], 422);
        }
        $ext = strtolower(pathinfo($_FILES['manuscript']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf', 'doc', 'docx', 'xlsx', 'txt'], true)) {
            json_response(['error' => 'Unsupported manuscript file type. Allowed: PDF, DOC, DOCX, XLSX.'], 422);
        }
        $uploadDir = SIPMS_ROOT . '/uploads/publications';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $safeName = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($_FILES['manuscript']['tmp_name'], $uploadDir . '/' . $safeName)) {
            $storedFilePath = 'uploads/publications/' . $safeName;
        }
    }

    $next = ((int) $pdo->query("SELECT COALESCE(MAX(id), 0) FROM publications")->fetchColumn()) + 1;
    $pubCode = sprintf('PUB-%s-%03d', date('Y'), $next);
    $now = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("
        INSERT INTO publications
        (pub_code, title, category, author_id, author_display, summary, file_path, status, featured, similarity_index, dean_verified, readership_score, views_count, downloads_count, submitted_at, published_at, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, 1, ?, 0, 0, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $pubCode,
        $title,
        $category,
        $user['db_id'],
        $author,
        $summary,
        $storedFilePath,
        $status,
        round(mt_rand(15, 85) / 10, 1),
        round(mt_rand(75, 96) / 10, 1),
        $status === 'Pending Approval' ? $now : null,
        $status === 'Published' ? $now : null,
        $now,
        $now,
    ]);

    if ($status === 'Pending Approval') {
        create_notification(
            $pdo,
            null,
            'admin',
            'New Publication Pending Your Approval',
            "{$author} submitted '{$title}' ({$pubCode}) for editorial verification.",
            'Approval',
            'fa-file-shield',
            'warning',
            'approval-queue.php'
        );
        create_notification(
            $pdo,
            null,
            'personnel',
            'New Publication Pending Editorial Review',
            "{$author} submitted '{$title}' ({$pubCode}) for editorial verification.",
            'Approval',
            'fa-file-shield',
            'warning',
            'approval-queue.php'
        );
    }

    $created = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ?");
    $created->execute([$pubCode]);
    json_response([
        'message' => "Publication '{$title}' saved with status '{$status}'.",
        'data' => format_publication_row($created->fetch()),
    ], 201);
}

if ($method === 'PUT' || $method === 'PATCH') {
    $code = trim((string) ($body['id'] ?? $_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $pub = $stmt->fetch();
    if (!$pub) {
        json_response(['error' => 'Publication not found.'], 404);
    }
    if ($user['roleKey'] === 'contributor' && (int) $pub['author_id'] !== $user['db_id']) {
        json_response(['error' => 'You can only edit your own manuscripts.'], 403);
    }

    $title = trim((string) ($body['title'] ?? $pub['title']));
    $category = trim((string) ($body['category'] ?? $pub['category']));
    $author = trim((string) ($body['author'] ?? $pub['author_display']));
    $summary = trim((string) ($body['summary'] ?? $pub['summary']));
    $status = trim((string) ($body['status'] ?? $pub['status']));

    if ($user['roleKey'] === 'contributor' && !in_array($status, ['Draft', 'Pending Approval'], true)) {
        $status = $pub['status'];
    }

    $now = date('Y-m-d H:i:s');
    $publishedAt = $pub['published_at'];
    if ($status === 'Published' && !$publishedAt) {
        $publishedAt = $now;
    }

    $pdo->prepare("
        UPDATE publications
        SET title = ?, category = ?, author_display = ?, summary = ?, status = ?, published_at = ?, updated_at = ?
        WHERE id = ?
    ")->execute([$title, $category, $author, $summary, $status, $publishedAt, $now, $pub['id']]);

    $fresh = $pdo->prepare("SELECT * FROM publications WHERE id = ?");
    $fresh->execute([$pub['id']]);
    json_response([
        'message' => "Publication {$pub['pub_code']} updated successfully.",
        'data' => format_publication_row($fresh->fetch()),
    ]);
}

if ($method === 'DELETE') {
    $code = trim((string) ($body['id'] ?? $_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $pub = $stmt->fetch();
    if (!$pub) {
        json_response(['error' => 'Publication not found.'], 404);
    }
    if ($user['roleKey'] === 'contributor' && (int) $pub['author_id'] !== $user['db_id']) {
        json_response(['error' => 'You can only delete your own manuscripts.'], 403);
    }

    $pdo->prepare("DELETE FROM publications WHERE id = ?")->execute([$pub['id']]);
    json_response(['message' => "Publication {$pub['pub_code']} deleted."]);
}

json_response(['error' => 'Method not allowed.'], 405);
