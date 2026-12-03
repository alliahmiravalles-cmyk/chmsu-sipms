<?php
/**
 * CHMSU SIPMS - Database Connection & Auto-Bootstrap (config/database.php)
 * Defaults to zero-setup SQLite (database/sipms.sqlite), with optional MySQL via env vars.
 */

if (!defined('SIPMS_ROOT')) {
    define('SIPMS_ROOT', dirname(__DIR__));
}

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = getenv('SIPMS_DB_DRIVER') ?: 'sqlite';

    if ($driver === 'mysql') {
        $host = getenv('SIPMS_DB_HOST') ?: '127.0.0.1';
        $port = getenv('SIPMS_DB_PORT') ?: '3306';
        $dbname = getenv('SIPMS_DB_NAME') ?: 'chmsu_sipms';
        $user = getenv('SIPMS_DB_USER') ?: 'root';
        $pass = getenv('SIPMS_DB_PASS') ?: '';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } else {
        $dbDir = SIPMS_ROOT . DIRECTORY_SEPARATOR . 'database';
        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0775, true);
        }
        $dbPath = $dbDir . DIRECTORY_SEPARATOR . 'sipms.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');
        $pdo->exec('PRAGMA journal_mode = WAL;');
    }

    ensure_database_initialized($pdo);

    return $pdo;
}

function ensure_database_initialized(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $hasUsersTable = false;

    if ($driver === 'sqlite') {
        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
        $hasUsersTable = (bool) $stmt->fetchColumn();
    } else {
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        $hasUsersTable = (bool) $stmt->fetchColumn();
    }

    if (!$hasUsersTable) {
        require_once SIPMS_ROOT . '/database/init.php';
        sipms_create_schema($pdo);
        sipms_seed_database($pdo);
    }
}
