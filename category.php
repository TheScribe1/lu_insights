<?php
session_start();
require_once "config/db.php";


$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($category_id <= 0) {
    die("Invalid category");
}

$stmt = $conn->prepare("SELECT name FROM categories WHERE id=?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    die("Category not found");
}

$stmt = $conn->prepare("
    SELECT posts.*, users.name, users.profile_image 
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.status='approved' 
    AND posts.category_id=?
    ORDER BY posts.created_at DESC
");

$stmt->bind_param("i", $category_id);
$stmt->execute();
$posts = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($category['name']) ?> Posts</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<?php include "includes/navbar.php"; ?>

<div class="container mt-5">

    <h3 class="mb-4">
        Category: <?= htmlspecialchars($category['name']) ?>
    </h3>

    <?php if ($posts->num_rows === 0): ?>
        <div class="alert alert-info">
            No posts found in this category.
        </div>
    <?php endif; ?>

    <?php while($row = $posts->fetch_assoc()): ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">

                
                <div class="d-flex align-items-center mb-2">

                    <img src="assets/img/<?= $row['profile_image'] ?? 'default.jpg' ?>"
                         width="40" height="40"
                         class="rounded-circle me-2">

                    <strong><?= htmlspecialchars($row['name']) ?></strong>

                    <small class="text-muted ms-2">
                        <?= date("d M Y h:i A", strtotime($row['created_at'])) ?>
                    </small>

                </div>

                
                <h5><?= htmlspecialchars($row['title']) ?></h5>

                
                <div>
                    <?= $row['content'] ?>
                </div>

                
                <?php if (!empty($row['image'])): ?>
                    <img src="assets/img/posts/<?= $row['image'] ?>"
                         class="img-fluid mt-2"
                         style="max-height:400px; border-radius:10px;">
                <?php endif; ?>

            </div>
        </div>

    <?php endwhile; ?>

</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>