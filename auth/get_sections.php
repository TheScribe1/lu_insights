<?php
require_once __DIR__ . "/../config/db.php";

if (!isset($_GET['batch_id'])) {
    exit;
}

$batch_id = intval($_GET['batch_id']);

$stmt = $conn->prepare("SELECT id, name FROM sections WHERE batch_id = ? ORDER BY name ASC");
$stmt->bind_param("i", $batch_id);
$stmt->execute();

$result = $stmt->get_result();

$sections = [];

while ($row = $result->fetch_assoc()) {
    $sections[] = $row;
}

echo json_encode($sections);