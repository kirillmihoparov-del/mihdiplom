<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once 'db_connect.php';

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_live':
        $stmt = $db->query("
            SELECT m.*, 
                   t1.name as team1_name, t1.tag as team1_tag,
                   t2.name as team2_name, t2.tag as team2_tag,
                   tour.name as tournament_name
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            JOIN tournaments tour ON m.tournament_id = tour.id
            WHERE m.status = 'live'
            ORDER BY m.scheduled_time ASC
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_upcoming':
        $stmt = $db->query("
            SELECT m.*, 
                   t1.name as team1_name, t1.tag as team1_tag,
                   t2.name as team2_name, t2.tag as team2_tag,
                   tour.name as tournament_name
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            JOIN tournaments tour ON m.tournament_id = tour.id
            WHERE m.status = 'upcoming' AND m.scheduled_time > NOW()
            ORDER BY m.scheduled_time ASC
            LIMIT 10
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_completed':
        $stmt = $db->query("
            SELECT m.*, 
                   t1.name as team1_name, t1.tag as team1_tag, m.team1_score,
                   t2.name as team2_name, t2.tag as team2_tag, m.team2_score,
                   tour.name as tournament_name
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            JOIN tournaments tour ON m.tournament_id = tour.id
            WHERE m.status = 'completed'
            ORDER BY m.scheduled_time DESC
            LIMIT 10
        ");
        echo json_encode($stmt->fetchAll());
        break;
        
    case 'get_by_tournament':
        $tournament_id = $_GET['tournament_id'] ?? 0;
        $stmt = $db->prepare("
            SELECT m.*, 
                   t1.name as team1_name, t1.tag as team1_tag,
                   t2.name as team2_name, t2.tag as team2_tag
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            WHERE m.tournament_id = ?
            ORDER BY m.scheduled_time ASC
        ");
        $stmt->execute([$tournament_id]);
        echo json_encode($stmt->fetchAll());
        break;
}
?>