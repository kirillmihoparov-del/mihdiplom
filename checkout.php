<?php
require_once 'db_connect.php';
requireLogin();

$db = getDB();
$user_id = $_SESSION['user_id'];

// Получаем корзину
$stmt = $db->prepare("
    SELECT c.*, p.name, p.price 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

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
    <title>Оформление заказа - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .checkout-container { max-width: 1000px; margin: 0 auto; padding: 3rem 1rem; display: grid; grid-template-columns: 1fr 350px; gap: 2rem; }
        .checkout-form { background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; padding: 1.5rem; }
        .order-summary { background: rgba(31, 41, 55, 0.5); border-radius: 0.75rem; padding: 1.5rem; height: fit-content; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; color: #d1d5db; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.75rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white; }
        .form-group input:focus { outline: none; border-color: #ea580c; }
        .order-item { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #374151; }
        .order-total { margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #ea580c; display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700; color: white; }
        .submit-btn { width: 100%; padding: 0.75rem; background: #ea580c; color: white; border: none; border-radius: 0.5rem; font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 1rem; }
        .submit-btn:hover { background: #c2410c; }
        @media (max-width: 768px) { .checkout-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="checkout-form">
            <h2 style="color: white; margin-bottom: 1.5rem;">Данные для доставки</h2>
            <form action="checkout_process.php" method="POST">
                <div class="form-group">
                    <label>ФИО получателя</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo $_SESSION['username']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Адрес доставки</label>
                    <textarea name="address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Способ оплаты</label>
                    <select name="payment_method" style="width: 100%; padding: 0.75rem; background: rgba(55, 65, 81, 0.5); border: 1px solid #4b5563; border-radius: 0.5rem; color: white;">
                        <option value="card">Банковская карта</option>
                        <option value="qiwi">QIWI</option>
                        <option value="yoomoney">ЮMoney</option>
                    </select>
                </div>
                <button type="submit" class="submit-btn">Подтвердить заказ</button>
            </form>
        </div>
        
        <div class="order-summary">
            <h3 style="color: white; margin-bottom: 1rem;">Ваш заказ</h3>
            <?php foreach ($cart_items as $item): ?>
            <div class="order-item">
                <span style="color: #d1d5db;"><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                <span style="color: white;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
            </div>
            <?php endforeach; ?>
            <div class="order-total">
                <span>Итого:</span>
                <span style="color: #ea580c;">$<?php echo number_format($total, 2); ?></span>
            </div>
        </div>
    </div>
</body>
</html>