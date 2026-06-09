<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require_once "../includes/admin_guard.php";


if(isset($_POST['add_department'])){
    $name = trim($_POST['name']);

    if(!empty($name)){
        $check = $conn->prepare("SELECT id FROM departments WHERE name=?");
        $check->bind_param("s", $name);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $_SESSION['error'] = "Department already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
            $stmt->bind_param("s", $name);
            $stmt->execute();
        }
    }
    header("Location: departments.php");
    exit;
}


if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM departments WHERE id=$id");
    header("Location: departments.php");
    exit;
}


if(isset($_POST['update_department'])){
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);

    if(!empty($name)){
        $stmt = $conn->prepare("UPDATE departments SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
    }
    header("Location: departments.php");
    exit;
}

$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Departments</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-5">

<h3>Manage Departments</h3>

<form method="POST" class="mb-3">
    <div class="input-group">
        <input type="text" name="name" class="form-control" placeholder="Department Name" required>
        <button name="add_department" class="btn btn-success">Add</button>
    </div>
</form>

<table class="table table-bordered text-center">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Action</th>
</tr>

<?php while($row = $departments->fetch_assoc()): ?>
<tr>
<form method="POST">
    <td><?= $row['id'] ?></td>

    <td>
        <input type="text"
               name="name"
               value="<?= htmlspecialchars($row['name']) ?>"
               class="form-control"
               readonly
               id="name_<?= $row['id'] ?>">
    </td>

    <td>
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <button type="button"
                class="btn btn-warning btn-sm"
                onclick="enableEdit(<?= $row['id'] ?>)">
            Edit
        </button>

        <button type="submit"
                name="update_department"
                class="btn btn-success btn-sm d-none"
                id="save_<?= $row['id'] ?>">
            Save
        </button>

        <a href="?delete=<?= $row['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete?')">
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
function enableEdit(id){
    document.getElementById("name_" + id).removeAttribute("readonly");
    document.getElementById("save_" + id).classList.remove("d-none");
}
</script>

</body>
</html>