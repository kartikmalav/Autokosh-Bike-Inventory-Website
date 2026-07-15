<?php
session_start();
include '../includes/config.php';

if($_POST){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("INSERT INTO bikes (name, price, image, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $name, $price, $image, $description);
    $stmt->execute();
    
    header("Location: manage_bikes.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Bike - Autokosh Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Add New Bike</h1>
        <form method="POST" class="admin-form">
            <input type="text" name="name" placeholder="Bike Name" required>
            <input type="number" name="price" placeholder="Price" step="0.01" required>
            <input type="text" name="image" placeholder="Image Filename (e.g. bike1.jpg)" required>
            <textarea name="description" placeholder="Description"></textarea>
            <button type="submit" class="btn">Add Bike</button>
        </form>
        <a href="manage_bikes.php" class="btn-secondary">View Bikes</a>
    </div>
</body>
</html>