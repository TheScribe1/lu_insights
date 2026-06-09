<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>
  <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4" style="width:400px; border-radius:15px;">
      <div class="text-center mb-4">
        <h3>Forgot Password</h3>
      </div>
      <?php if (isset($_SESSION['error'])) {
        echo "<p class='text-danger'>" . $_SESSION['error'] . "</p>";
        unset($_SESSION['error']);
      } ?>
      <?php if (isset($_SESSION['success'])) {
        echo "<p class='text-success'>" . $_SESSION['success'] . "</p>";
        unset($_SESSION['success']);
      } ?>
      <form action="forgot-password-process.php" method="POST">
        <input type="email" name="email" placeholder="University Email" class="form-control mb-2" required>
        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
      </form>
      <div class="mt-3 text-center">
        <a href="login.php">Back to Login</a>
      </div>
    </div>
  </div>
</body>

</html>