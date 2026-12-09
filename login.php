<?php
require __DIR__ . '/../includes/auth.php';
if (!empty($_SESSION['admin'])) redirect('admin/dashboard.php');

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check();
    $fp = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $windowStart = gmdate('Y-m-d H:i:s', time() - 900);   // 15-minute lockout window
    $attempt = q('SELECT * FROM login_attempts WHERE fingerprint=? AND first_at>?', [$fp, $windowStart])->fetch();

    if ($attempt && $attempt['attempts'] >= 5) {
        $msg = 'Too many attempts. Try again in 15 minutes.';
    } else {
        $a = q('SELECT * FROM admins WHERE username=?', [trim($_POST['username'] ?? '')])->fetch();
        if ($a && password_verify((string)($_POST['password'] ?? ''), $a['password'])) {
            q('DELETE FROM login_attempts WHERE fingerprint=?', [$fp]);
            session_regenerate_id(true);
            $_SESSION['admin'] = $a['id'];
            unset($_SESSION['csrf']);
            redirect('admin/dashboard.php');
        }
        if ($attempt) q('UPDATE login_attempts SET attempts=attempts+1 WHERE fingerprint=?', [$fp]);
        else {
            q('DELETE FROM login_attempts WHERE fingerprint=?', [$fp]);
            q('INSERT INTO login_attempts(fingerprint,attempts,first_at) VALUES (?,1,?)', [$fp, gmdate('Y-m-d H:i:s')]);
        }
        $msg = 'Invalid username or password.';
    }
}

adminhead('Sign in');
?>
<form method="post" class="login-card" autocomplete="on">
  <?= token() ?>
  <?php if ($msg): ?><div class="flash err" role="alert"><?= e($msg) ?></div><?php endif; ?>
  <label>Username<input name="username" autocomplete="username" required autofocus></label>
  <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
  <button class="primary">Sign in</button>
</form>
<?php adminfoot();
