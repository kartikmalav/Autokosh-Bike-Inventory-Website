<?php
session_start();
include 'includes/config.php';

$user_id = $_SESSION['user_id'];

$total = $_SESSION['total_amount'];

$conn->query("INSERT INTO orders (user_id, total_amount, payment_status) 
VALUES ($user_id, $total, 'Paid')");

$conn->query("DELETE FROM cart WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Success</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Order Placed Successfully 🎉</h2>
    <a href="index.php" class="btn">Go Home</a>
</div>

</body>
</html>