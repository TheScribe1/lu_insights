<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$post_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT * FROM posts WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found or not yours.");
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $content = $_POST['content']; 
    $category_id = (int)$_POST['category_id'];

    $imageName = $post['image'];

    
    if (!empty($_FILES['image']['name'])) {

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $imageName = time() . "_" . rand(1000,9999) . "." . $ext;

        $dir = $_SERVER['DOCUMENT_ROOT'] . "/lu_Insights/assets/img/posts/";
        move_uploaded_file($_FILES['image']['tmp_name'], $dir . $imageName);
    }

    $stmt = $conn->prepare("
        UPDATE posts 
        SET title=?, content=?, category_id=?, image=?, status='pending'
        WHERE id=? AND user_id=?
    ");

    $stmt->bind_param("ssissi", $title, $content, $category_id, $imageName, $post_id, $user_id);
    $stmt->execute();

    header("Location: my_posts.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Edit Post</h3>

<form method="POST" enctype="multipart/form-data">


<input type="text" name="title"
       class="form-control mb-2"
       value="<?= htmlspecialchars($post['title']) ?>"
       required>


<select name="category_id" class="form-control mb-2" required>
<?php while($c = $categories->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"
<?= $c['id']==$post['category_id']?'selected':'' ?>>
<?= htmlspecialchars($c['name']) ?>
</option>
<?php endwhile; ?>
</select>


<textarea id="summernote" name="content">
<?= $post['content'] ?>
</textarea>


<?php if($post['image']): ?>
    <div class="mt-2">
        <img src="assets/img/posts/<?= $post['image'] ?>" width="150">
    </div>
<?php endif; ?>


<input type="file" name="image" class="form-control mt-2">

<button class="btn btn-success mt-3">Update Post</button>

</form>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 250
    });
});
</script>

</body>
</html>