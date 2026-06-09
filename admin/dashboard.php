<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require_once "../includes/admin_guard.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4 text-center">Admin Dashboard</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Departments</h5>
                    <a href="departments.php" class="btn btn-primary mt-2">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Batches</h5>
                    <a href="batches.php" class="btn btn-primary mt-2">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Sections</h5>
                    <a href="sections.php" class="btn btn-primary mt-2">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Categories</h5>
                    <a href="categories.php" class="btn btn-warning mt-2">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Posts</h5>
                    <a href="manage_posts.php" class="btn btn-danger mt-2">Approve / Delete</a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="../index.php" class="btn btn-secondary">Back to Website</a>
    </div>

</div>

</body>
</html>
