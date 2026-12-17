<?php
if ($role != 'admin') { echo "<div class='alert alert-danger'>Akses ditolak.</div>"; return; }

$dari   = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-d');
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');
$d1 = $db->esc($dari);
$d2 = $db->esc($sampai);

$data = $db->sql("SELECT t.*, p.nama, u.nama_unit
                  FROM transaksi t
                  JOIN pelanggan p ON t.id_pelanggan = p.id
                  JOIN unit_ps u ON t.id_unit = u.id
                  WHERE t.status='selesai' AND t.tanggal_transaksi BETWEEN '$d1' AND '$d2'
                  ORDER BY t.tanggal_transaksi, t.id");
$harian = $db->sql("SELECT tanggal_transaksi, COUNT(*) AS jumlah, SUM(total_biaya) AS total
                    FROM transaksi
                    WHERE status='selesai' AND tanggal_transaksi BETWEEN '$d1' AND '$d2'
                    GROUP BY tanggal_transaksi ORDER BY tanggal_transaksi");
$total_semua = 0;
foreach ($data as $d) { $total_semua += $d['total_biaya']; }
?>
<div class="card mb-3">
  <div class="card-header"><h5 class="mb-0">Laporan Pendapatan</h5></div>
  <div class="card-body">
    <form method="get" class="row g-2">
      <input type="hidden" name="page" value="laporan">
      <div class="col-md-4"><label class="form-label">Dari tanggal</label><input type="date" name="dari" class="form-control" value="<?= e($dari) ?>"></div>
      <div class="col-md-4"><label class="form-label">Sampai tanggal</label><input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>"></div>
      <div class="col-md-4 d-flex align-items-end"><button class="btn btn-ps w-100"><i class="bi bi-funnel"></i> Tampilkan</button></div>
    </form>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header"><h6 class="mb-0">Pendapatan Harian</h6></div>
  <div class="card-body table-responsive">
    <table class="table table-sm">
      <thead><tr><th>Tanggal</th><th>Jumlah Transaksi</th><th>Pendapatan</th></tr></thead>
      <tbody>
      <?php foreach ($harian as $h) { echo "<tr><td>" . date('d/m/Y', strtotime($h['tanggal_transaksi'])) . "</td><td>" . $h['jumlah'] . "</td><td>" . rupiah($h['total']) . "</td></tr>"; } ?>
      <?php if (empty($harian)) { echo "<tr><td colspan='3' class='text-center text-muted'>Tidak ada data</td></tr>"; } ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="card-header"><h6 class="mb-0">Rincian Transaksi</h6></div>
  <div class="card-body table-responsive">
    <table class="table table-hover">
      <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Unit</th><th>Durasi</th><th>Total Biaya</th></tr></thead>
      <tbody>
      <?php foreach ($data as $d) { ?>
        <tr>
          <td><?= date('d/m/Y', strtotime($d['tanggal_transaksi'])) ?></td>
          <td><?= e($d['nama']) ?></td>
          <td><?= e($d['nama_unit']) ?></td>
          <td><?= $d['durasi_jam'] ?> jam</td>
          <td><?= rupiah($d['total_biaya']) ?></td>
        </tr>
      <?php } ?>
      </tbody>
      <tfoot><tr class="table-dark"><th colspan="4" class="text-end">Total Pendapatan</th><th><?= rupiah($total_semua) ?></th></tr></tfoot>
    </table>
  </div>
</div>
