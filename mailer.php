<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer\src\Exception.php';
require 'PHPMailer\src\PHPMailer.php';
require 'PHPMailer\src\SMTP.php';

function sendOTPEmail($toEmail, $otp)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'chuanjintan6@gmail.com';
        $mail->Password = 'xbxk rdem hgsl ghva';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('chuanjintan6@gmail.com', 'Little & Co');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Verification Code';
        $mail->Body = "
            <h3>Password Reset Verification</h3>
            <p>Your verification code is:</p>
            <h2 style='color:#165f84;'>$otp</h2>
            <p>This code will expire in 5 minutes.</p>
        ";

        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'html';

        $mail->send();
        return true;

    } catch (Exception $e) {
        die('Mailer Error: ' . $mail->ErrorInfo);
    }
}
?>