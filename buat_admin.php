<?php

// Menjalankan file ini hanya sekali saja!!!

// require_once 'config/koneksi.php';

// $nama_lengkap = "Administrator Kelompok 7";
// $username = "admin";
// $password = "admin123";
// $role = "admin";

// $hash = password_hash($password, PASSWORD_DEFAULT);

// $query = "INSERT INTO  users(nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)";
// $stmt = mysqli_prepare($koneksi, $query);
// mysqli_stmt_bind_param(
//     $stmt, 
//     "ssss",
//     $nama_lengkap,
//     $username,
//     $hash,
//     $role
// );

// if(mysqli_stmt_execute($stmt)) {
//     echo "User " . htmlspecialchars($username) . " berhasil dibuat.";
// } else {
//     echo "Gagal " . htmlspecialchars(mysqli_stmt_error($stmt));
// }

// mysqli_stmt_close($stmt);
// mysqli_close($koneksi);