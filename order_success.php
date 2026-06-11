<?php
require_once 'db_connect.php';
requireLogin();

$order_id = $_GET['order_id'] ?? 0;

$db = getDB();
$stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ оформлен - CS2 Arena</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .success-container {
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 1rem;
        }
        .success-card {
            background: rgba(31, 41, 55, 0.5);
            border-radius: 1rem;
            padding: 3rem;
            max-width: 500px;
        }
        .check-icon {
            width: 80px;
            height: 80px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .order-number {
            background: rgba(55, 65, 81, 0.5);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            display: inline-block;
            margin: 1rem 0;
            font-family: monospace;
            font-size: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-card">
            <div class="check-icon">
                <svg width="40" height="40" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 style="color: white;">Заказ успешно оформлен!</h2>
            <p style="color: #9ca3af;">Номер вашего заказа:</p>
            <div class="order-number"><?php echo htmlspecialchars($order['order_number']); ?></div>
            <p style="color: #9ca3af;">Сумма заказа: <strong style="color: #ea580c;">$<?php echo number_format($order['total_amount'], 2); ?></strong></p>
            <p style="color: #6b7280; margin-top: 1rem;">Статус: <span style="color: #f59e0b;"><?php echo $order['status']; ?></span></p>
            <div style="margin-top: 2rem;">
                <a href="index.php" class="btn-primary" style="display: inline-block;">На главную</a>
                <a href="catalog.php" class="btn-secondary" style="display: inline-block;">Продолжить покупки</a>
            </div>
        </div>
    </div>
</body>
</html>