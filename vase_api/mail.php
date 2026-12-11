<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/src/Exception.php";
require_once __DIR__ . "/src/PHPMailer.php";
require_once __DIR__ . "/src/SMTP.php";

function sendResetCodeEmail(string $toEmail, string $code): bool {
    $mail = new PHPMailer(true);

    $smtp = require __DIR__ . '/../smtp_config.php';
    if (empty($smtp['username']) || empty($smtp['password'])) {
        return false;
    }

    try {
        // Debug (خلّيه 2 مؤقتًا)
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = function($str) {
            error_log("SMTP DEBUG: $str");
        };

        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username = $smtp['username'];
        $mail->Password = $smtp['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom($smtp['username'], "Vase Support");
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = "Password Reset Code";
        $mail->Body    = "<h1>{$code}</h1><p>Valid for 10 minutes</p>";
        $mail->AltBody = "Your code: {$code}";

        $mail->send();
        return true;

    } catch (Exception $e) {
        // ⬅️ هون بس
        error_log("MAIL ERROR: " . $mail->ErrorInfo);
        return false;
    }
}
