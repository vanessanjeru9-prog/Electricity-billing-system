<?php
require 'database.php';
require 'fpdf186/fpdf.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid request");

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM bills WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$bill = $stmt->get_result()->fetch_assoc();

if (!$bill) die("Report not found");

// PDF
$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,12,'Electricity Billing Report',0,1,'C');
$pdf->Ln(8);

$pdf->SetFont('Arial','',14);

$pdf->Cell(60,10,'Customer Name:',0,0);
$pdf->Cell(60,10,$bill['customer_name'],0,1);

$pdf->Cell(60,10,'Meter Number:',0,0);
$pdf->Cell(60,10,$bill['meter_number'],0,1);

$pdf->Cell(60,10,'Units Used:',0,0);
$pdf->Cell(60,10,$bill['units'],0,1);

$pdf->Cell(60,10,'Amount:',0,0);
$pdf->Cell(60,10,$bill['amount'],0,1);

$pdf->Cell(60,10,'Date:',0,0);
$pdf->Cell(60,10,$bill['created_at'],0,1);

$pdf->Output();
?>
