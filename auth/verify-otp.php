<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];

if (isset($_POST['verify'])) {

    $otp = $_POST['otp'];

    $stmt = $conn->prepare("SELECT otp_code FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $user['otp_code'] == $otp) {

        $update = $conn->prepare("UPDATE users SET is_verified=1, otp_code=NULL WHERE email=?");
        $update->bind_param("s", $email);
        $update->execute();

        unset($_SESSION['email']);

        $_SESSION['success'] = "Email verified. You can login now.";
        header("Location: login.php");
        exit;

    } else {
        $error = "Invalid OTP.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5" style="max-width:400px;">
    <h4>Enter OTP</h4>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="otp" class="form-control mb-2" placeholder="6-digit OTP" required>
        <button name="verify" class="btn btn-primary w-100">Verify</button>
    </form>
</div>

</body>
</html>
