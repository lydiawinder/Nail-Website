<?php
require __DIR__ . '/auth.php';

if (current_user()) {
    header('Location: saved.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $username]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $row['id'];
            $_SESSION['welcome'] = true;
            header('Location: saved.php');
            exit;
        }
        $error = 'Wrong username or password.';
    }
}

page_top('Log In', 'login.php');
?>
    <h1 id="contactH1">Log In</h1>
    <div class="form-container auth-form">
<?php if ($error): ?>
        <p class="form-error"><?= e($error) ?></p>
<?php endif; ?>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>" />
            <label>Username or email: <input type="text" name="username" value="<?= e($username) ?>" required="required" /></label><br /><br />
            <label>Password: <input type="password" name="password" required="required" /></label><br /><br />
            <button type="submit">Log In</button>
        </form>
        <p>New here? <a href="register.php">Create an account</a></p>
    </div>
<?php page_bottom();
