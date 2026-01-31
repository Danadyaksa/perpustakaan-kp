<?php
include '../koneksi.php';

// ambil data peminjaman + nama siswa + judul buku
$data = mysqli_query($koneksi, "
    SELECT p.*, s.nama, b.judul 
    FROM peminjaman p
    JOIN siswa s ON p.id_siswa = s.id_siswa
    JOIN buku b ON p.id_buku = b.id_buku
");
?>

<h2>Data Peminjaman</h2>
<a href="tambah.php">+ Tambah Peminjaman</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Siswa</th>
    <th>Buku</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['judul']; ?></td>
    <td><?= $d['status']; ?></td>
    <td>
        <?php if($d['status']=='dipinjam'){ ?>
            "<a href='kembali.php?id=".$d['id_pinjam']."'>Kembalikan</a>";
        <?php } else { ?>
            Sudah kembali
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>
