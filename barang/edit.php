<?php
include "../config/koneksi.php";
include "../navbar.php";
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Barang tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['update'])) {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori_id = mysqli_real_escape_string($conn, $_POST['kategori_id']);
    $stok = intval($_POST['stok']);
    $harga = floatval($_POST['harga']);
    $tanggal_masuk = mysqli_real_escape_string($conn, $_POST['tanggal_masuk']);

    $foto_baru = $_FILES['foto_barang']['name'];
    $foto_tmp = $_FILES['foto_barang']['tmp_name'];

    if ($nama_barang == '' || $stok < 0 || $harga < 0) {
        echo "<script>alert('Input tidak valid! Pastikan nama diisi dan angka tidak negatif.');</script>";
    } else {
        $foto_nama_final = $data['foto_barang']; // default pakai foto lama

        if (!empty($foto_baru)) {
            $ekstensi_valid = ['jpg', 'jpeg', 'png'];
            $ekstensi = strtolower(pathinfo($foto_baru, PATHINFO_EXTENSION));

            if (in_array($ekstensi, $ekstensi_valid)) {
                $foto_nama_final = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $foto_baru);
                $target_dir = "../uploads/" . $foto_nama_final;

                if (!empty($data['foto_barang']) && file_exists("../uploads/" . $data['foto_barang'])) {
                    unlink("../uploads/" . $data['foto_barang']);
                }

                move_uploaded_file($foto_tmp, $target_dir);
            } else {
                echo "<script>alert('Format foto tidak valid! Hanya JPG, JPEG, atau PNG.');</script>";
            }
        }

        $update = mysqli_query($conn, "UPDATE barang SET 
            nama_barang='$nama_barang',
            kategori_id='$kategori_id',
            stok='$stok',
            harga='$harga',
            tanggal_masuk='$tanggal_masuk',
            foto_barang='$foto_nama_final'
            WHERE id='$id'
        ");

        if ($update) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php?msg=Data+berhasil+diedit';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<div class="container mt-4">
  <h2>Edit Barang</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Nama Barang</label>
      <input type="text" name="nama_barang" class="form-control" required value="<?= htmlspecialchars($data['nama_barang']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Kategori</label>
      <select name="kategori_id" class="form-select" required>
        <option value="">Pilih Kategori</option>
        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
          <option value="<?= $k['id']; ?>" <?= ($data['kategori_id'] == $k['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($k['nama_kategori']); ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Stok</label>
      <input type="number" name="stok" class="form-control" min="0" required value="<?= $data['stok'] ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Harga</label>
      <input type="number" name="harga" class="form-control" min="0" required value="<?= $data['harga'] ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk" class="form-control" required value="<?= $data['tanggal_masuk'] ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Foto Barang</label><br>
      <?php if (!empty($data['foto_barang']) && file_exists("../uploads/" . $data['foto_barang'])): ?>
        <img src="../uploads/<?= htmlspecialchars($data['foto_barang']); ?>" alt="Foto Lama" class="mb-2" style="width:100px; height:100px; object-fit:cover; border-radius:8px;"><br>
      <?php else: ?>
        <small class="text-muted">Belum ada foto.</small><br>
      <?php endif; ?>
      <input type="file" name="foto_barang" class="form-control mt-2" accept=".jpg,.jpeg,.png">
      <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
    </div>

    <button type="submit" name="update" class="btn btn-primary">💾 Simpan Perubahan</button>
    <a href="index.php" class="btn btn-secondary">↩ Kembali</a>
  </form>
</div>
