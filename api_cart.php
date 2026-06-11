<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PUT, OPTIONS");

require_once 'db_connect.php';
require_once 'auth_check.php';

$db = getDB();
$action = $_GET['action'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id && $action !== 'get_count') {
    echo json_encode(['error' => 'Unauthorized', 'redirect' => 'login.html']);
    exit;
}

switch($action) {
    case 'get':
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.image_url, p.quality 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ?
        ");
        $stmt->execute([$user_id]);
        $items = $stmt->fetchAll();
        
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        echo json_encode(['items' => $items, 'total' => $total]);
        break;
        
    case 'add':
        $data = json_decode(file_get_contents("php://input"));
        $product_id = $data->product_id ?? 0;
        $quantity = $data->quantity ?? 1;
        
        $stmt = $db->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        
        if ($stmt->rowCount() > 0) {
            $stmt = $db->prepare("
                UPDATE cart SET quantity = quantity + ? 
                WHERE user_id = ? AND product_id = ?
            ");
            $stmt->execute([$quantity, $user_id, $product_id]);
        } else {
            $stmt = $db->prepare("
                INSERT INTO cart (user_id, product_id, quantity) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$user_id, $product_id, $quantity]);
        }
        
        echo json_encode(['success' => true]);
        break;
        
    case 'update':
        $data = json_decode(file_get_contents("php://input"));
        $stmt = $db->prepare("
            UPDATE cart SET quantity = ? 
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$data->quantity, $user_id, $data->product_id]);
        echo json_encode(['success' => true]);
        break;
        
    case 'remove':
        $product_id = $_GET['product_id'] ?? 0;
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        echo json_encode(['success' => true]);
        break;
        
    case 'clear':
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
        echo json_encode(['success' => true]);
        break;
        
    case 'get_count':
        if ($user_id) {
            $stmt = $db->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();
            echo json_encode(['count' => $result['count'] ?? 0]);
        } else {
            echo json_encode(['count' => 0]);
        }
        break;
}
?>