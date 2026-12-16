<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="login">
        <section class="login-card">
            <h1>Login Pendaftaran Seminar</h1>
            <p class="subtitle">Silahkan masuk menggunakan username & password anda yang terdaftar.</p>

            <!-- Form -->
            <form action="proses_login.php" class="form_login" method="post">
                <!-- Username -->
                <div class="form_group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Masukkan username" required>
                </div>

                <!-- Password -->
                <div class="form_group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" minlength="8" required>
                </div>

                <button type="submit">Masuk</button>

                <p class="daftarMasuk">
                    Belum punya akun?
                    <a href="registrasi.php">
                        Daftar di sini
                    </a>
                </p>
            </form>
        </section>
    </main>
</body>

</html>