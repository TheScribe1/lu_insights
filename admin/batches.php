<?php
session_start();
require_once "../includes/admin_guard.php";
require_once __DIR__ . "/../config/db.php";


if(isset($_POST['add_batch'])){
    $department_id = intval($_POST['department_id']);
    $name = intval($_POST['name']);

    if($department_id && $name){
        $check = $conn->prepare("SELECT id FROM batches WHERE department_id=? AND name=?");
        $check->bind_param("ii", $department_id, $name);
        $check->execute();
        $check->store_result();

        if($check->num_rows == 0){
            $stmt = $conn->prepare("INSERT INTO batches (department_id,name) VALUES (?,?)");
            $stmt->bind_param("ii",$department_id,$name);
            $stmt->execute();
        } else {
            $_SESSION['error'] = "Batch already exists.";
        }
    }

    header("Location: batches.php?dept=".$department_id);
    exit;
}


if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $dept = intval($_GET['dept']);

    $conn->query("DELETE FROM batches WHERE id=$id");

    header("Location: batches.php?dept=".$dept);
    exit;
}


$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");

$selected_dept = $_GET['dept'] ?? '';

$batches = null;

if($selected_dept){
    $stmt = $conn->prepare("
        SELECT * FROM batches
        WHERE department_id=?
        ORDER BY name+0 ASC
    ");
    $stmt->bind_param("i",$selected_dept);
    $stmt->execute();
    $batches = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Batches</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-4">

<h3>Manage Batches</h3>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert alert-danger">
<?= $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>


<form method="GET" class="mb-3">
<select name="dept" class="form-control mb-2" onchange="this.form.submit()">
<option value="">Select Department</option>
<?php while($d = $departments->fetch_assoc()): ?>
<option value="<?= $d['id'] ?>" <?= ($selected_dept==$d['id'])?'selected':'' ?>>
<?= htmlspecialchars($d['name']) ?>
</option>
<?php endwhile; ?>
</select>
</form>

<?php if($selected_dept): ?>


<form method="POST" class="mb-3">
<input type="hidden" name="department_id" value="<?= $selected_dept ?>">

<div class="input-group">
<input type="number" name="name" class="form-control" placeholder="Batch Number" required>
<button name="add_batch" class="btn btn-success">Add</button>
</div>
</form>


<table class="table table-bordered text-center">
<tr>
<th>Batch</th>
<th>Action</th>
</tr>

<?php while($row = $batches->fetch_assoc()): ?>
<tr>
<td>Batch <?= $row['name'] ?></td>
<td>
<a href="?delete=<?= $row['id'] ?>&dept=<?= $selected_dept ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete batch?')">
Delete
</a>
</td>
</tr>
<?php endwhile; ?>

</table>

<?php endif; ?>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>
</body>
</html>