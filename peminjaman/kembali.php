<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../koneksi.php';

$id = $_GET['id'];

// ambil id buku dari peminjaman
$data = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT id_buku FROM peminjaman WHERE id_pinjam='$id'"
));

$id_buku = $data['id_buku'];

// ubah status peminjaman
mysqli_query($koneksi, "
    UPDATE peminjaman 
    SET status='kembali', tanggal_kembali=CURDATE()
    WHERE id_pinjam='$id'
");

// tambah stok buku
mysqli_query($koneksi, "
    UPDATE buku 
    SET stok = stok + 1 
    WHERE id_buku='$id_buku'
");

header("Location: index.php");
exit;
