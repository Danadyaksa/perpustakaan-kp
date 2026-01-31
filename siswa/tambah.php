<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../koneksi.php';

if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    mysqli_query($koneksi, "INSERT INTO siswa (nama, kelas) VALUES ('$nama', '$kelas')");

    header("Location: index.php");
    exit;
}
?>

<form method="POST">
    Nama Siswa <input type="text" name="nama" required><br>
    Kelas <input type="text" name="kelas" required><br>
    <button type="submit" name="tambah">Simpan</button>
</form>
