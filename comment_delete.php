<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$comment_id = (int)$_GET['id'];


$stmt = $conn->prepare("
    SELECT comments.user_id AS comment_user,
           posts.user_id AS post_owner,
           comments.post_id
    FROM comments
    JOIN posts ON comments.post_id = posts.id
    WHERE comments.id=?
");
$stmt->bind_param("i", $comment_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Comment not found");
}


if (
    $data['comment_user'] == $user_id ||   
    $data['post_owner'] == $user_id ||     
    $role === 'admin'                      
) {

    $del = $conn->prepare("DELETE FROM comments WHERE id=?");
    $del->bind_param("i", $comment_id);
    $del->execute();

}

header("Location: user_view_post.php?id=" . $data['post_id']);
exit;