
<?php
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit;
}

$quantities = $_POST["quantities"] ?? [];

try {
    $pdo->beginTransaction();

    $selectedItems = [];
    $total = 0;

    $stmt = $pdo->prepare(
        "SELECT id, name, price FROM menu_items
         WHERE id = ? AND availability = 1"
    );

    foreach ($quantities as $itemId => $quantity) {
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

        if ($quantity === false || $quantity < 0 || $quantity > 20) {
            throw new Exception("Invalid quantity.");
        }

        if ($quantity === 0) {
            continue;
        }

        $stmt->execute([(int)$itemId]);
        $item = $stmt->fetch();

        if (!$item) {
            throw new Exception("Invalid menu item.");
        }

        $subtotal = $item["price"] * $quantity;
        $total += $subtotal;

        $selectedItems[] = [
            "id" => $item["id"],
            "quantity" => $quantity,
            "price" => $item["price"]
        ];
    }

    if (empty($selectedItems)) {
        throw new Exception("Please select at least one item.");
    }

    $orderStmt = $pdo->prepare(
        "INSERT INTO orders (user_id, total)
         VALUES (?, ?)"
    );

    $orderStmt->execute([$_SESSION["user_id"], $total]);

    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items
         (order_id, item_id, quantity, unit_price)
         VALUES (?, ?, ?, ?)"
    );

    foreach ($selectedItems as $item) {
        $itemStmt->execute([
            $orderId,
            $item["id"],
            $item["quantity"],
            $item["price"]
        ]);
    }

    $pdo->commit();

    $message = "Your order has been placed successfully!";
    $success = true;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $message = $e->getMessage();
    $success = false;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Order Result</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <?php if ($success): ?>
        <h2>Total: <?= number_format($total, 2) ?></h2>
    <?php endif; ?>

    <p><a href="menu.php">Back to Menu</a></p>
    <p><a href="index.php">Home</a></p>
</div>

</body>
</html>
