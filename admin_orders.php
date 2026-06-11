<?php
require_once 'db_connect.php';
requireAdmin();

$db = getDB();

// Обновление статуса заказа
if (isset($_POST['update_status'])) {
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
}

// Получаем заказы
$orders = $db->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы - CS2 Arena Admin</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 260px; background: rgba(31, 41, 55, 0.95); border-right: 1px solid #374151; padding: 2rem 1rem; }
        .admin-sidebar a { display: block; padding: 0.75rem 1rem; color: #d1d5db; text-decoration: none; border-radius: 0.5rem; margin-bottom: 0.5rem; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(234, 88, 12, 0.2); color: #ea580c; }
        .admin-content { flex: 1; padding: 2rem; }
        .orders-table { width: 100%; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; overflow: hidden; }
        .orders-table th, .orders-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #374151; }
        .status-select { padding: 0.25rem 0.5rem; border-radius: 0.375rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; color: white; }
        .status-pending { color: #f59e0b; }
        .status-processing { color: #3b82f6; }
        .status-completed { color: #10b981; }
        .status-cancelled { color: #dc2626; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h3 style="color: white;">CS2 ARENA</h3>
            <a href="admin.php">📊 Главная</a>
            <a href="admin_products.php">🛒 Товары</a>
            <a href="admin_orders.php" class="active">📦 Заказы</a>
            <a href="admin_teams.php">🏆 Команды</a>
            <a href="admin_matches.php">⚔️ Матчи</a>
            <a href="admin_users.php">👥 Пользователи</a>
            <a href="admin_tournaments.php">🏟️ Турниры</a>
            <a href="admin_news.php">📰 Новости</a>
            <hr><a href="index.php">🔙 На сайт</a>
        </div>
        <div class="admin-content">
            <h1 style="color: white; margin-bottom: 1.5rem;">Управление заказами</h1>
            <table class="orders-table">
                <thead>
                    <tr><th>№</th><th>Пользователь</th><th>Дата</th><th>Сумма</th><th>Статус</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="color: white;"><?php echo $order['order_number']; ?></td>
                        <td style="color: #9ca3af;"><?php echo htmlspecialchars($order['username']); ?></td>
                        <td style="color: #9ca3af;"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                        <td style="color: #ea580c;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td class="status-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></td>
                        <td>
                            <form method="POST" style="display: flex; gap: 0.5rem;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="status-select">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>processing</option>
                                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>completed</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-secondary" style="padding: 0.25rem 0.75rem;">Обновить</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>