<?php
session_start();

// klo dh login, arahin sesuai role masing2
if (isset($_SESSION['id_user'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin/data.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$login_error = "";
if (isset($_SESSION['login_error'])) {
    $login_error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>
    <main class="halaman-tengah">
        <section class="kotak-form">
            <div class="kepala-form">
                <img src="img/logo_pnc.png" alt="Logo PNC" class="logo-pnc">
                <h1 class="judul">LOGIN AKUN</h1>
                <p class="subjudul">Masuk untuk mendaftar atau mengelola seminar</p>
            </div>

            <?php if ($login_error !== "") { ?>
                <div class="pesan-gagal">
                    <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php } ?>

            <!-- form -->
            <form action="proses_login.php" method="post">
                <!-- usn -->
                <div class="grup-input">
                    <label for="username" class="label-input">Username</label>
                    <input type="text" name="username" id="username" class="input-teks" placeholder="Masukkan Username" maxlength="50" required autofocus>
                </div>

                <!-- pw -->
                <div class="grup-input">
                    <label for="password" class="label-input">Password</label>
                    <input type="password" name="password" id="password" class="input-teks" placeholder="Masukkan Password" maxlength="100" required>
                </div>

                <button type="submit" name="login" class="tombol-utama">Login</button>
            </form>

            <div class="tautan-bawah">
                <p>Belum punya akun? <a href="registrasi.php">Daftar di sini</a></p>
                <p><a href="index.php">&larrhk; Kembali ke Katalog Seminar</a></p>
            </div>
        </section>
    </main>

</body>

</html>