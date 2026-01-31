<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

<h2>Tambah Buku</h2>

<form action="proses_tambah.php" method="POST">
    Kode Buku <input type="text" name="kode_buku" required><br><br>
    Judul <input type="text" name="judul" required><br><br>
    Stok <input type="number" name="stok" required><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
