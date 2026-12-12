<?php
require("fpdf/fpdf.php");

$conn = new mysqli("localhost", "root", "", "schoolps");
$result = $conn->query("SELECT * FROM teacher");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, "Teacher List", 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(20, 10, "ID", 1);
$pdf->Cell(50, 10, "Name", 1);
$pdf->Cell(120, 10, "Description", 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 11);
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(20, 10, $row['id'], 1);
    $pdf->Cell(50, 10, $row['name'], 1);
    $pdf->Cell(120, 10, substr($row['description'], 0, 60), 1);
    $pdf->Ln();
}

$pdf->Output('D', 'teachers.pdf');
exit();
?>
