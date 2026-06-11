<?php
require_once 'db_connect.php';
requireAdmin();

$db = getDB();
$message = '';

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = 'Товар удалён';
    } elseif (isset($_POST['save'])) {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'];
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $quality = $_POST['quality'];
        $in_stock = isset($_POST['in_stock']) ? 1 : 0;
        $is_hit = isset($_POST['is_hit']) ? 1 : 0;
        $image_url = $_POST['image_url'];
        
        if ($id > 0) {
            $stmt = $db->prepare("UPDATE products SET name=?, price=?, category_id=?, quality=?, in_stock=?, is_hit=?, image_url=? WHERE id=?");
            $stmt->execute([$name, $price, $category_id, $quality, $in_stock, $is_hit, $image_url, $id]);
            $message = 'Товар обновлён';
        } else {
            $slug = strtolower(str_replace(' ', '-', $name));
            $stmt = $db->prepare("INSERT INTO products (name, slug, price, category_id, quality, in_stock, is_hit, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $price, $category_id, $quality, $in_stock, $is_hit, $image_url]);
            $message = 'Товар добавлен';
        }
    }
}

// Получаем товары
$products = $db->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.id DESC
")->fetchAll();

$categories = $db->query("SELECT * FROM categories ORDER BY sort_order")->fetchAll();

$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 260px; background: rgba(31, 41, 55, 0.95); border-right: 1px solid #374151; padding: 2rem 1rem; }
        .admin-sidebar a { display: block; padding: 0.75rem 1rem; color: #d1d5db; text-decoration: none; border-radius: 0.5rem; margin-bottom: 0.5rem; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(234, 88, 12, 0.2); color: #ea580c; }
        .admin-content { flex: 1; padding: 2rem; }
        .products-table { width: 100%; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; overflow: hidden; }
        .products-table th, .products-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #374151; }
        .products-table th { color: #9ca3af; background: rgba(55, 65, 81, 0.3); }
        .form-card { background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; color: #d1d5db; margin-bottom: 0.5rem; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white; }
        .checkbox-group { display: flex; gap: 1rem; align-items: center; }
        .checkbox-group label { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
        .btn { padding: 0.5rem 1rem; border-radius: 0.5rem; cursor: pointer; border: none; }
        .btn-primary { background: #ea580c; color: white; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-secondary { background: #374151; color: white; }
        .message { padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #6ee7b7; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h3 style="color: white;">CS2 ARENA</h3>
            <a href="admin.php">📊 Главная</a>
            <a href="admin_products.php" class="active">🛒 Товары</a>
            <a href="admin_orders.php">📦 Заказы</a>
            <a href="admin_teams.php">🏆 Команды</a>
            <a href="admin_matches.php">⚔️ Матчи</a>
            <a href="admin_users.php">👥 Пользователи</a>
            <a href="admin_tournaments.php">🏟️ Турниры</a>
            <a href="admin_news.php">📰 Новости</a>
            <hr style="border-color: #374151; margin: 1rem 0;">
            <a href="index.php">🔙 На сайт</a>
        </div>
        <div class="admin-content">
            <h1 style="color: white; margin-bottom: 1.5rem;">Управление товарами</h1>
            
            <?php if ($message): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="form-card">
                <h3 style="color: white; margin-bottom: 1rem;"><?php echo $edit_product ? 'Редактировать товар' : 'Добавить товар'; ?></h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $edit_product['id'] ?? 0; ?>">
                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Цена ($)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Категория</label>
                        <select name="category_id">
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_product['category_id'] ?? 0) == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Качество</label>
                        <input type="text" name="quality" value="<?php echo htmlspecialchars($edit_product['quality'] ?? ''); ?>" placeholder="Factory New / Minimal Wear / Field-Tested">
                    </div>
                    <div class="form-group">
                        <label>URL изображения</label>
                        <input type="url" name="image_url" value="<?php echo htmlspecialchars($edit_product['image_url'] ?? ''); ?>" placeholder="https://...">
                    </div>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="in_stock" <?php echo ($edit_product['in_stock'] ?? 1) ? 'checked' : ''; ?>> В наличии</label>
                        <label><input type="checkbox" name="is_hit" <?php echo ($edit_product['is_hit'] ?? 0) ? 'checked' : ''; ?>> Хит продаж</label>
                    </div>
                    <button type="submit" name="save" class="btn btn-primary">Сохранить</button>
                    <?php if ($edit_product): ?>
                        <a href="admin_products.php" class="btn btn-secondary">Отмена</a>
                    <?php endif; ?>
                </form>
            </div>

            <table class="products-table">
                <thead>
                    <tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Качество</th><th>Хит</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td style="color: white;"><?php echo $product['id']; ?></td>
                        <td style="color: white;"><?php echo htmlspecialchars($product['name']); ?></td>
                        <td style="color: #9ca3af;"><?php echo htmlspecialchars($product['category_name'] ?? '-'); ?></td>
                        <td style="color: #ea580c;">$<?php echo number_format($product['price'], 2); ?></td>
                        <td style="color: #9ca3af;"><?php echo $product['quality']; ?></td>
                        <td><?php echo $product['is_hit'] ? '✅' : '❌'; ?></td>
                        <td>
                            <a href="?edit=<?php echo $product['id']; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.5rem;">✏️</a>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить товар?')">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button type="submit" name="delete" class="btn btn-danger" style="padding: 0.25rem 0.5rem;">🗑️</button>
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