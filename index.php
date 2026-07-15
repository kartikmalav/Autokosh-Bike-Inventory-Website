<?php 
session_start();
include 'includes/config.php'; 
?>
<!DOCTYPE html>
<html>
<head>
<title>Autokosh</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-container">
        <h2 class="logo">Autokosh</h2>

        <!-- SEARCH -->
        <div class="search-bar">
            <form action="shop.php" method="GET">
                <input type="text" name="search" placeholder="Search bikes...">
            </form>
        </div>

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
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- BANNER -->
<div class="banner">
    <h1>Best Bike Deals</h1>
    <p>Explore top bikes at best prices</p>
</div>

<!-- PRODUCTS -->
<div class="container">
    <h2>Featured Bikes</h2>

    <div class="bikes-grid">
    <?php
    $result = mysqli_query($conn,"SELECT * FROM bikes ORDER BY id DESC LIMIT 4");

    if($result && mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="bike-card">
            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" 
                 alt="<?php echo htmlspecialchars($row['name']); ?>">

            <h3><?php echo htmlspecialchars($row['name']); ?></h3>

            <p class="price">₹ <?php echo number_format($row['price'],0); ?></p>

            <?php if(isset($_SESSION['user_id'])): ?>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="bike_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="add_to_cart" value="1" class="btn">
                        Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn login-btn">Login to Buy</a>
            <?php endif; ?>

        </div>
    <?php 
        }
    } else {
        echo "<p>No bikes found</p>";
    }
    ?>
    </div>

    <div style="text-align:center; margin-top:30px;">
        <a href="shop.php" class="btn">View All Bikes</a>
    </div>

</div>

</body>
</html>