<?php
/*
Nama  : Asmoro Nur Husein
NIM   : 250302004
Kelas : TI-2A
*/

require_once "auth.php";
require_once "config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id_user    = (int) $_SESSION['id_user'];
$id_seminar = isset($_POST['id_seminar']) ? (int) $_POST['id_seminar'] : 0;
$jumlah     = isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 0;

if ($id_seminar <= 0 || $jumlah <= 0) {
    header("Location: transaksi.php?id=" . $id_seminar);
    exit;
}

mysqli_begin_transaction($koneksi);

try {
    $stmt = mysqli_prepare($koneksi, "SELECT harga, kuota FROM seminar WHERE id_seminar = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, "i", $id_seminar);
    mysqli_stmt_execute($stmt);
    $seminar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$seminar || (int) $seminar['kuota'] < $jumlah) {
        throw new Exception("Kuota tidak cukup.");
    }

    $total = (int) $seminar['harga'] * $jumlah;

    $stmtIns = mysqli_prepare(
        $koneksi,
        "INSERT INTO transaksi (id_user, id_seminar, jumlah, total_harga, status) VALUES (?, ?, ?, ?, 'pending')"
    );
    mysqli_stmt_bind_param($stmtIns, "iiii", $id_user, $id_seminar, $jumlah, $total);
    mysqli_stmt_execute($stmtIns);
    $id_transaksi = mysqli_insert_id($koneksi);
    mysqli_stmt_close($stmtIns);

    $stmtUpd = mysqli_prepare($koneksi, "UPDATE seminar SET kuota = kuota - ? WHERE id_seminar = ?");
    mysqli_stmt_bind_param($stmtUpd, "ii", $jumlah, $id_seminar);
    mysqli_stmt_execute($stmtUpd);
    mysqli_stmt_close($stmtUpd);

    mysqli_commit($koneksi);
    header("Location: detail_transaksi.php?id=" . $id_transaksi);
    exit;
} catch (Throwable $e) {
    mysqli_rollback($koneksi);
    header("Location: transaksi.php?id=" . $id_seminar);
    exit;
}
