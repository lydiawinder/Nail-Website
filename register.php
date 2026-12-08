<?php
require __DIR__ . '/auth.php';

if (current_user()) {
    header('Location: saved.php');
    exit;
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3-30 letters, numbers or underscores.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT 1 FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = 'That username or email is already registered.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) db()->lastInsertId();
        $_SESSION['welcome'] = true;
        header('Location: saved.php');
        exit;
    }
}

page_top('Create Account', 'login.php');
?>
    <h1 id="contactH1">Create Account</h1>
    <div class="form-container auth-form">
<?php foreach ($errors as $err): ?>
        <p class="form-error"><?= e($err) ?></p>
<?php endforeach; ?>
        <form method="post" action="register.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
            <label>Username: <input type="text" name="username" value="<?= e($username) ?>" required="required" /></label><br /><br />
            <label>Email: <input type="email" name="email" value="<?= e($email) ?>" required="required" /></label><br /><br />
            <label>Password: <input type="password" name="password" required="required" /></label><br /><br />
            <label>Confirm password: <input type="password" name="confirm" required="required" /></label><br /><br />
            <button type="submit">Sign Up</button>
        </form>
        <p>Already have an account? <a href="login.php">Log in</a></p>
    </div>
<?php page_bottom();
