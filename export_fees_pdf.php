<?php
require('fpdf/fpdf.php');

$conn = new mysqli("localhost", "root", "", "schoolps");
$conn->set_charset("utf8mb4");

// Optional search filter
$search = trim($_GET['search'] ?? '');
$search_sql = "";
if ($search !== '') {
    $escaped = $conn->real_escape_string($search);
    $search_sql = "WHERE username LIKE '%$escaped%' OR student_id LIKE '%$escaped%'";
}

$query = "SELECT * FROM fees $search_sql ORDER BY id DESC";
$result = $conn->query($query);

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Student Fee Records', 0, 1, 'C');
$pdf->Ln(5);

// Table headers
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(10, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Student Name', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Student ID', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Amount (KES)', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Remarks', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Date', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'By', 1, 1, 'C', true);

// Table body
$pdf->SetFont('Arial', '', 9);
$total = 0;

while ($row = $result->fetch_assoc()) {
    $date = isset($row['created_at']) && strtotime($row['created_at']) ? date('Y-m-d', strtotime($row['created_at'])) : 'N/A';
    $total += $row['amount'];

    $pdf->Cell(10, 7, $row['id'], 1);
    $pdf->Cell(35, 7, $row['username'], 1);
    $pdf->Cell(30, 7, $row['student_id'], 1);
    $pdf->Cell(25, 7, number_format($row['amount'], 2), 1);
    $pdf->Cell(50, 7, $row['remarks'], 1);
    $pdf->Cell(25, 7, $date, 1);
    $pdf->Cell(20, 7, $row['added_by'], 1);
    $pdf->Ln();
}

// Total row
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(100, 8, 'Total Collected', 1);
$pdf->Cell(25, 8, number_format($total, 2) . ' KES', 1);
$pdf->Cell(80, 8, '', 1);

$pdf->Output('I', 'fee_records.pdf'); // 'I' for inline view, 'D' to download
?>
