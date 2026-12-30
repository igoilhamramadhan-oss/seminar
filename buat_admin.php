<?php

// Menjalankan file ini hanya sekali saja!!!

// require_once 'config/koneksi.php';

// inisialisasi nama, username, password, role
// $nama_lengkap = "Administrator Kelompok 7";
// $username = "admin";
// $password = "admin123";
// $role = "admin";


// cek udah ada di database apa blm
// $query_cek = "SELECT id_user FROM users WHERE username = ?";
// $stmt_cek = mysqli_prepare($koneksi, $query_cek);

// if ($stmt_cek) {
//     mysqli_stmt_bind_param($stmt_cek, 's', $username);
//     mysqli_stmt_execute($stmt_cek);
//     $hasil_cek = mysqli_stmt_get_result($stmt_cek);
//     mysqli_stmt_close($stmt_cek);

//     if (mysqli_num_rows($hasil_cek) > 0) {
//         echo "User " . htmlspecialchars($username) . " sudah digunakan, silahkan gunakan username lain";
//     } else {
        // kalau blm ada di database (ga duplikat) masukkan ke database
//         $hash = password_hash($password, PASSWORD_DEFAULT);
//         $query = "INSERT INTO users(nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)";
//         $stmt = mysqli_prepare($koneksi, $query);
//         if ($stmt) {
//             mysqli_stmt_bind_param(
//                 $stmt,
//                 "ssss",
//                 $nama_lengkap,
//                 $username,
//                 $hash,
//                 $role
//             );

//             if (mysqli_stmt_execute($stmt)) {
//                 echo "User " . htmlspecialchars($username) . " berhasil dibuat.";
//             } else {
//                 echo "Gagal membuat user " . htmlspecialchars(mysqli_stmt_error($stmt));
//             }
//             mysqli_stmt_close($stmt);
//         } else {
//                 echo "Gagal menambah user ". htmlspecialchars(mysqli_error($koneksi));
//         }
//     }
// } else {
//         echo "Gagal cek user " . htmlspecialchars(mysqli_error($koneksi));
// }
// mysqli_close($koneksi);
