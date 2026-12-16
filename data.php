<?php
session_start();
require_once "koneksi.php";
require_once "auth.php";

$sql = "SELECT * FROM users";
$hasil = mysqli_query($koneksi, $sql);
$jumlah_user = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Seminar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            color: #778cb1;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: #1f3864;
        }
    </style>
</head>
<body>
    <h1>Pendaftaran Seminar</h1>
    <a href="form.php">Daftar Sekarang</a>
    <form action="logout.php" method="post" style="display: inline;"
        onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
        <button type="submit">Logout</button>
    </form>
    <table>
        <tr>
            <th>
                Seminar
            </th>
            <th>
                NIM
            </th>
            <th>
                Nama Lengkap
            </th>
            <th>
                Prodi
            </th>
            <th>
                Email
            </th>
            <th>
                Nomor HP
            </th>
        </tr>
        <?php
        $no++;
        while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td>
                    <?php echo $baris['judul_seminar']; ?>
                </td>
                <td>
                    <?php echo $baris['nim']; ?>
                </td>
                <td>
                    <?php echo $baris['nama_lengkap']; ?>
                </td>
                <td>
                    <?php echo $baris['prodi']; ?>
                </td>
                <td>
                    <?php echo $baris['email']; ?>
                </td>
                <td>
                    <?php echo $baris['nomor_hp']; ?>
                </td>
                <td>
                    <a href="edit.php.php?id=<?= $baris ['id']; ?>">Edit</a>
                    <form action="hapus.php" method="post" style="display: inline;"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                    <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?>
    <button><a href="form.php">Kembali</a></button>
</body>
</html>