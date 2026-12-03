<?php
/**
 * Digital Resources Upload, Download, Archive & Export API (api/resources.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $_GET['action'] ?? '';

function format_resource_row(array $r): array
{
    return [
        'id' => $r['resource_code'],
        'db_id' => (int) $r['id'],
        'name' => $r['name'],
        'category' => $r['category'],
        'type' => $r['file_type'],
        'size' => $r['file_size_label'],
        'sizeBytes' => (int) $r['file_size_bytes'],
        'uploadedBy' => $r['uploaded_by_office'],
        'uploadDate' => substr((string) $r['created_at'], 0, 10),
        'downloads' => (int) $r['downloads_count'],
        'hasFile' => !empty($r['file_path']) && file_exists(SIPMS_ROOT . '/' . $r['file_path']),
        'downloadUrl' => 'api/resources.php?action=download&id=' . urlencode($r['resource_code']),
    ];
}

// Tracked download (available to authenticated users and public portal)
if ($method === 'GET' && $action === 'download') {
    $code = trim((string) ($_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM resources WHERE resource_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $res = $stmt->fetch();
    if (!$res) {
        http_response_code(404);
        exit('Resource not found.');
    }

    $pdo->prepare("UPDATE resources SET downloads_count = downloads_count + 1 WHERE id = ?")->execute([$res['id']]);
    $user = current_auth_user();
    $pdo->prepare("INSERT INTO engagement_logs (resource_id, user_id, event_type, category, ip_address, occurred_at) VALUES (?, ?, 'download', ?, ?, ?)")
        ->execute([$res['id'], $user['db_id'] ?? null, $res['category'], $_SERVER['REMOTE_ADDR'] ?? null, date('Y-m-d H:i:s')]);

    $fullPath = !empty($res['file_path']) ? SIPMS_ROOT . '/' . $res['file_path'] : '';
    if ($fullPath && is_file($fullPath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($res['name']) . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    // For seeded demo entries without a physical file yet, return a clean verification receipt or JSON
    if (($_GET['mode'] ?? '') === 'json') {
        json_response([
            'message' => "Download logged for {$res['name']}.",
            'downloads' => (int) $res['downloads_count'] + 1,
        ]);
    }

    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . pathinfo($res['name'], PATHINFO_FILENAME) . '_verification.txt"');
    echo "CHMSU SIPMS Institutional Digital Resource Verification\n";
    echo "=====================================================\n";
    echo "Resource Code: {$res['resource_code']}\n";
    echo "Document Name: {$res['name']}\n";
    echo "Category: {$res['category']}\n";
    echo "Issuing Office: {$res['uploaded_by_office']}\n";
    echo "Downloaded At: " . date('Y-m-d H:i:s') . "\n\n";
    echo "Note: This seeded catalog entry does not have an uploaded binary yet.\n";
    echo "Upload a real PDF/DOCX/XLSX/PNG via 'Upload Resource' to serve the actual file.\n";
    exit;
}

if ($method === 'GET' && $action === 'public') {
    $rows = $pdo->query("SELECT * FROM resources WHERE is_archived = 0 ORDER BY created_at DESC LIMIT 6")->fetchAll();
    json_response(['data' => array_map('format_resource_row', $rows)]);
}

$user = require_api_auth();

if ($method === 'GET' && $action === 'export') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="SIPMS_Digital_Resources_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Filename', 'Category', 'UploadedBy', 'UploadDate', 'Size', 'Downloads']);
    foreach ($pdo->query("SELECT * FROM resources WHERE is_archived = 0 ORDER BY created_at DESC") as $r) {
        fputcsv($out, [$r['resource_code'], $r['name'], $r['category'], $r['uploaded_by_office'], substr((string) $r['created_at'], 0, 10), $r['file_size_label'], $r['downloads_count']]);
    }
    fclose($out);
    exit;
}

if ($method === 'GET') {
    $search = trim((string) ($_GET['search'] ?? ''));
    $category = $_GET['category'] ?? 'all';

    $sql = "SELECT * FROM resources WHERE is_archived = 0";
    $params = [];
    if ($category !== '' && $category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    if ($search !== '') {
        $sql .= " AND (name LIKE ? OR uploaded_by_office LIKE ? OR resource_code LIKE ?)";
        $like = "%{$search}%";
        array_push($params, $like, $like, $like);
    }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $totals = $pdo->query("SELECT COUNT(*) AS cnt, COALESCE(SUM(downloads_count), 0) AS dl, COALESCE(SUM(file_size_bytes), 0) AS bytes FROM resources WHERE is_archived = 0")->fetch();

    json_response([
        'data' => array_map('format_resource_row', $rows),
        'stats' => [
            'totalDocuments' => (int) $totals['cnt'],
            'totalDownloads' => (int) $totals['dl'],
            'storageAllocated' => format_bytes((int) $totals['bytes']),
        ],
    ]);
}

verify_csrf();
require_api_auth(['admin', 'personnel', 'contributor']);

if ($method === 'POST' && $action === 'archive') {
    $body = read_json_body();
    $code = trim((string) ($body['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM resources WHERE resource_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $res = $stmt->fetch();
    if (!$res) {
        json_response(['error' => 'Resource not found.'], 404);
    }
    $pdo->prepare("UPDATE resources SET is_archived = 1 WHERE id = ?")->execute([$res['id']]);
    json_response(['message' => "Resource '{$res['name']}' archived."]);
}

if ($method === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? 'Handbook'));
    $office = trim((string) ($_POST['uploaded_by'] ?? '')) ?: $user['department'];

    $storedRelative = null;
    $sizeBytes = 0;
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if (!empty($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $origName = $_FILES['file']['name'];
        $sizeBytes = (int) $_FILES['file']['size'];
        if ($sizeBytes > 52428800) {
            json_response(['error' => 'File exceeds maximum allowed size of 50 MB.'], 422);
        }

        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'png', 'jpg', 'jpeg', 'zip', 'txt'];
        if (!in_array($ext, $allowedExts, true)) {
            json_response(['error' => 'Unsupported file format. Allowed: PDF, DOCX, XLSX, PNG, JPG, ZIP.'], 422);
        }

        if ($name === '') {
            $name = $origName;
        }

        $uploadDir = SIPMS_ROOT . '/uploads/resources';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $safeFilename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $safeFilename;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            json_response(['error' => 'Failed to save uploaded file on server.'], 500);
        }
        $storedRelative = 'uploads/resources/' . $safeFilename;
    }

    if ($name === '') {
        json_response(['error' => 'Document display name is required.'], 422);
    }

    $fileType = match (true) {
        in_array($ext, ['doc', 'docx'], true) => 'docx',
        in_array($ext, ['xls', 'xlsx', 'csv'], true) => 'xlsx',
        in_array($ext, ['png', 'jpg', 'jpeg'], true) => 'image',
        default => $ext ?: 'pdf',
    };

    $next = ((int) $pdo->query("SELECT COALESCE(MAX(id), 0) FROM resources")->fetchColumn()) + 1;
    $code = sprintf('RES-%03d', $next);
    $now = date('Y-m-d H:i:s');

    $pdo->prepare("
        INSERT INTO resources
        (resource_code, name, category, file_type, file_path, file_size_bytes, file_size_label, uploaded_by_user_id, uploaded_by_office, downloads_count, is_archived, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, ?)
    ")->execute([
        $code,
        $name,
        $category,
        $fileType,
        $storedRelative,
        $sizeBytes,
        format_bytes($sizeBytes),
        $user['db_id'],
        $office,
        $now,
    ]);

    $fresh = $pdo->prepare("SELECT * FROM resources WHERE resource_code = ?");
    $fresh->execute([$code]);
    json_response([
        'message' => "Resource '{$name}' uploaded to institutional catalog.",
        'data' => format_resource_row($fresh->fetch()),
    ], 201);
}

if ($method === 'DELETE') {
    $body = read_json_body();
    $code = trim((string) ($body['id'] ?? $_GET['id'] ?? ''));
    $stmt = $pdo->prepare("SELECT * FROM resources WHERE resource_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $res = $stmt->fetch();
    if (!$res) {
        json_response(['error' => 'Resource not found.'], 404);
    }

    if (!empty($res['file_path'])) {
        $fullPath = SIPMS_ROOT . '/' . $res['file_path'];
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    $pdo->prepare("DELETE FROM resources WHERE id = ?")->execute([$res['id']]);
    json_response(['message' => "Resource {$res['resource_code']} deleted."]);
}

json_response(['error' => 'Method not allowed.'], 405);
