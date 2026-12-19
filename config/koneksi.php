<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "db_seminar";

$koneksi = mysqli_connect($host, $username, $password, $database);

if(!$koneksi) {
    die("Koneksi Gagal! : " . htmlspecialchars(mysqli_connect_error()));
}

mysqli_set_charset($koneksi, "utf8mb4");