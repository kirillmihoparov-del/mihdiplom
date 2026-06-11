<?php
require_once 'db_connect.php';
requireAdmin();

$db = getDB();

// Статистика
$stats = [
    'users' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'products' => $db->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'orders' => $db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'teams' => $db->query("SELECT COUNT(*) FROM teams")->fetchColumn(),
    'matches' => $db->query("SELECT COUNT(*) FROM matches")->fetchColumn(),
    'revenue' => $db->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn(),
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 260px; background: rgba(31, 41, 55, 0.95); border-right: 1px solid #374151; padding: 2rem 1rem; }
        .admin-sidebar h3 { color: white; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #374151; }
        .admin-sidebar a { display: block; padding: 0.75rem 1rem; color: #d1d5db; text-decoration: none; border-radius: 0.5rem; margin-bottom: 0.5rem; transition: all 0.3s; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(234, 88, 12, 0.2); color: #ea580c; }
        .admin-content { flex: 1; padding: 2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; padding: 1.5rem; text-align: center; border: 1px solid #374151; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #ea580c; }
        .stat-label { color: #9ca3af; margin-top: 0.5rem; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .admin-header h1 { color: white; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h3>CS2 ARENA</h3>
            <a href="admin.php" class="active">📊 Главная</a>
            <a href="admin_products.php">🛒 Товары</a>
            <a href="admin_orders.php">📦 Заказы</a>
            <a href="admin_teams.php">🏆 Команды</a>
            <a href="admin_matches.php">⚔️ Матчи</a>
            <a href="admin_users.php">👥 Пользователи</a>
            <a href="admin_tournaments.php">🏟️ Турниры</a>
            <a href="admin_news.php">📰 Новости</a>
            <hr style="border-color: #374151; margin: 1rem 0;">
            <a href="index.php">🔙 На сайт</a>
            <a href="logout.php">🚪 Выход</a>
        </div>
        <div class="admin-content">
            <div class="admin-header">
                <h1>Панель управления</h1>
                <div style="color: #d1d5db;">Администратор: <?php echo htmlspecialchars($_SESSION['username']); ?></div>
            </div>

            <div class="stats-grid">
                <div class="stat-card"><div class="stat-value"><?php echo $stats['users']; ?></div><div class="stat-label">Пользователей</div></div>
                <div class="stat-card"><div class="stat-value"><?php echo $stats['products']; ?></div><div class="stat-label">Товаров</div></div>
                <div class="stat-card"><div class="stat-value"><?php echo $stats['orders']; ?></div><div class="stat-label">Заказов</div></div>
                <div class="stat-card"><div class="stat-value"><?php echo $stats['teams']; ?></div><div class="stat-label">Команд</div></div>
                <div class="stat-card"><div class="stat-value"><?php echo $stats['matches']; ?></div><div class="stat-label">Матчей</div></div>
                <div class="stat-card"><div class="stat-value">$<?php echo number_format($stats['revenue'] ?? 0, 2); ?></div><div class="stat-label">Выручка</div></div>
            </div>

            <div style="background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; padding: 1.5rem;">
                <h3 style="color: white; margin-bottom: 1rem;">Быстрые действия</h3>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="admin_products.php?action=add" class="btn-primary">➕ Добавить товар</a>
                    <a href="admin_matches.php?action=add" class="btn-primary">➕ Добавить матч</a>
                    <a href="admin_teams.php?action=add" class="btn-primary">➕ Добавить команду</a>
                    <a href="admin_news.php?action=add" class="btn-primary">📝 Добавить новость</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>