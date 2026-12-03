<?php
/**
 * Editorial Approval Queue API (api/approvals.php)
 */
require_once dirname(__DIR__) . '/includes/auth.php';

$user = require_api_auth(['admin', 'personnel']);
$pdo = get_db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($method === 'GET') {
    $rows = $pdo->query("
        SELECT * FROM publications
        WHERE status = 'Pending Approval'
        ORDER BY COALESCE(submitted_at, created_at) DESC
    ")->fetchAll();

    $settings = get_all_settings($pdo);
    $maxSimilarity = (float) ($settings['max_similarity_index'] ?? 15);

    $formatted = array_map(fn ($p) => [
        'id' => $p['pub_code'],
        'db_id' => (int) $p['id'],
        'title' => $p['title'],
        'category' => $p['category'],
        'author' => $p['author_display'],
        'date' => substr((string) ($p['submitted_at'] ?: $p['created_at']), 0, 10),
        'status' => $p['status'],
        'summary' => $p['summary'],
        'similarityIndex' => (float) $p['similarity_index'],
        'deanVerified' => (bool) $p['dean_verified'],
        'readershipScore' => (float) $p['readership_score'],
    ], $rows);

    json_response([
        'data' => $formatted,
        'maxSimilarity' => $maxSimilarity,
    ]);
}

if ($method === 'POST') {
    verify_csrf();
    $body = read_json_body();
    $code = trim((string) ($body['id'] ?? ''));
    $decision = trim((string) ($body['decision'] ?? 'Approve'));
    $notes = trim((string) ($body['notes'] ?? ''));

    $stmt = $pdo->prepare("SELECT * FROM publications WHERE pub_code = ? OR id = ? LIMIT 1");
    $stmt->execute([$code, (int) $code]);
    $pub = $stmt->fetch();
    if (!$pub) {
        json_response(['error' => 'Publication not found.'], 404);
    }

    $now = date('Y-m-d H:i:s');

    if (in_array(strtolower($decision), ['approve', 'approved'], true)) {
        $pdo->prepare("UPDATE publications SET status = 'Published', published_at = ?, updated_at = ? WHERE id = ?")
            ->execute([$now, $now, $pub['id']]);
        $pdo->prepare("INSERT INTO approval_logs (publication_id, reviewer_id, decision, notes, similarity_index, decided_at) VALUES (?, ?, 'Approved', ?, ?, ?)")
            ->execute([$pub['id'], $user['db_id'], $notes ?: 'Approved for public portal release.', $pub['similarity_index'], $now]);

        if (!empty($pub['author_id'])) {
            create_notification(
                $pdo,
                (int) $pub['author_id'],
                null,
                'Manuscript Approved & Published',
                "Your submission '{$pub['title']}' ({$pub['pub_code']}) was approved by {$user['name']} and published to the public portal.",
                'Approval',
                'fa-circle-check',
                'success',
                'publications.php'
            );
        }

        json_response(['message' => "Publication '{$pub['title']}' approved and published to the live portal!"]);
    }

    if ($notes === '') {
        json_response(['error' => 'Please enter editorial remarks for the author.'], 422);
    }

    $isRevision = strtolower($decision) === 'revision';
    $nextStatus = $isRevision ? 'Draft' : 'Rejected';
    $logDecision = $isRevision ? 'Revision' : 'Rejected';

    $pdo->prepare("UPDATE publications SET status = ?, updated_at = ? WHERE id = ?")
        ->execute([$nextStatus, $now, $pub['id']]);
    $pdo->prepare("INSERT INTO approval_logs (publication_id, reviewer_id, decision, notes, similarity_index, decided_at) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$pub['id'], $user['db_id'], $logDecision, $notes, $pub['similarity_index'], $now]);

    if (!empty($pub['author_id'])) {
        create_notification(
            $pdo,
            (int) $pub['author_id'],
            null,
            $isRevision ? 'Editorial Revision Requested' : 'Manuscript Rejected',
            "Remarks for '{$pub['title']}': {$notes}",
            'Approval',
            $isRevision ? 'fa-rotate-left' : 'fa-circle-xmark',
            $isRevision ? 'warning' : 'danger',
            'publications.php'
        );
    }

    json_response(['message' => "Editorial decision '{$logDecision}' saved for {$pub['pub_code']}."]);
}

json_response(['error' => 'Method not allowed.'], 405);
