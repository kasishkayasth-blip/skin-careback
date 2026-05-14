<?php
session_start();
include("includes/user_auth.php"); // optional, if you use it to protect pages
include("connect.php");
include("includes/navbar.php");

// ensure user is logged in
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if (!$user_id) {
    // not logged in — redirect to login
    header("Location: login.php");
    exit;
}

/*
 * Fetch user info from users table.
 * NOTE: your users table has columns: id, fullname, email, phone, password
 * so we select `fullname` here (not `name`).
 */
$user = ['full_name'=>'', 'email'=>'', 'phone'=>'', 'address'=>'', 'city'=>'', 'state'=>'', 'pincode'=>''];

$stmt = $conn->prepare("SELECT fullname, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows) {
    $u = $res->fetch_assoc();
    $user['full_name'] = $u['fullname'] ?? '';
    $user['email'] = $u['email'] ?? '';
    $user['phone'] = $u['phone'] ?? '';
}
$stmt->close();

/* Fetch cart items */
$sql = "SELECT c.id AS cart_id, p.id AS product_id, p.name, p.price, p.image, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = [];
$total = 0.0;
while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Checkout - DailyGlow</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* keep same visual style as cart page */
* { margin:0; padding:0; box-sizing:border-box; font-family: 'Cinzel', serif; }
body { background:#fdfdfd; color:#333; }
.container { width:90%; max-width:1000px; margin:40px auto 80px; background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1); }
h1 { text-align:center; color:#00B140; font-size:36px; margin-bottom:20px; font-family:'Oswald', sans-serif; }
.checkout-grid { display:grid; grid-template-columns: 1fr 380px; gap:30px; }
.section { background: #fafafa; padding:18px; border-radius:12px; }
.section h3 { color:#00B140; margin-bottom:10px; }
.form-row { margin-bottom:12px; }
.form-row label { display:block; font-size:14px; color:#444; margin-bottom:6px; }
.form-row input, .form-row textarea { width:100%; padding:8px 10px; border-radius:6px; border:1px solid #ddd; }
.cart-item { display:flex; gap:12px; border-bottom:1px solid #eee; padding:10px 0; align-items:center; }
.cart-item img { width:80px; height:80px; object-fit:contain; border:1px solid #eee; padding:6px; background:#fff; border-radius:8px;}
.item-info { flex:1; }
.summary { text-align:right; margin-top:10px; font-size:18px; }
.place-order { display:block; width:100%; padding:12px; background:#00B140; color:#fff; border:none; border-radius:10px; cursor:pointer; font-size:18px; margin-top:12px; }
.place-order:hover { background:#00FF72; }
@media (max-width:900px) { .checkout-grid { grid-template-columns: 1fr; } .summary { text-align:left; } }
</style>
</head>
<body>

<div class="container">
    <h1>Checkout</h1>

    <?php if (empty($cart_items)): ?>
        <p style="text-align:center; font-size:18px; color:#777;">Your cart is empty. <a href="index1.php">Continue shopping</a></p>
    <?php else: ?>
    <div class="checkout-grid">
        <div class="section">
            <h3>Billing & Shipping</h3>
            <form method="POST" action="process_checkout.php">
                <!-- user info prefilled -->
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <div class="form-row">
                    <label>Full name</label>
                    <input type="text" name="full_name" required value="<?php echo htmlspecialchars($user['full_name']); ?>">
                </div>
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>
                <div class="form-row">
                    <label>Phone</label>
                    <input type="text" name="phone" required value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <div class="form-row">
                    <label>Address</label>
                    <textarea name="address" required rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
                </div>
                <div class="form-row">
                    <label>City</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">
                </div>
                <div class="form-row">
                    <label>State</label>
                    <input type="text" name="state" value="<?php echo htmlspecialchars($user['state']); ?>">
                </div>
                <div class="form-row">
                    <label>Pincode</label>
                    <input type="text" name="pincode" value="<?php echo htmlspecialchars($user['pincode']); ?>">
                </div>

                <!-- Place order button — items are re-read server-side in process_checkout.php -->
                <button type="submit" class="place-order">Place Order — ₹<?php echo number_format($total,2); ?></button>
            </form>
        </div>

        <div class="section">
            <h3>Order Summary</h3>
            <?php foreach ($cart_items as $it): ?>
                <div class="cart-item">
                    <img src="img/<?php echo htmlspecialchars($it['image']); ?>" alt="">
                    <div class="item-info">
                        <strong><?php echo htmlspecialchars($it['name']); ?></strong><br>
                        ₹<?php echo number_format($it['price'],2); ?> × <?php echo intval($it['quantity']); ?>
                    </div>
                    <div style="min-width:80px; text-align:right;">₹<?php echo number_format($it['subtotal'],2); ?></div>
                </div>
            <?php endforeach; ?>

            <div class="summary">
                <p><strong>Subtotal: ₹<?php echo number_format($total,2); ?></strong></p>
                <p><strong>Total: ₹<?php echo number_format($total,2); ?></strong></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include("includes/footer.html"); ?>
</body>
</html>
