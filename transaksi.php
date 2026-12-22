<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }
include 'koneksi.php';

if (isset($_POST['jual'])) {
  $barang_id = $_POST['barang_id'];
  $jumlah = $_POST['jumlah'];
  $b = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$barang_id'"));
  $total = $b['harga'] * $jumlah;
  if ($b['stok'] >= $jumlah) {
    mysqli_query($koneksi, "INSERT INTO transaksi (barang_id, nama_barang, jumlah, total) VALUES ('$barang_id', '{$b['nama']}', '$jumlah', '$total')");
    mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id='$barang_id'");
    $sukses = "Berhasil jual {$b['nama']} x $jumlah = Rp " . number_format($total);
  } else {
    $error = "Stok tidak cukup! Stok tinggal {$b['stok']}";
  }
}
$barang = mysqli_query($koneksi, "SELECT * FROM barang");
$riwayat = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 10");
$total_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) as t FROM transaksi WHERE DATE(tanggal)=CURDATE()"))['t'] ?? 0;
?>
<!DOCTYPE html>
<html><head><title>Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f3e9d2;} .sidebar{background:#2b1d0e; min-height:100vh; color:white;} .sidebar a{color:#f3e9d2; text-decoration:none; display:block; padding:10px 15px; border-radius:8px;} .sidebar a:hover,.sidebar a.active{background:#4a3220;}</style></head>
<body><div class="container-fluid"><div class="row">
<div class="col-md-2 sidebar p-3"><h4>☕ Kasir Kopi Gayo</h4><p class="text-white-50 small">Takengon - Aceh Tengah</p><hr>
<a href="dashboard.php">🏠 Dashboard</a><a href="dashboard.php">📦 Data Barang</a><a href="transaksi.php" class="active">🧾 Transaksi</a><a href="laporan.php">📊 Laporan</a><a href="logout.php" class="mt-4 text-danger">🚪 Logout</a></div>
<div class="col-md-10 p-4">
<h3>🧾 Transaksi Baru</h3>
<p>Total Penjualan Hari Ini: <b>Rp <?php echo number_format($total_hari_ini); ?></b></p>
<?php if(isset($sukses)) echo "<div class='alert alert-success'>$sukses</div>"; ?>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<div class="row"><div class="col-md-5"><div class="card p-3"><h5>Jual Barang</h5>
<form method="POST">
<label>Pilih Barang</label><select name="barang_id" class="form-control mb-3" required>
<?php while($r=mysqli_fetch_assoc($barang)){ echo "<option value='{$r['id']}'>{$r['nama']} - Rp ".number_format($r['harga'])." (Stok: {$r['stok']})</option>"; } ?>
</select>
<label>Jumlah</label><input type="number" name="jumlah" value="1" min="1" class="form-control mb-3" required>
<button name="jual" class="btn btn-dark w-100">💰 Proses Jual</button>
</form></div></div>
<div class="col-md-7"><div class="card p-3"><h5>Riwayat Terakhir</h5>
<table class="table"><tr><th>Barang</th><th>Jumlah</th><th>Total</th><th>Tanggal</th></tr>
<?php while($t=mysqli_fetch_assoc($riwayat)){ ?>
<tr><td><?php echo $t['nama_barang']; ?></td><td><?php echo $t['jumlah']; ?></td><td>Rp <?php echo number_format($t['total']); ?></td><td><?php echo $t['tanggal']; ?></td></tr>
<?php } ?></table></div></div></div>
</div></div></div></body></html>