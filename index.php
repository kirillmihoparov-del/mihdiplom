<?php
require_once 'db_connect.php';

// Получаем данные для главной страницы
$db = getDB();

// Топ турниры
$tournaments = $db->query("SELECT * FROM tournaments WHERE status IN ('upcoming', 'live') ORDER BY start_date ASC LIMIT 3")->fetchAll();

// Последние новости
$news = $db->query("SELECT * FROM news WHERE is_published = 1 ORDER BY published_at DESC LIMIT 3")->fetchAll();

// Хиты продаж
$hit_products = $db->query("SELECT * FROM products WHERE is_hit = 1 AND in_stock = 1 LIMIT 3")->fetchAll();

// Топ команды
$top_teams = $db->query("SELECT * FROM teams ORDER BY ranking ASC LIMIT 4")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS2 Arena - Турниры и новости Counter-Strike 2</title>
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
                    <button class="active" onclick="location.href='index.php'">Главная</button>
                    <button onclick="location.href='catalog.php'">Магазин</button>
                    <button onclick="location.href='#tournaments'">Турниры</button>
                    <button onclick="location.href='#news'">Новости</button>
                    <button onclick="location.href='teams.php'">Команды</button>
                    <button onclick="location.href='matches.php'">Матчи</button>
                    <button onclick="location.href='teams-ranking.php'">Рейтинг</button>
                    <?php if (isAdmin()): ?>
                        <button onclick="location.href='admin.php'">Админ</button>
                    <?php endif; ?>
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

    <section class="hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1200" alt="CS2 Tournament" class="hero-image">
            <div class="hero-overlay"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-badge">
                <span>COUNTER-STRIKE 2</span>
            </div>
            <h1 class="hero-title">ТУРНИРЫ И НОВОСТИ</h1>
            <p class="hero-description">Следите за последними турнирами, новостями и статистикой по Counter-Strike 2</p>
            <div class="hero-buttons">
                <a href="catalog.php" class="btn-primary">Магазин скинов</a>
                <a href="#tournaments" class="btn-secondary">Турниры</a>
                <a href="teams.php" class="btn-secondary">Топ команды</a>
                <a href="matches.php" class="btn-secondary">Матчи</a>
            </div>
        </div>
    </section>

    <section id="tournaments" class="tournaments">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Актуальные турниры</h2>
                <p class="section-description">Следите за самыми престижными турнирами по CS2</p>
            </div>
            <div class="tournaments-grid">
                <?php foreach ($tournaments as $tournament): ?>
                <div class="tournament-card" onclick="location.href='matches.php?tournament=<?php echo $tournament['id']; ?>'">
                    <div class="tournament-image-wrapper">
                        <img src="<?php echo $tournament['image_url'] ?? 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600'; ?>" class="tournament-image">
                        <span class="tournament-status status-<?php echo $tournament['status']; ?>">
                            <?php echo $tournament['status'] === 'live' ? 'Идёт сейчас' : ($tournament['status'] === 'upcoming' ? 'Скоро' : 'Завершён'); ?>
                        </span>
                    </div>
                    <div class="tournament-content">
                        <h3 class="tournament-title"><?php echo htmlspecialchars($tournament['name']); ?></h3>
                        <div class="tournament-info">
                            <div class="info-item">
                                <svg class="info-icon info-icon-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="prize-amount">$<?php echo number_format($tournament['prize_pool'], 0, ',', ' '); ?></span>
                            </div>
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span><?php echo date('d.m', strtotime($tournament['start_date'])) . '-' . date('d.m.Y', strtotime($tournament['end_date'])); ?></span>
                            </div>
                        </div>
                        <button class="tournament-button">Смотреть матчи</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="news" class="news">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Последние новости</h2>
                <p class="section-description">Будьте в курсе всех событий мира Counter-Strike 2</p>
            </div>
            <div class="news-grid">
                <?php foreach ($news as $item): ?>
                <article class="news-card">
                    <div class="news-image-wrapper">
                        <img src="<?php echo $item['image_url'] ?? 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600'; ?>" class="news-image">
                        <span class="news-category"><?php echo htmlspecialchars($item['category']); ?></span>
                    </div>
                    <div class="news-content">
                        <h3 class="news-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p class="news-excerpt"><?php echo htmlspecialchars($item['excerpt']); ?></p>
                        <div class="news-meta">
                            <div class="news-date">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span><?php echo time_ago(strtotime($item['published_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="tournaments" style="background: #000000;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Популярные товары</h2>
                <p class="section-description">Лучшие скины для профессиональной игры</p>
            </div>
            <div class="tournaments-grid">
                <?php foreach ($hit_products as $product): ?>
                <div class="tournament-card">
                    <div class="tournament-image-wrapper">
                        <img src="<?php echo $product['image_url']; ?>" class="tournament-image">
                        <span class="tournament-status status-live">Хит продаж</span>
                    </div>
                    <div class="tournament-content">
                        <h3 class="tournament-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="tournament-info">
                            <div class="info-item">
                                <svg class="info-icon info-icon-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="prize-amount">$<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                                <span><?php echo $product['quality']; ?></span>
                            </div>
                        </div>
                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="tournament-button">В корзину</button>
                        </form>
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
                <div class="footer-section">
                    <h4>Аккаунт</h4>
                    <ul class="footer-links">
                        <?php if (isLoggedIn()): ?>
                            <li><a href="profile.php">Профиль</a></li>
                            <li><a href="cart.php">Корзина</a></li>
                            <li><a href="logout.php">Выход</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Вход</a></li>
                            <li><a href="register.php">Регистрация</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 CS2 Arena. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script>
        function timeAgo(date) {
            const seconds = Math.floor((new Date() - new Date(date)) / 1000);
            if (seconds < 60) return 'только что';
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return minutes + ' минут назад';
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return hours + ' часов назад';
            const days = Math.floor(hours / 24);
            return days + ' дней назад';
        }
    </script>
</body>
</html>

<?php
function time_ago($timestamp) {
    $diff = time() - $timestamp;
    if ($diff < 60) return 'только что';
    if ($diff < 3600) return floor($diff / 60) . ' минут назад';
    if ($diff < 86400) return floor($diff / 3600) . ' часов назад';
    return floor($diff / 86400) . ' дней назад';
}
?>