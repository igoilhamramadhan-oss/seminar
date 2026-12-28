<?php
require_once "config/koneksi.php";
require_once "auth.php";
wajib_login();

$seminar = mysqli_query($koneksi, "SELECT id, judul, harga, kuota FROM seminar WHERE kuota > 0");
$pilih = (int)($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Transaksi</title><link rel="stylesheet" href="style/style.css"></head>
<body>
<main class="halaman-tengah"><section class="kotak-form">
    <form action="proses_transaksi.php" method="post">
        <div class="grup-input">
            <label class="label-input">Seminar</label>
            <select name="seminar_id" class="input-teks" required>
                <?php while ($s = mysqli_fetch_assoc($seminar)): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['id'] == $pilih ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['judul']) ?> - Rp<?= number_format($s['harga'], 0, ',', '.') ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="grup-input">
            <label class="label-input">Jumlah</label>
            <input type="number" name="jumlah" value="1" min="1" class="input-teks" required>
        </div>
        <button type="submit" class="tombol-utama">Pesan</button>
    </form>
    <div class="tautan-bawah"><a href="index.php">&larrhk; Kembali</a></div>
</section></main>
</body>
</html>
