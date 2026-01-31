<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM siswa WHERE id_siswa='$id'");

$_SESSION['pesan'] = "Data berhasil dihapus";
header("Location: index.php");
exit;
?>
