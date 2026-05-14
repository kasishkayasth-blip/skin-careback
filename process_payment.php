<?php
include("connect.php");

$order_id = intval($_POST['order_id']);
$method = $_POST['method'] ?? 'UPI';

$conn->query("UPDATE orders 
SET payment_status='Paid',
    status='Processing',
    payment_method='$method'
WHERE id='$order_id'");

header("Location: payment_success.php?order_id=".$order_id);
exit;