<?php
include '../koneksi.php';

$id_siswa = $_POST['id_siswa'];
$id_buku  = $_POST['id_buku'];
$tanggal_pinjam = date('Y-m-d');

mysqli_query($koneksi, "INSERT INTO peminjaman (id_siswa, id_buku, tanggal_pinjam, status)
VALUES ('$id_siswa', '$id_buku', '$tanggal_pinjam', 'dipinjam')");

// kurangi stok buku
mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");

header("Location: index.php");
exit;
?>
