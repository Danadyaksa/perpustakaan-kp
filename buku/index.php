<?php
if(isset($_GET['status'])){
    if($_GET['status']=='tambah'){
        echo "<div style='color:green;'>Buku berhasil ditambahkan</div>";
    }
    if($_GET['status']=='edit'){
        echo "<div style='color:blue;'>Buku berhasil diupdate</div>";
    }
}

include '../koneksi.php';
?>

<h2>Data Buku</h2>
<a href="tambah.php">+ Tambah Buku</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Kode Buku</th>
        <th>Judul</th>
        <th>Stok</th>
        <th>Aksi</th>

    </tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM buku");

while($d = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['kode_buku']; ?></td>
        <td><?= $d['judul']; ?></td>
        <td><?= $d['stok']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id_buku']; ?>">Edit</a> |
            <a href="hapus.php?id=<?php echo $d['id_buku']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
        </td>

    </tr>
<?php } ?>

</table>
