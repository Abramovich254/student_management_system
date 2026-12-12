<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] === "student") {
    header("Location: login.php");
    exit();
}

//  Include FPDF (Make sure path is correct)
require('fpdf/fpdf.php');

//  Connect to database
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//  Fetch all registered students
$sql = "SELECT student_id, username, email, phone FROM user WHERE usertype='student' ORDER BY id DESC";
$result = $conn->query($sql);

//  Start generating PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Registered Students', 0, 1, 'C');
$pdf->Ln(5);

//  Table headers
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Student ID', 1);
$pdf->Cell(50, 10, 'Username', 1);
$pdf->Cell(55, 10, 'Email', 1);
$pdf->Cell(40, 10, 'Phone', 1);
$pdf->Ln();

//  Fill table with data
$pdf->SetFont('Arial', '', 12);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(40, 10, $row['student_id'], 1);
        $pdf->Cell(50, 10, $row['username'], 1);
        $pdf->Cell(55, 10, $row['email'], 1);
        $pdf->Cell(40, 10, $row['phone'], 1);
        $pdf->Ln();
    }

    //  Total count
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Total Registered Students: ' . $result->num_rows, 0, 1, 'L');
} else {
    $pdf->Cell(0, 10, 'No students found.', 1, 1, 'C');
}

//  Output the PDF
$pdf->Output('D', 'registered_students.pdf'); // Download as file
exit();
?>
