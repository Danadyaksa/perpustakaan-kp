<?php include '../koneksi.php'; ?>

<h2>Tambah Buku Mapel</h2>

<form action="proses_tambah.php" method="POST">
Mata Pelajaran: <input type="text" name="nama_mapel" required><br><br>
Judul Buku: <input type="text" name="judul_buku" required><br><br>
Kelas: <input type="text" name="kelas" required><br><br>
Stok: <input type="number" name="stok" required><br><br>
<button type="submit">Simpan</button>
</form>
