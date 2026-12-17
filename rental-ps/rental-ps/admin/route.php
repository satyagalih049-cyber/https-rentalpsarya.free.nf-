<?php
// admin/route.php - pengatur halaman untuk Admin
$dir = __DIR__ . "/../pages/";
switch ($page) {
    case "dashboard":          require_once $dir . "dashboard.php"; break;
    case "unit-ps":            require_once $dir . "unit-ps.php"; break;
    case "form-unit-ps":       require_once $dir . "form-unit-ps.php"; break;
    case "del-unit-ps":        require_once $dir . "del-unit-ps.php"; break;
    case "pelanggan":          require_once $dir . "pelanggan.php"; break;
    case "form-pelanggan":     require_once $dir . "form-pelanggan.php"; break;
    case "del-pelanggan":      require_once $dir . "del-pelanggan.php"; break;
    case "transaksi":          require_once $dir . "transaksi.php"; break;
    case "form-transaksi":     require_once $dir . "form-transaksi.php"; break;
    case "selesai-transaksi":  require_once $dir . "selesai-transaksi.php"; break;
    case "laporan":            require_once $dir . "laporan.php"; break;
    default: echo "<div class='alert alert-warning'>Halaman tidak ditemukan.</div>";
}
