<?php
/*
Nama    : Igo Ilham Ramadhan
NIM     : 250102016
Kelas   : TI-2A
*/

session_start();

require_once "koneksi.php";

// ambil daftar seminar untuk ditampilkan di dropdown
$sql_seminar = "SELECT id, judul_seminar, tanggal FROM seminar ORDER BY tanggal ASC";
$hasil_seminar = mysqli_query($koneksi, $sql_seminar);

// tangkap data
$valid  = false;
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old']    ?? [];

$seminar_id     = $old['seminar_id']    ?? ($_GET['seminar_id'])    ?? "";
$nim            = $old['nim']           ?? "";
$nama_lengkap   = $old['nama_lengkap']  ?? "";
$prodi          = $old['prodi']         ?? "";
$email          = $old['email']         ?? "";
$no_hp          = $old['no_hp']         ?? "";

// Jika proses.php berhasil menyimpan data
$judul_seminar = "";
if (isset($_SESSION['sukses_data'])) {
    $valid          = true;
    $data           = $_SESSION['sukses_data'];
    $judul_seminar  = $data['judul_seminar'];
    $nim            = $data['nama_lengkap'];
    $nama_lengkap   = $data['nama_lengkap'];
    $prodi          = $data['prodi'];
    $email          = $data['email'];
    $no_hp          = $data['no_hp'];
}

// Hapus session setelah dibaca agar bersih saat halaman di-refresh
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['sukses_data']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Seminar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            color: #1f3864;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input[type="text"],
        select,
        textarea {
            width: 320px;
            padding: 6px;
        }

        button {
            margin-top: 16px;
            padding: 8px 20px;
        }

        .error {
            display: block;
            color: #c0392b;
            font-size: 14px;
            margin-top: 4px;
        }

        .sukses {
            background: #e6f4ea;
            border-left: 5px solid #2e7d32;
            padding: 10px;
            width: 320px;
        }

        table {
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px 14px;
            text-align: left;
        }

        th {
            background: #e9eef8;
        }

        .inline {
            display: inline;
        }
    </style>
</head>

<body>
    <h1>Pendaftaran Seminar PNC</h1>

    <!-- Error database jika gagal INSERT -->
    <?php if (!empty($errors['db'])) { ?>
        <p class="error"><?php echo htmlspecialchars($errors['db']); ?></p>
    <?php } ?>

    <!-- Jika valid & tersimpan, tampilkan notifikasi sukses + tabel ringkasan -->
    <?php if ($valid) { ?>
        <p class="sukses">Data berhasil divalidasi dan disimpan.</p>
        <table>
            <tr>
                <th>Seminar</th>
                <td><?php echo htmlspecialchars($judul_seminar); ?></td>
            </tr>
            <tr>
                <th>NIM</th>
                <td><?php echo htmlspecialchars($nim); ?></td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td><?php echo htmlspecialchars($nama_lengkap); ?></td>
            </tr>
            <tr>
                <th>Prodi</th>
                <td><?php echo htmlspecialchars($prodi); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <th>Nomor HP</th>
                <td><?php echo htmlspecialchars($no_hp); ?></td>
            </tr>
        </table>
        <button class="inline"><a href="form.php">Daftar Seminar Lagi</a></button>
        <button class="inline"><a href="data.php">Lihat Data</a></button>

    <?php } else { ?>
        <form action="proses_daftar.php" method="post">
            <!-- Seminar -->
            <label for="seminar_id">Pilih Seminar</label> <br>
            <select name="seminar_id" id="seminar_id">
                <option value="">~~ Pilih Seminar ~~</option>
                <?php if ($hasil_seminar) { ?>
                    <?php while ($sem = mysqli_fetch_assoc($hasil_seminar)) { ?>
                        <option value="<?php echo (int) $sem['id']; ?>" <?php if ($seminar_id == $sem['id']) echo "selected"; ?>>
                            <?php echo htmlspecialchars($sem['judul_seminar'] . " (" . $sem['tanggal'] . ")"); ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
            <span class="error"><?php echo $errors['seminar_id'] ?? ""; ?></span>

            <!-- NIM -->
            <label for="nim">NIM</label>
            <input type="text" name="nim" id="nim" value="<?php echo htmlspecialchars($nim); ?>">
            <span class="error"><?php echo $errors['nim'] ?? ""; ?></span>

            <!-- Nama Lengkap -->
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($nama_lengkap); ?>">
            <span class="error"><?php echo $errors['nama_lengkap'] ?? ""; ?></span>

            <!-- Prodi -->
            <label for="alamat">Program Studi</label>
            <select name="prodi" id="prodi">
                <option value="">~~ Pilih Prodi ~~</option>
                <option value="D3 Teknik Informatika">D3 Teknik Informatika</option>
                <option value="D3 Teknik Elektronika">D3 Teknik Elektronika</option>
                <option value="D3 Teknik Mesin">D3 Teknik Mesin</option>
            </select>
            <span class="error"><?php echo $errors['prodi'] ?? ""; ?></span>

            <!-- Email -->
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <span class="error"><?php echo $errors['email'] ?? ""; ?></span>

            <!-- Nomor HP -->
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($no_hp); ?>">
            <span class="error"><?php echo $errors['no_hp'] ?? ""; ?></span>


            <button type="submit">Kirim</button>
        </form>
    <?php } ?>

    <?php
    if ($hasil_seminar) {
        mysqli_free_result($hasil_seminar);
    }
    mysqli_close($koneksi);
    ?>

</body>

</html>