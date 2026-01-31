<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT * FROM buku_mapel WHERE id_mapel='$id'"));
?>

<h2>Edit Buku Mapel</h2>

<form action="proses_edit.php" method="POST">
<input type="hidden" name="id" value="<?= $data['id_mapel'] ?>">

Mata Pelajaran: <input type="text" name="nama_mapel" value="<?= $data['nama_mapel'] ?>" required><br><br>
Judul Buku: <input type="text" name="judul_buku" value="<?= $data['judul_buku'] ?>" required><br><br>
Kelas: <input type="text" name="kelas" value="<?= $data['kelas'] ?>" required><br><br>
Stok: <input type="number" name="stok" value="<?= $data['stok'] ?>" required><br><br>

<button type="submit">Update</button>
</form>
