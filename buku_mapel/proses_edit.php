<?php
include '../koneksi.php';

$id    = $_POST['id'];
$mapel = $_POST['nama_mapel'];
$judul = $_POST['judul_buku'];
$kelas = $_POST['kelas'];
$stok  = $_POST['stok'];

mysqli_query($koneksi, "UPDATE buku_mapel SET
nama_mapel='$mapel',
judul_buku='$judul',
kelas='$kelas',
stok='$stok'
WHERE id_mapel='$id'");

header("Location: index.php");
