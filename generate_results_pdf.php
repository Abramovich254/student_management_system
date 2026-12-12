<?php
session_start();
require("fpdf/fpdf.php");

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "student") {
    header("Location: login.php");
    exit();
}

$student_username = $_SESSION["username"];
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch results for this student, ordered chronologically
$stmt = $conn->prepare("SELECT id, username, email, course, results FROM results WHERE username = ? ORDER BY id ASC");
$stmt->bind_param("s", $student_username);
$stmt->execute();
$result = $stmt->get_result();

// Setup PDF
$pdf = new FPDF();
$pdf->AddPage();

// Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Student Results Report', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Generated on: ' . date("d M Y, H:i"), 0, 1, 'R');
$pdf->Ln(5);

// Display records one by one
$pdf->SetFont('Arial', '', 12);
$counter = 1;
while ($row = $result->fetch_assoc()) {
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, "Result #$counter", 0, 1);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 8, "ID: " . $row['id'], 0, 1);
    $pdf->Cell(0, 8, "Username: " . $row['username'], 0, 1);
    $pdf->Cell(0, 8, "Email: " . $row['email'], 0, 1);
    $pdf->Cell(0, 8, "Course: " . $row['course'], 0, 1);
    $pdf->Cell(0, 8, "Result: " . $row['results'], 0, 1);

    $pdf->Ln(3);
    $pdf->Cell(0, 0, '', 'T'); // horizontal line
    $pdf->Ln(5);
    $counter++;
}

$pdf->Output();
?>
