<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

require_login();

$stats = [
    'books' => count_rows('books'),
    'members' => count_rows('members'),
    'issued' => (int) db()->query("SELECT COUNT(*) AS total FROM issued_books WHERE status = 'issued'")->fetch()['total'],
    'returned' => (int) db()->query("SELECT COUNT(*) AS total FROM issued_books WHERE status = 'returned'")->fetch()['total'],
];

$recentIssues = db()->query("
    SELECT b.title, m.name AS member_name, ib.issue_date, ib.due_date, ib.status
    FROM issued_books ib
    INNER JOIN books b ON b.id = ib.book_id
    INNER JOIN members m ON m.id = ib.member_id
    ORDER BY ib.id DESC
    LIMIT 5
")->fetchAll();

render_header('Dashboard');
?>
<section class="page-header">
    <div>
        <p class="eyebrow">Overview</p>
        <h2>Dashboard</h2>
    </div>
</section>
<section class="stats-grid">
    <article class="stat-card"><span>Total Books</span><strong><?= $stats['books'] ?></strong></article>
    <article class="stat-card"><span>Total Members</span><strong><?= $stats['members'] ?></strong></article>
    <article class="stat-card"><span>Books Issued</span><strong><?= $stats['issued'] ?></strong></article>
    <article class="stat-card"><span>Books Returned</span><strong><?= $stats['returned'] ?></strong></article>
</section>
<section class="panel">
    <div class="panel-head">
        <h3>Recent Transactions</h3>
        <a href="issue_book.php" class="link-button">Manage</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Book</th>
                <th>Member</th>
                <th>Issued</th>
                <th>Due</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($recentIssues as $issue): ?>
                <tr>
                    <td><?= e($issue['title']) ?></td>
                    <td><?= e($issue['member_name']) ?></td>
                    <td><?= e($issue['issue_date']) ?></td>
                    <td><?= e($issue['due_date']) ?></td>
                    <td><span class="badge badge-<?= e($issue['status']) ?>"><?= e(ucfirst($issue['status'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_footer(); ?>
