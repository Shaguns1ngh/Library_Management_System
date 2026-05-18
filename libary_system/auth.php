<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function is_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function current_admin_name(): string
{
    return $_SESSION['admin_name'] ?? 'Admin';
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, name, password FROM admins WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password'])) {
        return false;
    }

    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];

    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    session_destroy();
}
