<?php
require_once 'db_connect.php';

$db = getDB();
$team_id = $_GET['team'] ?? 0;

// Получаем игроков
if ($team_id > 0) {
    $stmt = $db->prepare("SELECT p.*, t.name as team_name FROM players p JOIN teams t ON p.team_id = t.id WHERE p.team_id = ? ORDER BY p.rating DESC");
    $stmt->execute([$team_id]);
} else {
    $stmt = $db->query("SELECT p.*, t.name as team_name FROM players p LEFT JOIN teams t ON p.team_id = t.id ORDER BY p.rating DESC LIMIT 20");
}
$players = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Рейтинг игроков - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .rating-table { width: 100%; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; overflow: hidden; }
        .rating-table th, .rating-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #374151; }
        .rating-table th { color: #9ca3af; font-weight: 500; background: rgba(55, 65, 81, 0.3); }
        .player-cell { display: flex; align-items: center; gap: 1rem; }
        .player-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #ea580c, #fb923c); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; }
        .rank-1 { color: #ea580c; font-weight: 700; font-size: 1.25rem; }
        .rank-2 { color: #f59e0b; font-weight: 700; font-size: 1.125rem; }
        .rank-3 { color: #eab308; font-weight: 700; }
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
                    <button class="active">Рейтинг</button>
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
                <h2 class="section-title">Рейтинг игроков CS2</h2>
                <p class="section-description">Топовые игроки мира по версии HLTV</p>
            </div>

            <table class="rating-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Игрок</th>
                        <th>Команда</th>
                        <th>Роль</th>
                        <th>Рейтинг</th>
                        <th>K/D</th>
                        <th>HS%</th>
                        <th>ADR</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach ($players as $player): ?>
                    <tr>
                        <td>
                            <?php if ($rank == 1): ?>
                                <span class="rank-1">#<?php echo $rank++; ?></span>
                            <?php elseif ($rank == 2): ?>
                                <span class="rank-2">#<?php echo $rank++; ?></span>
                            <?php else: ?>
                                #<?php echo $rank++; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="player-cell">
                                <div class="player-avatar"><?php echo substr($player['nickname'], 0, 2); ?></div>
                                <div>
                                    <div style="color: white; font-weight: 600;"><?php echo htmlspecialchars($player['nickname']); ?></div>
                                    <div style="color: #9ca3af; font-size: 0.75rem;"><?php echo htmlspecialchars($player['full_name']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="color: #d1d5db;"><?php echo htmlspecialchars($player['team_name'] ?? '-'); ?></td>
                        <td><span style="background: rgba(234, 88, 12, 0.2); padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;"><?php echo $player['role']; ?></span></td>
                        <td style="color: #ea580c; font-weight: 700;"><?php echo $player['rating']; ?></td>
                        <td style="color: #10b981;"><?php echo $player['kd_ratio']; ?></td>
                        <td><?php echo $player['hs_percentage']; ?>%</td>
                        <td><?php echo $player['adr']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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