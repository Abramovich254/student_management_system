<?php
require('fpdf/fpdf.php'); // Download from fpdf.org
if (!isset($_GET['id'])) exit('No record ID');
$id = (int)$_GET['id'];

$conn = new mysqli('localhost','root','','schoolps');
$conn->set_charset('utf8mb4');
$stmt = $conn->prepare("SELECT username, email, course, results FROM results WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->bind_result($name, $email, $course, $results);
if (!$stmt->fetch()) exit('Record not found');
$stmt->close();
$conn->close();

// Create PDF receipt
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Student Result Receipt',0,1,'C');
$pdf->Ln(10);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,'Name:',0,0);
$pdf->Cell(0,8,$name,0,1);
$pdf->Cell(50,8,'Email:',0,0);
$pdf->Cell(0,8,$email,0,1);
$pdf->Cell(50,8,'Course:',0,0);
$pdf->Cell(0,8,$course,0,1);
$pdf->Cell(50,8,'Results:',0,0);
$pdf->Cell(0,8,$results,0,1);
$pdf->Ln(10);
$pdf->Cell(0,8,'Date: '.date('Y-m-d H:i:s'),0,1);
$pdf->Output('I','receipt_'.$id.'.pdf'); // Inline browser display
