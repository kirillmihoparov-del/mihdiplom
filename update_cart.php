<?php
require_once 'db_connect.php';
requireLogin();

$product_id = $_POST['product_id'] ?? 0;
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if ($product_id) {
    $db = getDB();
    $user_id = $_SESSION['user_id'];
    
    $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$quantity, $user_id, $product_id]);
}

header('Location: cart.php');
exit;
?>