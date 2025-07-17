<?php
use PHPMailer\PHPMailer\PHPMailer;
require 'vendor/autoload.php';
$mail = new PHPMailer(true);

// Server settings
$mail->SMTPDebug  = 2;
$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'tutormubatekno@gmail.com';
$mail->Password   = 'hekuvjimgpsabydd';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port       = 465;

    // Recipients
    $mail->setFrom('tutormobatekno@gmail.com', 'Tutorial CRUD');
    $mail->addAddress($_POST['email_penerima']); // penerima
    $mail->addReplyTo('tutormobatekno@gmail.com', 'Tutorial CRUD');

    $mail->Subject = $_POST['subject'];
    $mail->Body = $_POST['pesan'];

    if ($mail->send()) {
    echo "<script>
        alert('Email Berhasil Dikirimkan');
        document.location.href = 'email.php';
    </script>";
    } else {
        echo "<script>
            alert('Email Gagal Dikirimkan');
            document.location.href = 'email.php';
        </script>";
    }
    exit();
