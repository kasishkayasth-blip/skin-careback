<?php
session_start();
include("connect.php");
include("includes/user_auth.php"); // Ensure user is logged in
include("includes/navbar.php");

// secure the page
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if (!$user_id) {
    header("Location: signin1.php");
    exit;
}

// Fetch user orders
$orders = [];
$stmt = $conn->prepare("SELECT id, total_amount, status, payment_status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    // For each order, fetch items
    $order_id = $row['id'];
    $items = [];
    $item_stmt = $conn->prepare("SELECT oi.*, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $item_stmt->bind_param("i", $order_id);
    $item_stmt->execute();
    $item_res = $item_stmt->get_result();
    while($item = $item_res->fetch_assoc()){
        $items[] = $item;
    }
    $item_stmt->close();
    
    $row['items'] = $items;
    $orders[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Your Orders - DailyGlow</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --green-1: #00B140;
    --green-2: #008c33;
    --muted: #777;
    --card-bg: #fff;
    --page-bg: #f5f7fa;
    --border-color: #ddd;
}
* { box-sizing: border-box; margin:0; padding:0; font-family: 'Cinzel', serif; }
body { background:var(--page-bg); color:#333; min-height:100vh; }
.container { width:92%; max-width:1000px; margin: 40px auto 80px; }
.page-title { color:var(--green-1); font-size:32px; margin-bottom: 30px; font-weight: 700; letter-spacing: 1px;}

.order-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    margin-bottom: 30px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.order-header {
    background-color: #f6f6f6;
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--border-color);
    flex-wrap: wrap;
    gap: 15px;
}

.header-info {
    display: flex;
    gap: 40px;
}

.info-block span {
    display: block;
    font-size: 12px;
    color: var(--muted);
    text-transform: uppercase;
    font-weight: 600;
}

.info-block p {
    font-size: 15px;
    font-weight: 600;
}

.order-id-block {
    text-align: right;
}

.order-body {
    padding: 25px;
}

.order-status-banner {
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 700;
    color: #333;
}

.product-item {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.product-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.product-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 5px;
    border: 1px solid #eee;
}

.product-details {
    flex: 1;
}

.product-details h4 {
    font-size: 18px;
    color: var(--green-1);
    margin-bottom: 8px;
}

.product-details p {
    font-size: 14px;
    color: var(--muted);
}

.order-footer {
    padding: 0 25px 20px;
    display: flex;
    justify-content: flex-end;
}

.btn-action {
    padding: 8px 20px;
    background: #fff;
    border: 1px solid var(--green-1);
    color: var(--green-1);
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-action:hover {
    background: var(--green-1);
    color: #fff;
}

.empty-state { text-align:center; padding: 50px; background:var(--card-bg); border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.05); }
.btn-shop { display:inline-block; text-decoration:none; background:var(--green-1); color:#fff; padding:12px 25px; border-radius:8px; margin-top:15px; font-weight: bold; transition: 0.3s; }

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    background: #e1f5fe;
    color: #01579b;
}

@media (max-width: 600px) {
    .header-info { gap: 15px; width: 100%; }
    .order-id-block { text-align: left; width: 100%; border-top: 1px solid #ddd; padding-top: 10px; }
}
</style>
</head>
<body>

<div class="container">
    <h1 class="page-title">Your Orders</h1>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <h3>You haven't placed any orders yet.</h3>
            <a href="index1.php" class="btn-shop">Start Shopping</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $o): ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="header-info">
                        <div class="info-block">
                            <span>Order Placed</span>
                            <p><?php echo date("F j, Y", strtotime($o['created_at'])); ?></p>
                        </div>
                        <div class="info-block">
                            <span>Total</span>
                            <p>₹<?php echo number_format($o['total_amount'], 2); ?></p>
                        </div>
                        <div class="info-block">
                            <span>Ship To</span>
                            <p><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></p>
                        </div>
                    </div>
                    <div class="order-id-block">
                        <span>Order # <?php echo $o['id']; ?></span>
                        <div style="margin-top: 5px;">
                            <a href="download_user_invoice.php?order_id=<?php echo $o['id']; ?>" target="_blank" style="color:var(--green-1); font-size:13px; text-decoration:none;">View Invoice</a>
                        </div>
                    </div>
                </div>
                
                <div class="order-body">
                    <div class="order-status-banner">
                        Status: <span class="status-badge"><?php echo htmlspecialchars($o['status']); ?></span>
                        <?php if($o['payment_status'] != 'Paid'): ?>
                             <span class="status-badge" style="background:#fff3cd; color:#856404;">Payment: Pending</span>
                        <?php endif; ?>
                    </div>
                    
                    <?php foreach ($o['items'] as $item): ?>
                        <div class="product-item">
                            <img src="img/<?php echo htmlspecialchars($item['image']); ?>" class="product-img" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                            <div class="product-details">
                                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                <p>Quantity: <?php echo $item['quantity']; ?></p>
                                <p>Price: ₹<?php echo number_format($item['price'], 2); ?></p>
                                <div style="margin-top:10px;">
                                    <a href="products.php" class="btn-action" style="padding: 5px 15px; font-size:12px;">Buy it again</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if($o['payment_status'] != 'Paid' && $o['status'] != 'Cancelled'): ?>
                <div class="order-footer">
                    <a href="payment.php?order_id=<?php echo $o['id']; ?>" class="btn-action" style="background:var(--green-1); color:#fff;">Pay Now</a>
                </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include("includes/footer.html"); ?>
</body>
</html>
