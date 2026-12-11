<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 🔥 المسارات الصحيحة حسب اسم المجلد عندك
require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';

function sendVerificationEmail($toEmail, $code) {

    $mail = new PHPMailer(true);

    $smtp = require __DIR__ . '/../smtp_config.php';
    if (empty($smtp['username']) || empty($smtp['password'])) {
        return false;
    }

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username = $smtp['username'];
        $mail->Password = $smtp['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email info
        $mail->setFrom($smtp['username'], 'Vase System');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Code';
        $mail->Body = "
            <h3>Password Reset</h3>
            <p>Your verification code is:</p>
            <h2 style='color:#18b77e;'>$code</h2>
            <p>This code expires in 10 minutes.</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
