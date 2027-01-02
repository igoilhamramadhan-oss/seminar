<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_user"])) { 
    header("Location: login.php");
    exit; 
}
require_once "config/koneksi.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
$filter = isset($_GET["filter"]) ? $_GET["filter"] : "semua";

$daftar_filter = array("semua", "gratis", "berbayar");

$kata = "%" . $cari . "%";
$sql = "SELECT * FROM seminar WHERE judul_seminar LIKE ? ORDER BY tanggal_seminar ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $kata);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seminar</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <img src="img/logo_pnc.png" alt="Logo Kampus">
            Informasi Seminar
        </div>
        <nav class="menu">
            <?php if (!isset($_SESSION["id_user"])) { ?>
                <a href="login.php">Login</a>
                <a href="registrasi.php">Daftar Akun</a>
            <?php } else { ?>
                <span>Halo, <?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? "Pengguna"); ?></span>
                <?php if ($role === "admin") { ?>
                    <a href="admin/data.php">Data Seminar</a>
                <?php } else { ?>
                    <a href="transaksi.php">Daftar Seminar</a>
                <?php } ?>
                <form class="inline" action="logout.php" method="post" onsubmit="return confirm('Apakah Anda yakin ingin logout?');">
                    <button type="submit">Logout</button>
                </form>
            <?php } ?>
        </nav>
    </header>
    <main class="isi">
        <h1>Jadwal Seminar</h1>
        <form class="pencarian" action="index.php" method="get">
            <div>
            <input type="search" name="cari" placeholder="Cari judul seminar" value="<?php echo htmlspecialchars($cari); ?>">
            <select name="filter">
                <?php foreach ($daftar_filter as $pilihan) { ?>
                    <?php if ($filter === $pilihan) { ?>
                        <option value="<?php echo $pilihan; ?>" selected><?php echo $pilihan; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $pilihan; ?>"><?php echo $pilihan; ?></option>
                    <?php } ?>
                <?php } ?>
            </select>
            <div>
            <button type="submit">Cari</button>
        </form>
        <section class="card-grid">
            <?php
            $jumlah = 0;
            while ($baris = mysqli_fetch_assoc($hasil)) {
                $tampil = true;
                if ($filter === "gratis" && $baris["harga"] > 0) {
                    $tampil = false;
                }
                if ($filter === "berbayar" && $baris["harga"] == 0) {
                    $tampil = false;
                }
                if ($tampil) {
                    $jumlah++;
            ?>
            <article class="card">
                <?php
                switch ($baris["judul_seminar"]) {
                    case "Mobile Development":
                        $gambar = "poster_mobile.jpg";
                        break;
                    case "Web Development":
                        $gambar = "poster_web.jpg";
                        break;
                    default:
                        $gambar = "poster_design.png";
                        break;
                }
                ?>
                <img class="poster" src="img/<?php echo htmlspecialchars($gambar); ?>" alt="Poster seminar">          <h2><?php echo htmlspecialchars($baris["judul_seminar"]); ?></h2>
                <p><?php echo htmlspecialchars($baris["deskripsi"]); ?></p>
                <p>Pemateri: <?php echo htmlspecialchars($baris["pemateri"]); ?></p>
                <p>Tanggal: <?php echo htmlspecialchars($baris["tanggal_seminar"]); ?></p>
                <p>Waktu: <?php echo htmlspecialchars($baris["waktu"]); ?></p>
                <p>Lokasi: <?php echo htmlspecialchars($baris["lokasi"]); ?></p>
                <p>Sisa kuota: <?php echo htmlspecialchars($baris["kuota"]); ?></p>
                <p class="harga">
                    <?php if ($baris["harga"] == 0) { ?>
                        Gratis
                    <?php } else { ?>
                        Rp <?php echo htmlspecialchars($baris["harga"]); ?>
                    <?php } ?>
                </p>
                <?php if ($baris["kuota"] <= 0) { ?>
                    <button type="button" disabled>Kuota Penuh</button>
                <?php } elseif ($role === "admin") { ?>
                    <a class="tombol" href="admin/edit_seminar.php?id=<?php echo (int) $baris["id_seminar"]; ?>">Kelola Seminar</a>
                <?php } else { ?>
                    <a class="tombol" href="proses_registrasi.php?id=<?php echo (int) $baris["id_seminar"]; ?>">Daftar Seminar</a>
                <?php } ?>
            </article>
            <?php
                }
            }
            ?>
        </section>
        <?php if ($jumlah === 0) { ?>
            <p>Seminar tidak ditemukan.</p>
        <?php } ?>
    </main>
    <footer class="footer">
        <p>Sistem Pendaftaran Seminar</p>
    </footer>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>