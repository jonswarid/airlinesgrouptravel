<?php
// CLI only:  php tools/setup-local.php <username> <password>   — (re)creates the local SQLite database with sample content.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
[$self, $user, $pass] = $argv + [null, 'admin', null];
if ($pass === null || strlen($pass) < 12) exit("Usage: php tools/setup-local.php <username> <password (12+ chars)>\n");
$config = require __DIR__ . '/../config/config.php';
$file = $config['sqlite_path'];
foreach ([$file, $file . '-wal', $file . '-shm'] as $f) if (is_file($f)) unlink($f);
@mkdir(dirname($file), 0775, true);
$pdo = new PDO('sqlite:' . $file, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('PRAGMA foreign_keys = ON;');
require __DIR__ . '/../includes/bootstrap-sqlite.php';
bootstrap_sqlite($pdo, $user, $pass);
echo "Database created at $file\nAdmin user: $user\n";
