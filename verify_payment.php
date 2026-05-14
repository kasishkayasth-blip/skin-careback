<?php
session_start();
include("connect.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

$order_id            = intval($_POST['order_id'] ?? 0);
$razorpay_payment_id = trim($_POST['razorpay_payment_id'] ?? '');

if ($order_id <= 0 || empty($razorpay_payment_id)) {
    die("Invalid Payment Details");
}

/* 1️⃣ Check if order exists */
$stmt = $conn->prepare("SELECT id FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found");
}

/* 2️⃣ Update Order Status to Paid */
// Note: We use 'Paid' for status and store the razorpay payment id as transaction_id
// We also set the payment method to 'Razorpay'
// If your 'orders' table doesn't have these columns, the admin panel might need them.
// We'll update 'status' which we know exists, and try to update other common columns if they exist.

$sql = "UPDATE orders SET 
        status = 'Paid', 
        payment_status = 'Paid', 
        payment_method = 'Razorpay', 
        transaction_id = ?, 
        payment_date = NOW() 
        WHERE id = ?";

// Safety: If payment_status column doesn't exist, this might fail. 
// However, the previous code used it, so we assume it exists.
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("si", $razorpay_payment_id, $order_id);
    $stmt->execute();
    $stmt->close();
} else {
    // Fallback: only update 'status' if the broad update fails due to missing columns
    $stmt = $conn->prepare("UPDATE orders SET status = 'Paid' WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();
}

/* 3️⃣ Send Order Confirmation Email */
include("includes/email_helper.php");

// Fetch order details for the email
$stmt = $conn->prepare("SELECT full_name, email, total_amount FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_details = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($order_details) {
    $cust_name = $order_details['full_name'];
    $cust_email = $order_details['email'];
    $total = $order_details['total_amount'];

    // Fetch order items for the email
    $it_stmt = $conn->prepare("SELECT product_name, quantity, price FROM order_items WHERE order_id = ?");
    $it_stmt->bind_param("i", $order_id);
    $it_stmt->execute();
    $items_res = $it_stmt->get_result();
    
    $items_html = "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    $items_html .= "<tr><th>Product</th><th>Quantity</th><th>Price</th></tr>";
    while ($item = $items_res->fetch_assoc()) {
        $items_html .= "<tr>
                        <td>{$item['product_name']}</td>
                        <td>{$item['quantity']}</td>
                        <td>₹{$item['price']}</td>
                      </tr>";
    }
    $items_html .= "</table>";
    $it_stmt->close();

    $order_subject = "Order Confirmed - #$order_id";
    $order_body = "<h2>Thank you for your order, $cust_name!</h2>
                  <p>Your payment was successful and your order is now being processed.</p>
                  <h3>Order Summary (#$order_id)</h3>
                  $items_html
                  <p><strong>Total Amount:</strong> ₹$total</p>
                  <p>We will notify you once your order is shipped.</p>
                  <br>
                  <p>Stay Glowing!</p>
                  <p>The DailyGlow Team</p>";
    
    sendEmail($cust_email, $order_subject, $order_body);
}

/* 4️⃣ Redirect to success page */
header("Location: payment_success.php?order_id=" . $order_id . "&payment_id=" . $razorpay_payment_id);
exit();
?>