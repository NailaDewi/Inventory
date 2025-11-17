<?php
include "../config/koneksi.php";
include "../navbar.php";

$cari = mysqli_real_escape_string($conn, $_GET['cari'] ?? '');
$kategori_filter = mysqli_real_escape_string($conn, $_GET['kategori'] ?? '');
$limit = 5;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;
$kategori_q = mysqli_query($conn, "SELECT * FROM kategori");

$where = [];
if ($cari) $where[] = "b.nama_barang LIKE '%$cari%'";
if ($kategori_filter) $where[] = "b.kategori_id = '$kategori_filter'";
$where_sql = $where ? "WHERE ".implode(" AND ", $where) : "";


$total = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS total FROM barang b LEFT JOIN kategori k ON b.kategori_id=k.id $where_sql"
))['total'];
$total_page = ceil($total / $limit);

$result = mysqli_query($conn, "
  SELECT b.*, k.nama_kategori 
  FROM barang b 
  LEFT JOIN kategori k ON b.kategori_id=k.id
  $where_sql
  ORDER BY b.id DESC
  LIMIT $limit OFFSET $offset
");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Inventaris SMKN 2 PADANG</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{background:#eef2f7;}
  h2,h4{color:#2c3e50;font-weight:600}
  .table th{background:#2c3e50;color:#fff}
  .btn-success{background:#1abc9c;border:0}
  .btn-success:hover{background:#16a085}
  .page-item.active .page-link{background:#2c3e50;border-color:#2c3e50}
</style>
</head>
<body>

<div class="container mt-4">

<h2 class="text-center mb-4">Daftar Barang</h2>

<div class="d-flex justify-content-between mb-3 flex-wrap">
  <div>
    <a href="tambah.php" class="btn btn-success me-2">+ Tambah Barang</a>
    <a href="export_csv.php?cari=<?=urlencode($cari)?>&kategori=<?=urlencode($kategori_filter)?>" 
       class="btn btn-outline-secondary">Export CSV</a>
  </div>

  <form class="d-flex" method="GET" id="filterForm">
    <input type="text" name="cari" class="form-control me-2" placeholder="Cari barang..." 
           value="<?=htmlspecialchars($cari)?>">
    <select name="kategori" class="form-select me-2">
      <option value="">Semua Kategori</option>
      <?php while($k = mysqli_fetch_assoc($kategori_q)): ?>
        <option value="<?=$k['id']?>" <?=$kategori_filter==$k['id']?'selected':''?>>
          <?=htmlspecialchars($k['nama_kategori'])?>
        </option>
      <?php endwhile; ?>
    </select>
  </form>
</div>

<?php if(isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?=htmlspecialchars($_GET['msg'])?></div>
<?php endif; ?>

<table class="table table-bordered table-hover shadow-sm">
<thead>
<tr>
  <th>No</th><th>Foto</th><th>Nama Barang</th><th>Kategori</th>
  <th>Stok</th><th>Harga</th><th>Tanggal Masuk</th><th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if(mysqli_num_rows($result)==0): ?>
<tr><td colspan="8" class="text-center text-muted">Tidak ada data</td></tr>
<?php else: ?>
<?php $no=$offset+1; while($row=mysqli_fetch_assoc($result)): ?>
<tr>
  <td><?=$no++?></td>
  <td style="width:80px">
    <?php $path="../uploads/".$row['foto_barang']; ?>
    <?php if(!empty($row['foto_barang']) && file_exists(__DIR__."/../uploads/".$row['foto_barang'])): ?>
      <img src="<?=$path?>" style="width:60px;height:60px;object-fit:cover;border-radius:6px">
    <?php else: ?>
      <div style="width:60px;height:60px;background:#f1f1f1;border-radius:6px;
                  display:flex;align-items:center;justify-content:center;color:#666;font-size:12px;">
        No Foto
      </div>
    <?php endif; ?>
  </td>
  <td><?=htmlspecialchars($row['nama_barang'])?></td>
  <td><?=htmlspecialchars($row['nama_kategori'])?></td>
  <td><?=$row['stok']?></td>
  <td>Rp <?=number_format($row['harga'],0,',','.')?></td>
  <td><?=htmlspecialchars($row['tanggal_masuk'])?></td>
  <td>
    <a href="edit.php?id=<?=$row['id']?>" class="btn btn-warning btn-sm">Edit</a>
    <a onclick="return confirm('Yakin ingin menghapus?')" 
       href="hapus.php?id=<?=$row['id']?>" class="btn btn-danger btn-sm">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
<?php endif; ?>

</tbody>
</table>

<?php if($total_page>1): ?>
<nav>
<ul class="pagination justify-content-center">
  <?php if($page>1): ?>
    <li class="page-item"><a class="page-link" href="?page=<?=$page-1?>&cari=<?=$cari?>&kategori=<?=$kategori_filter?>">«</a></li>
  <?php endif; ?>

  <?php for($p=1;$p<=$total_page;$p++): ?>
    <li class="page-item <?=$p==$page?'active':''?>">
      <a class="page-link" href="?page=<?=$p?>&cari=<?=$cari?>&kategori=<?=$kategori_filter?>"><?=$p?></a>
    </li>
  <?php endfor; ?>

  <?php if($page<$total_page): ?>
    <li class="page-item"><a class="page-link" href="?page=<?=$page+1?>&cari=<?=$cari?>&kategori=<?=$kategori_filter?>">»</a></li>
  <?php endif; ?>
</ul>
</nav>
<?php endif; ?>

</div>

<div class="container mt-5 mb-5 text-center">
  <h4 class="mb-4">Diagram Jumlah Barang per Kategori</h4>
  <div style="max-width: 400px; margin:auto;">
    <canvas id="chartKategori" width="300" height="300"></canvas>
  </div>
</div>

<?php
$chart = mysqli_query($conn,"
  SELECT k.nama_kategori, COUNT(b.id) AS total 
  FROM kategori k LEFT JOIN barang b ON b.kategori_id=k.id
  GROUP BY k.id ORDER BY k.nama_kategori
");
$labels=[]; $values=[];
while($c=mysqli_fetch_assoc($chart)){ 
  $labels[]=$c['nama_kategori'];
  $values[]=$c['total'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartKategori'),{
  type:'pie',
  data:{
    labels: <?=json_encode($labels)?>,
    datasets:[{
      data: <?=json_encode($values)?>,
      backgroundColor:['#6ea8fe','#91c483','#f4b183','#e06666','#8e7cc3','#76a5af','#ffd966','#c27ba0'],
      borderColor:'#fff',borderWidth:2
    }]
  },
  options:{plugins:{legend:{position:'bottom'}}}
});

document.getElementById('cari').addEventListener('input',()=>{
  clearTimeout(window.t);
  window.t=setTimeout(()=>document.getElementById('filterForm').submit(),500);
});
document.querySelector('[name=kategori]').addEventListener('change',()=>document.getElementById('filterForm').submit());
</script>

</body>
</html>
