<?php
// Tells the header's Account menu whether someone is logged in.
require __DIR__ . '/auth.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');

$user = current_user();
// Show the welcome pop-up once, right after logging in.
$welcome = $user && !empty($_SESSION['welcome']);
unset($_SESSION['welcome']);
echo json_encode(['loggedIn' => (bool) $user, 'username' => $user['username'] ?? null, 'welcome' => $welcome]);
