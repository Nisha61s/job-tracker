<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';
//echo "hi";exit;
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
//echo "hi";exit;
$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
        if (!csrf_valid()) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    if ($name === '') {
        $errors[] = 'Full name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
            );
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: index.php?registered=1');
            exit;
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1>Create account</h1>

    <?php foreach ($errors as $error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" id="registerForm" novalidate>
                <?= csrf_field() ?>
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" value="<?= e($name) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="password">Password (min 8 characters)</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <p class="alert alert-error" id="clientError" hidden></p>
        <button type="submit">Register</button>
    </form>
    <p class="muted">Already have an account? <a href="index.php">Log in</a></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>