<?php
require_once "config.php";

if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "/index.php");
    exit;
}

$pesan = "";
if (isset($_POST['login'])) {
    $user = $db->get("users", ['username' => $_POST['username'], 'password' => md5($_POST['password'])]);
    if (!empty($user)) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: " . $user['role'] . "/index.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Rental PS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-bg">
  <div class="card login-card shadow-lg">
    <div class="card-body p-4">
      <div class="text-center mb-4">
        <i class="bi bi-controller" style="font-size:3rem;color:#6f42c1"></i>
        <h4 class="mt-2">Rental PlayStation</h4>
        <small class="text-muted">Silakan login</small>
      </div>
      <?php if (!empty($pesan)) { echo "<div class='alert alert-danger py-2'>" . $pesan . "</div>"; } ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-ps w-100">Masuk</button>
      </form>
    </div>
  </div>
</body>
</html>
