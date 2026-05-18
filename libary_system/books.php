<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

require_login();

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $stmt = db()->prepare('DELETE FROM books WHERE id = :id');
            $stmt->execute(['id' => $id]);
            set_flash('success', 'Book deleted successfully.');
        } catch (PDOException $exception) {
            set_flash('error', 'This book cannot be deleted because it is linked to issue records.');
        }

        redirect('books.php');
    }

    if ($title !== '' && $author !== '' && $category !== '' && $isbn !== '') {
        try {
            if ($action === 'update') {
                $id = (int) ($_POST['id'] ?? 0);
                $existingStmt = db()->prepare('SELECT quantity, available_quantity FROM books WHERE id = :id');
                $existingStmt->execute(['id' => $id]);
                $existingBook = $existingStmt->fetch();

                if ($existingBook) {
                    $issuedCount = max(0, (int) $existingBook['quantity'] - (int) $existingBook['available_quantity']);
                    if ($quantity < $issuedCount) {
                        set_flash('error', 'Quantity cannot be less than the number of issued copies.');
                        redirect('books.php?edit=' . $id);
                    }

                    $availableQuantity = $quantity - $issuedCount;
                    $stmt = db()->prepare('UPDATE books SET title = :title, author = :author, category = :category, isbn = :isbn, quantity = :quantity, available_quantity = :available_quantity WHERE id = :id');
                    $stmt->execute([
                        'title' => $title,
                        'author' => $author,
                        'category' => $category,
                        'isbn' => $isbn,
                        'quantity' => $quantity,
                        'available_quantity' => $availableQuantity,
                        'id' => $id,
                    ]);
                    set_flash('success', 'Book updated successfully.');
                }
            } else {
                $stmt = db()->prepare('INSERT INTO books (title, author, category, isbn, quantity, available_quantity) VALUES (:title, :author, :category, :isbn, :quantity, :available_quantity)');
                $stmt->execute([
                    'title' => $title,
                    'author' => $author,
                    'category' => $category,
                    'isbn' => $isbn,
                    'quantity' => $quantity,
                    'available_quantity' => $quantity,
                ]);
                set_flash('success', 'Book added successfully.');
            }
        } catch (PDOException $exception) {
            set_flash('error', 'Could not save the book. ISBN may already exist.');
        }
    } else {
        set_flash('error', 'Please fill in all book fields.');
    }

    redirect('books.php');
}

$books = db()->query('SELECT * FROM books ORDER BY id DESC')->fetchAll();
$editBook = null;

if ($editId > 0) {
    $editStmt = db()->prepare('SELECT * FROM books WHERE id = :id');
    $editStmt->execute(['id' => $editId]);
    $editBook = $editStmt->fetch();
}

render_header('Books');
?>
<section class="page-header">
    <div>
        <p class="eyebrow">Catalog</p>
        <h2>Books</h2>
    </div>
</section>
<section class="split-layout">
    <article class="panel">
        <h3><?= $editBook ? 'Edit Book' : 'Add Book' ?></h3>
        <form method="post" class="stack">
            <input type="hidden" name="action" value="<?= $editBook ? 'update' : 'create' ?>">
            <?php if ($editBook): ?>
                <input type="hidden" name="id" value="<?= (int) $editBook['id'] ?>">
            <?php endif; ?>
            <label><span>Title</span><input type="text" name="title" value="<?= e($editBook['title'] ?? '') ?>" required></label>
            <label><span>Author</span><input type="text" name="author" value="<?= e($editBook['author'] ?? '') ?>" required></label>
            <label><span>Category</span><input type="text" name="category" value="<?= e($editBook['category'] ?? '') ?>" required></label>
            <label><span>ISBN</span><input type="text" name="isbn" value="<?= e($editBook['isbn'] ?? '') ?>" required></label>
            <label><span>Quantity</span><input type="number" min="1" name="quantity" value="<?= (int) ($editBook['quantity'] ?? 1) ?>" required></label>
            <button type="submit"><?= $editBook ? 'Update Book' : 'Save Book' ?></button>
            <?php if ($editBook): ?>
                <a href="books.php" class="link-button secondary-link">Cancel</a>
            <?php endif; ?>
        </form>
    </article>
    <article class="panel">
        <div class="panel-head">
            <h3>Book List</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Total</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= e($book['title']) ?></td>
                        <td><?= e($book['author']) ?></td>
                        <td><?= e($book['category']) ?></td>
                        <td><?= e($book['isbn']) ?></td>
                        <td><?= (int) $book['quantity'] ?></td>
                        <td><?= (int) $book['available_quantity'] ?></td>
                        <td class="actions-cell">
                            <a href="books.php?edit=<?= (int) $book['id'] ?>" class="link-button action-link">Edit</a>
                            <form method="post" onsubmit="return confirm('Delete this book?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                                <button type="submit" class="danger-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
<?php render_footer(); ?>
