<?php
// api_players.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once 'db_connect.php';

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_all':
        $stmt = $db->query("
            SELECT p.*, t.name as team_name 
            FROM players p
            LEFT JOIN teams t ON p.team_id = t.id
            ORDER BY p.rating DESC
            LIMIT 50
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_top':
        $limit = $_GET['limit'] ?? 20;
        $stmt = $db->prepare("
            SELECT p.*, t.name as team_name, t.tag as team_tag
            FROM players p
            LEFT JOIN teams t ON p.team_id = t.id
            ORDER BY p.rating DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_team':
        $team_id = $_GET['team_id'] ?? 0;
        $stmt = $db->prepare("
            SELECT * FROM players 
            WHERE team_id = ? 
            ORDER BY rating DESC
        ");
        $stmt->execute([$team_id]);
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_id':
        $id = $_GET['id'] ?? 0;
        $stmt = $db->prepare("
            SELECT p.*, t.name as team_name, t.logo_url as team_logo
            FROM players p
            LEFT JOIN teams t ON p.team_id = t.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;
}
?>