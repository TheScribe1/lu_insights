<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Please enter a valid email address.";
        header("Location: login.php");
        exit;
    }

    
    $stmt = $conn->prepare("SELECT id, name, password, role, is_verified, profile_image FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    
    if ($result->num_rows === 0) {
        $_SESSION['error'] = "Email not found.";
        header("Location: login.php");
        exit;
    }

    $user = $result->fetch_assoc();

    
    if ($user['is_verified'] == 0) {
        $_SESSION['error'] = "Please verify your email first.";
        header("Location: login.php");
        exit;
    }

    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_image'] = $user['profile_image'];

        header("Location: /lu_Insights/index.php");
        exit;

    } else {
        $_SESSION['error'] = "Incorrect password.";
        header("Location: login.php");
        exit;
    }
}
?>
