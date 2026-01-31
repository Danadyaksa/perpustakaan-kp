<?php
include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa='$id'");
$d = mysqli_fetch_assoc($query);

if (!$d) {
    die("Data tidak ditemukan!");
}
?>

<h2>Edit Siswa</h2>

<form action="proses_edit.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $d['id_siswa']; ?>">

    Nama: <input type="text" name="nama" value="<?php echo $d['nama']; ?>"><br><br>
    Kelas: <input type="text" name="kelas" value="<?php echo $d['kelas']; ?>"><br><br>

    <button type="submit">Update</button>
</form>
