<?php
include '../koneksi.php';

$id = $_GET['id'];

$hapus = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");

if(!$hapus){
    die("Error: " . mysqli_error($koneksi));
}

header("Location: index.php");
exit;
?>
