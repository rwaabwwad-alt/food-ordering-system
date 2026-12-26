
<?php
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query(
    "SELECT * FROM menu_items WHERE availability = 1"
);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Food Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Food Menu</h1>
    <p>Select your favorite food</p>

    <form method="POST" action="place_order.php">

        <?php foreach ($items as $item): ?>
            <div>
                <h3><?= htmlspecialchars($item["name"]) ?></h3>
                <p><?= htmlspecialchars($item["description"]) ?></p>
                <p>Price: <?= number_format($item["price"], 2) ?></p>

                <label>Quantity:</label>
                <input
                    type="number"
                    name="quantities[<?= $item["id"] ?>]"
                    min="0"
                    max="20"
                    value="0"
                >
            </div>
            <hr>
        <?php endforeach; ?>

        <button type="submit">Place Order</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
</div>

</body>
</html>
