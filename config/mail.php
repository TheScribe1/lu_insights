<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';
require_once __DIR__ . '/../PHPMailer/Exception.php';

function sendOTP($toEmail, $otp)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sumonahmed5841@gmail.com';      
        $mail->Password   = 'pldekiqrekwpxpqh';        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;


        $mail->setFrom('sumonahmed5841@gmail.com', 'Leading University Blog');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Email Verification | LU Insights';

        $mail->Body = "
            <div style='font-family:Arial,sans-serif; padding:20px'>
                <h2>Leading University – Blog</h2>
                <p>Your verification code is:</p>
                <h1 style='letter-spacing:4px;'>$otp</h1>
                <p>This code is confidential. Do not share it.</p>
            </div>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}

?>