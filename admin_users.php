<?php
require_once 'db_connect.php';
requireAdmin();

$db = getDB();

// Удаление пользователя
if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$_GET['delete']]);
}

// Изменение роли
if (isset($_POST['change_role'])) {
    $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$_POST['role'], $_POST['user_id']]);
}

$users = $db->query("SELECT id, username, email, first_name, last_name, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователи - CS2 Arena Admin</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 260px; background: rgba(31, 41, 55, 0.95); border-right: 1px solid #374151; padding: 2rem 1rem; }
        .admin-sidebar a { display: block; padding: 0.75rem 1rem; color: #d1d5db; text-decoration: none; border-radius: 0.5rem; margin-bottom: 0.5rem; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(234, 88, 12, 0.2); color: #ea580c; }
        .admin-content { flex: 1; padding: 2rem; }
        .users-table { width: 100%; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; overflow: hidden; }
        .users-table th, .users-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #374151; }
        .role-badge { padding: 0.25rem 0.5rem; border-radius: 0.375rem; font-size: 0.75rem; }
        .role-admin { background: #ea580c; color: white; }
        .role-user { background: #374151; color: white; }
        .btn-danger { background: #dc2626; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 0.375rem; cursor: pointer; }
        .btn-secondary { background: #374151; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 0.375rem; cursor: pointer; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h3 style="color: white;">CS2 ARENA</h3>
            <a href="admin.php">📊 Главная</a>
            <a href="admin_products.php">🛒 Товары</a>
            <a href="admin_orders.php">📦 Заказы</a>
            <a href="admin_teams.php">🏆 Команды</a>
            <a href="admin_matches.php">⚔️ Матчи</a>
            <a href="admin_users.php" class="active">👥 Пользователи</a>
            <a href="admin_tournaments.php">🏟️ Турниры</a>
            <a href="admin_news.php">📰 Новости</a>
            <hr><a href="index.php">🔙 На сайт</a>
        </div>
        <div class="admin-content">
            <h1 style="color: white; margin-bottom: 1.5rem;">Управление пользователями</h1>
            <table class="users-table">
                <thead>
                    <tr><th>ID</th><th>Имя пользователя</th><th>Email</th><th>Имя</th><th>Роль</th><th>Дата регистрации</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td style="color: white;"><?php echo $user['id']; ?></td>
                        <td style="color: white;"><?php echo htmlspecialchars($user['username']); ?></td>
                        <td style="color: #9ca3af;"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td style="color: #9ca3af;"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                        <td><span class="role-badge role-<?php echo $user['role']; ?>"><?php echo $user['role']; ?></span></td>
                        <td style="color: #9ca3af;"><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <form method="POST" style="display: inline-flex; gap: 0.5rem;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="role" class="btn-secondary" style="padding: 0.25rem;">
                                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>user</option>
                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>admin</option>
                                </select>
                                <button type="submit" name="change_role" class="btn-secondary">Изменить</button>
                            </form>
                            <?php if ($user['role'] != 'admin'): ?>
                                <a href="?delete=<?php echo $user['id']; ?>" class="btn-danger" onclick="return confirm('Удалить пользователя?')">Удалить</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>