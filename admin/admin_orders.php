<?php
// admin/admin_orders.php
session_start();
require_once __DIR__ . '/../connect.php';

// Robust admin checker (accepts legacy admin_id/admin_name)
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
    echo "<h2 style='text-align:center;margin:40px 0;'>Access denied</h2>";
    exit;
}

// Handle POST actions (update status, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_status' && isset($_POST['order_id'], $_POST['status'])) {
        $order_id = intval($_POST['order_id']);
        $status = trim($_POST['status']);
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt) { $stmt->bind_param("si", $status, $order_id); $stmt->execute(); $stmt->close(); }
        header("Location: admin_orders.php");
        exit;
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['order_id'])) {
        $order_id = intval($_POST['order_id']);
        // delete items then order
        $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
        if ($stmt) { $stmt->bind_param("i", $order_id); $stmt->execute(); $stmt->close(); }
        $stmt2 = $conn->prepare("DELETE FROM orders WHERE id = ?");
        if ($stmt2) { $stmt2->bind_param("i", $order_id); $stmt2->execute(); $stmt2->close(); }
        header("Location: admin_orders.php");
        exit;
    }
}

// Fetch orders list with item counts (for main table)
$sql = "SELECT o.id, o.user_id, o.full_name, o.email, o.phone, o.total_amount, o.status, o.created_at,
        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
        FROM orders o
        ORDER BY o.created_at DESC";
$res = mysqli_query($conn, $sql);

// Stats
$stat_q = mysqli_query($conn, "SELECT COUNT(*) AS total_orders, COALESCE(SUM(total_amount),0) AS total_value FROM orders");
$stats = mysqli_fetch_assoc($stat_q);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Orders — DailyGlow</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body { font-family: Arial, sans-serif;
background:#f7f7f7; 
color:#222; 
padding:18px;
}

.container {
max-width:1200px;
margin:0 auto; 
}
h1 {
color:#00B140;
font-family: 'Oswald', sans-serif;
}
.controls { display:flex; gap:12px; align-items:center; margin-bottom:12px; flex-wrap:wrap; }
.search-box input { padding:8px; border-radius:6px; border:1px solid #ddd; width:260px; }
.search-box button { padding:8px 12px; border-radius:6px; background:#00B140; color:#fff; border:none; }
.table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 6px 16px rgba(0,0,0,0.04); border-radius:6px; overflow:hidden; }
.table th, .table td { padding:12px 14px; border-bottom:1px solid #f1f1f1; text-align:left; font-size:14px; }
.table thead th { background:#f0fff0; color:#1f7a1f; font-weight:700; }
.btn { padding:6px 10px; border-radius:6px; text-decoration:none; color:#fff; }
.btn.view { background:#00B140; }
.btn.delete { background:#d9534f; }
.form-inline { display:flex; gap:8px; align-items:center; }
.select-status { padding:6px 8px; border-radius:6px; border:1px solid #ddd; }
.small { color:#666; font-size:13px; }
.stats { margin-bottom:12px; }
.badge { display:inline-block; padding:8px 12px; background:#fff; border:1px solid #eee; border-radius:8px; margin-right:8px; }

/* Print Styling */
@media print {
    body * {
        visibility: hidden;
    }

    .print-area, .print-area * {
        visibility: visible;
    }

    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    .no-print {
        display: none !important;
    }
}
.logo {
    font-size: 40px;
    font-weight: bold;
    color: #00B140;
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="nav" style="background:#333; padding:15px; border-radius:8px; margin-bottom:20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="add_products.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Products</a>
        <a href="admin_orders.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Orders</a>
        <a href="admin_users.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Customers</a>
        <a href="messages1.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Messages</a>
    </div>
    <a href="add_products.php?logout=true" style="color:#ff4d4d; text-decoration:none; font-weight:500;">Logout</a>
</div>

<div class="container">

    <div class="logo">DailyGlow</div>
<h1>Orders</h1>

    <div class="controls">
        <div class="stats">
            <span class="badge">Total orders: <?php echo intval($stats['total_orders']); ?></span>
            <span class="badge">Total value: ₹<?php echo number_format($stats['total_value'],2); ?></span>
        </div>

        <!-- Search by email (sends to view_order.php?email=...) -->
        <div class="search-box">
    <input type="text" id="searchName" placeholder="Search by customer name">
    <button type="button" onclick="searchOrders()">Search</button>
</div>

        <!-- Optional: quick refresh -->
        <div style="margin-left:auto;"><a href="admin_orders.php" style="text-decoration:none;padding:8px 10px;border-radius:6px;background:#eee;color:#222;">Refresh</a></div>
    </div>

    <table class="table" role="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Items</th>
                <th>Total (₹)</th>
                <th>Status</th>
                <th>Placed At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="ordersTable">
        <?php if ($res && mysqli_num_rows($res) > 0): ?>
            <?php while ($r = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?php echo intval($r['id']); ?></td>
                    <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                    <td class="small"><?php echo htmlspecialchars($r['email']); ?><br><?php echo htmlspecialchars($r['phone']); ?></td>
                    <td><?php echo intval($r['items_count']); ?></td>
                    <td><?php echo number_format($r['total_amount'],2); ?></td>
                    <td>
                        <form method="POST" class="form-inline" style="margin:0;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?php echo intval($r['id']); ?>">
                            <select name="status" class="select-status">
                                <?php
                                $statuses = ['Pending','Processing','Shipped','Delivered','Cancelled'];
                                foreach ($statuses as $s) {
                                    $sel = ($s === $r['status']) ? 'selected' : '';
                                    echo "<option value=\"" . htmlspecialchars($s) . "\" $sel>" . htmlspecialchars($s) . "</option>";
                                }
                                ?>
                            </select>
                            <button type="submit" class="btn" style="background:#2b8a2b;">Update</button>
                        </form>
                    </td>
                    <td class="small"><?php echo htmlspecialchars($r['created_at']); ?></td>
                    <td class="no-print">
    <a class="btn view" href="<?php echo 'view_order.php?id=' . intval($r['id']); ?>">View</a>

    <button onclick="printOrder(<?php echo intval($r['id']); ?>)" 
            class="btn" 
            style="background:#007bff;">Print</button>

    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this order?');">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="order_id" value="<?php echo intval($r['id']); ?>">
        <button type="submit" class="btn delete">Delete</button>
        
    </form>
    
</td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" style="text-align:center; padding:18px;">No orders found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
   

<div style="text-align:right; margin-top:15px;">
   <a href="download_orders_pdf.php" class="btn" style="background:#6f42c1;">
    Download Orders PDF
</a>
</div>

</div>  <!-- container close -->
</div>

<script>
function printOrder(orderId) {
    window.open('view_order.php?id=' + orderId + '&print=true', '_blank');
}

// AJAX Search Function
function searchOrders() {

    let name = document.getElementById("searchName").value;

    if (name.trim() === "") {
        alert("Please enter customer name");
        return;
    }

    fetch("search_orders.php?name=" + encodeURIComponent(name))
        .then(response => response.text())
        .then(data => {
            document.getElementById("ordersTable").innerHTML = data;
        })
        .catch(error => {
            console.error("Error:", error);
        });
}
</script>
</body>
</html>
