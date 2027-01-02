<?php
/*
Nama  : Asmoro Nur Husein
NIM   : 250302004
Kelas : TI-2A
*/

require_once "auth.php";
require_once "config/koneksi.php";

$id_transaksi = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_user      = (int) $_SESSION['id_user'];

if ($id_transaksi <= 0) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT t.*, s.judul, s.harga
        FROM transaksi t
        LEFT JOIN seminar s ON t.id_seminar = s.id_seminar
        WHERE t.id_transaksi = ? AND t.id_user = ?
        LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_user);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div class="container">
        <h2>Detail Transaksi #<?= (int) $data['id_transaksi']; ?></h2>
        <p><strong>Seminar:</strong> <?= htmlspecialchars($data['judul'] ?? '-'); ?></p>
        <p><strong>Harga Satuan:</strong> Rp <?= number_format((int) ($data['harga'] ?? 0), 0, ',', '.'); ?></p>
        <p><strong>Jumlah Tiket:</strong> <?= (int) $data['jumlah']; ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format((int) $data['total_harga'], 0, ',', '.'); ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($data['status']); ?></p>
        <a href="index.php">Kembali ke Beranda</a>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
