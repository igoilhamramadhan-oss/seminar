<?php
/*
Nama    : Igo Ilham Ramadhan
NIM     : 250102016
Kelas   : TI-2A
*/

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form.php");
    exit;
}

// ambil data dan bersihkan
$seminar_id   = isset($_POST["seminar_id"])   ? (int) $_POST["seminar_id"]      : 0;
$nim          = isset($_POST["nim"])          ? trim($_POST["nim"])             : "";
$nama_lengkap = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"])    : "";
$prodi        = isset($_POST["prodi"])        ? trim($_POST["prodi"])           : "";
$email        = isset($_POST["email"])        ? trim($_POST["email"])           : "";
$no_hp        = isset($_POST["no_hp"])        ? trim($_POST["no_hp"])           : "";

// validasi
$daftar_prodi = ["D3 Teknik Informatika", "D3 Teknik Mesin", "D3 Teknik Elektronika"];
$errors       = [];

// pilih seminar
if ($seminar_id <= 0) {
    $errors['seminar_id'] = "Jadwal seminar wajib dipilih.";
}

// NIM
if (empty($nim)) {
    $errors['nim'] = "NIM tidak boleh kosong.";
} elseif (!ctype_digit($nim)) {
    $errors['nim'] = "NIM hanya boleh berisi angka.";
} elseif (strlen($nim) > 20) {
    $errors['nim'] = "NIM maksimal 20 digit.";
}

// Nama Lengkap
if (empty($nama_lengkap)) {
    $errors['nama_lengkap'] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama_lengkap) > 150) {
    $errors['nama_lengkap'] = "Nama lengkap maksimal 150 karakter.";
}

// Program Studi
if (empty($prodi)) {
    $errors['prodi'] = "Program studi wajib dipilih.";
} elseif (!in_array($prodi, $daftar_prodi, true)) {
    $errors['prodi'] = "Program studi tidak valid.";
}

// Email
if (empty($email)) {
    $errors['email'] = "Email tidak boleh kosong.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Format email tidak valid.";
} elseif (strlen($email) > 100) {
    $errors['email'] = "Email maksimal 100 karakter.";
}

// Nomor HP
if (empty($no_hp)) {
    $errors['no_hp'] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors['no_hp'] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors['no_hp'] = "Nomor HP harus terdiri dari 10 sampai 13 digit.";
}

// kalo lolos, periksa dan simpan
if (empty($errors)) {
    require_once "koneksi.php";

    // cek seminar
    $sql_cek_sem  = "SELECT judul_seminar FROM seminar WHERE id = ?";
    $stmt_cek_sem = mysqli_prepare($koneksi, $sql_cek_sem);
    mysqli_stmt_bind_param($stmt_cek_sem, "i", $seminar_id);
    mysqli_stmt_execute($stmt_cek_sem);
    $res_sem      = mysqli_stmt_get_result($stmt_cek_sem);
    $data_seminar = mysqli_fetch_assoc($res_sem);
    mysqli_stmt_close($stmt_cek_sem);

    if (!$data_seminar) {
        $errors['seminar_id'] = "Jadwal seminar tidak ditemukan.";
    } else {
        // cek nim apakah udah pernah daftar
        $sql_cek_dup  = "SELECT id FROM pendaftaran WHERE seminar_id = ? AND nim = ?";
        $stmt_cek_dup = mysqli_prepare($koneksi, $sql_cek_dup);
        mysqli_stmt_bind_param($stmt_cek_dup, "is", $seminar_id, $nim);
        mysqli_stmt_execute($stmt_cek_dup);
        $res_dup = mysqli_stmt_get_result($stmt_cek_dup);

        if (mysqli_num_rows($res_dup) > 0) {
            $errors['nim'] = "NIM ini sudah terdaftar pada seminar tersebut.";
        }
        mysqli_stmt_close($stmt_cek_dup);
    }

    // insert data
    if (empty($errors)) {
        $sql  = "INSERT INTO pendaftaran (seminar_id, nim, nama_lengkap, prodi, email, no_hp) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "isssss",
                $seminar_id,
                $nim,
                $nama_lengkap,
                $prodi,
                $email,
                $no_hp
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['sukses_data'] = [
                    'judul_seminar' => $data_seminar['judul_seminar'],
                    'nim'           => $nim,
                    'nama_lengkap'  => $nama_lengkap,
                    'prodi'         => $prodi,
                    'email'         => $email,
                    'no_hp'         => $no_hp
                ];
            } else {
                $_SESSION['errors'] = ['db' => "Gagal menyimpan pendaftaran: " . mysqli_stmt_error($stmt)];
                $_SESSION['old']    = compact('seminar_id', 'nim', 'nama_lengkap', 'prodi', 'email', 'no_hp');
            }

            mysqli_stmt_close($stmt);
        } else {
            $_SESSION['errors'] = ['db' => "Terjadi kesalahan pada query database: " . mysqli_error($koneksi)];
            $_SESSION['old']    = compact('seminar_id', 'nim', 'nama_lengkap', 'prodi', 'email', 'no_hp');
        }
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['old']    = compact('seminar_id', 'nim', 'nama_lengkap', 'prodi', 'email', 'no_hp');
    }

    mysqli_close($koneksi);
} else {
    // jika validasi gagal, tampilkan error
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = compact('seminar_id', 'nim', 'nama_lengkap', 'prodi', 'email', 'no_hp');
}

// Kembali ke halaman form
header("Location: form.php");
exit;