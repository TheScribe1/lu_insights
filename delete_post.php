<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$post_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT image FROM posts WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Unauthorized or post not found");
}


if (!empty($post['image'])) {
    $file = __DIR__ . "/assets/img/posts/" . $post['image'];
    if (file_exists($file)) {
        unlink($file);
    }
}


$del = $conn->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
$del->bind_param("ii", $post_id, $user_id);
$del->execute();

header("Location: my_posts.php");
exit;