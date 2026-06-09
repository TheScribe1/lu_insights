<?php
session_start();
require_once __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$name = trim($_POST['name']);
$bio  = trim($_POST['bio']);

$imageName = null;


if (!empty($_FILES['image']['name'])) {

    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp','gif'];

    if (!in_array($ext, $allowed)) {
        die("Invalid image type");
    }

    $imageName = time() . "_" . rand(1000,9999) . "." . $ext;

    $dir = __DIR__ . "/assets/img/";

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $dir . $imageName)) {
        die("Image upload failed");
    }

    $stmt = $conn->prepare("
        UPDATE users
        SET name=?, bio=?, profile_image=?
        WHERE id=?
    ");
    $stmt->bind_param("sssi", $name, $bio, $imageName, $user_id);

} else {

    $stmt = $conn->prepare("
        UPDATE users
        SET name=?, bio=?
        WHERE id=?
    ");
    $stmt->bind_param("ssi", $name, $bio, $user_id);
}

$stmt->execute();

header("Location: profile.php");
exit;