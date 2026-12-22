<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }
include 'koneksi.php';
$transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY id DESC");
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) as t FROM transaksi"))['t'] ?? 0;
?>
<!DOCTYPE html>
<html><head><title>Laporan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f3e9d2;} .sidebar{background:#2b1d0e; min-height:100vh; color:white;} .sidebar a{color:#f3e9d2; text-decoration:none; display:block; padding:10px 15px; border-radius:8px;} .sidebar a:hover,.sidebar a.active{background:#4a3220;}</style></head>
<body><div class="container-fluid"><div class="row">
<div class="col-md-2 sidebar p-3"><h4>☕ Kasir LR Coffe</h4><p class="text-white-50 small">Takengon - Aceh Tengah</p><hr>
<a href="dashboard.php">🏠 Dashboard</a><a href="dashboard.php">📦 Data Barang</a><a href="transaksi.php">🧾 Transaksi</a><a href="laporan.php" class="active">📊 Laporan</a><a href="logout.php" class="mt-4 text-danger">🚪 Logout</a></div>
<div class="col-md-10 p-4">
<h3>📊 Laporan Penjualan</h3>
<div class="alert alert-dark">Total Omset: <b>Rp <?php echo number_format($total); ?></b></div>
<div class="card p-3"><table class="table"><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Total</th></tr>
<?php while($t=mysqli_fetch_assoc($transaksi)){ ?>
<tr><td><?php echo $t['tanggal']; ?></td><td><?php echo $t['nama_barang']; ?></td><td><?php echo $t['jumlah']; ?></td><td>Rp <?php echo number_format($t['total']); ?></td></tr>
<?php } ?></table>
<button onclick="window.print()" class="btn btn-dark">🖨️ Cetak Laporan</button>
</div></div></div></div></body></html>