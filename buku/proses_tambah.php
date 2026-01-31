<?php
include '../koneksi.php';

$kode_buku = $_POST['kode_buku'];
$judul     = $_POST['judul'];
$stok      = $_POST['stok'];

mysqli_query($koneksi, "INSERT INTO buku (kode_buku, judul, stok) 
VALUES ('$kode_buku', '$judul', '$stok')");

header("Location: index.php");
exit;
?>
