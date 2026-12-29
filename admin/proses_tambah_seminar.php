<?php
require_once "auth_admin.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$judul = isset($_POST["judul"]) ? trim($_POST["judul"]) : "";
$deskripsi = isset($_POST["deskripsi"]) ? trim($_POST["deskripsi"]) : "";
$pemateri = isset($_POST["pemateri"]) ? trim($_POST["pemateri"]) : "";
$tanggal = isset($_POST["tanggal"]) ? trim($_POST["tanggal"]) : "";
$waktu = isset($_POST["waktu"]) ? trim($_POST["waktu"]) : "";
$lokasi = isset($_POST["lokasi"]) ? trim($_POST["lokasi"]) : "";
$kuota = isset($_POST["kuota"]) ? trim($_POST["kuota"]) : "";
$harga = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
$gambar = isset($_POST["gambar"]) ? trim($_POST["gambar"]) : "";

$daftar_poster = array("poster-design.png", "poster-mobile.jpg", "poster-web.jpg");

$errors = array();
if (empty($judul)) {
    $errors[] = "Judul wajib diisi!";
}
if (empty($deskripsi)) {
    $errors[] = "Deskripsi wajib diisi!";
}
if (empty($pemateri)) {
    $errors[] = "Pemateri wajib diisi!";
}
if (empty($tanggal)) {
    $errors[] = "Tanggal wajib diisi!";
}
if (empty($waktu)) {
    $errors[] = "Waktu wajib diisi!";
}
if (empty($lokasi)) {
    $errors[] = "Lokasi wajib diisi!";
}
//kuota dan harga tidak memakai empty() karena angka 0 dianggap kosong
if (!ctype_digit($kuota)) {
    $errors[] = "Kuota harus angka 0 atau lebih!";
}
if (!ctype_digit($harga)) {
    $errors[] = "Harga harus angka 0 atau lebih!";
}
if (!in_array($gambar, $daftar_poster, true)) {
    $errors[] = "Poster tidak valid!";
}
if (empty($errors)) {
    require_once "../config/koneksi.php";

    $sql = "INSERT INTO seminar (judul, deskripsi, pemateri, tanggal, waktu, lokasi, kuota, harga, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssiis", $judul, $deskripsi, $pemateri, $tanggal, $waktu, $lokasi, $kuota, $harga, $gambar);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        header("Location: data.php?status=tambah_sukses");
        exit;
    } else {
        $errors[] = "Data gagal disimpan: " . mysqli_stmt_error($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Gagal Disimpan</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <main class="isi">
        <h1>Data Gagal Disimpan</h1>
        <ul class="pesan-gagal">
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
        <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
    </main>
</body>
</html>