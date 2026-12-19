<?php
require_once 'config/koneksi.php';

$id=$_POST['id'];
$query = "DELETE FROM users WHERE id= ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    die("Mohon maaf, gagal menghapus data: " . mysqli_error($stmt));
}
?>