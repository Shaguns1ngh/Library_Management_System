<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

require_login();

$overdue = db()->query("
    SELECT b.title, m.name AS member_name, ib.due_date
    FROM issued_books ib
    INNER JOIN books b ON b.id = ib.book_id
    INNER JOIN members m ON m.id = ib.member_id
    WHERE ib.status = 'issued' AND ib.due_date < CURDATE()
    ORDER BY ib.due_date ASC
")->fetchAll();

$popular = db()->query("
    SELECT b.title, COUNT(ib.id) AS total_issues
    FROM books b
    LEFT JOIN issued_books ib ON ib.book_id = b.id
    GROUP BY b.id, b.title
    ORDER BY total_issues DESC, b.title ASC
    LIMIT 5
")->fetchAll();

render_header('Reports');
?>
<section class="page-header">
    <div>
        <p class="eyebrow">Insights</p>
        <h2>Reports</h2>
    </div>
</section>
<section class="split-layout reports-grid">
    <article class="panel">
        <h3>Overdue Books</h3>
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>Book</th><th>Member</th><th>Due Date</th></tr>
                </thead>
                <tbody>
                <?php foreach ($overdue as $row): ?>
                    <tr>
                        <td><?= e($row['title']) ?></td>
                        <td><?= e($row['member_name']) ?></td>
                        <td><?= e($row['due_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
    <article class="panel">
        <h3>Popular Books</h3>
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>Book</th><th>Total Issues</th></tr>
                </thead>
                <tbody>
                <?php foreach ($popular as $row): ?>
                    <tr>
                        <td><?= e($row['title']) ?></td>
                        <td><?= (int) $row['total_issues'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
<?php render_footer(); ?>
