<?php
require_once "auth_admin.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}
$id = isset($_POST["id_seminar"]) ? trim($_POST["id_seminar"]) : "";
if ($id === "" || !ctype_digit($id)) {
    header("Location: data.php?status=tidak_ditemukan");
    exit;
}
$id_angka = (int) $id;

require_once "../config/koneksi.php";
//cek apakah sudah ada peserta yang mendaftar
$sql = "SELECT id_detail FROM detail_transaksi WHERE id_seminar = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_angka);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);
mysqli_stmt_close($stmt);

if ($jumlah > 0) {
    $status = "ada_transaksi";
} else {
    $sql = "DELETE FROM seminar WHERE id_seminar = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_angka);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $status = "hapus_sukses";
    } else {
        $status = "tidak_ditemukan";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);
header("Location: data.php?status=" . $status);
exit;