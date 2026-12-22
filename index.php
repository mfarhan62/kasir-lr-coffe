<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
  if (mysqli_num_rows($query) > 0) {
    $_SESSION['login'] = $username;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Username / Password Salah!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Lr Coffe </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: url('bg.jpg') no-repeat center center fixed; background-size: cover; }
body::before { content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.55); z-index: -1; }
.login-card { max-width: 400px; margin: 80px auto; background: rgba(255,255,255,0.95); border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); padding: 30px; }
  </style>
</head>
<body>
  <div class="login-card text-center">
    <h3>☕ LR Coffe </h3>
    <p class="text-muted">Takengon - Aceh Tengah</p>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" class="text-start">
      <label>Username</label>
      <input type="text" name="username" class="form-control mb-3" placeholder="admin" required>
      <label>Password</label>
      <input type="password" name="password" class="form-control mb-3" placeholder="admin123" required>
      <button type="submit" name="login" class="btn btn-dark w-100">Login</button>
    </form>
    <small class="text-muted">Demo: admin / admin123</small>
  </div>
</body>
</html>