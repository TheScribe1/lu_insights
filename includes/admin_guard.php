<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /lu_Insights/auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || $user['role'] !== 'admin') {
    die("Access Denied.");
}
