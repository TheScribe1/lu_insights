<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}


$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $category_id = (int)$_POST['category_id'];

    $imageName = null;

    
    if (!empty($_FILES['image']['name'])) {

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed)) {
            die("Invalid image type");
        }

        $imageName = time() . "_" . rand(1000,9999) . "." . $ext;

        $dir = $_SERVER['DOCUMENT_ROOT'] . "/lu_Insights/assets/img/posts/";

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $dir . $imageName)) {
            die("Image upload failed");
        }
    }

    
    $stmt = $conn->prepare("
        INSERT INTO posts (user_id, category_id, title, content, image, status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");

    $stmt->bind_param("iisss", $user_id, $category_id, $title, $content, $imageName);

    if ($stmt->execute()) {
        header("Location: my_posts.php");
        exit;
    } else {
        die("Database insert failed");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3>Create Post</h3>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" class="form-control mb-2" placeholder="Post Title" required>

        <select name="category_id" class="form-control mb-2" required>
            <option value="">Select Category</option>
            <?php while($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="file" name="image" class="form-control mb-2" accept="image/*">

        <textarea id="content" name="content"></textarea>

        <button class="btn btn-success mt-3">Publish Post</button>

    </form>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function() {
    $('#content').summernote({
        height: 250
    });
});
</script>

</body>
</html>