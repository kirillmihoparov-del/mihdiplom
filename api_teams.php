<?php
// api_teams.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once 'db_connect.php';

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_all':
        $stmt = $db->query("
            SELECT * FROM teams 
            ORDER BY ranking ASC
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_top':
        $limit = $_GET['limit'] ?? 10;
        $stmt = $db->prepare("
            SELECT * FROM teams 
            ORDER BY points DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_id':
        $id = $_GET['id'] ?? 0;
        $stmt = $db->prepare("
            SELECT t.*, 
                   (SELECT COUNT(*) FROM players WHERE team_id = t.id) as players_count
            FROM teams t 
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        $team = $stmt->fetch();
        
        // Получаем игроков команды
        $stmt = $db->prepare("
            SELECT * FROM players 
            WHERE team_id = ? 
            ORDER BY rating DESC
        ");
        $stmt->execute([$id]);
        $team['players'] = $stmt->fetchAll();
        
        echo json_encode($team);
        break;
        
    case 'search':
        $query = $_GET['q'] ?? '';
        $stmt = $db->prepare("
            SELECT * FROM teams 
            WHERE name LIKE ? 
            ORDER BY ranking ASC
            LIMIT 10
        ");
        $stmt->execute(["%$query%"]);
        echo json_encode($stmt->fetchAll());
        break;
}
?>