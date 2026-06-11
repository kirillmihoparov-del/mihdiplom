<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

require_once 'db_connect.php';

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_all':
        $stmt = $db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.in_stock = 1 
            ORDER BY p.id DESC
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_hits':
        $stmt = $db->query("
            SELECT * FROM products 
            WHERE is_hit = 1 AND in_stock = 1 
            LIMIT 6
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_id':
        $id = $_GET['id'] ?? 0;
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;
        
    case 'search':
        $query = $_GET['q'] ?? '';
        $stmt = $db->prepare("
            SELECT * FROM products 
            WHERE name LIKE ? AND in_stock = 1 
            LIMIT 20
        ");
        $stmt->execute(["%$query%"]);
        echo json_encode($stmt->fetchAll());
        break;
        
    default:
        echo json_encode(['error' => 'Unknown action']);
}
?>