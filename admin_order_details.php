<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    die("Access Denied");
}

if(!isset($_GET['id'])){
    die("Invalid Order");
}

$order_id = $_GET['id'];

/* ORDER INFO */
$order = $conn->query("
SELECT o.*, u.username 
FROM orders o
JOIN users u ON o.user_id = u.id
WHERE o.id = $order_id
")->fetch_assoc();

/* ORDER ITEMS */
$items = $conn->query("
SELECT oi.*, b.name, b.image 
FROM order_items oi
JOIN bikes b ON oi.bike_id = b.id
WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>Order #<?php echo $order_id; ?></h1>

    <p><strong>User:</strong> <?php echo $order['username']; ?></p>
    <p><strong>Total:</strong> ₹<?php echo $order['total_amount']; ?></p>
    <p><strong>Status:</strong> <?php echo $order['status']; ?></p>

    <h2>Ordered Bikes</h2>

    <?php while($item = $items->fetch_assoc()): ?>

        <div class="cart-item">
            <img src="images/<?php echo $item['image']; ?>">

            <div class="item-info">
                <h3><?php echo $item['name']; ?></h3>
                <p>Qty: <?php echo $item['quantity']; ?></p>
                <p>Price: ₹<?php echo $item['price']; ?></p>
            </div>
        </div>

    <?php endwhile; ?>

    <a href="admin_orders.php" class="btn">Back</a>
</div>

</body>
</html>