<?php
require 'connection.php';
require('fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);

$pdf->Cell(15,10,'Id');
$pdf->Cell(45,10,'Name');
$pdf->Cell(70,10,'Email');
$pdf->Cell(40,10,'Phone_no');
$pdf->Ln();


$result = mysqli_query($conn, "SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)){
    $pdf->Cell(15,10,$row['id']);
    $pdf->Cell(45,10,$row['name']);
    $pdf->Cell(70,10,$row['email']);
    $pdf->Cell(40,10,$row['phone_no']);
    $pdf->Ln();
}

$pdf->Output();
?>
