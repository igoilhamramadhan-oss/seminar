<?php

// Menjalankan file ini hanya sekali saja!!!

require_once 'koneksi.php';

$nama_lengkap = "Administrator Kelompok 7";
$username = "admin";
$password = "admin123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO  users(nama_lengkap, username, password) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param(
    $stmt, 
    "sss",
    $nama_lengkap,
    $username,
    $hash
);

if(mysqli_stmt_execute($stmt)) {
    echo "User " . htmlspecialchars($username) . " berhasil dibuat.";
} else {
    echo "Gagal " . htmlspecialchars(mysqli_stmt_error($stmt));
}