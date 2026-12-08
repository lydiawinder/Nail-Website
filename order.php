<?php
// Places the order for the cart in the session. Only logged-in users may order.
require __DIR__ . '/auth.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST only.']);
    exit;
}

$user = current_user();
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'login_required']);
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    http_response_code(400);
    echo json_encode(['error' => 'Your cart is empty.']);
    exit;
}

$count = 0;
$total = 0.0;
foreach ($cart as $item) {
    $count += $item['qty'];
    $total += $item['price'] * $item['qty'];
}

// Save the order and its items together, or not at all.
$pdo = db();
try {
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO orders (user_id, total) VALUES (?, ?)')
        ->execute([$user['id'], round($total, 2)]);
    $orderId = (int) $pdo->lastInsertId();

    $insert = $pdo->prepare('INSERT INTO order_items (order_id, color, price, qty) VALUES (?, ?, ?, ?)');
    foreach ($cart as $item) {
        $insert->execute([$orderId, $item['color'], $item['price'], $item['qty']]);
    }
    $pdo->commit();
} catch (Throwable $err) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['error' => 'Sorry, your order could not be saved. Please try again.']);
    exit;
}

$_SESSION['cart'] = [];
echo json_encode(['orderId' => $orderId, 'count' => $count, 'total' => $total]);
