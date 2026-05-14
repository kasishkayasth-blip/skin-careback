<?php
session_start();
include("connect.php");

$order_id = intval($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Invalid Order ID");
}

/* Fetch order and user details */
$stmt = $conn->prepare("SELECT total_amount, payment_status, full_name, email, phone FROM orders WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Invalid Order");
}

/* Prevent duplicate payment */
if ($order['payment_status'] === 'Paid') {
    header("Location: payment_success.php?order_id=" . $order_id);
    exit;
}

$amount = $order['total_amount'];
$razorpay_key = "rzp_test_SXlRcmQF8KzfXW"; // FIXME: Replace with your actual Razorpay Key ID
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Secure Payment - DailyGlow</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Cinzel', serif; }
        body { background:#fdfdfd; display:flex; justify-content:center; align-items:center; min-height:100vh; color:#333; }
        .payment-card { background:#fff; padding:40px; border-radius:20px; box-shadow:0 15px 35px rgba(0,0,0,0.1); text-align:center; width:100%; max-width:400px; border: 1px solid #eee; }
        .logo { width:180px; margin-bottom:20px; }
        h2 { font-size:24px; color:#00B140; margin-bottom:10px; }
        .amount { font-size:32px; font-weight:bold; color:#333; margin:20px 0; }
        .amount span { font-size:18px; color:#777; vertical-align: middle; margin-right: 5px; }
        .pay-button { display:block; width:100%; padding:15px; background:#00B140; color:#fff; border:none; border-radius:12px; cursor:pointer; font-size:18px; font-weight:bold; transition: background 0.3s ease; }
        .pay-button:hover { background:#008c33; }
        .order-info { margin-bottom: 20px; font-size: 14px; color: #666; }
        .footer-note { margin-top: 25px; font-size: 12px; color: #999; }
    </style>
</head>
<body>

<div class="payment-card">
    <img src="images/logo.png" alt="DailyGlow Logo" class="logo" onerror="this.src='https://via.placeholder.com/180x60?text=DailyGlow'">
    <h2>Complete Your Payment</h2>
    <p class="order-info">Order ID: #<?php echo $order_id; ?></p>
    
    <div class="amount"><span>₹</span><?php echo number_format($amount, 2); ?></div>

    <button id="rzp-button1" class="pay-button">Pay with Razorpay</button>

    <div class="footer-note">Securely processed by Razorpay. All transactions are encrypted.</div>
</div>

<!-- Razorpay Checkout script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "<?php echo $razorpay_key; ?>", 
    "amount": "<?php echo ($amount * 100); ?>", 
    "currency": "INR",
    "name": "DailyGlow",
    "description": "Payment for Order #<?php echo $order_id; ?>",
    "image": "images/logo.png",
    "handler": function (response){
        // Success handler
        // Redirect to verify_payment.php with the payment details
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'verify_payment.php';

        const fields = {
            'order_id': '<?php echo $order_id; ?>',
            'razorpay_payment_id': response.razorpay_payment_id,
            'razorpay_order_id': response.razorpay_order_id || '',
            'razorpay_signature': response.razorpay_signature || ''
        };

        for (const key in fields) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    },
    "prefill": {
        "name": "<?php echo $order['full_name']; ?>",
        "email": "<?php echo $order['email']; ?>",
        "contact": "<?php echo $order['phone']; ?>"
    },
    "theme": {
        "color": "#00B140"
    }
};
var rzp1 = new Razorpay(options);
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>

</body>
</html>