<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }
include 'koneksi.php';
if (isset($_POST['simpan'])) {
  $nama = $_POST['nama']; $harga = $_POST['harga']; $stok = $_POST['stok'];
  mysqli_query($koneksi, "INSERT INTO barang (nama,harga,stok) VALUES ('$nama','$harga','$stok')");
  header("Location: dashboard.php"); exit;
}
?>
<!DOCTYPE html>
<html><head><title>Tambah Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f3e9d2;}</style></head>
<body><div class="container mt-5" style="max-width:500px">
<div class="card p-4"><h4>+ Tambah Barang Baru</h4>
<form method="POST">
  <label>Nama Barang</label><input type="text" name="nama" class="form-control mb-3" placeholder="Contoh: Kopi Sanger" required>
  <label>Harga</label><input type="number" name="harga" class="form-control mb-3" placeholder="15000" required>
  <label>Stok</label><input type="number" name="stok" class="form-control mb-3" placeholder="20" required>
  <button name="simpan" class="btn btn-dark w-100">Simpan</button>
  <a href="dashboard.php" class="btn btn-light w-100 mt-2">Batal</a>
</form></div></div></body></html>