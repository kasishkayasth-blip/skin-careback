<?php
$order_id = intval($_GET['order_id'] ?? 0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Successful</title>
<style>
body{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:Arial;
}
.card{
    text-align:center;
}
.tick{
    font-size:60px;
    color:#00B140;
}
</style>
</head>
<body>

<div class="card">
<div class="tick">✔</div>
<h2>Payment Successful!</h2>
<p>Your order #<?php echo $order_id; ?> is confirmed.</p>
<a href="index1.php">Continue Shopping</a>
</div>

</body>
</html>