<?php
session_start();
require_once __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT users.*,
           departments.name AS dept_name,
           batches.name AS batch_name,
           sections.name AS section_name
    FROM users
    LEFT JOIN departments ON users.department_id = departments.id
    LEFT JOIN batches ON users.batch_id = batches.id
    LEFT JOIN sections ON users.section_id = sections.id
    WHERE users.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<?php include "includes/navbar.php"; ?>

<div class="container mt-5">
    <div class="row">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">

                    <img src="assets/img/<?= $user['profile_image'] ?? 'default.jpg' ?>"
                         class="rounded-circle mb-3"
                         style="width:120px; height:120px; object-fit:cover;">

                    <h5><?= htmlspecialchars($user['name']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>

                    <hr>

                    <p><strong>Student ID:</strong> <?= htmlspecialchars($user['student_id']) ?></p>
                    <p><strong>Department:</strong> <?= htmlspecialchars($user['dept_name']) ?></p>
                    <p><strong>Batch:</strong> <?= htmlspecialchars($user['batch_name']) ?></p>
                    <p><strong>Section:</strong> <?= htmlspecialchars($user['section_name']) ?></p>

                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5>Edit Profile</h5>

                    <form method="POST" action="update_profile.php" enctype="multipart/form-data">

                        <label>Name</label>
                        <input type="text" name="name"
                               value="<?= htmlspecialchars($user['name']) ?>"
                               class="form-control mb-2">

                        <label>Bio</label>
                        <textarea name="bio" class="form-control mb-2"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>

                        <label>Profile Image</label>
                        <input type="file" name="image" class="form-control mb-3">

                        <button type="submit" class="btn btn-primary">
                            Update Profile
                        </button>

                    </form>

                    <hr>

                    <form method="POST" action="delete_account.php"
                          onsubmit="return confirm('This will permanently delete your account. Continue?')">

                        <button type="submit" class="btn btn-danger">
                            Delete Account
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>