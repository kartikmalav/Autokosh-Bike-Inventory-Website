<?php
session_start();
include 'includes/config.php';

$error = '';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$cart_items = $conn->query("
SELECT c.*, b.name, b.price, b.id as bike_id
FROM cart c 
JOIN bikes b ON c.bike_id = b.id 
WHERE c.user_id = $user_id
");

$total = 0;
$cart_data = [];

while($item = $cart_items->fetch_assoc()){
    $total += $item['price'] * $item['quantity'];
    $cart_data[] = $item;
}

if(isset($_POST['place_order'])){

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if(empty($name) || empty($phone) || empty($address)){
        $error = "Please fill all fields!";
    }

    elseif(!preg_match("/^[a-zA-Z ]+$/", $name)){
        $error = "Name should contain only letters!";
    }

    elseif(!preg_match("/^[0-9]{10}$/", $phone)){
        $error = "Phone number must be 10 digits!";
    }

    else {

        $_SESSION['checkout_name'] = $name;
        $_SESSION['checkout_phone'] = $phone;
        $_SESSION['checkout_address'] = $address;
        $_SESSION['total_amount'] = $total;

        $stmt = $conn->prepare("
            INSERT INTO orders (user_id, total_amount, address, phone, status) 
            VALUES (?, ?, ?, ?, 'Pending')
        ");
        $stmt->bind_param("idss", $user_id, $total, $address, $phone);
        $stmt->execute();

        $order_id = $stmt->insert_id;
        $_SESSION['last_order_id'] = $order_id;

        foreach($cart_data as $item){
            $stmt2 = $conn->prepare("
                INSERT INTO order_items (order_id, bike_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            $stmt2->bind_param(
                "iiid",
                $order_id,
                $item['bike_id'],
                $item['quantity'],
                $item['price']
            );
            $stmt2->execute();
        }

        header("Location: payment.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - Autokosh</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="navbar">
    <div class="nav-container">
        <div class="logo"><h2>Autokosh</h2></div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="cart.php">Cart</a>

            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="admin_orders.php">Admin Panel</a>
            <?php endif; ?>

            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="my_orders.php">My Orders</a>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container">
    <h1>Checkout</h1>

    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if($total == 0): ?>
        <p>Your cart is empty. <a href="shop.php">Shop now</a></p>
    <?php else: ?>

    <form method="POST" class="checkout-form">

        <input 
            type="text" 
            name="name" 
            placeholder="Full Name"
            pattern="[A-Za-z ]+"
            title="Only letters allowed"
            required
        >

        <input 
            type="tel" 
            name="phone" 
            placeholder="Phone Number"
            pattern="[0-9]{10}"
            maxlength="10"
            title="Enter 10 digit mobile number"
            required
        >

        <textarea 
            name="address" 
            placeholder="Delivery Address"
            minlength="10"
            required
        ></textarea>

        <h3>Total: ₹ <?php echo number_format($total, 0); ?></h3>

        <button type="submit" name="place_order" class="btn">
            Proceed to Payment
        </button>

    </form>

    <?php endif; ?>

    <a href="cart.php" class="btn-secondary">Back to Cart</a>
</div>

</body>
</html>