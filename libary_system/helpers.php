<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function redirect(string $path): void
{
    header("Location: {$path}");
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function count_rows(string $table): int
{
    $stmt = db()->query("SELECT COUNT(*) AS total FROM {$table}");
    $row = $stmt->fetch();

    return (int) ($row['total'] ?? 0);
}
