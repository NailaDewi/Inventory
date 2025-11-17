<?php
include "config/koneksi.php";
include "navbar.php";

$cari = $_GET['cari'] ?? '';
$kat  = $_GET['kategori'] ?? '';
$page = max(1, $_GET['page'] ?? 1);
$limit = 5; 
$offset = ($page - 1) * $limit;

$cari_sql = mysqli_real_escape_string($conn, $cari);
$kat_sql  = mysqli_real_escape_string($conn, $kat);

$where = "WHERE b.nama_barang LIKE '%$cari_sql%'" . ($kat ? " AND b.kategori_id='$kat_sql'" : "");

$total = mysqli_fetch_assoc(mysqli_query($conn,
          "SELECT COUNT(*) total FROM barang b $where"))['total'];

$result = mysqli_query($conn,
          "SELECT b.*, k.nama_kategori 
           FROM barang b JOIN kategori k ON b.kategori_id=k.id
           $where ORDER BY b.id DESC
           LIMIT $limit OFFSET $offset");

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
$total_page = ceil($total / $limit);
?>

<div class="container mt-5">
  <div class="card shadow-sm border-0">
    <div class="card-body">

      <h3 class="fw-bold text-primary mb-3"><i class="bi bi-box-seam"></i> Daftar Barang</h3>

      <form class="row g-2 mb-3" method="GET" id="filterForm">
        <div class="col-md-5">
          <input type="text" name="cari" id="cari" class="form-control"
                 value="<?= htmlspecialchars($cari) ?>" placeholder="🔍 Cari barang...">
        </div>
        <div class="col-md-4">
          <select name="kategori" id="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            <?php while($k = mysqli_fetch_assoc($kategori)): ?>
              <option value="<?= $k['id'] ?>" <?= ($kat==$k['id'])?'selected':'' ?>>
                <?= $k['nama_kategori'] ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </form>

      <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
      <?php endif; ?>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>No</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th>
              <th>Harga</th><th>Tanggal</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($result)==0): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr>
            <?php endif; ?>

            <?php $no=$offset+1; while($r=mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['nama_barang']) ?></td>
                <td><?= $r['nama_kategori'] ?></td>
                <td><?= $r['stok'] ?></td>
                <td>Rp <?= number_format($r['harga'],0,",",".") ?></td>
                <td><?= $r['tanggal_masuk'] ?></td>
                <td>
                  <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                  <a href="hapus.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <?php if($total_page>1): ?>
        <ul class="pagination justify-content-center">
          <?php for($p=1;$p<=$total_page;$p++): ?>
            <li class="page-item <?= $p==$page?'active':'' ?>">
              <a class="page-link" href="?page=<?= $p ?>&cari=<?= urlencode($cari) ?>&kategori=<?= urlencode($kat) ?>">
                <?= $p ?>
              </a>
            </li>
          <?php endfor; ?>
        </ul>
      <?php endif; ?>

    </div>
  </div>
</div>

<script>
  const f = document.getElementById('filterForm');
  document.getElementById('cari').oninput = () => {
    clearTimeout(window.t);
    window.t = setTimeout(()=>f.submit(), 500);
  };
  document.getElementById('kategori').onchange = () => f.submit();
</script>
