<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = (int)$_POST['post_id'];
$comment = trim($_POST['comment']);

if (!empty($comment)) {

    $stmt = $conn->prepare("
        INSERT INTO comments (user_id, post_id, comment)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iis", $user_id, $post_id, $comment);
    $stmt->execute();
}

header("Location: user_view_post.php?id=" . $post_id);
exit;