<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'issue';

    if ($action === 'issue') {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $memberId = (int) ($_POST['member_id'] ?? 0);
        $issueDate = $_POST['issue_date'] ?? date('Y-m-d');
        $dueDate = $_POST['due_date'] ?? date('Y-m-d', strtotime('+7 days'));

        $bookStmt = db()->prepare('SELECT id, available_quantity FROM books WHERE id = :id');
        $bookStmt->execute(['id' => $bookId]);
        $book = $bookStmt->fetch();

        if ($book && (int) $book['available_quantity'] > 0 && $memberId > 0) {
            db()->beginTransaction();
            try {
                $stmt = db()->prepare('INSERT INTO issued_books (book_id, member_id, issue_date, due_date, status) VALUES (:book_id, :member_id, :issue_date, :due_date, :status)');
                $stmt->execute([
                    'book_id' => $bookId,
                    'member_id' => $memberId,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'status' => 'issued',
                ]);

                $update = db()->prepare('UPDATE books SET available_quantity = available_quantity - 1 WHERE id = :id');
                $update->execute(['id' => $bookId]);
                db()->commit();
                set_flash('success', 'Book issued successfully.');
            } catch (Throwable $exception) {
                db()->rollBack();
                set_flash('error', 'Unable to issue the book.');
            }
        } else {
            set_flash('error', 'Please choose a valid member and an available book.');
        }
    }

    if ($action === 'return') {
        $issueId = (int) ($_POST['issue_id'] ?? 0);
        $stmt = db()->prepare("SELECT id, book_id FROM issued_books WHERE id = :id AND status = 'issued'");
        $stmt->execute(['id' => $issueId]);
        $issue = $stmt->fetch();

        if ($issue) {
            db()->beginTransaction();
            try {
                $updateIssue = db()->prepare("UPDATE issued_books SET status = 'returned', return_date = :return_date WHERE id = :id");
                $updateIssue->execute([
                    'return_date' => date('Y-m-d'),
                    'id' => $issueId,
                ]);

                $updateBook = db()->prepare('UPDATE books SET available_quantity = available_quantity + 1 WHERE id = :id');
                $updateBook->execute(['id' => $issue['book_id']]);
                db()->commit();
                set_flash('success', 'Book returned successfully.');
            } catch (Throwable $exception) {
                db()->rollBack();
                set_flash('error', 'Unable to return the book.');
            }
        }
    }

    redirect('issue_book.php');
}

$books = db()->query('SELECT id, title, available_quantity FROM books ORDER BY title ASC')->fetchAll();
$members = db()->query('SELECT id, name FROM members ORDER BY name ASC')->fetchAll();
$issues = db()->query("
    SELECT ib.id, b.title, m.name AS member_name, ib.issue_date, ib.due_date, ib.return_date, ib.status
    FROM issued_books ib
    INNER JOIN books b ON b.id = ib.book_id
    INNER JOIN members m ON m.id = ib.member_id
    ORDER BY ib.id DESC
")->fetchAll();

render_header('Issue Book');
?>
<section class="page-header">
    <div>
        <p class="eyebrow">Borrowing</p>
        <h2>Issue and Return</h2>
    </div>
</section>
<section class="split-layout">
    <article class="panel">
        <h3>Issue Book</h3>
        <form method="post" class="stack">
            <input type="hidden" name="action" value="issue">
            <label>
                <span>Book</span>
                <select name="book_id" required>
                    <option value="">Select book</option>
                    <?php foreach ($books as $book): ?>
                        <option value="<?= (int) $book['id'] ?>"><?= e($book['title']) ?> (<?= (int) $book['available_quantity'] ?> available)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Member</span>
                <select name="member_id" required>
                    <option value="">Select member</option>
                    <?php foreach ($members as $member): ?>
                        <option value="<?= (int) $member['id'] ?>"><?= e($member['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Issue Date</span><input type="date" name="issue_date" value="<?= date('Y-m-d') ?>" required></label>
            <label><span>Due Date</span><input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required></label>
            <button type="submit">Issue Book</button>
        </form>
    </article>
    <article class="panel">
        <div class="panel-head">
            <h3>Transactions</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Issued</th>
                    <th>Due</th>
                    <th>Returned</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($issues as $issue): ?>
                    <tr>
                        <td><?= e($issue['title']) ?></td>
                        <td><?= e($issue['member_name']) ?></td>
                        <td><?= e($issue['issue_date']) ?></td>
                        <td><?= e($issue['due_date']) ?></td>
                        <td><?= e($issue['return_date']) ?></td>
                        <td><span class="badge badge-<?= e($issue['status']) ?>"><?= e(ucfirst($issue['status'])) ?></span></td>
                        <td>
                            <?php if ($issue['status'] === 'issued'): ?>
                                <form method="post">
                                    <input type="hidden" name="action" value="return">
                                    <input type="hidden" name="issue_id" value="<?= (int) $issue['id'] ?>">
                                    <button type="submit" class="secondary-button">Return</button>
                                </form>
                            <?php else: ?>
                                Closed
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
<?php render_footer(); ?>
