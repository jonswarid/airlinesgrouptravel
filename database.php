<?php
/**
 * Database connection. Supports MySQL/MariaDB (production) and SQLite (zero-setup local mode).
 * In SQLite mode the database file is created and seeded automatically on first use.
 */
function db(): PDO {
    static $pdo;
    global $config;
    if ($pdo) return $pdo;

    if (($config['db_driver'] ?? 'mysql') === 'sqlite') {
        $file = $config['sqlite_path'];
        $fresh = !is_file($file) || filesize($file) === 0;
        if (!is_dir(dirname($file))) @mkdir(dirname($file), 0775, true);
        $pdo = new PDO('sqlite:' . $file, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 5000; PRAGMA journal_mode = WAL;');
        if ($fresh) {
            require_once __DIR__ . '/../includes/bootstrap-sqlite.php';
            bootstrap_sqlite($pdo);
        }
        return $pdo;
    }

    return $pdo = new PDO(
        'mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4',
        $config['db_user'], $config['db_pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
}

/** Translate the few MySQL-only constructs used by the app so the same queries run on SQLite. */
function sql_compat(string $sql): string {
    global $config;
    if (($config['db_driver'] ?? 'mysql') !== 'sqlite') return $sql;
    return str_replace(['INSERT IGNORE', '<=>'], ['INSERT OR IGNORE', 'IS'], $sql);
}
