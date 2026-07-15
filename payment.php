<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id']) || !isset($_SESSION['last_order_id'])){
    header("Location: shop.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_SESSION['last_order_id'];

$message = '';

/* PAYMENT PROCESS */
if(isset($_POST['pay_now'])){

    $payment_method = $_POST['payment_method'];

    // ✅ PAYMENT STATUS LOGIC
    if($payment_method == "COD"){
        $payment_status = "Pending";
    } else {
        $payment_status = "Paid";
    }

    // ✅ ORDER UPDATE
    $stmt = $conn->prepare("
        UPDATE orders 
        SET payment_status=?, status='Processing' 
        WHERE id=? AND user_id=?
    ");
    $stmt->bind_param("sii", $payment_status, $order_id, $user_id);
    $stmt->execute();

    // ✅ CART CLEAR
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $message = "Payment successful! Your order is confirmed.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment - Autokosh</title>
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

            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="my_orders.php">My Orders</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container">
    <h1>Payment</h1>

    <?php if($message): ?>
        <div class="success"><?php echo $message; ?></div>
        <a href="my_orders.php" class="btn">Track Order</a>
    <?php else: ?>

    <form method="POST" class="checkout-form">

        <h3>Select Payment Method</h3>

        <label>
            <input type="radio" name="payment_method" value="UPI" required>
            UPI
        </label><br><br>

        <label>
            <input type="radio" name="payment_method" value="Card">
            Debit/Credit Card
        </label><br><br>

        <label>
            <input type="radio" name="payment_method" value="COD">
            Cash on Delivery
        </label><br><br>

        <button type="submit" name="pay_now" class="btn">
            Pay Now
        </button>

    </form>

    <?php endif; ?>
</div>

</body>
</html>