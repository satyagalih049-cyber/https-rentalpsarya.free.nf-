<?php
$data = $db->sql("SELECT t.*, p.nama, u.nama_unit
                  FROM transaksi t
                  JOIN pelanggan p ON t.id_pelanggan = p.id
                  JOIN unit_ps u ON t.id_unit = u.id
                  ORDER BY t.id DESC");
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h5 class="mb-0">Riwayat Transaksi</h5>
    <a href="index.php?page=form-transaksi" class="btn btn-ps"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>ID</th><th>Pelanggan</th><th>Unit</th><th>Mulai</th><th>Selesai</th><th>Durasi</th><th>Tarif/Jam</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($data as $d) { ?>
        <tr>
          <td><?= $d['id'] ?></td>
          <td><?= e($d['nama']) ?></td>
          <td><?= e($d['nama_unit']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($d['waktu_mulai'])) ?></td>
          <td><?= empty($d['waktu_selesai']) ? "-" : date('d/m/Y H:i', strtotime($d['waktu_selesai'])) ?></td>
          <td><?= $d['status'] == 'selesai' ? $d['durasi_jam'] . " jam" : "-" ?></td>
          <td><?= rupiah($d['tarif_per_jam']) ?></td>
          <td><?= $d['status'] == 'selesai' ? rupiah($d['total_biaya']) : "-" ?></td>
          <td><?php if ($d['status'] == 'berjalan') { echo "<span class='badge bg-warning text-dark'>Berjalan</span>"; } else { echo "<span class='badge bg-success'>Selesai</span>"; } ?></td>
          <td><?php if ($d['status'] == 'berjalan') { ?>
            <a href="index.php?page=selesai-transaksi&id=<?= $d['id'] ?>" class="btn btn-sm btn-ps" onclick="return confirm('Selesaikan transaksi ini?')">Selesai</a>
          <?php } ?></td>
        </tr>
      <?php } ?>
      <?php if (empty($data)) { echo "<tr><td colspan='10' class='text-center text-muted'>Belum ada transaksi</td></tr>"; } ?>
      </tbody>
    </table>
  </div>
</div>
