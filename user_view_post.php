<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$post_id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT posts.*, users.name 
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.id=?
");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found");
}

$comments = $conn->prepare("
    SELECT comments.*, users.name 
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE post_id=?
    ORDER BY created_at DESC
");
$comments->bind_param("i", $post_id);
$comments->execute();
$comment_result = $comments->get_result();

$likes = $conn->prepare("SELECT COUNT(*) as total FROM post_likes WHERE post_id=?");
$likes->bind_param("i", $post_id);
$likes->execute();
$like_count = $likes->get_result()->fetch_assoc()['total'];

$liked_stmt = $conn->prepare("
    SELECT id FROM post_likes 
    WHERE user_id=? AND post_id=?
");
$liked_stmt->bind_param("ii", $_SESSION['user_id'], $post_id);
$liked_stmt->execute();
$is_liked = $liked_stmt->get_result()->num_rows > 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<?php include "includes/navbar.php"; ?>

<div class="container mt-4">

<h3><?= htmlspecialchars($post['title']) ?></h3>
<p><strong><?= htmlspecialchars($post['name']) ?></strong></p>

<hr>

<div><?= $post['content'] ?></div>

<?php if (!empty($post['image'])): ?>
<img src="assets/img/posts/<?= $post['image'] ?>" class="img-fluid mt-2">
<?php endif; ?>

<hr>

<a href="like.php?post_id=<?= $post['id'] ?>"
   class="btn <?= $is_liked ? 'btn-danger' : 'btn-outline-danger' ?>">
    ❤️ (<?= $like_count ?>)
</a>

<hr>

<form method="POST" action="comment_add.php">
    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
    <textarea name="comment" class="form-control" required></textarea>
    <button class="btn btn-primary mt-2">Comment</button>
</form>

<hr>

<h5>Comments</h5>

<?php while($c = $comment_result->fetch_assoc()): ?>
<div class="border p-2 mb-2">

    <strong><?= htmlspecialchars($c['name']) ?></strong>

    <p><?= htmlspecialchars($c['comment']) ?></p>

    <?php if (
        $c['user_id'] == $_SESSION['user_id'] ||
        $post['user_id'] == $_SESSION['user_id'] ||
        $_SESSION['role'] === 'admin'
    ): ?>
        <a href="comment_delete.php?id=<?= $c['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Delete comment?')">
           Delete
        </a>
    <?php endif; ?>

</div>
<?php endwhile; ?>

</div>

</body>
</html>