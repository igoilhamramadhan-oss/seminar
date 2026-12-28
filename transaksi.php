<?php
/*
Nama  : Asmoro Nur Husein
NIM   : 250302004
Kelas : TI-2A
*/

require_once "auth.php";
require_once "config/koneksi.php";

$id_seminar = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM seminar WHERE id_seminar = ?");
mysqli_stmt_bind_param($stmt, "i", $id_seminar);
mysqli_stmt_execute($stmt);
$seminar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$seminar) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Seminar</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div class="container">
        <h2>Pendaftaran Seminar</h2>
        <p><strong>Judul:</strong> <?= htmlspecialchars($seminar['judul']); ?></p>
        <p><strong>Harga:</strong> Rp <?= number_format($seminar['harga'], 0, ',', '.'); ?></p>
        <p><strong>Kuota:</strong> <?= (int) $seminar['kuota']; ?></p>

        <form action="proses_transaksi.php" method="POST">
            <input type="hidden" name="id_seminar" value="<?= (int) $seminar['id_seminar']; ?>">
            <label>Jumlah Tiket</label>
            <input type="number" name="jumlah" min="1" max="<?= (int) $seminar['kuota']; ?>" value="1" required>
            <button type="submit">Daftar & Proses</button>
        </form>
    </div>
</body>
</html>
