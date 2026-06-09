<?php
require_once __DIR__ . "/../config/db.php";

$id = $_GET['id'];

$dept = $conn->query("SELECT * FROM departments WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])) {
    $name = $_POST['name'];

    $conn->query("UPDATE departments SET name='$name' WHERE id=$id");

    header("Location: departments.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h3>Edit Department</h3>

    <form method="POST">

        <input type="text"
               name="name"
               value="<?= htmlspecialchars($dept['name']) ?>"
               class="form-control mb-3"
               required>

        <button name="update" class="btn btn-success">
            Update
        </button>

    </form>

</div>

</body>
</html>