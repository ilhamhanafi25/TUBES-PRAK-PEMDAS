<?php
include '../config.php';
$query = mysqli_query($conn, "SELECT * FROM air ORDER BY timestamp ASC");

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
