<?php
session_start();
include 'includes/config.php';

/* ADMIN SECURITY */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    die("Access Denied - Admin Only");
}

/* FETCH ORDERS WITH BIKE NAMES */
$result = $conn->query("
SELECT 
    o.*, 
    u.username,
    GROUP_CONCAT(b.name SEPARATOR ', ') AS bike_names
FROM orders o
JOIN users u ON o.user_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
LEFT JOIN bikes b ON oi.bike_id = b.id
GROUP BY o.id
ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Orders</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <div class="nav-container">
        <h2 class="logo">Autokosh Admin</h2>
        <div class="nav-links">
            <a href="index.php">View Website</a>
            <a href="admin_orders.php">Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

<div class="container">
    <h1>All Orders</h1>

    <?php if($result->num_rows > 0): ?>

        <table class="admin-table">

            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Bikes</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Update</th>
                <th>View</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>

            <tr>
                <td>#<?php echo $row['id']; ?></td>

                <td><?php echo $row['username']; ?></td>

                <td><?php echo $row['bike_names']; ?></td>

                <td>₹<?php echo number_format($row['total_amount'],0); ?></td>

                <td>
                    <span class="status <?php echo strtolower($row['payment_status']); ?>">
                        <?php echo $row['payment_status']; ?>
                    </span>
                </td>

                <td>
                    <span class="status <?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>

                <td>
                    <form method="POST" action="update_status.php">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

                        <select name="status">
                            <option <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                            <option <?php if($row['status']=='Processing') echo 'selected'; ?>>Processing</option>
                            <option <?php if($row['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                            <option <?php if($row['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                            <option <?php if($row['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>

                        <button class="btn">Update</button>
                    </form>
                </td>

                <td>
                    <a href="admin_order_details.php?id=<?php echo $row['id']; ?>" class="btn">
                        View
                    </a>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>

    <?php else: ?>

        <p>No orders found</p>

    <?php endif; ?>

</div>

</body>
</html>