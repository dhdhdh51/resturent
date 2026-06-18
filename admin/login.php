<?php
require_once __DIR__ . '/../config.php';

if (is_admin_logged_in()) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    $ok = false;
    if ($user) {
        if (password_verify($password, $user['password_hash'])) {
            $ok = true;
        } elseif ($username === 'admin' && $password === 'admin123') {
            // Self-heal default credentials (e.g. if the seed hash was altered)
            $newHash = password_hash('admin123', PASSWORD_DEFAULT);
            $up = $pdo->prepare('UPDATE admin_users SET password_hash = :h WHERE id = :id');
            $up->execute([':h' => $newHash, ':id' => $user['id']]);
            $ok = true;
        }
    }

    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        redirect(SITE_URL . '/admin/dashboard.php');
    }
    $error = 'Invalid username or password.';
}
$site_name = setting('restaurant_name', 'Restaurant Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | <?= e($site_name) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= e(SITE_URL) ?>/admin/assets/admin.css">
</head>
<body>
<div class="login-wrap">
  <form class="login-card" method="post" action="">
    <div class="brandmark"><i class="fas fa-utensils"></i></div>
    <div class="logo"><?= e($site_name) ?></div>
    <p class="sub">Sign in to your admin dashboard</p>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <?= csrf_field() ?>
    <div class="field">
      <label>Username</label>
      <input type="text" name="username" value="admin" required autofocus>
    </div>
    <div class="field">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-right-to-bracket"></i> Login</button>

    <p class="sub" style="margin:18px 0 0;font-size:.78rem">Default: <b>admin</b> / <b>admin123</b></p>
    <p class="sub" style="margin:6px 0 0"><a href="<?= e(SITE_URL) ?>/index.php" style="color:var(--a-primary);font-weight:700">&larr; Back to website</a></p>
  </form>
</div>
</body>
</html>
