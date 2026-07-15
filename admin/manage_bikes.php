<?php
include '../includes/config.php';

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM bikes WHERE id=$id");
    header("Location: manage_bikes.php");
    exit();
}

$bikes = $conn->query("SELECT * FROM bikes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bikes - Autokosh Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <h1>Manage Bikes</h1>
            <a href="add_bike.php" class="btn">Add New Bike</a>
        </div>

        <div class="bikes-grid">
            <?php while($bike = $bikes->fetch_assoc()): ?>
            <div class="bike-card admin-card">
                <img src="../images/<?php echo $bike['image']; ?>" alt="<?php echo $bike['name']; ?>">
                <h3><?php echo $bike['name']; ?></h3>
                <div class="price">₹<?php echo number_format($bike['price'], 0); ?></div>
                <><?php echo substr($bike['description'], 0, 100); ?>...</                <div class="admin-actions">
                    <a href="edit_bike.php?id=<?php echo $bike['id']; ?>" class="btn">Edit</a>
                    <a href="?delete=<?php echo $bike['id']; ?>" class="btn-remove" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>