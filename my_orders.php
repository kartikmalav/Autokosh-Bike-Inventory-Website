<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
SELECT * FROM orders 
WHERE user_id = $user_id 
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders - Autokosh</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <div class="nav-container">
        <h2 class="logo">Autokosh</h2>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="cart.php">Cart</a>
            <a href="my_orders.php">My Orders</a>
                        <a href="logout.php">Logout</a>

        </div>
    </div>
</div>

<div class="container">
    <h1>My Orders</h1>

    <?php if($result->num_rows > 0): ?>
        
        <?php while($row = $result->fetch_assoc()): ?>

        <div class="order-card">

            <!-- HEADER -->
            <div class="order-header">
                <span>Order #<?php echo $row['id']; ?></span>
                <span class="status <?php echo strtolower($row['status']); ?>">
                    <?php echo $row['status']; ?>
                </span>
            </div>

            <!-- BODY -->
            <div class="order-body">
                <p><b>Total:</b> ₹<?php echo number_format($row['total_amount'],0); ?></p>
                <p><b>Payment:</b> <?php echo $row['payment_status']; ?></p>
                <p><b>Address:</b> <?php echo $row['address']; ?></p>
            </div>

            <!-- PROGRESS BAR -->
            <div class="progress-bar">
                <div class="step <?php if($row['status']!='Pending') echo 'active'; ?>">Processing</div>
                <div class="step <?php if($row['status']=='Shipped' || $row['status']=='Delivered') echo 'active'; ?>">Shipped</div>
                <div class="step <?php if($row['status']=='Delivered') echo 'active'; ?>">Delivered</div>
            </div>

            <!-- CANCEL BUTTON -->
            <?php if($row['status'] == 'Pending' || $row['status'] == 'Processing'): ?>
            <form method="POST" action="cancel_order.php">
                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                <button class="btn-remove">Cancel Order</button>
            </form>
            <?php endif; ?>

        </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No orders found. <a href="shop.php">Shop Now</a></p>

    <?php endif; ?>
</div>

</body>
</html>