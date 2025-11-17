<?php
include "../config/koneksi.php";
include "../navbar.php";
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="container mt-4">
  <h2>Daftar Kategori</h2>
  <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Kategori</a>
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no = 1; 
      while($k = mysqli_fetch_assoc($kategori)) : 
      ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $k['nama_kategori']; ?></td>
        <td>
          <a href="edit.php?id=<?= $k['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="hapus.php?id=<?= $k['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
