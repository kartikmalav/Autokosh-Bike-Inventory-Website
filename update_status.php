<?php
include 'includes/config.php';

$order_id = $_POST['order_id'];
$status = $_POST['status'];

$conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");

header("Location: admin_orders.php");
exit();
?>