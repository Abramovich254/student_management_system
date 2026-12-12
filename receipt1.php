<?php
require('fpdf/fpdf.php');

// Retrieve the fee ID from the query string
$fee_id = $_GET['id'] ?? null;
if (!$fee_id) {
    die('Invalid fee ID.');
}

// Database connection
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'schoolps';
$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch fee details from the database
$sql = "SELECT * FROM fees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $fee_id);
$stmt->execute();
$result = $stmt->get_result();
$fee = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$fee) {
    die('Fee record not found.');
}

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Title
$pdf->Cell(0, 10, 'Fee Receipt', 0, 1, 'C');

// Student Details
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Name:');
$pdf->Cell(0, 10, $fee['username'], 0, 1);
$pdf->Cell(40, 10, 'Student ID:');
$pdf->Cell(0, 10, $fee['student_id'], 0, 1);
$pdf->Cell(40, 10, 'Amount:');
$pdf->Cell(0, 10, 'KES ' . number_format($fee['amount'], 2), 0, 1);
$pdf->Cell(40, 10, 'Remarks:');
$pdf->MultiCell(0, 10, $fee['remarks']);
$pdf->Cell(40, 10, 'Added By:');
$pdf->Cell(0, 10, $fee['added_by'], 0, 1);

// Output PDF
$pdf->Output();
?>
