<?php
require_once 'db_connect.php';

$db = getDB();
$teams = $db->query("SELECT * FROM teams ORDER BY ranking ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Команды CS2 - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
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
                    <button class="active">Команды</button>
                    <button onclick="location.href='matches.php'">Матчи</button>
                    <button onclick="location.href='teams-ranking.php'">Рейтинг</button>
                </nav>
                <div class="auth-buttons">
                    <?php if (isLoggedIn()): ?>
                        <span style="color: #d1d5db;">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="profile.php" class="btn-login">Профиль</a>
                        <a href="cart.php" class="btn-login">🛒 Корзина</a>
                        <a href="logout.php" class="btn-register">Выход</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-login">Вход</a>
                        <a href="register.php" class="btn-register">Регистрация</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <section class="tournaments" style="padding: 3rem 0;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Топ команды CS2</h2>
                <p class="section-description">Лучшие профессиональные команды мира</p>
            </div>
            <div class="tournaments-grid">
                <?php foreach ($teams as $team): ?>
                <div class="tournament-card">
                    <div class="tournament-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600" class="tournament-image">
                        <span class="tournament-status status-live">#<?php echo $team['ranking']; ?></span>
                    </div>
                    <div class="tournament-content">
                        <h3 class="tournament-title"><?php echo htmlspecialchars($team['name']); ?></h3>
                        <div class="tournament-info">
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span><?php echo $team['country']; ?></span>
                            </div>
                            <div class="info-item">
                                <svg class="info-icon info-icon-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="prize-amount">Рейтинг: <?php echo $team['points']; ?></span>
                            </div>
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                </svg>
                                <span>Титулы: <?php echo $team['titles']; ?></span>
                            </div>
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                <span>Win Rate: <?php echo $team['win_rate']; ?>%</span>
                            </div>
                        </div>
                        <button class="tournament-button" onclick="location.href='teams-ranking.php?team=<?php echo $team['id']; ?>'">Состав</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                        <svg style="width: 1.5rem; height: 1.5rem; color: #ea580c;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span style="color: white;">CS2 ARENA</span>
                    </div>
                    <p class="footer-description">Ваш главный источник информации о турнирах и новостях Counter-Strike 2</p>
                </div>
                <div class="footer-section">
                    <h4>Разделы</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Главная</a></li>
                        <li><a href="catalog.php">Магазин</a></li>
                        <li><a href="teams.php">Команды</a></li>
                        <li><a href="matches.php">Матчи</a></li>
                        <li><a href="teams-ranking.php">Рейтинг</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 CS2 Arena. Все права защищены.</p>
            </div>
        </div>
    </footer>
</body>
</html>