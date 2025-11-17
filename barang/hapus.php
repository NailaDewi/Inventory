<?php
include "../config/koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php?msg=ID tidak ditemukan!");
    exit;
}

$id = (int) $_GET['id'];

$cek = mysqli_query($conn, "SELECT * FROM barang WHERE id = $id");
if (mysqli_num_rows($cek) == 0) {
    header("Location: index.php?msg=Data tidak ditemukan!");
    exit;
}

$query = mysqli_query($conn, "DELETE FROM barang WHERE id = $id");

if ($query) {
    header("Location: index.php?msg=Barang berhasil dihapus!");
} else {
    header("Location: index.php?msg=Gagal menghapus data!");
}
exit;
?>
