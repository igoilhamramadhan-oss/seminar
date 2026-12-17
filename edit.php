<?php
/*
Nama    : Asmoro Nur Husein
NIM     : 250302004
Kelas   : TI-2A
*/

require_once __DIR__ . "/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: data.php");
    exit;
}

$seminar = mysqli_query($koneksi, "SELECT id, judul_seminar, tanggal FROM seminar ORDER BY tanggal ASC");

$stmt = mysqli_prepare($koneksi, "SELECT * FROM pendaftaran WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    echo "Data tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pendaftaran</title>
</head>
<body>
    <h2>Edit Data Pendaftaran</h2>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

        <label>Seminar</label><br>
        <select name="seminar_id">
            <option value="">~~ Pilih Seminar ~~</option>
            <?php while ($s = mysqli_fetch_assoc($seminar)) { ?>
                <option value="<?= (int) $s['id'] ?>" <?= $row['seminar_id'] == $s['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['judul_seminar'] . " (" . $s['tanggal'] . ")") ?>
                </option>
            <?php } ?>
        </select><br><br>

        <label>NIM</label><br>
        <input type="text" name="nim" value="<?= htmlspecialchars($row['nim']) ?>"><br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($row['nama_lengkap']) ?>"><br><br>

        <label>Prodi</label><br>
        <select name="prodi">
            <option value="">~~ Pilih Prodi ~~</option>
            <option value="D3 Teknik Informatika" <?= $row['prodi'] == 'D3 Teknik Informatika' ? 'selected' : '' ?>>D3 Teknik Informatika</option>
            <option value="D3 Teknik Elektronika" <?= $row['prodi'] == 'D3 Teknik Elektronika' ? 'selected' : '' ?>>D3 Teknik Elektronika</option>
            <option value="D3 Teknik Mesin" <?= $row['prodi'] == 'D3 Teknik Mesin' ? 'selected' : '' ?>>D3 Teknik Mesin</option>
        </select><br><br>

        <label>Email</label><br>
        <input type="text" name="email" value="<?= htmlspecialchars($row['email']) ?>"><br><br>

        <label>No HP</label><br>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']) ?>"><br><br>

        <button type="submit">Update</button>
        <a href="data.php">Kembali</a>
    </form>
</body>
</html>