<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['reset_email'];
    $otp = $conn->real_escape_string($_POST['otp']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: reset-password.php");
        exit();
    }

    
    $check = $conn->query("SELECT * FROM users WHERE email='$email' AND otp_code='$otp'");
    if ($check->num_rows > 0) {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $conn->query("UPDATE users SET password='$hashed_password', otp_code=NULL WHERE email='$email'");
        unset($_SESSION['reset_email']);
        $_SESSION['success'] = "Password reset successfully. You can now login.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid OTP.";
        header("Location: reset-password.php");
        exit();
    }
}
?>
