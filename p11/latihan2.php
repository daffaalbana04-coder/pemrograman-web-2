<?php
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$dbname = "lat_dbase";

if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname`")) {
    die("Database gagal dibuat: " . mysqli_error($conn));
}

if (!mysqli_select_db($conn, $dbname)) {
    die("Gagal terhubung ke database $dbname: " . mysqli_error($conn));
}

echo "Koneksi ke database $dbname berhasil";

mysqli_close($conn);
?>