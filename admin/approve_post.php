<?php
session_start();
require_once "../includes/admin_guard.php";
require_once __DIR__ . "/../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: manage_posts.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE posts SET status='approved' WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: manage_posts.php");
exit;
