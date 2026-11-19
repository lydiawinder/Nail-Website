<?php
// JSON endpoint that keeps the shopping cart in the PHP session.
//   GET  -> returns the current cart
//   POST -> replaces the cart with the JSON array in the request body
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $cart = [];

    if (is_array($data)) {
        foreach ($data as $item) {
            if (!is_array($item) || !isset($item['color'], $item['price'], $item['qty'])) {
                continue;
            }
            $qty = (int) $item['qty'];
            $price = (float) $item['price'];
            if ($qty < 1 || $price < 0) {
                continue;
            }
            $cart[] = [
                'color' => substr((string) $item['color'], 0, 60),
                'price' => $price,
                'qty'   => min($qty, 20),
            ];
        }
    }
    $_SESSION['cart'] = $cart;
}

echo json_encode($_SESSION['cart'] ?? []);
