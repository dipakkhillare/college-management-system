<?php
require('fpdf/fpdf.php');
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$pdf = new FPDF('L','mm',array(86,54));
$pdf->AddPage();

/* Gradient Style Background */
$pdf->SetFillColor(230,240,255);
$pdf->Rect(0,0,86,54,'F');

/* Header */
$pdf->SetFillColor(20,50,120);
$pdf->Rect(0,0,86,13,'F');

$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Arial','B',9);
$pdf->SetXY(0,3);
$pdf->Cell(86,4,'SSB College, Jintur',0,1,'C');

$pdf->SetFont('Arial','',6);
$pdf->Cell(86,4,'Official Student Identity Card',0,1,'C');

/* Logo */
$logo = __DIR__.'/images/logo.png';
if(file_exists($logo)){
    $pdf->Image($logo,4,2,8);
}

/* Photo Box */
$pdf->SetFillColor(255,255,255);
$pdf->Rect(5,16,22,26,'F');

$photo = (!empty($row['photo'])) ? $row['photo'] : 'default_photo.jpg';
$photoPath = __DIR__.'/images/'.$photo;

if(file_exists($photoPath)){
    $pdf->Image($photoPath,6,17,20,24);
}

/* Student Name */
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','B',8);
$pdf->SetXY(30,17);
$pdf->Cell(50,5,strtoupper($row['name']),0,1);

/* Details Section */
$pdf->SetFont('Arial','',6);

$pdf->SetX(30);
$pdf->Cell(50,4,'Student ID : '.$row['student_id'],0,1);

$pdf->SetX(30);
$pdf->Cell(50,4,'Course      : '.$row['course'],0,1);

$pdf->SetX(30);
$pdf->Cell(50,4,'Year        : '.$row['year'],0,1);

$pdf->SetX(30);
$pdf->Cell(50,4,'Phone       : '.$row['phone'],0,1);

/* Stylish Divider Line */
$pdf->SetDrawColor(20,50,120);
$pdf->Line(5,44,81,44);

/* Signature */
$sign = __DIR__.'/images/principal_sign.png';
if(file_exists($sign)){
    $pdf->Image($sign,50,46,20);
}

$pdf->SetFont('Arial','',5);
$pdf->SetXY(50,51);
$pdf->Cell(20,3,'Principal Signature',0,0,'C');

/* Border */
$pdf->SetDrawColor(0,0,0);
$pdf->Rect(1,1,84,52);

$pdf->Output();
?>