<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once 'db_connect.php';

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_all':
        $limit = $_GET['limit'] ?? 10;
        $stmt = $db->prepare("
            SELECT n.*, u.username as author_name
            FROM news n
            JOIN users u ON n.author_id = u.id
            WHERE n.is_published = 1
            ORDER BY n.published_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_id':
        $id = $_GET['id'] ?? 0;
        
        $db->prepare("UPDATE news SET views = views + 1 WHERE id = ?")->execute([$id]);
        
        $stmt = $db->prepare("
            SELECT n.*, u.username as author_name
            FROM news n
            JOIN users u ON n.author_id = u.id
            WHERE n.id = ? AND n.is_published = 1
        ");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;
        
    case 'get_by_category':
        $category = $_GET['category'] ?? '';
        $stmt = $db->prepare("
            SELECT * FROM news 
            WHERE category = ? AND is_published = 1
            ORDER BY published_at DESC
            LIMIT 20
        ");
        $stmt->execute([$category]);
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_latest':
        $stmt = $db->query("
            SELECT id, title, excerpt, category, image_url, published_at, views
            FROM news 
            WHERE is_published = 1
            ORDER BY published_at DESC
            LIMIT 5
        ");
        echo json_encode($stmt->fetchAll());
        break;
}
?>