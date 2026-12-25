<?php
session_start();

// kalo dah login, arahin sesuai role masing-masing
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin/data.php");
    } else {
        header("Location: index.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>
    <main class="halaman-tengah">
        <section class="kotak-form">
            <!-- logo & keterangan -->
            <div class="kepala-form">
                <img src="img/logo_pnc.png" alt="Logo PNC" class="logo-pnc">
                <p class="subjudul">Buat akun untuk mendaftar seminar</p>
            </div>

            <p id="pesan-js" class="pesan-gagal" style="display: none;"></p>

            <!-- form -->
            <form id="form-registrasi" action="proses_registrasi.php" method="post">
                <!-- nama lengkap -->
                <div class="grup-input">
                    <label for="nama_lengkap" class="label-input">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" placeholder="Masukkan nama lengkap" class="input-teks" required autofocus>
                </div>

                <!-- username -->
                <div class="grup-input">
                    <label for="username" class="label-input">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" placeholder="Contoh: igooilham_" class="input-teks" required>
                </div>

                <!-- password -->
                <div class="grup-input">
                    <label for="password" class="label-input">Password</label>
                    <input type="password" id="password" name="password" maxlength="255" minlength="8" placeholder="Minimal 8 karakter" class="input-teks" required>
                </div>

                <button type="submit" name="daftar" class="tombol-utama">Daftar</button>
            </form>

            <div class="tautan-bawah">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                <p><a href="index.php">&larrhk; Kembali ke Katalog Seminar</a></p>
            </div>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>

</html>