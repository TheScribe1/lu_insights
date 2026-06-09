<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require '../config/mail.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name          = trim($_POST['name']);
    $email         = trim($_POST['email']);
    $student_id    = trim($_POST['student_id']);
    $department_id = (int)$_POST['department_id'];
    $batch_id      = (int)$_POST['batch_id'];
    $section_id    = !empty($_POST['section_id']) ? (int)$_POST['section_id'] : NULL;
    $country_code  = trim($_POST['country_code']);
    $phone         = !empty($_POST['phone']) ? trim($_POST['phone']) : NULL;
    $password      = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $otp           = rand(100000, 999999);

   
    $checkBatch = $conn->prepare("SELECT id FROM batches WHERE id=? AND department_id=?");
    $checkBatch->bind_param("ii", $batch_id, $department_id);
    $checkBatch->execute();
    $checkBatch->store_result();

    if ($checkBatch->num_rows == 0) {
        $_SESSION['error'] = "Invalid department & batch combination.";
        header("Location: register.php");
        exit();
    }

   
    if ($section_id) {
        $checkSection = $conn->prepare("SELECT id FROM sections WHERE id=? AND batch_id=?");
        $checkSection->bind_param("ii", $section_id, $batch_id);
        $checkSection->execute();
        $checkSection->store_result();

        if ($checkSection->num_rows == 0) {
            $_SESSION['error'] = "Invalid section.";
            header("Location: register.php");
            exit();
        }
    }

    

    $check = $conn->prepare("SELECT id FROM users WHERE email=? OR student_id=?");
    $check->bind_param("ss", $email, $student_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Email or Student ID already exists.";
        header("Location: register.php");
        exit();
    }

    
    $profile_image = "default.jpg";

    if (!empty($_FILES['profile_image']['name'])) {

        $target_dir = __DIR__ . "/../assets/img/";
        $file_ext = strtolower(pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed)) {

            $file_name = time() . "_" . uniqid() . "." . $file_ext;
            move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_dir . $file_name);
            $profile_image = $file_name;
        }
    }

   
    $main_admin_email = "sumonahmed5841@gmail.com";

    if (strtolower($email) === strtolower($main_admin_email)) {
        $role = 'admin';
    } else {
        $role = 'user';
    }

    
    $stmt = $conn->prepare("
        INSERT INTO users 
        (student_id, name, email, password, department_id, batch_id, section_id, country_code, phone, profile_image, otp_code, is_verified, role) 
        VALUES 
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)
    ");

    $stmt->bind_param(
        "ssssiiisssss",
        $student_id,
        $name,
        $email,
        $password,
        $department_id,
        $batch_id,
        $section_id,
        $country_code,
        $phone,
        $profile_image,
        $otp,
        $role
    );

    if ($stmt->execute()) {

        if (sendOTP($email, $otp)) {
            $_SESSION['email'] = $email;
            header("Location: verify-otp.php");
            exit();
        } else {
            $_SESSION['error'] = "OTP sending failed.";
            header("Location: register.php");
            exit();
        }
    }

    $_SESSION['error'] = "Registration failed.";
    header("Location: register.php");
    exit();
}
?>