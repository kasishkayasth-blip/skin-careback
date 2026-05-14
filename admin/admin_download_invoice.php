<?php
session_start();
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../fpdf186/fpdf.php';

// Robust admin checker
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
    die("Access denied: Admins only.");
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    die("Invalid Order ID");
}

/* Fetch order details */
$stmt = $conn->prepare("SELECT full_name, email, phone, address, city, state, pincode, total_amount, status, payment_status, created_at FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}

/* Fetch order items */
$items = [];
$stmt = $conn->prepare("SELECT product_name, price, quantity, subtotal FROM order_items WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$i_res = $stmt->get_result();
while ($r = $i_res->fetch_assoc()) {
    $items[] = $r;
}
$stmt->close();


// ==========================================
// START PDF GENERATION
// ==========================================
class PDF extends FPDF {
    // Page header
    function Header() {
        // Logo
        $this->SetFont('Arial', 'B', 24);
        $this->SetTextColor(0, 177, 64); // DailyGlow Green
        $this->Cell(100, 10, 'DailyGlow', 0, 0, 'L');
        
        // Invoice Title
        $this->SetFont('Arial', 'B', 22);
        $this->SetTextColor(51, 51, 51);
        $this->Cell(90, 10, 'INVOICE', 0, 1, 'R');
        $this->Ln(5);
    }

    // Page footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128, 128, 128);
        $this->Cell(0, 10, 'DailyGlow Administrator Copy', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();

// Company Info & Order Info
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(100, 6, '123 Skincare Avenue, Glow City', 0, 0, 'L');
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(51, 51, 51);
$pdf->Cell(45, 6, 'Order ID:', 0, 0, 'R');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(45, 6, '#' . str_pad($order_id, 6, '0', STR_PAD_LEFT), 0, 1, 'R');

$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(100, 6, 'admin@dailyglow.com', 0, 0, 'L');
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(51, 51, 51);
$pdf->Cell(45, 6, 'Date:', 0, 0, 'R');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(45, 6, date("d M Y", strtotime($order['created_at'])), 0, 1, 'R');

$pdf->Ln(15);

// Billing & Shipping
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 177, 64);
$pdf->Cell(100, 8, 'Billed To:', 0, 0, 'L');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(51, 51, 51);
$pdf->Cell(100, 6, htmlspecialchars($order['full_name']), 0, 1, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(100, 5, htmlspecialchars($order['email']), 0, 1, 'L');
$pdf->Cell(100, 5, '+91 ' . htmlspecialchars($order['phone']), 0, 1, 'L');
$pdf->MultiCell(100, 5, htmlspecialchars($order['address']) . "\n" . htmlspecialchars($order['city']) . ", " . htmlspecialchars($order['state']) . " " . htmlspecialchars($order['pincode']), 0, 'L');

$pdf->Ln(15);

// Items Table Header
$pdf->SetFillColor(0, 177, 64); // DailyGlow Green Header
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(90, 10, '  Product Description', 0, 0, 'L', true);
$pdf->Cell(30, 10, 'Price', 0, 0, 'C', true);
$pdf->Cell(30, 10, 'Qty', 0, 0, 'C', true);
$pdf->Cell(40, 10, 'Total', 0, 1, 'R', true);

// Items Table Body
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(51, 51, 51);
$pdf->SetFillColor(245, 247, 250); // Light Gray row background
$fill = false;

foreach ($items as $item) {
    if (strpos($item['product_name'], '₹') !== false) {
        $item['product_name'] = str_replace('₹', 'Rs. ', $item['product_name']);
    }

    $pdf->Cell(90, 10, '  ' . htmlspecialchars($item['product_name']), 0, 0, 'L', $fill);
    $pdf->Cell(30, 10, 'Rs. ' . number_format($item['price'], 2), 0, 0, 'C', $fill);
    $pdf->Cell(30, 10, intval($item['quantity']), 0, 0, 'C', $fill);
    $pdf->Cell(40, 10, 'Rs. ' . number_format($item['subtotal'], 2) . '  ', 0, 1, 'R', $fill);
    $fill = !$fill; // Alternate background
}

// Subtotal & Total
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(150, 8, 'Subtotal: ', 0, 0, 'R');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(40, 8, 'Rs. ' . number_format($order['total_amount'], 2) . '  ', 0, 1, 'R');

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(51, 51, 51);
$pdf->Cell(150, 8, 'Payment Status: ', 0, 0, 'R');
$pStatus = htmlspecialchars($order['payment_status'] ?? 'Pending');
if($pStatus == 'Paid') {
    $pdf->SetTextColor(0, 150, 0); // Green if paid
} else {
    $pdf->SetTextColor(200, 0, 0); // Red if pending
}
$pdf->Cell(40, 8, strtoupper($pStatus) . '  ', 0, 1, 'R');

$pdf->SetLineWidth(0.5);
$pdf->SetDrawColor(200, 200, 200);
$pdf->Line(130, $pdf->GetY(), 190, $pdf->GetY());
$pdf->Ln(2);

$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(0, 177, 64);
$pdf->Cell(150, 10, 'Total Amount: ', 0, 0, 'R');
$pdf->Cell(40, 10, 'Rs. ' . number_format($order['total_amount'], 2) . '  ', 0, 1, 'R');

// Output PDF
$pdf->Output('D', 'DailyGlow_Admin_Invoice_' . $order_id . '.pdf');
exit;
?>
