<?php
require('fpdf.php');
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

// PDF CREATE
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

$pdf->Cell(40,10,"User Details");
$pdf->Ln();

$pdf->SetFont('Arial','',12);
$pdf->Cell(40,10,"Name: $name");
$pdf->Ln();
$pdf->Cell(40,10,"Email: $email");
$pdf->Ln();
$pdf->Cell(40,10,"Phone: $phone");

// Save PDF
$file = "user.pdf";
$pdf->Output("F", $file);

// MAIL SEND
$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'ankursingh9065@gmail.com';
$mail->Password = 'ofwl txfq pjdm vidh';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('your_email@gmail.com', 'Admin');
$mail->addAddress($email);

$mail->Subject = "Your Data PDF";
$mail->Body = "Please find attached PDF.";

$mail->addAttachment($file);

$mail->send();

echo "PDF Sent Successfully!";
?>