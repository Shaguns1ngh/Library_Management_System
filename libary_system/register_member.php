<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $course === '') {
        $error = 'Please fill in all fields.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO members (name, email, phone, course) VALUES (:name, :email, :phone, :course)');
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'course' => $course,
            ]);
            $success = 'Registration successful. You can contact the library admin for approval or details.';
        } catch (PDOException $exception) {
            $error = 'This email is already registered.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration | <?= e(app_name()) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
<section class="login-card">
    <div>
        <p class="eyebrow">Join Library</p>
        <h1>Member Registration</h1>
        <p class="muted">Create your library member record with your basic details.</p>
    </div>
    <?php if ($error): ?>
        <div class="flash flash-error"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="flash flash-success"><?= e($success) ?></div>
    <?php endif; ?>
    <form method="post" class="stack">
        <label><span>Name</span><input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></label>
        <label><span>Email</span><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
        <label><span>Phone</span><input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required></label>
        <label><span>Course / Department</span><input type="text" name="course" value="<?= e($_POST['course'] ?? '') ?>" required></label>
        <button type="submit">Register Member</button>
    </form>
    <p class="auth-switch">Already an admin? <a href="login.php">Go to login</a></p>
</section>
</body>
</html>
