<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }
include 'koneksi.php';
$barang = mysqli_query($koneksi, "SELECT * FROM barang");
$total_barang = mysqli_num_rows($barang);
$total_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(stok) as total FROM barang"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Kasir Kopi Gayo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body{ background:#f3e9d2; } .sidebar{ background:#2b1d0e; min-height:100vh; color:white; } .sidebar a{ color:#f3e9d2; text-decoration:none; display:block; padding:10px 15px; border-radius:8px; } .sidebar a:hover, .sidebar a.active{ background:#4a3220; } </style>
</head>
<body>
<div class="container-fluid"><div class="row">
  <div class="col-md-2 sidebar p-3">
    <h4>☕ Kasir LR Coffe </h4><p class="text-white-50 small">Takengon - Aceh Tengah</p><hr>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="dashboard.php">📦 Data Barang</a>
    <a href="transaksi.php">🧾 Transaksi</a>
    <a href="laporan.php">📊 Laporan</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
  </div>
  <div class="col-md-10 p-4">
    <h3>Selamat Datang, <?php echo $_SESSION['login']; ?>!</h3>
    <p class="text-muted">Ringkasan toko hari ini</p>
    <div class="row mb-4">
      <div class="col-md-4"><div class="card p-3"><h6>Total Menu</h6><h2><?php echo $total_barang; ?> Menu</h2></div></div>
      <div class="col-md-4"><div class="card p-3"><h6>Total Stok</h6><h2><?php echo $total_stok; ?> Item</h2></div></div>
      <div class="col-md-4"><div class="card p-3 bg-dark text-white"><h6>Kasir</h6><h2><?php echo $_SESSION['login']; ?></h2></div></div>
    </div>

    <div class="card p-3">
      <div class="d-flex justify-content-between mb-3">
        <h5>📦 Data Barang</h5>
        <a href="barang_tambah.php" class="btn btn-dark">+ Tambah Barang</a>
      </div>
      <table class="table table-striped">
        <tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        <?php mysqli_data_seek($barang, 0); while($row = mysqli_fetch_assoc($barang)) { ?>
        <tr>
          <td><b><?php echo $row['nama']; ?></b></td>
          <td>Rp <?php echo number_format($row['harga']); ?></td>
          <td><span class="badge bg-success"><?php echo $row['stok']; ?></span></td>
          <td><a href="barang_hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a></td>
        </tr>
        <?php } ?>
      </table>
    </div>
  </div>
</div></div>
</body>
</html>