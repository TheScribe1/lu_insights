<?php
session_start();
require_once __DIR__ . "/../config/db.php";


$departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LU Blog Signup</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

  <div class="card shadow p-4 w-100" style="max-width:500px; border-radius:15px;">

    <div class="text-center mb-4">
      <img src="../assets/img/lu.png" style="width:100px;">
      <h3 class="mt-2">Sign Up</h3>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="register_process.php" method="POST" enctype="multipart/form-data">

        <input type="text" name="name" class="form-control mb-2"
               placeholder="Full Name"
               pattern="^[A-Za-z ]{3,100}$"
               required>

        <input type="email" name="email" class="form-control mb-2"
               placeholder="Email Address"
               required>

        <input type="text" name="student_id" class="form-control mb-2"
               placeholder="Student ID"
               pattern="^[0-9]+$"
               required>

        
        <select name="department_id" id="department" class="form-control mb-2" required>
            <option value="">Select Department</option>
            <?php while($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>">
                    <?= htmlspecialchars($d['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        
        <select name="batch_id" id="batch" class="form-control mb-2" required>
            <option value="">Select Batch</option>
        </select>

        
        <select name="section_id" id="section" class="form-control mb-2" required>
            <option value="">Select Section</option>
        </select>

        
        <div class="row mb-2">
            <div class="col-4">
                <select name="country_code" class="form-control">
                    <option value="+880" selected>+880</option>
                    <option value="+91">+91</option>
                    <option value="+1">+1</option>
                    <option value="+44">+44</option>
                </select>
            </div>
            <div class="col-8">
                <input type="text" name="phone" class="form-control"
                       placeholder="Phone (Optional)">
            </div>
        </div>

        <label>Profile Image</label>
        <input type="file" name="profile_image" class="form-control mb-2" accept="image/*">

        <input type="password" name="password" class="form-control mb-3"
               placeholder="Password"
               minlength="6"
               required>

        <button class="btn btn-success w-100">Create Account</button>

    </form>

    <div class="mt-3 text-center">
        <a href="login.php">Already have an account?</a>
    </div>

  </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>


<script>

document.getElementById("department").addEventListener("change", function () {

    let deptId = this.value;

    fetch("get_batches.php?department_id=" + deptId)
        .then(res => res.json())
        .then(data => {

            let batch = document.getElementById("batch");
            batch.innerHTML = '<option value="">Select Batch</option>';

            data.forEach(item => {
                batch.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });

            document.getElementById("section").innerHTML =
                '<option value="">Select Section</option>';
        });
});


document.getElementById("batch").addEventListener("change", function () {

    let batchId = this.value;

    fetch("get_sections.php?batch_id=" + batchId)
        .then(res => res.json())
        .then(data => {

            let section = document.getElementById("section");
            section.innerHTML = '<option value="">Select Section</option>';

            data.forEach(item => {
                section.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });
        });
});
</script>

</body>
</html>