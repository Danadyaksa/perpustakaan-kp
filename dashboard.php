<?php
header("Location: index.php");

include 'koneksi.php';

// TOTAL BUKU
$q1 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku") 
      or die("Error Query Buku: " . mysqli_error($koneksi));

$row1 = mysqli_fetch_assoc($q1);
$total_buku = $row1['total'];

// TOTAL SISWA
$q2 = mysqli_query($koneksi, "SELECT COUNT(id_siswa) as total FROM siswa");

if (!$q2) {
    die("Query siswa error: " . mysqli_error($koneksi));
}

$row2 = mysqli_fetch_assoc($q2);
$total_siswa = $row2['total'];

// sedang dipinjam
$q3 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'");
$dipinjam = mysqli_fetch_assoc($q3)['total'] ?? 0;

// sudah kembali
$q4 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='kembali'");
$kembali = mysqli_fetch_assoc($q4)['total'] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard SIPENA</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            font-size: 20px;
            display: flex;
            justify-content: space-between;
        }
        .container {
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #34495e;
            min-height: 100vh;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #1abc9c;
        }
        .content {
            flex: 1;
            padding: 25px;
        }
        .section-title {
            margin: 20px 0 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }
        .card {
            padding: 20px;
            border-radius: 10px;
            color: white;
            font-size: 16px;
        }
        .blue { background: #3498db; }
        .green { background: #2ecc71; }
        .orange { background: #f39c12; }
        .red { background: #e74c3c; }
    </style>
</head>
<body>

<div class="header">
    📚 SIPENA SEKOLAH - Dashboard
    <div>👤 Admin</div>
</div>

<div class="container">
    <div class="sidebar">
        <a href="peminjaman/index.php">📚 Perpustakaan</a>
        <a href="buku_mapel/index.php">Buku Mapel</a>
        <a href="siswa/index.php">Data Siswa</a>
        <a href="buku/index.php">Data Buku</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

        <div class="section-title">📊 Statistik Perpustakaan</div>
        <div class="cards">
            <div class="card blue">Total Buku<br><b><?= $total_buku ?></b></div>
            <div class="card green">Total Siswa<br><b><?= $total_siswa ?></b></div>
            <div class="card orange">Sedang Dipinjam<br><b><?= $dipinjam ?></b></div>
            <div class="card red">Sudah Kembali<br><b><?= $kembali ?></b></div>
        </div>

    </div>
</div>

</body>
</html>
