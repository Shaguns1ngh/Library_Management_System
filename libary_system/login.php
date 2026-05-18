<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (attempt_login($email, $password)) {
        set_flash('success', 'Welcome back.');
        redirect('dashboard.php');
    }

    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= e(app_name()) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
<section class="login-card">
    <div>
        <p class="eyebrow">Welcome</p>
        <h1><?= e(app_name()) ?></h1>
        <p class="muted">Manage books, members, and issue records from one dashboard.</p>
    </div>
    <?php if ($error): ?>
        <div class="flash flash-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" class="stack">
        <label><span>Email</span><input type="email" name="email" value="admin@library.com" required></label>
        <label><span>Password</span><input type="password" name="password" value="password" required></label>
        <button type="submit">Login</button>
    </form>
    <p class="auth-switch">New member? <a href="register_member.php">Register here</a></p>
</section>
</body>
</html>
