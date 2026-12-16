<?php
session_start();

if (isset($_SESSION['id_user'])) {
    header("Location: data.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRASI</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="login">
        <section class="login-card">
            <h1>Daftar Akun Baru</h1>
            <p class="subtitle">Lengkapi data di bawah untuk membuat akun pendaftaran seminar.</p>

            <!-- Form -->
            <form action="proses_registrasi.php" class="form_login" method="post">
                <!-- Nama Lenfkap -->
                <div class="form_group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>

                <!-- Username -->
                <div class="form_group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Buat username" required>
                </div>

                <!-- Password -->
                <div class="form_group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Buat password (minimal 8 karakter)" minlength="8" required>
                </div>

                <button type="submit">Daftar</button>
            </form>

            <p class="daftarMasuk">
                Sudah punya akun?
                <a href="login.php">
                    Login di sini
                </a>
            </p>
        </section>
    </main>
</body>

</html>