<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT * FROM posts 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Posts</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<?php include "includes/navbar.php"; ?>

<div class="container mt-4">

    <h3 class="mb-4">My Posts</h3>

    <?php while($row = $result->fetch_assoc()): ?>

        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                
                <h5><?= htmlspecialchars($row['title']) ?></h5>

                
                <p class="mb-1">
                    Status: 
                    <strong><?= htmlspecialchars($row['status']) ?></strong>
                </p>

                
                <small class="text-muted d-block mb-2">
                    <?= date("d M Y h:i A", strtotime($row['created_at'])) ?>
                </small>

                
                <?php if (!empty($row['image'])): ?>
                    <img src="assets/img/posts/<?= $row['image'] ?>"
                         class="img-fluid mb-2"
                         style="max-height:350px; border-radius:10px;">
                <?php endif; ?>

                
                <div>
                    <?= html_entity_decode($row['content']) ?>
                </div>
                <a href="user_view_post.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
    View
</a>
                <a href="edit_post.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_post.php?id=<?= $row['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this post?')">
                   Delete
                </a>

                
            </div>
        </div>

    <?php endwhile; ?>

</div>

</body>
</html>