<?php
require_once 'db_connect.php';
requireLogin();

$product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? 0;
$quantity = $_POST['quantity'] ?? 1;

if ($product_id) {
    $db = getDB();
    $user_id = $_SESSION['user_id'];
    
    $stmt = $db->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    
    if ($stmt->rowCount() > 0) {
        $stmt = $db->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$quantity, $user_id, $product_id]);
    } else {
        $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $product_id, $quantity]);
    }
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'catalog.php'));
exit;
?>