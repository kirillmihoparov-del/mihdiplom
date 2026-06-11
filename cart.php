<?php
require_once 'db_connect.php';
requireLogin();

$db = getDB();
$user_id = $_SESSION['user_id'];

// Получаем корзину
$stmt = $db->prepare("
    SELECT c.*, p.name, p.price, p.image_url, p.quality 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .cart-container { max-width: 1200px; margin: 0 auto; padding: 3rem 1rem; }
        .cart-table { width: 100%; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; overflow: hidden; }
        .cart-table th, .cart-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #374151; }
        .cart-table th { color: #9ca3af; font-weight: 500; background: rgba(55, 65, 81, 0.3); }
        .cart-product { display: flex; align-items: center; gap: 1rem; }
        .cart-product img { width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem; }
        .cart-total { text-align: right; margin-top: 2rem; padding: 1rem; background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; }
        .cart-total h3 { color: white; margin-bottom: 0.5rem; }
        .cart-total .price { color: #ea580c; font-size: 1.5rem; font-weight: 700; }
        .checkout-btn { background: #ea580c; color: white; padding: 0.75rem 2rem; border: none; border-radius: 0.5rem; font-size: 1rem; cursor: pointer; margin-top: 1rem; }
        .checkout-btn:hover { background: #c2410c; }
        .empty-cart { text-align: center; padding: 4rem; color: #9ca3af; }
        .quantity-input { width: 60px; padding: 0.25rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.375rem; color: white; text-align: center; }
        .remove-btn { color: #dc2626; background: none; border: none; cursor: pointer; }
        .remove-btn:hover { color: #ef4444; }
    </style>
</head>
<body>
    <div class="cart-container">
        <div class="section-header">
            <h2 class="section-title">Корзина</h2>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <svg width="80" height="80" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-bottom: 1rem; color: #4b5563;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3"></path>
                </svg>
                <h3>Корзина пуста</h3>
                <p>Добавьте товары в корзину, чтобы продолжить</p>
                <a href="catalog.php" class="btn-primary" style="display: inline-block; margin-top: 1rem;">Перейти в магазин</a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td>
                            <div class="cart-product">
                                <img src="<?php echo $item['image_url']; ?>">
                                <div>
                                    <div style="color: white; font-weight: 500;"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div style="color: #9ca3af; font-size: 0.875rem;"><?php echo $item['quality']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="color: white;">$<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form action="update_cart.php" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td style="color: #ea580c; font-weight: 600;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                            <form action="remove_from_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <button type="submit" class="remove-btn">✕</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-total">
                <h3>Итого к оплате:</h3>
                <div class="price">$<?php echo number_format($total, 2); ?></div>
                <form action="checkout.php" method="POST">
                    <button type="submit" class="checkout-btn">Оформить заказ</button>
                </form>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="catalog.php" style="color: #ea580c; text-decoration: none;">← Продолжить покупки</a>
        </div>
    </div>
</body>
</html>