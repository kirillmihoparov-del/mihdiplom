<?php
require_once 'db_connect.php';
requireLogin();

$db = getDB();
$user = getCurrentUser();

// Получаем заказы пользователя
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        
        $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
        if ($stmt->execute([$first_name, $last_name, $email, $_SESSION['user_id']])) {
            $success = 'Профиль обновлён';
            $user = getCurrentUser();
        }
    } elseif (isset($_POST['change_password'])) {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
        
        if (!password_verify($current, $user_data['password_hash'])) {
            $error = 'Неверный текущий пароль';
        } elseif (strlen($new) < 6) {
            $error = 'Новый пароль должен быть не менее 6 символов';
        } elseif ($new !== $confirm) {
            $error = 'Пароли не совпадают';
        } else {
            $new_hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            if ($stmt->execute([$new_hash, $_SESSION['user_id']])) {
                $success = 'Пароль изменён';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .profile-container { max-width: 1000px; margin: 0 auto; padding: 3rem 1rem; }
        .profile-header { display: flex; align-items: center; gap: 2rem; margin-bottom: 2rem; padding: 2rem; background: rgba(31, 41, 55, 0.5); border-radius: 1rem; }
        .profile-avatar { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #ea580c, #fb923c); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; color: white; }
        .profile-info h1 { color: white; margin-bottom: 0.5rem; }
        .profile-info p { color: #9ca3af; }
        .profile-tabs { display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 1px solid #374151; }
        .tab-btn { background: none; border: none; color: #9ca3af; padding: 0.75rem 1.5rem; cursor: pointer; font-size: 1rem; }
        .tab-btn.active { color: #ea580c; border-bottom: 2px solid #ea580c; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; color: #d1d5db; margin-bottom: 0.5rem; }
        .form-group input { width: 100%; padding: 0.75rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white; }
        .form-group input:focus { outline: none; border-color: #ea580c; }
        .submit-btn { background: #ea580c; color: white; padding: 0.75rem 2rem; border: none; border-radius: 0.5rem; cursor: pointer; }
        .submit-btn:hover { background: #c2410c; }
        .orders-table { width: 100%; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; overflow: hidden; }
        .orders-table th, .orders-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #374151; }
        .orders-table th { color: #9ca3af; background: rgba(55, 65, 81, 0.3); }
        .status-pending { color: #f59e0b; }
        .status-completed { color: #10b981; }
        .status-cancelled { color: #dc2626; }
        .success-message { background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #6ee7b7; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .error-message { background: rgba(220, 38, 38, 0.2); border: 1px solid #dc2626; color: #fca5a5; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <svg class="logo-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>CS2 ARENA</span>
                </a>
                <nav>
                    <button onclick="location.href='index.php'">Главная</button>
                    <button onclick="location.href='catalog.php'">Магазин</button>
                    <button onclick="location.href='teams.php'">Команды</button>
                    <button onclick="location.href='matches.php'">Матчи</button>
                    <button onclick="location.href='teams-ranking.php'">Рейтинг</button>
                </nav>
                <div class="auth-buttons">
                    <span style="color: #d1d5db;">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="cart.php" class="btn-login">🛒 Корзина</a>
                    <a href="logout.php" class="btn-register">Выход</a>
                </div>
            </div>
        </div>
    </header>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar"><?php echo strtoupper(substr($user['username'], 0, 2)); ?></div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h1>
                <p>@<?php echo htmlspecialchars($user['username']); ?></p>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
                <?php if (isAdmin()): ?>
                    <p style="color: #ea580c; margin-top: 0.5rem;">👑 Администратор</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="profile-tabs">
            <button class="tab-btn active" onclick="showTab('profile')">Профиль</button>
            <button class="tab-btn" onclick="showTab('orders')">Мои заказы</button>
            <button class="tab-btn" onclick="showTab('password')">Сменить пароль</button>
            <?php if (isAdmin()): ?>
                <button class="tab-btn" onclick="location.href='admin.php'">Админ панель</button>
            <?php endif; ?>
        </div>

        <div id="profile" class="tab-content active">
            <?php if ($success): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="POST" style="background: rgba(31, 41, 55, 0.5); border-radius: 1rem; padding: 2rem;">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Фамилия</label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <button type="submit" name="update_profile" class="submit-btn">Сохранить изменения</button>
            </form>
        </div>

        <div id="orders" class="tab-content">
            <?php if (empty($orders)): ?>
                <div style="text-align: center; padding: 3rem; background: rgba(31, 41, 55, 0.5); border-radius: 1rem; color: #9ca3af;">
                    <p>У вас пока нет заказов</p>
                    <a href="catalog.php" class="btn-primary" style="display: inline-block; margin-top: 1rem;">Перейти в магазин</a>
                </div>
            <?php else: ?>
                <table class="orders-table">
                    <thead>
                        <tr><th>№ заказа</th><th>Дата</th><th>Сумма</th><th>Статус</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td style="color: white;"><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td style="color: #9ca3af;"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                            <td style="color: #ea580c;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td class="status-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></td>
                            <td><button class="btn-secondary" style="padding: 0.25rem 0.75rem;">Детали</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div id="password" class="tab-content">
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" style="background: rgba(31, 41, 55, 0.5); border-radius: 1rem; padding: 2rem;">
                <div class="form-group">
                    <label>Текущий пароль</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>Новый пароль</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label>Подтвердите новый пароль</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" name="change_password" class="submit-btn">Сменить пароль</button>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>