<?php
require_once "auth_admin.php";
require_once "../config/koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$data = null;

if ($id !== "" && ctype_digit($id)) {
    $id_angka = (int) $id;
    $sql = "SELECT * FROM seminar WHERE id_seminar = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id_angka);
            mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
            mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

if (!$data) {
    header("Location: data.php?status=tidak_ditemukan");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Seminar</title>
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
        <h1>Edit Seminar</h1>
            <form action="proses_edit_seminar.php" method="post">
                <input type="hidden" name="id_seminar" value="<?php echo (int) $data["id_seminar"]; ?>">
                <label for="judul">Judul</label><br>
                <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($data["judul_seminar"]); ?>" required>
                <br>
                <label for="deskripsi">Deskripsi</label><br>
                <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($data["deskripsi"]); ?></textarea>
                <br>
                <label for="pemateri">Pemateri</label><br>
                <input type="text" id="pemateri" name="pemateri" value="<?php echo htmlspecialchars($data["pemateri"]); ?>" required>
                <br>
                <label for="tanggal">Tanggal</label><br>
                <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($data["tanggal_seminar"]); ?>" required>
                <br>
                <label for="waktu">Waktu</label><br>
                <input type="time" id="waktu" name="waktu" value="<?php echo htmlspecialchars($data["waktu"]); ?>" required>
                <br>
                <label for="lokasi">Lokasi</label><br>
                <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($data["lokasi"]); ?>" required>
                <br>
                <label for="kuota">Kuota</label><br>
                <input type="number" id="kuota" name="kuota" min="0" value="<?php echo htmlspecialchars($data["kuota"]); ?>" required>
                <br>
                <label for="harga">Harga (isi 0 jika gratis)</label><br>
                <input type="number" id="harga" name="harga" min="0" value="<?php echo htmlspecialchars($data["harga"]); ?>" required>
                <br>
                <label for="gambar">Poster</label><br>
                <select id="gambar" name="gambar">
                    <option value="poster_design.png"
                    <?php if ($data["gambar"] === "poster_design.png") { echo "selected"; } ?>>poster design</option>
                    <option value="poster_mobile.jpg"
                    <?php if ($data["gambar"] === "poster_mobile.jpg") { echo "selected"; } ?>>poster mobile</option>
                    <option value="poster_web.jpg"
                    <?php if ($data["gambar"] === "poster_web.jpg") { echo "selected"; } ?>>poster web</option>
                </select><br><br>
            <button type="submit">Simpan</button>
        </form>
        <p><a href="data.php">Kembali ke daftar</a></p>
    </main>
</body>
</html>