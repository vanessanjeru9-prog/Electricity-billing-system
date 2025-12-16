<?php
require 'database.php';
require __DIR__ . '/fpdf186/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Monthly Revenue Report',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,8,'Month',1);
$pdf->Cell(0,8,'Total Revenue (Ksh)',1,1);

$pdf->SetFont('Arial','',12);

$sql = "
SELECT DATE_FORMAT(created_at, '%M %Y') AS month,
       SUM(amount) AS total
FROM bills
GROUP BY YEAR(created_at), MONTH(created_at)
ORDER BY created_at DESC
";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(80,8,$row['month'],1);
    $pdf->Cell(0,8,number_format($row['total'],2),1,1);
}

$pdf->Output('D','monthly_revenue.pdf');
exit();
