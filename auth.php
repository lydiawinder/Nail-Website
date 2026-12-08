<?php
// Shared helpers: session, database connection, login state, CSRF, page layout.
session_start();
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function current_user(): ?array {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, username, email FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_ok(?string $token): bool {
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED, 'UTF-8');
}

// Opens the page: <head>, header and nav (matches the static pages).
function page_top(string $title, string $active = '', string $extraHead = ''): void {
    $links = [
        'index.html'       => 'Home',
        'inspiration.html' => 'Inspiration Pics',
        'myNails.html'     => 'Nails by Me',
        'tutorials.html'   => 'Basic Tutorials',
        'shop.html'        => 'Shop',
        'polish.html'      => 'Nail Polish',
        'contact.html'     => 'Contact Me',
        'saved.php'        => 'My Saved Pics',
        'technologies.html' => 'Technologies Used',
    ];
    header('Content-Type: application/xhtml+xml; charset=UTF-8');
    ?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="Images/favicon.svg" />
    <title><?= e($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Cause:wght@100..900&amp;family=Gwendolyn:wght@400;700&amp;family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css" />
    <script src="script.js" defer="defer"></script>
    <?= $extraHead ?>
</head>
<body>
    <header>
        <h1><a href="index.html">Lydia's Nail Site</a></h1>
    </header>
    <nav class="navbar">
        <ul>
<?php foreach ($links as $href => $label): ?>
            <li><a href="<?= $href ?>"<?= $href === $active ? ' class="active"' : '' ?> data-text="<?= e($label) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
<?php
}

function page_bottom(): void {
    echo "    <footer>Lydia Winder</footer>\n</body>\n</html>\n";
}
