<?php
session_start();
require_once "../includes/admin_guard.php";
require_once __DIR__ . "/../config/db.php";

$result = $conn->query("
    SELECT posts.*, users.name 
    FROM posts 
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Posts</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h3>Manage Posts</h3>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>

                        
                        <a href="view_post.php?id=<?= $row['id'] ?>" 
                           class="btn btn-info btn-sm">
                           View
                        </a>

                        
                        <?php if($row['status'] !== 'approved'): ?>
                            <a href="approve_post.php?id=<?= $row['id'] ?>" 
                               class="btn btn-success btn-sm">
                               Approve
                            </a>
                        <?php endif; ?>

                        
                        <a href="delete_post.php?id=<?= $row['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this post?')">
                           Delete
                        </a>

                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>