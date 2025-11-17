<?php
include "../config/koneksi.php";
include "../navbar.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}
$id = mysqli_real_escape_string($conn, $id);
$q = mysqli_query($conn, "SELECT * FROM kategori WHERE id = '$id'");
if (mysqli_num_rows($q) == 0) {
    header("Location: index.php?msg=Kategori tidak ditemukan");
    exit;
}
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama = trim(mysqli_real_escape_string($conn, $_POST['nama']));
    if ($nama == '') {
        $err = "Nama kategori tidak boleh kosong.";
    } else {
        mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id='$id'");
        header("Location: index.php?msg=Kategori berhasil diupdate");
        exit;
    }
}
?>
<div class="container mt-4">
  <h2>Edit Kategori</h2>
  <?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Kategori</label>
      <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($data['nama_kategori']); ?>">
    </div>
    <button class="btn btn-primary" name="update">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
