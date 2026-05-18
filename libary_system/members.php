<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

require_login();

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $stmt = db()->prepare('DELETE FROM members WHERE id = :id');
            $stmt->execute(['id' => $id]);
            set_flash('success', 'Member deleted successfully.');
        } catch (PDOException $exception) {
            set_flash('error', 'This member cannot be deleted because they are linked to issue records.');
        }

        redirect('members.php');
    }

    if ($name !== '' && $email !== '' && $phone !== '' && $course !== '') {
        try {
            if ($action === 'update') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = db()->prepare('UPDATE members SET name = :name, email = :email, phone = :phone, course = :course WHERE id = :id');
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'course' => $course,
                    'id' => $id,
                ]);
                set_flash('success', 'Member updated successfully.');
            } else {
                $stmt = db()->prepare('INSERT INTO members (name, email, phone, course) VALUES (:name, :email, :phone, :course)');
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'course' => $course,
                ]);
                set_flash('success', 'Member added successfully.');
            }
        } catch (PDOException $exception) {
            set_flash('error', 'Could not save the member. Email may already exist.');
        }
    } else {
        set_flash('error', 'Please fill in all member fields.');
    }

    redirect('members.php');
}

$members = db()->query('SELECT * FROM members ORDER BY id DESC')->fetchAll();
$editMember = null;

if ($editId > 0) {
    $editStmt = db()->prepare('SELECT * FROM members WHERE id = :id');
    $editStmt->execute(['id' => $editId]);
    $editMember = $editStmt->fetch();
}

render_header('Members');
?>
<section class="page-header">
    <div>
        <p class="eyebrow">People</p>
        <h2>Members</h2>
    </div>
</section>
<section class="split-layout">
    <article class="panel">
        <h3><?= $editMember ? 'Edit Member' : 'Add Member' ?></h3>
        <form method="post" class="stack">
            <input type="hidden" name="action" value="<?= $editMember ? 'update' : 'create' ?>">
            <?php if ($editMember): ?>
                <input type="hidden" name="id" value="<?= (int) $editMember['id'] ?>">
            <?php endif; ?>
            <label><span>Name</span><input type="text" name="name" value="<?= e($editMember['name'] ?? '') ?>" required></label>
            <label><span>Email</span><input type="email" name="email" value="<?= e($editMember['email'] ?? '') ?>" required></label>
            <label><span>Phone</span><input type="text" name="phone" value="<?= e($editMember['phone'] ?? '') ?>" required></label>
            <label><span>Course / Department</span><input type="text" name="course" value="<?= e($editMember['course'] ?? '') ?>" required></label>
            <button type="submit"><?= $editMember ? 'Update Member' : 'Save Member' ?></button>
            <?php if ($editMember): ?>
                <a href="members.php" class="link-button secondary-link">Cancel</a>
            <?php endif; ?>
        </form>
    </article>
    <article class="panel">
        <div class="panel-head">
            <h3>Member List</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($members as $member): ?>
                    <tr>
                        <td><?= e($member['name']) ?></td>
                        <td><?= e($member['email']) ?></td>
                        <td><?= e($member['phone']) ?></td>
                        <td><?= e($member['course']) ?></td>
                        <td><?= e($member['created_at']) ?></td>
                        <td class="actions-cell">
                            <a href="members.php?edit=<?= (int) $member['id'] ?>" class="link-button action-link">Edit</a>
                            <form method="post" onsubmit="return confirm('Delete this member?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $member['id'] ?>">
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
