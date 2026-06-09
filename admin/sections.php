<?php
session_start();
require_once "../includes/admin_guard.php";
require_once __DIR__ . "/../config/db.php";


if(isset($_POST['add_section'])){
    $batch_id = intval($_POST['batch_id']);
    $dept_id = intval($_POST['dept_id']);
    $name = strtoupper(trim($_POST['name']));

    if(preg_match("/^[A-Z]$/",$name)){
        $stmt = $conn->prepare("INSERT IGNORE INTO sections (batch_id,name) VALUES (?,?)");
        $stmt->bind_param("is",$batch_id,$name);
        $stmt->execute();
    } else {
        $_SESSION['error'] = "Section must be A-Z.";
    }

    header("Location: sections.php?dept=".$dept_id);
    exit;
}


if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $dept = intval($_GET['dept']);

    $conn->query("DELETE FROM sections WHERE id=$id");

    header("Location: sections.php?dept=".$dept);
    exit;
}


$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");

$dept = $_GET['dept'] ?? '';

$sections = null;

if($dept){
    $query = "
    SELECT sections.*, batches.name as batch_name, departments.name as dept_name
    FROM sections
    JOIN batches ON sections.batch_id=batches.id
    JOIN departments ON batches.department_id=departments.id
    WHERE departments.id=".intval($dept)."
    ORDER BY batches.name+0, sections.name ASC
    ";
    $sections = $conn->query($query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sections</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-4">

<h3>Manage Sections</h3>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert alert-danger">
<?= $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>


<form method="GET" class="mb-3">
<select name="dept" class="form-control mb-2" onchange="this.form.submit()">
<option value="">Select Department</option>
<?php while($d = $departments->fetch_assoc()): ?>
<option value="<?= $d['id'] ?>" <?= ($dept==$d['id'])?'selected':'' ?>>
<?= htmlspecialchars($d['name']) ?>
</option>
<?php endwhile; ?>
</select>
</form>

<?php if($dept): ?>


<form method="POST" class="mb-3">

<input type="hidden" name="dept_id" value="<?= $dept ?>">

<select name="batch_id" class="form-control mb-2" required>
<option value="">Select Batch</option>

<?php
$batches = $conn->query("SELECT * FROM batches WHERE department_id=".intval($dept)." ORDER BY name+0");
while($b = $batches->fetch_assoc()):
?>
<option value="<?= $b['id'] ?>">
Batch <?= $b['name'] ?>
</option>
<?php endwhile; ?>

</select>

<div class="input-group">
<input type="text" name="name" maxlength="1" class="form-control" placeholder="Section (A-Z)" required>
<button name="add_section" class="btn btn-success">Add</button>
</div>

</form>


<table class="table table-bordered text-center">
<tr>
<th>Batch</th>
<th>Section</th>
<th>Action</th>
</tr>

<?php while($row = $sections->fetch_assoc()): ?>
<tr>
<td><?= $row['batch_name'] ?></td>
<td><?= $row['name'] ?></td>
<td>
<a href="?delete=<?= $row['id'] ?>&dept=<?= $dept ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete section?')">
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