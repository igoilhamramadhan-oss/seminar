<?php
session_start();
require_once "../config/koneksi.php";
require_once "auth_admin.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT * FROM seminar ORDER BY id_seminar DESC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Seminar</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <main class="isi">
        <h1>Data Seminar</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? "Admin"); ?>!</p>
        <a href="tambah_seminar.php">Tambah Seminar</a> |
        <a href="transaksi_admin.php">Lihat Transaksi</a>
        <form class="inline" action="../logout.php" method="post"
            onsubmit="return confirm('Apakah Anda yakin ingin logout?');">
            <button type="submit">Logout</button>
        </form>
        <p>
        <?php if ($status === "tambah_sukses") { ?>
            <p class="pesan-sukses">Data berhasil ditambahkan</p>
        <?php } elseif ($status === "edit_sukses") { ?>
            <p class="pesan-sukses">Data berhasil diubah</p>
        <?php } elseif ($status === "hapus_sukses") { ?>
            <p class="pesan-sukses">Data berhasil dihapus</p>
        <?php } elseif ($status === "ada_transaksi") { ?>
            <p class="pesan-gagal">Data tidak bisa dihapus karena sudah ada peserta</p>
        <?php } elseif ($status === "tidak_ditemukan") { ?>
            <p class="pesan-gagal">Data tidak ditemukan</p>
        <?php } ?>

        <?php if ($jumlah === 0) { ?>
            <p>Belum ada data seminar</p>
        <?php } else { ?>
            <table>
                <tr>
                    <th>No</th>
                    <th>Poster</th>
                    <th>Judul</th>
                    <th>Pemateri</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Kuota</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><img class="poster" src="../img/poster_design.png" alt="Poster"></td>
                    <td><?php echo htmlspecialchars($baris["judul_seminar"]); ?></td>
                    <td><?php echo htmlspecialchars($baris["pemateri"]); ?></td>
                    <td><?php echo htmlspecialchars($baris["tanggal_seminar"]); ?></td>
                    <td><?php echo htmlspecialchars($baris["waktu"]); ?></td>
                    <td><?php echo htmlspecialchars($baris["lokasi"]); ?></td>
                    <td><?php echo htmlspecialchars($baris["kuota"]); ?></td>
                    <td>
                        <?php if ($baris["harga"] == 0) { ?>
                            Gratis
                        <?php } else { ?>
                            Rp <?php echo htmlspecialchars($baris["harga"]); ?>
                        <?php } ?>
                    </td>
                    <td>
                        <a href="edit_seminar.php?id=<?php echo (int) $baris["id_seminar"]; ?>">Edit</a>
                        <form class="inline" action="hapus_seminar.php" method="post"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id_seminar" value="<?php echo (int) $baris["id_seminar"]; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </table>
        <?php } ?>
        <?php mysqli_free_result($hasil); ?>
        <button><a href="tambah_seminar.php">Kembali</a></button>
    </main>
</body>
</html>