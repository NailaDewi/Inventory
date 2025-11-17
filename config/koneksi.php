<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nailadewi_12rpl_inventaris";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
