<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
if (!$user_id || !isset($_SESSION['user_id']) || $_SESSION['user_id'] != $user_id) {
    // simple guard: user must be same as session
    header("Location: login.php");
    exit;
}

// sanitize incoming billing fields
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');

// fetch cart items and compute total — trust DB not user-sent values
$sql = "SELECT c.product_id, p.name, p.price, c.quantity, (p.price * c.quantity) AS subtotal
        FROM cart c JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$items = [];
$total = 0.0;
while ($r = $res->fetch_assoc()) {
    $items[] = $r;
    $total += floatval($r['subtotal']);
}
$stmt->close();

if (empty($items)) {
    // cart empty
    $_SESSION['msg'] = "Your cart is empty.";
    header("Location: cart.php");
    exit;
}

// Insert into orders table
$ins = $conn->prepare("INSERT INTO orders (user_id, full_name, email, phone, address, city, state, pincode, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$ins->bind_param("isssssssd", $user_id, $full_name, $email, $phone, $address, $city, $state, $pincode, $total);
$ok = $ins->execute();
if (!$ok) {
    // handle error
    $_SESSION['msg'] = "There was an error placing your order. Please try again.";
    header("Location: checkout.php");
    exit;
}
$order_id = $ins->insert_id;
$ins->close();

// Insert order items
$it_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($items as $it) {
    $pid = intval($it['product_id']);
    $pname = $it['name'];
    $price = number_format($it['price'], 2, '.', '');
    $qty = intval($it['quantity']);
    $sub = number_format($it['subtotal'], 2, '.', '');
    $it_stmt->bind_param("iisdid", $order_id, $pid, $pname, $price, $qty, $sub);
    $it_stmt->execute();
}
$it_stmt->close();

// Clear user's cart
$del = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$del->bind_param("i", $user_id);
$del->execute();
$del->close();

// Optionally: update user's saved address details in users table (uncomment if desired)
// $upd = $conn->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, state=?, pincode=? WHERE id = ?");
// $upd->bind_param("ssssssi", $full_name, $phone, $address, $city, $state, $pincode, $user_id);
// $upd->execute(); $upd->close();

// Redirect to payment page
header("Location: payment.php?order_id=" . intval($order_id));
exit;
