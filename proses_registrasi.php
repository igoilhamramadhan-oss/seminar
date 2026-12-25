<?php
require_once 'config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registrasi.php");
    exit;
}

// ambil data
$nama_lengkap   = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap'])  : "";
$username       = isset($_POST['username'])     ? trim($_POST['username'])      : "";
$password       = isset($_POST['password'])     ? $_POST['password']            : "";

// validasi
$errors = [];

// nama lengkap
if(empty($nama_lengkap)){
    $errors[] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

// username
if(empty($username)) {
    $errors[] = "Username tidak boleh kosong.";
} elseif(strlen($username) > 50) {
    $errors[] = "Username maksimal 50 karakter.";
}

// password
if($password === "") {
    $errors[] = "Password tidak boleh kosong.";
} elseif(strlen($password) < 8) {
    $errors[] = "Password minimal 8 karakter.";
} elseif(strlen($password) > 255) {
    $errors[] = "Password maksimal 255 karakter.";
}

// kalo berhasil lolos, periksa trs simpan ke database
$berhasil = false;
$pesan_db = "";

if(empty($errors)) {
    // cek usn udh terdaftar apa blm
    $sql_cek = "SELECT id_user FROM users WHERE username = ?";
    $stmt_cek = mysqli_prepare($koneksi, $sql_cek);

    if($stmt_cek) {
        mysqli_stmt_bind_param($stmt_cek, 's', $username);
        mysqli_stmt_execute($stmt_cek);
        $hasil_cek = mysqli_stmt_get_result($stmt_cek);

        if(mysqli_num_rows($hasil_cek) > 0) {
            $errors[] = "Username sudah digunakan. Silahkan pilih username lain.";
        }
        mysqli_stmt_close($stmt_cek);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    // kalo usn blm terpakai, push ke database
    if(empty($errors) && $pesan_db === "") {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';

        $sql = "INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssss', $nama_lengkap, $username, $hash, $role);

            if(mysqli_stmt_execute($stmt)) {
                $berhasil = true;
            } else {
                $pesan_db = mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    }
    mysqli_close($koneksi);
    
    // klo berhasil, ke login page
    if($berhasil) {
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Registrasi</title>
</head>
<body>
    <main class="halaman-tengah">
        <section class="kotak-form">
            <?php if(empty($errors)) { ?>
                <h1 class="judul judul-gagal">Registrasi Tidak Valid</h1>
                <div class="pesan-gagal">
                    <p><b>Akun tidak dapat dibuat. Perbaiki kesalahan berikut:</b></p>
                    <ul class="daftar-error">
                        <?php foreach($errors as $pesan) { ?>
                        <li><?php echo htmlspecialchars($pesan); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } else { ?>
                <h1 class="judul judul-gagal">Registrasi Gagal</h1>
                <div class="pesan-gagal">
                    <p>Terjadi kesalahan saat menyimpan akun ke database.</p>
                    <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
                </div>
            <?php } ?>

            <a href="javascript:history.back()" class="tombol-kembali">
                &laquo; Kembali dan perbaiki data
            </a>
        </section>
    </main>
</body>
</html>