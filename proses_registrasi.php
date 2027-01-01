<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registrasi.php");
    exit;
}

unset($_SESSION['regist_error']);
$berhasil = false;

// ambil data
$nama_lengkap   = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap'])  : "";
$username       = isset($_POST['username'])     ? trim($_POST['username'])      : "";
$password       = isset($_POST['password'])     ? $_POST['password']            : "";

// nama lengkap
if (empty($nama_lengkap)) {
    $_SESSION['regist_error'] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama_lengkap) > 100) {
    $_SESSION['regist_error'] = "Nama lengkap maksimal 100 karakter.";
}

// username
elseif (empty($username)) {
    $_SESSION['regist_error'] = "Username tidak boleh kosong.";
} elseif (strlen($username) > 50) {
    $_SESSION['regist_error'] = "Username maksimal 50 karakter.";
}

// password
elseif ($password === "") {
    $_SESSION['regist_error'] = "Password tidak boleh kosong.";
} elseif (strlen($password) < 8) {
    $_SESSION['regist_error'] = "Password minimal 8 karakter.";
} elseif (strlen($password) > 100) {
    $_SESSION['regist_error'] = "Password maksimal 100 karakter.";
}

// kalo berhasil lolos, periksa trs simpan ke database
if (empty($_SESSION['regist_error'])) {
    // cek duplikasi
    $query_cek = "SELECT id_user FROM users WHERE username = ?";
    $stmt_cek = mysqli_prepare($koneksi, $query_cek);

    if ($stmt_cek) {
        mysqli_stmt_bind_param($stmt_cek, 's', $username);
        mysqli_stmt_execute($stmt_cek);
        $hasil_cek = mysqli_stmt_get_result($stmt_cek);
        mysqli_stmt_close($stmt_cek);

        if (mysqli_num_rows($hasil_cek) > 0) {
            $_SESSION['regist_error'] = "Username " . $username . " sudah digunakan, silakan gunakan username lain.";
        } else {
            // klo ga duplikad
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'sss', $nama_lengkap, $username, $hash);

                if (mysqli_stmt_execute($stmt)) {
                    $berhasil = true;
                } else {
                    $_SESSION['regist_error'] = "Registrasi gagal: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            } else {
                $_SESSION['regist_error'] = "Gagal menambahkan username: " . mysqli_error($koneksi);
            }
        }
    } else {
        $_SESSION['regist_error'] = "Hubungan terputus: " . mysqli_error($koneksi);
    }
}
mysqli_close($koneksi);

if ($berhasil) {
    header("Location: login.php?status=daftar_sukses");
    exit;
} else {
    header("Location: registrasi.php");
    exit;
}
