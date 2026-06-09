<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LU Blog Login</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
  <div class="card shadow p-4" style="width:400px; border-radius:15px;">
    <div class="text-center mb-4">
      <img src="../assets/img/lu.png" alt="LU Insights" style="width:120px;">
      <h3 class="mt-2">Login</h3>
    </div>

    
    <?php 
    if(isset($_SESSION['error'])) { 
        echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>"; 
        unset($_SESSION['error']); 
    } 
    ?>

    <form action="login_process.php" method="POST">
      
      <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>

      
      <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
      
      
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <div class="mt-3 text-center">
      <p>Don't have an account? <a href="register.php">Sign Up</a></p>
      <p><a href="forgot-password.php">Forgot Password?</a></p>
    </div>
  </div>
</div>
</body>
</html>
