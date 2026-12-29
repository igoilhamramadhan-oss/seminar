<?php
require_once "auth_admin.php";

$daftar_poster = array("poster-design.png", "poster-mobile.jpg", "poster-web.jpg"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Seminar</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <img src="../img/logo_pnc.png" alt="Logo kampus">
            Admin Seminar
        </div>
        <nav class="menu">
            <a href="data.php">Data Seminar</a>
            <a href="transaksi_admin.php">Transaksi</a>
            <form class="inline" action="../logout.php" method="post">
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>
    <main class="isi">
        <h1>Tambah Seminar</h1>
        <form action="proses_tambah_seminar.php" method="post">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" required>
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
            <label for="pemateri">Pemateri</label>
            <input type="text" id="pemateri" name="pemateri" required>
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" required>
            <label for="waktu">Waktu</label>
            <input type="time" id="waktu" name="waktu" required>
            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" required>
            <label for="kuota">Kuota</label>
            <input type="number" id="kuota" name="kuota" min="0" required>
            <label for="harga">Harga (isi 0 jika gratis)</label>
            <input type="number" id="harga" name="harga" min="0" required>
            <label for="gambar">Poster</label>
            <select id="gambar" name="gambar">
                <?php foreach ($daftar_poster as $poster) { ?>
                    <option value="<?php echo $poster; ?>"><?php echo $poster; ?></option>
                <?php } ?>
            </select>
            <button type="submit">Simpan</button>
        </form>
        <button><a href="data.php">Kembali ke daftar</a></button>
    </main>
</body>
</html>