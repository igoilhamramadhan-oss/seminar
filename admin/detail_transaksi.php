<?php
/*
Nama  : Asmoro Nur Husein
NIM   : 250302004
Kelas : TI-2A
*/

require_once "../auth.php";
require_once "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: transaksi_admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status_baru = $_POST['status'];
    $allowed = ['pending', 'lunas', 'batal'];

    if (in_array($status_baru, $allowed, true)) {
        $stmtUpd = mysqli_prepare($koneksi, "UPDATE transaksi SET status = ? WHERE id_transaksi = ?");
        mysqli_stmt_bind_param($stmtUpd, "si", $status_baru, $id);
        mysqli_stmt_execute($stmtUpd);
        mysqli_stmt_close($stmtUpd);
    }

    header("Location: detail_transaksi.php?id=" . $id);
    exit;
}

$sql = "SELECT t.*, u.nama_lengkap, u.username, s.judul, s.harga
        FROM transaksi t
        LEFT JOIN users u ON t.id_user = u.id_user
        LEFT JOIN seminar s ON t.id_seminar = s.id_seminar
        WHERE t.id_transaksi = ?
        LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: transaksi_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi Admin</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="container">
        <h2>Detail Transaksi #<?= (int) $data['id_transaksi']; ?></h2>
        <a href="transaksi_admin.php">Kembali ke Daftar Transaksi</a>

        <p><strong>Peserta:</strong> <?= htmlspecialchars($data['nama_lengkap'] ?? '-'); ?> (<?= htmlspecialchars($data['username'] ?? '-'); ?>)</p>
        <p><strong>Seminar:</strong> <?= htmlspecialchars($data['judul'] ?? '-'); ?></p>
        <p><strong>Harga Satuan:</strong> Rp <?= number_format((int) ($data['harga'] ?? 0), 0, ',', '.'); ?></p>
        <p><strong>Jumlah Tiket:</strong> <?= (int) $data['jumlah']; ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format((int) $data['total_harga'], 0, ',', '.'); ?></p>
        <p><strong>Status Saat Ini:</strong> <?= htmlspecialchars($data['status']); ?></p>

        <form method="POST">
            <label>Ubah Status</label>
            <select name="status">
                <option value="pending" <?= $data['status'] === 'pending' ? 'selected' : ''; ?>>pending</option>
                <option value="lunas" <?= $data['status'] === 'lunas' ? 'selected' : ''; ?>>lunas</option>
                <option value="batal" <?= $data['status'] === 'batal' ? 'selected' : ''; ?>>batal</option>
            </select>
            <button type="submit">Simpan Status</button>
        </form>
    </div>
</body>
</html>
