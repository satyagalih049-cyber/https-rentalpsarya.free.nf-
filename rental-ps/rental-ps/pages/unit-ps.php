<?php
$cari = isset($_GET['cari']) ? $_GET['cari'] : "";
if (!empty($cari)) {
    $c = $db->esc($cari);
    $data = $db->sql("SELECT * FROM unit_ps WHERE nama_unit LIKE '%$c%' OR jenis_ps LIKE '%$c%'");
} else {
    $data = $db->show("unit_ps");
}
?>
<div class="card">
  <div class="card-header d-flex justify-content-between flex-wrap gap-2">
    <h5 class="mb-0">Data Unit PlayStation</h5>
    <form method="get" class="d-flex gap-2">
      <input type="hidden" name="page" value="unit-ps">
      <input type="text" name="cari" class="form-control" placeholder="Cari unit..." value="<?= e($cari) ?>">
      <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <?php if ($role == 'admin') { ?>
      <a href="index.php?page=form-unit-ps" class="btn btn-ps"><i class="bi bi-plus-lg"></i> Tambah Unit</a>
    <?php } ?>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>ID</th><th>Gambar</th><th>Nama Unit</th><th>Jenis</th><th>Tarif/Jam</th><th>Status</th><?php if ($role == 'admin') { echo "<th>Aksi</th>"; } ?></tr></thead>
      <tbody>
      <?php foreach ($data as $d) { ?>
        <tr>
          <td><?= $d['id'] ?></td>
          <td><?php if (!empty($d['gambar'])) { echo "<img src='../assets/img2/" . e($d['gambar']) . "' class='unit-img'>"; } else { echo "<i class='bi bi-image text-muted fs-3'></i>"; } ?></td>
          <td><?= e($d['nama_unit']) ?></td>
          <td><?= $d['jenis_ps'] ?></td>
          <td><?= rupiah($d['tarif_per_jam']) ?></td>
          <td><?php if ($d['status'] == 'tersedia') { echo "<span class='badge bg-success'>Tersedia</span>"; } else { echo "<span class='badge bg-danger'>Sedang Disewa</span>"; } ?></td>
          <?php if ($role == 'admin') { ?>
          <td>
            <a href="index.php?page=form-unit-ps&id=<?= $d['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
            <a href="index.php?page=del-unit-ps&id=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus unit ini?')"><i class="bi bi-trash"></i></a>
          </td>
          <?php } ?>
        </tr>
      <?php } ?>
      <?php if (empty($data)) { echo "<tr><td colspan='7' class='text-center text-muted'>Data tidak ditemukan</td></tr>"; } ?>
      </tbody>
    </table>
  </div>
</div>
