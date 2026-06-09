<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require_once "../includes/admin_guard.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}



if(isset($_POST['add_category'])){

    $name = trim($_POST['name']);

    if(!empty($name)){

        $check = $conn->prepare("SELECT id FROM categories WHERE name=?");
        $check->bind_param("s", $name);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $_SESSION['error'] = "Category already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $name);

            if($stmt->execute()){
                $_SESSION['success'] = "Category added successfully.";
            } else {
                $_SESSION['error'] = "Something went wrong.";
            }
        }
    }

    header("Location: categories.php");
    exit;
}



if(isset($_POST['update_category'])){

    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);

    if(!empty($name)){

        $check = $conn->prepare("SELECT id FROM categories WHERE name=? AND id!=?");
        $check->bind_param("si", $name, $id);
        $check->execute();
        $check->store_result();

        if($check->num_rows == 0){

            $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
            $stmt->bind_param("si", $name, $id);
            $stmt->execute();

            $_SESSION['success'] = "Updated successfully.";

        } else {
            $_SESSION['error'] = "Category already exists.";
        }
    }

    header("Location: categories.php");
    exit;
}



if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id=$id");

    header("Location: categories.php");
    exit;
}



$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h3>Manage Categories</h3>

    
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>


    
    <form method="POST" class="mb-3">
        <div class="input-group">
            <input type="text" name="name" class="form-control" placeholder="Category Name" required>
            <button name="add_category" class="btn btn-success">Add</button>
        </div>
    </form>


    
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

        <?php while($row = $categories->fetch_assoc()): ?>
        <tr>

        <form method="POST">

            <td><?= $row['id'] ?></td>

            <td>
                <input type="text"
                       name="name"
                       value="<?= htmlspecialchars($row['name']) ?>"
                       class="form-control"
                       id="name<?= $row['id'] ?>"
                       disabled>
            </td>

            <td>

                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                <button type="button"
                        class="btn btn-warning btn-sm"
                        onclick="enableEdit(<?= $row['id'] ?>)">
                    Edit
                </button>

                <button type="submit"
                        name="update_category"
                        class="btn btn-success btn-sm"
                        id="save<?= $row['id'] ?>"
                        style="display:none;">
                    Save
                </button>

                <a href="?delete=<?= $row['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this category?')">
                   Delete
                </a>

            </td>

        </form>

        </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

<script>
function enableEdit(id) {
    document.getElementById("name"+id).disabled = false;
    document.getElementById("save"+id).style.display = "inline-block";
}
</script>

</body>
</html>