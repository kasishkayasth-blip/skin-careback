<?php
session_start();
include("connect.php");
include("includes/navbar.php");

// Get order id
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;
$items = [];

if ($order_id) {
    // ✅ payment_status added
    $stmt = $conn->prepare("SELECT id, user_id, full_name, email, phone, address, city, state, pincode, total_amount, status, payment_status, created_at FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) $order = $res->fetch_assoc();
    $stmt->close();

    if ($order) {
        $it = $conn->prepare("SELECT product_name, price, quantity, subtotal FROM order_items WHERE order_id = ?");
        $it->bind_param("i", $order_id);
        $it->execute();
        $it_res = $it->get_result();
        while ($r = $it_res->fetch_assoc()) {
            $items[] = $r;
        }
        $it->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Order Confirmed - DailyGlow</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --green-1: #00B140;
    --green-2: #00FF72;
    --muted: #777;
    --card-bg: #fff;
    --page-bg: #fdfdfd;
    --accent: #00B140;
}
* { box-sizing: border-box; margin:0; padding:0; font-family: 'Cinzel', serif; }
body { background:var(--page-bg); color:#222; min-height:100vh; }
.wrap { width:92%; max-width:1000px; margin:48px auto; }
.hero { text-align:center; margin-bottom:18px; }
.hero h1 { color:var(--green-1); font-family: 'Oswald', sans-serif; font-size:42px; margin-bottom:6px; }
.hero p { color:var(--muted); font-size:15px; }
.card { background:var(--card-bg); border-radius:14px; padding:26px; box-shadow:0 12px 36px rgba(0,0,0,0.06); margin-top:18px; }
.order-top { display:flex; gap:20px; align-items:center; justify-content:space-between; flex-wrap:wrap; }
.order-left { max-width:66%; }
.order-left p { color:#444; margin-top:8px; line-height:1.5; }
.order-right { text-align:right; min-width:200px; }
.order-number { font-size:20px; font-weight:700; color:var(--green-1); }
.order-amount { font-size:18px; margin-top:6px; font-weight:600; }
.status-badge { display:inline-block; padding:6px 10px; background:rgba(0,177,64,0.12); color:var(--green-1); border-radius:8px; font-weight:600; margin-top:8px; }
.items { margin-top:20px; border-top:1px solid #f0f0f0; padding-top:16px; }
.item { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #fafafa; align-items:center; }
.item:last-child { border-bottom:0; }
.item .name { font-weight:600; color:#222; }
.item .meta { color:var(--muted); font-size:14px; }
.summary { display:flex; justify-content:flex-end; margin-top:16px; font-size:16px; gap:18px; }
.summary strong { font-size:18px; }
.next-steps { margin-top:22px; display:grid; grid-template-columns: 1fr 320px; gap:20px; align-items:start; }
.ns-left p { color:#444; line-height:1.6; }
.ns-right { background:#fbfffb; border:1px solid #f0fff0; padding:14px; border-radius:10px; text-align:center; }
.ns-right h4 { color:var(--green-1); margin-bottom:8px; }
.btn { display:inline-block; text-decoration:none; background:var(--green-1); color:#fff; padding:10px 18px; border-radius:10px; margin-top:12px; }
.footer-note { margin-top:20px; text-align:center; color:var(--muted); font-size:14px; }
@media (max-width:860px){
    .order-left{ max-width:100%; }
    .order-right{ text-align:left; min-width:unset; margin-top:12px; }
    .next-steps { grid-template-columns: 1fr; }
    .summary { justify-content:space-between; }
}
</style>
</head>
<body>

<div class="wrap">
<div class="hero">
<h1>Thank you — your DailyGlow order is confirmed!</h1>
<p>Your glowing journey begins now. Below are your order details.</p>
</div>

<div class="card">
<?php if ($order): ?>

<div class="order-top">
<div class="order-left">
<div style="display:flex; align-items:center; gap:12px;">
<div style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,var(--green-1),var(--green-2)); display:flex; align-items:center; justify-content:center; color:#fff; font-size:22px; font-weight:700;">DG</div>
<div>
<div style="font-size:18px; font-weight:700; color:#222;">Thanks, <?php echo htmlspecialchars($order['full_name'] ?: 'Customer'); ?>!</div>
<p style="margin-top:6px; color:#666;">We've received your order and will start preparing it shortly. We'll send updates to <strong><?php echo htmlspecialchars($order['email']); ?></strong>.</p>
</div>
</div>
</div>

<div class="order-right">
<div class="order-number">Order #<?php echo intval($order['id']); ?></div>
<div class="order-amount">₹<?php echo number_format($order['total_amount'],2); ?></div>
<div class="status-badge"><?php echo htmlspecialchars($order['status']); ?></div>
<div style="margin-top:6px; color:var(--muted); font-size:13px;"><?php echo htmlspecialchars($order['created_at']); ?></div>
</div>
</div>

<div class="items">
<?php if (!empty($items)): ?>
<?php foreach ($items as $it): ?>
<div class="item">
<div>
<div class="name"><?php echo htmlspecialchars($it['product_name']); ?></div>
<div class="meta">₹<?php echo number_format($it['price'],2); ?> × <?php echo intval($it['quantity']); ?></div>
</div>
<div style="font-weight:700;">₹<?php echo number_format($it['subtotal'],2); ?></div>
</div>
<?php endforeach; ?>
<?php else: ?>
<p style="color:var(--muted);">Order items not found.</p>
<?php endif; ?>

<div class="summary" style="margin-top:14px;">
<div>Subtotal:</div>
<div><strong>₹<?php echo number_format($order['total_amount'],2); ?></strong></div>
</div>
</div>

<div class="next-steps">
<div class="ns-left">
<h3 style="color:var(--green-1); margin-bottom:10px;">What happens next?</h3>
<p>1. <strong>Order processing:</strong> We pack your items with care and prepare them for dispatch.</p>
<p>2. <strong>Shipping:</strong> Once shipped, you'll receive tracking details via email and SMS.</p>
<p>3. <strong>Delivery:</strong> Expect your package at the address provided.</p>
</div>

<div class="ns-right">
<h4>Order Summary</h4>
<div style="font-size:20px; font-weight:700; margin-top:6px;">₹<?php echo number_format($order['total_amount'],2); ?></div>

<div style="margin-top:8px; color:var(--muted);">
Payment: <strong><?php echo ($order['payment_status'] ?? 'Pending'); ?></strong>
</div>

<?php if(($order['payment_status'] ?? 'Pending') == 'Pending') { ?>
<a class="btn" href="payment.php?order_id=<?php echo $order['id']; ?>">
Pay Now
</a>
<?php } else { ?>
<a class="btn" href="index1.php">
Continue Shopping
</a>
<?php } ?>

</div>
</div>

<div class="footer-note">
<p>— DailyGlow • Glow Every Day ✨ —</p>
</div>

<?php else: ?>
<div style="text-align:center; padding:40px;">
<h2 style="color:#333;">Invalid order</h2>
<p style="color:var(--muted); margin-top:12px;">
We couldn't find the order you were looking for.
<a href="index1.php">Return to shop</a>
</p>
</div>
<?php endif; ?>
</div>
</div>

<?php include("includes/footer.html"); ?>
</body>
</html>