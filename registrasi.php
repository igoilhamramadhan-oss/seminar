<?php
session_start();

// kalo dah login, arahin sesuai role masing-masing
if (isset($_SESSION['id_user'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin/data.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$regist_error = "";
if (isset($_SESSION['regist_error'])) {
    $regist_error = $_SESSION['regist_error'];
    unset($_SESSION['regist_error']);
}
?>

<!DOCTYPE html>
<html lang="en">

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
                <h1 class="judul">REGISTRASI AKUN</h1>
                <p class="subjudul">Buat akun untuk mendaftar seminar</p>
            </div>

            <!-- kalo eror -->
            <?php if ($regist_error !== "") { ?>
                <p class="pesan-gagal"><?php echo htmlspecialchars($regist_error); ?></p>
            <?php } ?>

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

</body>

</html>