<?php

session_start();

require_once 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header("Location: registrasi.php");
    exit;
}

$nama_lengkap   = trim($_SESSION['nama_lengkap']    ?? "");
$username       = trim($_SESSION['username']        ?? "");
$password       = $_SESSION['password']             ?? "";

// cek udh ke daftar blm
$select_query = "SELECT id_user FROM users WHERE username = ?";
$select_stmt = mysqli_prepare($koneksi, $select_query);
mysqli_stmt_bind_param($select_stmt, "s", $username);
mysqli_stmt_execute($select_stmt);

// hasil
$result = mysqli_stmt_get_result($select_stmt);
if(mysqli_fetch_assoc($result)) {
    mysqli_stmt_close($select_stmt);
    echo "<script>alert('Username sudah digunakan, silahkan gunakan username lain!'); window.location='registrasi.php';</script>";
    exit;
}
mysqli_stmt_close($select_stmt);

// hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// add
$insert_query = "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)";
$insert_stmt = mysqli_prepare($koneksi, $insert_query);
mysqli_stmt_bind_param($insert_stmt, "sss", $nama_lengkap, $username, $has);

// cek regis
if(mysqli_stmt_execute($insert_stmt)) {
    mysqli_stmt_close($insert_stmt);
    echo "<script>alert('Registrasi berhasil! Silahkan login'); window.location='login.php';</script>";
    exit;
} else {
    mysqli_stmt_close($insert_stmt);
    echo "<script>alert('Registrasi gagal! Silahkan coba lagi'); window.location='registrasi.php';</script>";
    exit;
}