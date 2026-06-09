<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = (int)$_GET['post_id'];


$check = $conn->prepare("
    SELECT id FROM post_likes 
    WHERE user_id=? AND post_id=?
");
$check->bind_param("ii", $user_id, $post_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {

    
    $stmt = $conn->prepare("
        DELETE FROM post_likes 
        WHERE user_id=? AND post_id=?
    ");
    $stmt->bind_param("ii", $user_id, $post_id);
    $stmt->execute();

} else {

    
    $stmt = $conn->prepare("
        INSERT INTO post_likes (user_id, post_id) 
        VALUES (?, ?)
    ");
    $stmt->bind_param("ii", $user_id, $post_id);
    $stmt->execute();
}

header("Location: user_view_post.php?id=" . $post_id);
exit;