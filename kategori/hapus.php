<?php
include "../config/koneksi.php";

$id = $_GET['id'] ?? null;
if ($id) {
    $id = mysqli_real_escape_string($conn, $id);
    $cek = mysqli_query($conn, "SELECT COUNT(*) as jml FROM barang WHERE kategori_id = '$id'");
    $r = mysqli_fetch_assoc($cek);
    if ($r['jml'] > 0) {
        header("Location: index.php?msg=Kategori tidak bisa dihapus karena masih digunakan");
        exit;
    } else {
        mysqli_query($conn, "DELETE FROM kategori WHERE id = '$id'");
    }
}

header("Location: index.php?msg=Kategori berhasil dihapus");
exit;
