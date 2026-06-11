<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once 'db_connect.php';

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_all':
        $stmt = $db->query("
            SELECT * FROM tournaments 
            ORDER BY start_date DESC
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_active':
        $stmt = $db->query("
            SELECT * FROM tournaments 
            WHERE status IN ('upcoming', 'live')
            ORDER BY start_date ASC
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_id':
        $id = $_GET['id'] ?? 0;
        $stmt = $db->prepare("
            SELECT t.*, 
                   (SELECT COUNT(*) FROM matches WHERE tournament_id = t.id) as matches_count
            FROM tournaments t
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;
}
?>