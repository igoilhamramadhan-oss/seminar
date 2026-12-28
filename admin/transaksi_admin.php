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

$sql = "SELECT t.id_transaksi, t.jumlah, t.total_harga, t.status, u.nama_lengkap, s.judul
        FROM transaksi t
        LEFT JOIN users u ON t.id_user = u.id_user
        LEFT JOIN seminar s ON t.id_seminar = s.id_seminar
        ORDER BY t.id_transaksi DESC";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi Admin</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="container">
        <h2>Daftar Transaksi Masuk</h2>
        <a href="data.php">Kembali ke Dashboard</a>

        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Peserta</th>
                    <th>Seminar</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= (int) $row['id_transaksi']; ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($row['judul'] ?? '-'); ?></td>
                            <td><?= (int) $row['jumlah']; ?></td>
                            <td>Rp <?= number_format((int) $row['total_harga'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($row['status']); ?></td>
                            <td><a href="detail_transaksi.php?id=<?= (int) $row['id_transaksi']; ?>">Detail</a></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
