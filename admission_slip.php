<?php
require('fpdf/fpdf.php');
include 'db.php';

$id = intval($_GET['id']);

/* ===== Fetch Student + Course ===== */
$result = mysqli_query($conn,"
SELECT students.*, courses.course_name 
FROM students
LEFT JOIN courses ON students.course_id = courses.id
WHERE students.id = $id
");

$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Student Not Found");
}

/* ===== Fetch Fee Details ===== */
$fee = mysqli_query($conn,"
SELECT * FROM fees 
WHERE student_id = '".$row['student_id']."' 
ORDER BY id DESC LIMIT 1
");

$fee_row = mysqli_fetch_assoc($fee);

$fee_amount = $fee_row ? $fee_row['amount'] : "15000";
$fee_status = $fee_row ? $fee_row['status'] : "PAID";

/* ===== Create PDF ===== */
$pdf = new FPDF();
$pdf->AddPage();

/* Header Background */
$pdf->SetFillColor(20,50,120);
$pdf->Rect(0,0,210,30,'F');

/* Logo */
$logo = __DIR__.'/images/logo.png';
if(file_exists($logo)){
    $pdf->Image($logo,15,5,20);
}

/* College Name */
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Arial','B',18);
$pdf->SetXY(0,10);
$pdf->Cell(210,8,'SSB College, Jintur',0,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->Cell(210,6,'Official Admission Confirmation Slip',0,1,'C');

/* Reset color */
$pdf->SetTextColor(0,0,0);

/* Date */
$pdf->SetFont('Arial','',10);
$pdf->SetXY(150,40);
$pdf->Cell(50,6,'Date: '.date("d-m-Y"),0,1);

/* Student Info Title */
$pdf->SetFont('Arial','B',14);
$pdf->SetXY(20,45);
$pdf->Cell(100,8,'Student Information',0,1);

/* Table Function */
$pdf->SetFont('Arial','',11);
$pdf->SetXY(20,55);

function rowData($pdf,$label,$value){
    $pdf->Cell(50,8,$label,1);
    $pdf->Cell(120,8,$value,1);
    $pdf->Ln();
}

/* Student Data */
rowData($pdf,'Full Name',$row['name']);
rowData($pdf,'Student ID',$row['student_id']);
rowData($pdf,'Course',$row['course_name']);
rowData($pdf,'Year',$row['year']);
rowData($pdf,'Phone',$row['phone']);
rowData($pdf,'Email',$row['email']);

/* Fee Section */
$pdf->Ln(5);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(100,8,'Fee Details',0,1);

$pdf->SetFont('Arial','',11);

$pdf->Cell(50,8,'Admission Fee',1);
$pdf->Cell(120,8,'Rs. '.$fee_amount,1);
$pdf->Ln();

$pdf->Cell(50,8,'Status',1);
$pdf->Cell(120,8,$fee_status,1);
$pdf->Ln();

/* Signature */
$sign = __DIR__.'/images/principal_sign.png';
if(file_exists($sign)){
    $pdf->Image($sign,140,210,40);
}

$pdf->SetFont('Arial','',10);
$pdf->SetXY(140,250);
$pdf->Cell(50,6,'Principal Signature',0,1,'C');

/* Footer */
$pdf->SetY(-25);
$pdf->SetFont('Arial','I',9);
$pdf->Cell(0,10,'This is a system generated admission slip.',0,0,'C');

$pdf->Output();
?>