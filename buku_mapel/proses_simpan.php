<?php
include '../koneksi.php';

$mapel = $_POST['nama_mapel'];
$judul = $_POST['judul_buku'];
$kelas = $_POST['kelas'];
$stok  = $_POST['stok'];

mysqli_query($koneksi, "INSERT INTO buku_mapel 
(nama_mapel, judul_buku, kelas, stok) 
VALUES ('$mapel','$judul','$kelas','$stok')");

header("Location: index.php");
