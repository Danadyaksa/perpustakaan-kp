<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $kode   = $_POST['kode_buku'];
    $judul  = $_POST['judul'];
    $penerbit  = $_POST['penerbit'];
    $stok   = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE buku SET
        kode_buku='$kode',
        judul='$judul',
        penerbit='$penerbit',
        stok='$stok'
        WHERE id_buku='$id'
    ");

    header("Location: index.php?status=edit");
    exit;
}
?>

<h2>Edit Buku</h2>
<form method="POST">
    Kode Buku: <input type="text" name="kode_buku" value="<?= $d['kode_buku']; ?>" required><br><br>
    Judul: <input type="text" name="judul" value="<?= $d['judul']; ?>" required><br><br>
    Penerbit: <input type="text" name="penerbit" value="<?= $d['penerbit']; ?>"><br><br>
    Stok: <input type="number" name="stok" value="<?= $d['stok']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>
