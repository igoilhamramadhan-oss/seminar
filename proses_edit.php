<?php
/*
Nama    : Asmoro Nur Husein
NIM     : 250302004
Kelas   : TI-2A
*/

require_once __DIR__ . "/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$id           = (int) ($_POST["id"] ?? 0);
$seminar_id   = (int) ($_POST["seminar_id"] ?? 0);
$nim          = trim($_POST["nim"] ?? "");
$nama_lengkap = trim($_POST["nama_lengkap"] ?? "");
$prodi        = trim($_POST["prodi"] ?? "");
$email        = trim($_POST["email"] ?? "");
$no_hp        = trim($_POST["no_hp"] ?? "");

if ($id <= 0 || $seminar_id <= 0 || $nim === "" || $nama_lengkap === "" || $prodi === "" || $email === "" || $no_hp === "") {
    echo "Data tidak boleh kosong.";
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE pendaftaran SET seminar_id = ?, nim = ?, nama_lengkap = ?, prodi = ?, email = ?, no_hp = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "isssssi", $seminar_id, $nim, $nama_lengkap, $prodi, $email, $no_hp, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data.php");
    exit;
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
