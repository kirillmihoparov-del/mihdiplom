<?php
require_once 'db_connect.php';

$db = getDB();

// Получаем матчи
$live_matches = $db->query("
    SELECT m.*, 
           t1.name as team1_name, t1.tag as team1_tag,
           t2.name as team2_name, t2.tag as team2_tag,
           tour.name as tournament_name
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    LEFT JOIN tournaments tour ON m.tournament_id = tour.id
    WHERE m.status = 'live'
    ORDER BY m.scheduled_time ASC
")->fetchAll();

$upcoming_matches = $db->query("
    SELECT m.*, 
           t1.name as team1_name, t1.tag as team1_tag,
           t2.name as team2_name, t2.tag as team2_tag,
           tour.name as tournament_name
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    LEFT JOIN tournaments tour ON m.tournament_id = tour.id
    WHERE m.status = 'upcoming' AND m.scheduled_time > NOW()
    ORDER BY m.scheduled_time ASC
    LIMIT 10
")->fetchAll();

$completed_matches = $db->query("
    SELECT m.*, 
           t1.name as team1_name, t1.tag as team1_tag,
           t2.name as team2_name, t2.tag as team2_tag,
           tour.name as tournament_name
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    LEFT JOIN tournaments tour ON m.tournament_id = tour.id
    WHERE m.status = 'completed'
    ORDER BY m.scheduled_time DESC
    LIMIT 10
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Матчи CS2 - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .section-title { margin-bottom: 1.5rem; }
        .match-card { background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 1rem; border: 1px solid #374151; }
        .match-live { border-color: #dc2626; }
        .match-grid { display: grid; grid-template-columns: 1fr auto 1fr; gap: 2rem; align-items: center; }
        .team { display: flex; align-items: center; gap: 1rem; }
        .team-right { justify-content: flex-end; text-align: right; }
        .team-logo { width: 3rem; height: 3rem; border-radius: 0.5rem; background: linear-gradient(135deg, #ea580c, #fb923c); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; }
        .team-name { color: white; font-weight: 600; font-size: 1.125rem; }
        .team-rank { color: #9ca3af; font-size: 0.875rem; }
        .match-info { text-align: center; }
        .match-score { display: flex; align-items: center; gap: 1rem; justify-content: center; margin-bottom: 0.5rem; }
        .score { font-size: 1.5rem; font-weight: 700; padding: 0.5rem 1rem; border-radius: 0.375rem; }
        .score-team1 { background: #dc2626; color: white; }
        .score-team2 { background: #374151; color: white; }
        .match-status { color: #dc2626; font-weight: 600; margin-bottom: 0.5rem; }
        .match-tournament { color: #ea580c; font-size: 0.875rem; margin-top: 0.5rem; }
        .match-time { color: #9ca3af; margin-bottom: 0.5rem; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .live-dot { display: inline-block; width: 8px; height: 8px; background: #dc2626; border-radius: 50%; animation: pulse 2s infinite; margin-right: 0.5rem; }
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
                    <button class="active">Матчи</button>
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
                <h2 class="section-title">Расписание матчей</h2>
                <p class="section-description">Актуальные и предстоящие матчи профессиональных команд</p>
            </div>

            <?php if (!empty($live_matches)): ?>
            <div style="margin-bottom: 3rem;">
                <h3 class="section-title"><span class="live-dot"></span> LIVE МАТЧИ</h3>
                <?php foreach ($live_matches as $match): ?>
                <div class="match-card match-live">
                    <div class="match-grid">
                        <div class="team team-right">
                            <div>
                                <div class="team-name"><?php echo htmlspecialchars($match['team1_name']); ?></div>
                                <div class="team-rank">#1 в мире</div>
                            </div>
                            <div class="team-logo"><?php echo substr($match['team1_tag'] ?? $match['team1_name'], 0, 1); ?></div>
                        </div>
                        <div class="match-info">
                            <div class="match-score">
                                <div class="score score-team1"><?php echo $match['team1_score']; ?></div>
                                <div style="color: #9ca3af;">:</div>
                                <div class="score score-team2"><?php echo $match['team2_score']; ?></div>
                            </div>
                            <div class="match-status">LIVE • <?php echo $match['stage'] ?? 'Матч'; ?></div>
                            <div class="match-tournament"><?php echo htmlspecialchars($match['tournament_name']); ?></div>
                        </div>
                        <div class="team">
                            <div class="team-logo"><?php echo substr($match['team2_tag'] ?? $match['team2_name'], 0, 1); ?></div>
                            <div>
                                <div class="team-name"><?php echo htmlspecialchars($match['team2_name']); ?></div>
                                <div class="team-rank">#2 в мире</div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div style="margin-bottom: 3rem;">
                <h3 class="section-title">ПРЕДСТОЯЩИЕ МАТЧИ</h3>
                <?php foreach ($upcoming_matches as $match): ?>
                <div class="match-card">
                    <div class="match-grid">
                        <div class="team team-right">
                            <div>
                                <div class="team-name"><?php echo htmlspecialchars($match['team1_name']); ?></div>
                            </div>
                            <div class="team-logo"><?php echo substr($match['team1_tag'] ?? $match['team1_name'], 0, 1); ?></div>
                        </div>
                        <div class="match-info">
                            <div class="match-time"><?php echo date('d.m H:i', strtotime($match['scheduled_time'])); ?></div>
                            <div class="match-tournament"><?php echo htmlspecialchars($match['tournament_name']); ?></div>
                        </div>
                        <div class="team">
                            <div class="team-logo"><?php echo substr($match['team2_tag'] ?? $match['team2_name'], 0, 1); ?></div>
                            <div>
                                <div class="team-name"><?php echo htmlspecialchars($match['team2_name']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($upcoming_matches)): ?>
                <div style="text-align: center; padding: 2rem; color: #9ca3af;">Нет предстоящих матчей</div>
                <?php endif; ?>
            </div>

            <div>
                <h3 class="section-title">ЗАВЕРШЕННЫЕ МАТЧИ</h3>
                <?php foreach ($completed_matches as $match): ?>
                <div class="match-card">
                    <div class="match-grid">
                        <div class="team team-right">
                            <div>
                                <div class="team-name"><?php echo htmlspecialchars($match['team1_name']); ?></div>
                                <div style="color: #9ca3af; font-size: 0.875rem;"><?php echo $match['team1_score']; ?> : <?php echo $match['team2_score']; ?></div>
                            </div>
                            <div class="team-logo"><?php echo substr($match['team1_tag'] ?? $match['team1_name'], 0, 1); ?></div>
                        </div>
                        <div class="match-info">
                            <div style="color: #10b981; font-weight: 600; margin-bottom: 0.5rem;">ЗАВЕРШЕН</div>
                            <div class="match-tournament"><?php echo htmlspecialchars($match['tournament_name']); ?></div>
                        </div>
                        <div class="team">
                            <div class="team-logo"><?php echo substr($match['team2_tag'] ?? $match['team2_name'], 0, 1); ?></div>
                            <div>
                                <div class="team-name"><?php echo htmlspecialchars($match['team2_name']); ?></div>
                                <div style="color: #9ca3af; font-size: 0.875rem;"><?php echo $match['team2_score']; ?> : <?php echo $match['team1_score']; ?></div>
                            </div>
                        </div>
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