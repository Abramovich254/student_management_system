<?php
require('fpdf/fpdf.php');
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype']==='student') {
    header('Location: login.php');
    exit;
}
if (!isset($_GET['course_id']) || !ctype_digit($_GET['course_id'])) {
    die('Invalid course ID');
}
$id = (int)$_GET['course_id'];
$data = mysqli_connect('localhost','root','','schoolps') or die('DB error: '.mysqli_connect_error());
$res = mysqli_query($data, "SELECT * FROM course WHERE id=$id");
$info = mysqli_fetch_assoc($res);
if (!$info) die('Course not found');

// **Generate PDF**
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Course Receipt',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,'Name:',0,0);
$pdf->Cell(0,8,$info['username'],0,1);
$pdf->Cell(50,8,'Email:',0,0);
$pdf->Cell(0,8,$info['email'],0,1);
$pdf->Cell(50,8,'Course:',0,0);
$pdf->Cell(0,8,$info['course'],0,1);
$pdf->Cell(50,8,'Price:',0,0);
$pdf->Cell(0,8,'ksh' . number_format($info['course_price'],2),0,1);
$pdf->Ln(10);
$pdf->Cell(0,0,'Thank you for your enrollment!',0,1,'C');

// Output as download
$pdf->Output('D','Receipt_Course_' . $id . '.pdf');
exit;
