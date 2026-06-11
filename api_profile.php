<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once 'db_connect.php';
require_once 'auth_check.php';

$user = getCurrentUser();
if (!$user) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = getDB();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get':
        unset($user['password_hash']);
        echo json_encode($user);
        break;
        
    case 'update':
        $data = json_decode(file_get_contents("php://input"));
        
        $updates = [];
        $params = [];
        
        if (isset($data->first_name)) {
            $updates[] = "first_name = ?";
            $params[] = $data->first_name;
        }
        if (isset($data->last_name)) {
            $updates[] = "last_name = ?";
            $params[] = $data->last_name;
        }
        if (isset($data->email)) {
            $updates[] = "email = ?";
            $params[] = $data->email;
        }
        
        if (!empty($updates)) {
            $params[] = $user['id'];
            $stmt = $db->prepare("UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?");
            $stmt->execute($params);
        }
        
        echo json_encode(['success' => true]);
        break;
        
    case 'change_password':
        $data = json_decode(file_get_contents("php://input"));
        
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $current = $stmt->fetch();
        
        if (!password_verify($data->current_password, $current['password_hash'])) {
            echo json_encode(['error' => 'Current password is incorrect']);
            exit;
        }
        
        if (strlen($data->new_password) < 6) {
            echo json_encode(['error' => 'Password must be at least 6 characters']);
            exit;
        }
        
        $new_hash = password_hash($data->new_password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$new_hash, $user['id']]);
        
        echo json_encode(['success' => true]);
        break;
        
    case 'get_orders':
        $stmt = $db->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$user['id']]);
        echo json_encode($stmt->fetchAll());
        break;
}
?>