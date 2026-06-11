<?php
require_once 'db_connect.php';

$db = getDB();

// Категории
$categories = $db->query("SELECT * FROM categories ORDER BY sort_order")->fetchAll();

// Фильтры
$category_id = $_GET['category'] ?? 0;
$search = $_GET['search'] ?? '';

$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.in_stock = 1";
$params = [];

if ($category_id > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
}
if ($search) {
    $sql .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}

$sql .= " ORDER BY p.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Магазин CS2 - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .filters { display: flex; gap: 2rem; margin-bottom: 3rem; flex-wrap: wrap; align-items: flex-end; }
        .filter-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .filter-group label { color: #d1d5db; font-size: 0.875rem; }
        .filter-select, .filter-input { padding: 0.75rem 1rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white; min-width: 180px; }
        .filter-select:focus, .filter-input:focus { outline: none; border-color: #ea580c; }
        .search-box { position: relative; flex: 1; max-width: 400px; }
        .search-box svg { position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: #6b7280; }
        .search-box input { width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white; }
        .price { color: #ea580c; font-size: 1.25rem; font-weight: 700; margin: 0.5rem 0; }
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
                    <button class="active">Магазин</button>
                    <button onclick="location.href='teams.php'">Команды</button>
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
                <h2 class="section-title">Магазин CS2</h2>
                <p class="section-description">Оружие, скины и аксессуары для настоящих профессионалов</p>
            </div>

            <form method="GET" class="filters">
                <div class="filter-group">
                    <label>Категория</label>
                    <select name="category" class="filter-select" onchange="this.form.submit()">
                        <option value="0">Все товары</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="search-box">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="search" placeholder="Поиск товаров..." value="<?php echo htmlspecialchars($search); ?>" onchange="this.form.submit()">
                </div>
            </form>

            <div class="tournaments-grid">
                <?php foreach ($products as $product): ?>
                <div class="tournament-card">
                    <div class="tournament-image-wrapper">
                        <img src="<?php echo $product['image_url']; ?>" class="tournament-image">
                        <?php if ($product['is_hit']): ?>
                            <span class="tournament-status status-live">Хит продаж</span>
                        <?php endif; ?>
                    </div>
                    <div class="tournament-content">
                        <h3 class="tournament-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="tournament-info">
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                                <span><?php echo $product['quality']; ?></span>
                            </div>
                            <div class="info-item">
                                <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                                <span><?php echo $product['rating']; ?> (<?php echo $product['reviews_count']; ?> отзывов)</span>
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
            
            <?php if (empty($products)): ?>
                <div style="text-align: center; padding: 3rem; color: #9ca3af;">
                    <p>Товары не найдены</p>
                </div>
            <?php endif; ?>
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
</body>
</html>