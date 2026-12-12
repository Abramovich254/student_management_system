<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "student") {
    header("Location: login.php");
    exit();
}

require('fpdf/fpdf.php');

$student_username = $_SESSION["username"];

// DB connection
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get course data
$sql = "SELECT course, course_price, email FROM course WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_username);
$stmt->execute();
$result = $stmt->get_result();
$courses = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();

// Generate PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'My Course Fees',0,1,'C');

$pdf->Ln(10);

// Table Header
$pdf->SetFont('Arial','B',12);
$pdf->Cell(60,10,'Course',1);
$pdf->Cell(40,10,'Price',1);
$pdf->Cell(80,10,'Email',1);
$pdf->Ln();

// Table Rows
$pdf->SetFont('Arial','',12);
foreach ($courses as $course) {
    $pdf->Cell(60,10,$course['course'],1);
    $pdf->Cell(40,10,$course['course_price'],1);
    $pdf->Cell(80,10,$course['email'],1);
    $pdf->Ln();
}

$pdf->Output('D', 'my_course_fees.pdf');
exit();
?>
