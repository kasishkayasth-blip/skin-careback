<?php

require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../fpdf186/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

$pdf->Cell(0,10,'DailyGlow Orders Summary',0,1,'C');
$pdf->Ln(5);

// Stats
$stat_q = mysqli_query($conn, "SELECT COUNT(*) AS total_orders, COALESCE(SUM(total_amount),0) AS total_value FROM orders");
$stats = mysqli_fetch_assoc($stat_q);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Total Orders: '.$stats['total_orders'],0,1);
$pdf->Cell(0,10,'Total Value: Rs '.$stats['total_value'],0,1);
$pdf->Ln(5);

// Table Header
$pdf->SetFont('Arial','B',10);
$pdf->Cell(15,8,'ID',1);
$pdf->Cell(40,8,'Customer',1);
$pdf->Cell(30,8,'Amount',1);
$pdf->Cell(30,8,'Status',1);
$pdf->Cell(40,8,'Date',1);
$pdf->Ln();

// Orders Data
$pdf->SetFont('Arial','',9);
$result = mysqli_query($conn, "SELECT id, full_name, total_amount, status, created_at FROM orders");

while($row = mysqli_fetch_assoc($result)) {
    $pdf->Cell(15,8,$row['id'],1);
    $pdf->Cell(40,8,$row['full_name'],1);
    $pdf->Cell(30,8,$row['total_amount'],1);
    $pdf->Cell(30,8,$row['status'],1);
    $pdf->Cell(40,8,$row['created_at'],1);
    $pdf->Ln();
}

$pdf->Output('D','orders_summary.pdf');
exit;
?>