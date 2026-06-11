<?php
require_once 'db_connect.php';
requireLogin();

$product_id = $_POST['product_id'] ?? 0;

if ($product_id) {
    $db = getDB();
    $user_id = $_SESSION['user_id'];
    
    $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
}

header('Location: cart.php');
exit;
?>