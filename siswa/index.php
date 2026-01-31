<?php
include '../koneksi.php';
?>

<h2>Data Siswa</h2>
<a href="tambah.php">+ Tambah Siswa</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM siswa");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['kelas']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_siswa']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id_siswa']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

