<?php
session_start();
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
  <div class="card shadow p-4" style="width:400px; border-radius:15px;">
    <h4 class="text-center mb-3">Reset Password</h4>

    <?php 
    if(isset($_SESSION['error'])) { echo "<p class='text-danger'>".$_SESSION['error']."</p>"; unset($_SESSION['error']); } ?>
    
    <form action="reset-password-process.php" method="POST">
      <input type="text" name="otp" placeholder="Enter OTP" class="form-control mb-2" required>
      <input type="password" name="new_password" placeholder="New Password" class="form-control mb-2" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" class="form-control mb-2" required>
      <button type="submit" class="btn btn-success w-100">Reset Password</button>
    </form>
  </div>
</div>
</body>
</html>
