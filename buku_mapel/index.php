<?php include '../koneksi.php'; ?>

<h2>Data Buku Mapel</h2>
<a href="tambah.php">+ Tambah Buku Mapel</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Mata Pelajaran</th>
    <th>Judul Buku</th>
    <th>Kelas</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM buku_mapel");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_mapel'] ?></td>
    <td><?= $d['judul_buku'] ?></td>
    <td><?= $d['kelas'] ?></td>
    <td><?= $d['stok'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_mapel'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id_mapel'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
