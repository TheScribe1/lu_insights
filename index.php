<?php
session_start();
require_once "config/db.php";

$posts = $conn->query("
    SELECT posts.*, users.name, users.profile_image 
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.status='approved'
    ORDER BY posts.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>LU Blog</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/navbar.php"; ?>

<div class="container mt-5">

    <h2 class="mb-4">Latest Posts</h2>

    <?php while($row = $posts->fetch_assoc()): ?>

<a href="user_view_post.php?id=<?= $row['id'] ?>" 
   style="text-decoration:none; color:inherit;">

    <div class="card mb-4 shadow-sm">
        <div class="card-body">

            
            <div class="d-flex align-items-center mb-2">
                <img src="assets/img/<?= $row['profile_image'] ?>" 
                     width="40" height="40" 
                     class="rounded-circle me-2">

                <strong><?= htmlspecialchars($row['name']) ?></strong>

                <small class="text-muted ms-2">
                    <?= date("d M Y h:i A", strtotime($row['created_at'])) ?>
                </small>
            </div>

          
            <h5><?= htmlspecialchars($row['title']) ?></h5>

            
            <div>
                <?= html_entity_decode($row['content']) ?>
            </div>

           
            <?php if (!empty($row['image'])): ?>
                <img src="assets/img/posts/<?= $row['image'] ?>"
                     class="img-fluid mt-2"
                     style="max-height:400px; border-radius:10px;">
            <?php endif; ?>

        </div>
    </div>

</a>

<?php endwhile; ?>

</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<?php include "includes/footer.php"; ?>
</body>
</html>