<?php
// admin/view_order.php
session_start();
require_once __DIR__ . '/../connect.php';
$print_mode = isset($_GET['print']);


 if ($print_mode): ?>
    <div style="text-align:center; margin-bottom:20px;">
        <h2 style="color:#00B140;">DailyGlow</h2>
        <p>Order Invoice</p>
        <hr>
    </div>
<?php endif; 
 if (!$print_mode): ?>
    <button onclick="window.print()" 
            class="btn" 
            style="background:#007bff; margin-bottom:15px;">
        Print Invoice
    </button>
<?php endif; 

// admin guard (robust)
function is_admin_user($conn) {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) return true;
    if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $res = $stmt->get_result();
            $found = ($res && $res->num_rows > 0);
            $stmt->close();
            if ($found) return true;
        }
    }
    if ((isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id'])) ||
        (isset($_SESSION['admin_name']) && !empty($_SESSION['admin_name']))) return true;
    return false;
}

if (!is_admin_user($conn)) {
    echo "<h2 style='text-align:center; margin:30px 0; color:#c00;'>Access denied</h2>";
    exit;
}

/* Accept either:
   - view single order: ?id=123
   - OR search by email: ?email=user@example.com  -> lists all orders for that email
*/

// If id provided, show single order
if (isset($_GET['id']) && $_GET['id'] !== '') {
    $order_id = intval($_GET['id']);
    if (!$order_id) { echo "<h2 style='text-align:center;margin:40px 0;'>Invalid order id</h2>"; exit; }

    // fetch order
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_res = $stmt->get_result();
    if (!$order_res || !$order_res->num_rows) { echo "<h2 style='text-align:center;margin:40px 0;'>Order not found</h2>"; exit; }
    $order = $order_res->fetch_assoc();
    $stmt->close();

    // fetch items
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items_res = $stmt->get_result();
    $items = [];
    while ($it = $items_res->fetch_assoc()) $items[] = $it;
    $stmt->close();

    // show single order (HTML below)
    $single = true;
}

// If name provided, list all orders for that name
elseif (isset($_GET['name']) && $_GET['name'] !== '') {
    $name = trim($_GET['name']);

    if (strlen($name) < 2) {
        echo "<h2 style='text-align:center;margin:20px 0;color:#c00;'>Enter valid name</h2>";
        exit;
    }

    $stmt = $conn->prepare("SELECT id, full_name, email, phone, total_amount, status, created_at 
                            FROM orders 
                            WHERE full_name LIKE ? 
                            ORDER BY created_at DESC");

    $searchName = "%".$name."%";
    $stmt->bind_param("s", $searchName);
    $stmt->execute();
    $orders_res = $stmt->get_result();

    $orders = [];
    while ($r = $orders_res->fetch_assoc()) {
        $orders[] = $r;
    }

    $stmt->close();
    $single = false;
}

// No id or email -> show simple form (redirect back to admin_orders.php link usually provides email)
else {
    echo "<h2 style='text-align:center;margin:20px 0;color:#c00;'>No order id or email provided</h2>";
    echo "<div style='max-width:700px;margin:12px auto;padding:12px;background:#fff;border-radius:8px;border:1px solid #eee; text-align:center;'>";
    echo "<p>Use the orders list to click <strong>View</strong> or use the search on the Orders page to find by email.</p>";
    echo "<p><a href='admin_orders.php' style='display:inline-block;padding:8px 12px;border-radius:6px;background:#00B140;color:#fff;text-decoration:none;'>Back to Orders</a></p>";
    echo "</div>";
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?php echo isset($single) && $single ? "Order #".intval($order['id']) : "Orders for " . htmlspecialchars($name); ?> — Admin</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
    @media print {
    .no-print {
        display: none !important;
    }
}
body{font-family:Arial, sans-serif;background:#f7f7f7;color:#222;padding:18px;}
.container{max-width:1000px;margin:0 auto;}
.card{background:#fff;padding:18px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.03);}
.table{width:100%;border-collapse:collapse;margin-top:12px}
.table th,.table td{padding:10px;border:1px solid #eee;text-align:left}
.back{display:inline-block;margin-top:12px;text-decoration:none;background:#00B140;color:#fff;padding:8px 12px;border-radius:8px;}
.title { margin-bottom:8px; color:#00B140; font-weight:700; }
.small { color:#666; font-size:13px; }
</style>
</head>
<body>
<div class="no-print" style="margin-bottom: 20px;">
<div class="nav" style="background:#333; padding:15px; border-radius:8px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="add_products.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Products</a>
        <a href="admin_orders.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Orders</a>
        <a href="admin_users.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Customers</a>
        <a href="messages1.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Messages</a>
    </div>
    <a href="add_products.php?logout=true" style="color:#ff4d4d; text-decoration:none; font-weight:500;">Logout</a>
</div>
</div>

<div class="container">
<?php if (isset($single) && $single): ?>
    <h1 class="title">Order #<?php echo intval($order['id']); ?></h1>
    <div class="card">
        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
        <p><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
        <p><strong>Placed at:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>

        <h3 style="margin-top:12px;">Items</h3>
        <table class="table">
            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php if (!empty($items)): foreach ($items as $it): ?>
                <tr>
                    <td><?php echo htmlspecialchars($it['product_name']); ?></td>
                    <td>₹<?php echo number_format($it['price'],2); ?></td>
                    <td><?php echo intval($it['quantity']); ?></td>
                    <td>₹<?php echo number_format($it['subtotal'],2); ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="4" style="text-align:center;">No items found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <p style="text-align:right;margin-top:12px;"><strong>Total: ₹<?php echo number_format($order['total_amount'],2); ?></strong></p>
        <a class="back" href="admin_orders.php">Back to Orders</a>
    </div>

<?php else: ?>
    <h1 class="title">Orders for <?php echo htmlspecialchars($name); ?></h1>
    <div class="card">
        <?php if (!empty($orders)): ?>
            <table class="table">
                <thead><tr><th>Order #</th><th>Name</th><th>Total (₹)</th><th>Status</th><th>Placed At</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?php echo intval($o['id']); ?></td>
                            <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                            <td><?php echo number_format($o['total_amount'],2); ?></td>
                            <td><?php echo htmlspecialchars($o['status']); ?></td>
                            <td class="small"><?php echo htmlspecialchars($o['created_at']); ?></td>
                            <td><a class="back" href="view_order.php?id=<?php echo intval($o['id']); ?>">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center; color:#666;">No orders found for this email.</p>
        <?php endif; ?>

        <a class="back" href="admin_orders.php" style="margin-top:12px; display:inline-block;">Back to Orders</a>
    </div>
<?php endif; ?>
</div>
</body>
</html>
