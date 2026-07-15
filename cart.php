<?php
session_start();
include 'includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ADD TO CART */
if(isset($_POST['add_to_cart'])){
    $bike_id = $_POST['bike_id'];

    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND bike_id=?");
    $check->bind_param("ii", $user_id, $bike_id);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $new_qty = $row['quantity'] + 1;

        $update = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
        $update->bind_param("ii", $new_qty, $row['id']);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, bike_id, quantity) VALUES (?, ?, 1)");
        $insert->bind_param("ii", $user_id, $bike_id);
        $insert->execute();
    }
}

/* REMOVE ITEM */
if(isset($_POST['remove_item'])){
    $cart_id = $_POST['cart_id'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
}

/* FETCH CART */
$stmt = $conn->prepare("
SELECT c.id, c.quantity, b.name, b.price, b.image 
FROM cart c 
JOIN bikes b ON c.bike_id = b.id 
WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart - Autokosh</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-container">
        <h2 class="logo">Autokosh</h2>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>

            <!-- ADMIN ONLY -->
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="admin_orders.php">Admin Panel</a>
            <?php endif; ?>

            <a href="my_orders.php">My Orders</a>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

<!-- CART -->
<div class="container">
    <h1>Your Cart</h1>

    <?php if($cart_items->num_rows > 0): ?>
        <div class="cart-items">

            <?php while($item = $cart_items->fetch_assoc()): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>

            <div class="cart-item">
                <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">

                <div class="item-info">
                    <h3><?php echo $item['name']; ?></h3>
                    <p>₹<?php echo number_format($item['price'],0); ?> × <?php echo $item['quantity']; ?></p>
                </div>

                <div class="item-total">
                    ₹<?php echo number_format($subtotal,0); ?>
                </div>

                <form method="POST">
                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                    <button name="remove_item" class="btn-remove">Remove</button>
                </form>
            </div>

            <?php endwhile; ?>

        </div>

        <div class="cart-total">
            <h2>Total: ₹<?php echo number_format($total,0); ?></h2>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>

    <?php else: ?>

        <p>Your cart is empty. <a href="shop.php">Continue Shopping</a></p>

    <?php endif; ?>

</div>

</body>
</html>