<?php
include '../koneksi.php';
?>

<h2>Pinjam Buku</h2>

<form action="proses_pinjam.php" method="POST">

Siswa :
<select name="id_siswa" required>
    <option value="">-- Pilih Siswa --</option>
    <?php
    $siswa = mysqli_query($koneksi, "SELECT * FROM siswa");
    while($s = mysqli_fetch_array($siswa)){
        echo "<option value='$s[id_siswa]'>$s[nama]</option>";
    }
    ?>
</select>
<br><br>

Buku :
<select name="id_buku" required>
    <option value="">-- Pilih Buku --</option>
    <?php
    $buku = mysqli_query($koneksi, "SELECT * FROM buku");
    while($b = mysqli_fetch_array($buku)){
        echo "<option value='$b[id_buku]'>$b[judul]</option>";
    }
    ?>
</select>
<br><br>

<button type="submit">Pinjam</button>

</form>
