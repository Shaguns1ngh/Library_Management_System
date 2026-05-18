<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

function render_header(string $title): void
{
    $flash = get_flash();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> | <?= e(app_name()) ?></title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <p class="eyebrow">Admin Panel</p>
                <h1><?= e(app_name()) ?></h1>
            </div>
            <nav class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="books.php">Books</a>
                <a href="members.php">Members</a>
                <a href="issue_book.php">Issue Book</a>
                <a href="reports.php">Reports</a>
            </nav>
            <div class="sidebar-footer">
                <span><?= e(current_admin_name()) ?></span>
                <a href="logout.php" class="link-button">Logout</a>
            </div>
        </aside>
        <main class="content">
            <?php if ($flash): ?>
                <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
    <?php
}

function render_footer(): void
{
    ?>
        </main>
    </div>
    <script src="app.js"></script>
    </body>
    </html>
    <?php
}
