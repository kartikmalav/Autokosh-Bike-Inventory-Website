<?php
session_start();
include 'includes/config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if($search){
    $stmt = $conn->prepare("SELECT * FROM bikes WHERE name LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $bikes = $stmt->get_result();
} else {
    $bikes = $conn->query("SELECT * FROM bikes ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Shop - Autokosh</title>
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

            <!-- USER -->
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="my_orders.php">My Orders</a>
                <a href="cart.php">Cart</a>
                <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="container">

    <div class="shop-header">
        <h1>All Bikes</h1>

        <form method="GET">
            <input type="text" name="search" placeholder="Search bikes..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <div class="bikes-grid">

        <?php if($bikes && $bikes->num_rows > 0): ?>
        
            <?php while($bike = $bikes->fetch_assoc()): ?>

            <div class="bike-card">
                <img src="images/<?php echo htmlspecialchars($bike['image']); ?>" 
                     alt="<?php echo htmlspecialchars($bike['name']); ?>">

                <h3><?php echo htmlspecialchars($bike['name']); ?></h3>

                <p class="price">₹ <?php echo number_format($bike['price'],0); ?></p>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="bike_id" value="<?php echo $bike['id']; ?>">
                        <button type="submit" name="add_to_cart" value="1" class="btn">
                            Add to Cart
                        </button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="btn login-btn">Login to Buy</a>
                <?php endif; ?>
            </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No bikes found.</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>