<?php
require '../../config.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM hadirin ORDER BY created_at DESC");
$data = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($data);
