<?php
include '../config.php';

$res = mysqli_query($conn, "SELECT MAX(jarak) AS jarak_tertinggi, MIN(jarak) AS jarak_terendah, AVG(jarak) AS rata_rata FROM air");

if ($res->num_rows > 0) {
    $data = $res->fetch_assoc();
} else {
    $data = ['error' => 'Tidak ada data'];
}

// Contoh menggunakan Chart.js
$chartData = [
    'tertinggi' => $data['jarak_tertinggi'],
    'terendah' => $data['jarak_terendah'],
    'rata_rata' => $data['rata_rata'],
];

header('Content-Type: application/json');
echo json_encode($chartData);
