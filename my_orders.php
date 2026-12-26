
<?php
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, total, status, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY id DESC"
);

$stmt->execute([$_SESSION["user_id"]]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>My Orders</h1>

    <?php if (empty($orders)): ?>
        <p>You have no orders yet.</p>
    <?php else: ?>

        <?php foreach ($orders as $order): ?>
            <div>
                <h3>Order #<?= $order["id"] ?></h3>
                <p>Total: <?= number_format($order["total"], 2) ?></p>
                <p>Status: <?= htmlspecialchars($order["status"]) ?></p>
                <p>Date: <?= htmlspecialchars($order["created_at"]) ?></p>
            </div>
            <hr>
        <?php endforeach; ?>

    <?php endif; ?>

    <p><a href="menu.php">Order More Food</a></p>
    <p><a href="index.php">Home</a></p>
</div>

</body>
</html>
