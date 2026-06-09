<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require '../config/mail.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);

    $check = $conn->query("SELECT * FROM users WHERE email='$email' AND is_verified=1");
    if ($check->num_rows > 0) {
        $otp = rand(100000,999999);

        
        $conn->query("UPDATE users SET otp_code='$otp' WHERE email='$email'");

        
        if (sendOTP($email, $otp)) {
            $_SESSION['reset_email'] = $email;
            $_SESSION['success'] = "OTP sent to your email.";
            header("Location: reset-password.php");
            exit();
        } else {
            $_SESSION['error'] = "Failed to send OTP. Check SMTP settings.";
            header("Location: forgot-password.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email not registered or not verified.";
        header("Location: forgot-password.php");
        exit();
    }
}
?>
