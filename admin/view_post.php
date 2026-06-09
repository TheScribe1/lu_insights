<?php
session_start();
require_once "../includes/admin_guard.php";
require_once __DIR__ . "/../config/db.php";

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT posts.*, users.name 
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if(!$post){
    die("Post not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Post</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2><?= htmlspecialchars($post['title']) ?></h2>
    <p><strong>Author:</strong> <?= htmlspecialchars($post['name']) ?></p>
    <hr>

    <div>
    <?= $post['content'] ?>
</div>

<?php if (!empty($post['image'])): ?>
    <img src="/lu_Insights/assets/img/posts/<?= $post['image'] ?>" 
         style="max-width:100%; margin-top:10px;">
<?php endif; ?>
    <hr>

    <?php if($post['status'] !== 'approved'): ?>
        <a href="approve_post.php?id=<?= $post['id'] ?>" 
           class="btn btn-success">
           Approve
        </a>
    <?php endif; ?>

    <a href="manage_posts.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>