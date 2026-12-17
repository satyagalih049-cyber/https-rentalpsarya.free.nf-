<?php
$hari = date('Y-m-d');
$total_unit  = count($db->show("unit_ps"));
$tersedia    = $db->countWhere("unit_ps", ['status' => 'tersedia']);
$disewa      = $db->countWhere("unit_ps", ['status' => 'disewa']);
$pelanggan   = count($db->show("pelanggan"));
$trx_hari    = $db->countWhere("transaksi", ['tanggal_transaksi' => $hari]);
$p = $db->sql("SELECT IFNULL(SUM(total_biaya),0) AS total FROM transaksi WHERE tanggal_transaksi='$hari' AND status='selesai'");
$pendapatan  = $p[0]['total'];

$kartu = [
    ['Total Unit PS', $total_unit, 'bi-controller', 'g1'],
    ['Unit Tersedia', $tersedia, 'bi-check-circle', 'g2'],
    ['Sedang Disewa', $disewa, 'bi-hourglass-split', 'g3'],
    ['Pelanggan', $pelanggan, 'bi-people', 'g4'],
    ['Transaksi Hari Ini', $trx_hari, 'bi-receipt', 'g5'],
    ['Pendapatan Hari Ini', rupiah($pendapatan), 'bi-cash-coin', 'g6'],
];
?>
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3">
  <?php foreach ($kartu as $k) { ?>
  <div class="col-12 col-md-6 col-xl-4">
    <div class="card stat-card <?= $k[3] ?>">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div><h3 class="mb-0"><?= $k[1] ?></h3><span><?= $k[0] ?></span></div>
        <i class="bi <?= $k[2] ?>"></i>
      </div>
    </div>
  </div>
  <?php } ?>
</div>
