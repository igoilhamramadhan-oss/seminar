<?php
session_start();

require_once "config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location:login.php");
    exit;
}

$username   = isset($_POST['username'])  ? trim($_POST['username'])   : "";
$password   = isset($_POST['password'])  ? $_POST['password']         : "";

if (empty($username) || $password === "") {
    $_SESSION['login_error'] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

$sql = "SELECT id_user, nama_lengkap, username, password, role FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
} else {
    $_SESSION['login_error'] = "Hubungan terputus: " . mysqli_error($koneksi);
    header("Location: login.php");
    exit;
}

// cek
if ($user && password_verify($password, $user['password'])) {
    // menghindari session fixation
    session_regenerate_id(true);

    $_SESSION['id_user']        = (int)$user['id_user'];
    $_SESSION['nama_lengkap']   = $user['nama_lengkap'];
    $_SESSION['username']       = $user['username'];
    $_SESSION['role']           = $user['role'];

    // arahkan sesuai role
    if ($user['role'] === 'admin') {
        header("Location: admin/data.php");
    } else {
        header("Location: index.php");
    }
    exit;
} else {
    $_SESSION['login_error'] = "Username atau password salah.";
    header("Location: login.php");
    exit;
}
