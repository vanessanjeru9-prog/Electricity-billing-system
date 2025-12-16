<?php
require 'database.php';
require __DIR__ . '/fpdf186/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Customer List',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,8,'#',1);
$pdf->Cell(70,8,'Customer Name',1);
$pdf->Cell(50,8,'Meter No',1);
$pdf->Cell(0,8,'Total Amount',1,1);

$pdf->SetFont('Arial','',12);

$result = $conn->query("SELECT customer_name, meter_number, SUM(amount) total 
                        FROM bills GROUP BY meter_number");

$i = 1;
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10,8,$i++,1);
    $pdf->Cell(70,8,$row['customer_name'],1);
    $pdf->Cell(50,8,$row['meter_number'],1);
    $pdf->Cell(0,8,number_format($row['total'],2),1,1);
}

$pdf->Output('D','customers_list.pdf');
exit();
