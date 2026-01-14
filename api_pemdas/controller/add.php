<?php
include '../config.php';

if (isset($_GET['jarak'])) {
    $ketinggian = 20 - $_GET['jarak'];
    if ($ketinggian >= 16) {
        $sql = "INSERT INTO air (jarak, status)
        VALUES ('$ketinggian','2')";
    } else {
        $sql = "INSERT INTO air (jarak, status)
        VALUES ('$ketinggian','1')";
    }
    $query = mysqli_query($conn, $sql);
}
