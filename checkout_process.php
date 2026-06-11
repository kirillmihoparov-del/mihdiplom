<?php
require_once 'db_connect.php';
requireLogin();

$db = getDB();
$user_id = $_SESSION['user_id'];

// Получаем корзину
$stmt = $db->prepare("
    SELECT c.*, p.name, p.price 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Вычисляем сумму
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Создаем заказ
$order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
$address = $_POST['address'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'card';

$stmt = $db->prepare("
    INSERT INTO orders (order_number, user_id, total_amount, status, payment_method, shipping_address)
    VALUES (?, ?, ?, 'pending', ?, ?)
");
$stmt->execute([$order_number, $user_id, $total, $payment_method, $address]);
$order_id = $db->lastInsertId();

// Добавляем товары в заказ
foreach ($cart_items as $item) {
    $stmt = $db->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$order_id, $item['product_id'], $item['name'], $item['quantity'], $item['price']]);
}

// Очищаем корзину
$db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);

header("Location: order_success.php?order_id=$order_id");
exit;
?>