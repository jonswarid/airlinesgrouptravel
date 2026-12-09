<?php
/** Create schema + sample content, and an admin account, in a fresh SQLite database. */
function bootstrap_sqlite(PDO $pdo, ?string $username = null, ?string $password = null): array {
    $pdo->exec(file_get_contents(__DIR__ . '/../database/sqlite.sql'));
    $pdo->exec(file_get_contents(__DIR__ . '/../database/sqlite-seed.sql'));
    $username ??= 'admin';
    $generated = $password === null;
    $password ??= substr(strtr(base64_encode(random_bytes(18)), '+/=', 'xyz'), 0, 16);
    $pdo->prepare('INSERT INTO admins(username,password,must_change) VALUES (?,?,0)')
        ->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    if ($generated) {
        // Auto-created on first run: leave the credentials where the site owner can read them (web access is blocked).
        @file_put_contents(__DIR__ . '/../data/first-run-credentials.txt', "Admin username: $username\nAdmin password: $password\nDelete this file after you have saved the password.\n");
    }
    return [$username, $password];
}
