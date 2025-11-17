<?php
include "../config/koneksi.php";
include "../navbar.php";

if (isset($_POST['simpan'])) {
  $nama = trim($_POST['nama']);
  $kategori = $_POST['kategori'];
  $stok = $_POST['stok'];
  $harga = $_POST['harga'];
  $tanggal = $_POST['tanggal'];

  $foto = $_FILES['foto']['name'];
  $tmp_name = $_FILES['foto']['tmp_name'];
  $folder = "../uploads/";

  if (!is_dir($folder)) {
    mkdir($folder, 0777, true); 
  }

  $foto_name = "";
  if ($foto != "") {
    $ext = pathinfo($foto, PATHINFO_EXTENSION);
    $foto_name = time() . "_" . uniqid() . "." . $ext;
    move_uploaded_file($tmp_name, $folder . $foto_name);
  }

  if ($nama == "" || $stok < 0 || $harga < 0) {
    echo "<div class='alert alert-danger'>Input tidak valid!</div>";
  } else {
    $sql = "INSERT INTO barang (nama_barang, kategori_id, stok, harga, tanggal_masuk, foto_barang)
            VALUES ('$nama', '$kategori', '$stok', '$harga', '$tanggal', '$foto_name')";
    mysqli_query($conn, $sql);
    header("Location: index.php?msg=Barang berhasil ditambahkan");
  }
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="container mt-4">
  <h2>Tambah Barang</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kategori</label>
      <select name="kategori" class="form-select" required>
        <option value="">Pilih Kategori</option>
        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
          <option value="<?= $k['id']; ?>"><?= $k['nama_kategori']; ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" min="0" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" min="0" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tanggal Masuk</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Foto Barang</label>
      <input type="file" name="foto" accept="image/*" class="form-control">
      <small class="text-muted">Format: JPG, PNG, JPEG. Max 2MB.</small>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" name="simpan">Simpan</button>
      <button type="reset" class="btn btn-warning">Cancel</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>