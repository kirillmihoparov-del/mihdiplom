<?php
require_once 'db_connect.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Пользователь с таким email или именем уже существует';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $password_hash, $first_name, $last_name])) {
                $_SESSION['user_id'] = $db->lastInsertId();
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'user';
                header('Location: index.php');
                exit;
            } else {
                $error = 'Ошибка при регистрации';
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
    <title>Регистрация - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .auth-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #000000 0%, #1a1a2e 50%, #16213e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            background: rgba(31, 41, 55, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(234, 88, 12, 0.3);
            border-radius: 1rem;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
        }
        .auth-header { text-align: center; margin-bottom: 2rem; }
        .auth-logo { display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-bottom: 1rem; color: #ea580c; font-size: 1.5rem; font-weight: 600; }
        .auth-title { color: white; font-size: 1.75rem; margin-bottom: 0.5rem; }
        .auth-subtitle { color: #9ca3af; font-size: 0.875rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; color: #d1d5db; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .form-input { width: 100%; padding: 0.75rem 1rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white; }
        .form-input:focus { outline: none; border-color: #ea580c; }
        .name-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .auth-button { width: 100%; padding: 0.75rem; background: #ea580c; color: white; border: none; border-radius: 0.5rem; font-size: 1rem; font-weight: 600; cursor: pointer; margin-bottom: 1rem; }
        .auth-button:hover { background: #c2410c; }
        .auth-footer { text-align: center; color: #6b7280; font-size: 0.875rem; }
        .auth-link { color: #ea580c; text-decoration: none; }
        .error-message { background: rgba(220, 38, 38, 0.2); border: 1px solid #dc2626; color: #fca5a5; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; text-align: center; }
        .back-home { text-align: center; margin-top: 2rem; }
        .back-home a { color: #9ca3af; text-decoration: none; }
        .back-home a:hover { color: #ea580c; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    CS2 ARENA
                </div>
                <h1 class="auth-title">Создать аккаунт</h1>
                <p class="auth-subtitle">Заполните форму для регистрации</p>
            </div>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="name-fields">
                    <div class="form-group">
                        <label class="form-label">Имя</label>
                        <input type="text" name="first_name" class="form-input" placeholder="Имя">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Фамилия</label>
                        <input type="text" name="last_name" class="form-input" placeholder="Фамилия">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Имя пользователя *</label>
                    <input type="text" name="username" class="form-input" placeholder="Придумайте username" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-input" placeholder="Введите ваш email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Пароль *</label>
                    <input type="password" name="password" class="form-input" placeholder="Создайте пароль (мин. 6 символов)" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Подтвердите пароль *</label>
                    <input type="password" name="confirm_password" class="form-input" placeholder="Повторите пароль" required>
                </div>
                <button type="submit" class="auth-button">Зарегистрироваться</button>
                <div class="auth-footer">
                    Уже есть аккаунт? <a href="login.php" class="auth-link">Войти</a>
                </div>
            </form>
            <div class="back-home">
                <a href="index.php">← Вернуться на главную</a>
            </div>
        </div>
    </div>
</body>
</html>