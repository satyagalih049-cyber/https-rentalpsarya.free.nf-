<?php
$cari = isset($_GET['cari']) ? $_GET['cari'] : "";
if (!empty($cari)) {
    $c = $db->esc($cari);
    $data = $db->sql("SELECT * FROM pelanggan WHERE nama LIKE '%$c%' OR no_hp LIKE '%$c%'");
} else {
    $data = $db->show("pelanggan");
}
?>
<div class="card">
  <div class="card-header d-flex justify-content-between flex-wrap gap-2">
    <h5 class="mb-0">Data Pelanggan</h5>
    <form method="get" class="d-flex gap-2">
      <input type="hidden" name="page" value="pelanggan">
      <input type="text" name="cari" class="form-control" placeholder="Cari nama / no HP..." value="<?= e($cari) ?>">
      <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="index.php?page=form-pelanggan" class="btn btn-ps"><i class="bi bi-plus-lg"></i> Tambah Pelanggan</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>ID</th><th>Nama</th><th>No. HP</th><th>Alamat</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($data as $d) { ?>
        <tr>
          <td><?= $d['id'] ?></td>
          <td><?= e($d['nama']) ?></td>
          <td><?= e($d['no_hp']) ?></td>
          <td><?= e($d['alamat']) ?></td>
          <td>
            <a href="index.php?page=form-pelanggan&id=<?= $d['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
            <?php if ($role == 'admin') { ?>
            <a href="index.php?page=del-pelanggan&id=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus pelanggan ini?')"><i class="bi bi-trash"></i></a>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      <?php if (empty($data)) { echo "<tr><td colspan='5' class='text-center text-muted'>Data tidak ditemukan</td></tr>"; } ?>
      </tbody>
    </table>
  </div>
</div>
