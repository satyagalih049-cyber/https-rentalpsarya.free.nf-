<?php
// layout/main.php - kerangka halaman (cek session, sidebar, navbar, memanggil route)
require_once __DIR__ . "/../config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != $role) {
    header("Location: ../index.php");
    exit;
}
ob_start();

$page = isset($_GET['page']) ? $_GET['page'] : "dashboard";

$menu = [
    'dashboard' => ['Dashboard', 'bi-speedometer2'],
    'unit-ps'   => ['Unit PlayStation', 'bi-controller'],
    'pelanggan' => ['Pelanggan', 'bi-people'],
    'transaksi' => ['Transaksi', 'bi-receipt'],
];
if ($role == 'admin') {
    $menu['laporan'] = ['Laporan Pendapatan', 'bi-graph-up-arrow'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rental PS - <?= ucfirst($role) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item d-flex align-items-center me-3">
          <i class="bi bi-person-circle me-1"></i> <?= e($_SESSION['username']) ?> (<?= $role ?>)
        </li>
        <li class="nav-item"><a href="../logout.php" class="btn btn-sm btn-outline-danger">Logout</a></li>
      </ul>
    </div>
  </nav>

  <aside class="app-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="index.php" class="brand-link"><i class="bi bi-controller ms-3 me-2"></i><span class="brand-text fw-bold">Rental PS</span></a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" role="menu">
          <?php foreach ($menu as $k => $m) {
              $aktif = (strpos($page, $k) !== false) ? "active" : "";
              echo "<li class='nav-item'><a href='index.php?page=$k' class='nav-link $aktif'><i class='nav-icon bi {$m[1]}'></i><p>{$m[0]}</p></a></li>";
          } ?>
        </ul>
      </nav>
    </div>
  </aside>

  <main class="app-main">
    <div class="app-content pt-3">
      <div class="container-fluid">
        <?php
        if (isset($_SESSION['pesan'])) {
            echo "<div class='alert alert-info alert-auto'>" . $_SESSION['pesan'] . "</div>";
            unset($_SESSION['pesan']);
        }
        require_once __DIR__ . "/../" . $role . "/route.php";
        ?>
      </div>
    </div>
  </main>

  <footer class="app-footer"><strong>Rental PlayStation</strong> &copy; <?= date('Y') ?> - Proyek UAS</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/js/adminlte.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
