<?php
session_start();
require_once "config/db.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$conn->begin_transaction();

try {

    $stmt = $conn->prepare("DELETE FROM comments WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM post_likes WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM posts WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $conn->commit();

    session_destroy();

    header("Location: index.php");
    exit;

} catch (Exception $e) {

    $conn->rollback();
    die($e->getMessage());
}