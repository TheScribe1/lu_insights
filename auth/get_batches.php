<?php
require_once __DIR__ . "/../config/db.php";

if (!isset($_GET['department_id'])) {
    exit;
}

$dept_id = intval($_GET['department_id']);

$stmt = $conn->prepare("SELECT id, name FROM batches WHERE department_id = ? ORDER BY name ASC");
$stmt->bind_param("i", $dept_id);
$stmt->execute();

$result = $stmt->get_result();

$batches = [];

while ($row = $result->fetch_assoc()) {
    $batches[] = $row;
}

echo json_encode($batches);