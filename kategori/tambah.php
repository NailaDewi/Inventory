<?php
include "../config/koneksi.php";
include "../navbar.php";

if (isset($_POST['simpan'])) {
    $nama = trim(mysqli_real_escape_string($conn, $_POST['nama']));
    if ($nama == '') {
        $err = "Nama kategori tidak boleh kosong.";
    } else {
        mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
        header("Location: index.php?msg=Kategori berhasil ditambahkan");
        exit;
    }
}
?>
<div class="container mt-4">
  <h2>Tambah Kategori</h2>
  <?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Kategori</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <button class="btn btn-primary" name="simpan">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
