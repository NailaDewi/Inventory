<?php
include "../config/koneksi.php";

$cari = mysqli_real_escape_string($conn, $_GET['cari'] ?? '');
$kategori_filter = mysqli_real_escape_string($conn, $_GET['kategori'] ?? '');
$where = "WHERE b.nama_barang LIKE '%$cari%'";
if ($kategori_filter !== '') $where .= " AND k.id = '$kategori_filter'";
$query = "
    SELECT b.*, k.nama_kategori 
    FROM barang b 
    JOIN kategori k ON b.kategori_id = k.id 
    $where 
    ORDER BY b.tanggal_masuk DESC
";
$res = mysqli_query($conn, $query);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data_barang_tersusun.csv');

$output = fopen('php://output', 'w');

fputcsv($output, ['Data Barang Gudang']);
fputcsv($output, []); 

fputcsv($output, ['No', 'Nama Barang', 'Kategori', 'Stok', 'Harga (Rp)', 'Tanggal Masuk']);

$no = 1;
while ($row = mysqli_fetch_assoc($res)) {
    fputcsv($output, [
        $no++,
        ucwords($row['nama_barang']),          
        ucwords($row['nama_kategori']),        
        $row['stok'],
        number_format($row['harga'], 0, ',', '.'), 
        date('d-m-Y', strtotime($row['tanggal_masuk'])) 
    ]);
}

fclose($output);
exit;
?>
