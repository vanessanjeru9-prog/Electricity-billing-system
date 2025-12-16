<?php
require 'fpdf.php';
require 'database.php';

// Get bill ID
if (!isset($_GET['id'])) {
    die("Bill ID missing.");
}
$id = intval($_GET['id']);

// Fetch bill info
$sql = "SELECT * FROM bills WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Bill not found.");
}

$bill = $result->fetch_assoc();

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// ------------------ HEADER ------------------
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Electricity Billing System',0,1,'C');

$pdf->SetFont('Arial','',11);
$pdf->Cell(0,7,'Official Customer Billing Receipt',0,1,'C');
$pdf->Ln(5);

$pdf->SetLineWidth(0.5);
$pdf->Line(10, 35, 200, 35);
$pdf->Ln(5);

// ------------------ BILL INFO ------------------
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Bill ID:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,$bill['id'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Customer Name:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,$bill['customer_name'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Meter Number:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,$bill['meter_number'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Date Issued:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,$bill['created_at'],0,1);

$pdf->Ln(10);

// ------------------ TABLE HEADER ------------------
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(220,220,220);

$pdf->Cell(40,10,'Units Used',1,0,'C',true);
$pdf->Cell(40,10,'Rate per Unit',1,0,'C',true);
$pdf->Cell(40,10,'Amount',1,1,'C',true);

// ------------------ TABLE CONTENT ------------------
$pdf->SetFont('Arial','',12);
$pdf->Cell(40,10,$bill['units'],1,0,'C');
$pdf->Cell(40,10,'20 KES',1,0,'C');
$pdf->Cell(40,10,'KES '.$bill['amount'],1,1,'C');

$pdf->Ln(15);

// ------------------ FOOTER ------------------
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'Thank you for using our billing system!',0,1,'C');

$pdf->Ln(10);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,8,'This is a computer generated document and requires no signature.',0,1,'C');

// Output PDF
$pdf->Output();
?>
