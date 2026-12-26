
<?php
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Food Ordering System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container home">
    <h1>Food Ordering System</h1>

    <h2>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</h2>

    <p>You have successfully logged in.</p>

    <a href="menu.php">View Menu</a>
    <br><br>
    <a href="my_orders.php">My Orders</a>

    <br><br>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>
