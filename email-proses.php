<?php
use PHPMailer\PHPMailer\PHPMailer;
require 'vendor/autoload.php';
$mail = new PHPMailer(true);

// Server settings
$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'tutormubatekno@gmail.com';
$mail->Password   = 'hekuvjimgpsabydd';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port       = 465;

    // Recipients
    $mail->setFrom('tutormubatekno@gmail.com', 'Website CRUD App');
    $mail->addAddress($_POST['email_penerima']); // penerima
    $mail->addReplyTo('tutormobatekno@gmail.com', 'Tutorial CRUD');

    $mail->Subject = $_POST['subject'];
    $mail->isHTML(true);
    $mail->Subject = $_POST['subject'] ?? 'Pesan dari Website';
    $mail->Body    = '<h3>Pesan dari Website</h3><p>' . nl2br($_POST['pesan']) . '</p>';

if (!$mail->send()) {
    echo "<script>
            alert('Email gagal dikirim: " . $mail->ErrorInfo . "');
            document.location.href = 'email.php';
            </script>";
} else {
    echo "<script>
            alert('Email berhasil dikirim!');
            document.location.href = 'email.php';
            </script>";
}
    exit();
