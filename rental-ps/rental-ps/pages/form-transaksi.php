<?php
$pelanggan = $db->show("pelanggan");
$unit_ada = $db->getWhere("unit_ps", ['status' => 'tersedia']);   // hanya unit tersedia

if (isset($_POST['simpan'])) {
    $id_unit = $_POST['id_unit'];
    $unit = $db->get("unit_ps", ['id' => $id_unit]);

    if (empty($unit) || $unit['status'] != 'tersedia') {
        $_SESSION['pesan'] = "Unit sedang disewa / tidak tersedia.";
    } else {
        $db->insert("transaksi", [
            'id_pelanggan'      => $_POST['id_pelanggan'],
            'id_unit'           => $id_unit,
            'waktu_mulai'       => date('Y-m-d H:i:s'),
            'tarif_per_jam'     => $unit['tarif_per_jam'],
            'status'            => 'berjalan',
            'tanggal_transaksi' => date('Y-m-d'),
        ]);
        $db->save("unit_ps", ['status' => 'disewa'], ['id' => $id_unit]);
        $_SESSION['pesan'] = "Transaksi dimulai. Unit " . $unit['nama_unit'] . " sekarang disewa.";
    }
    header("Location: index.php?page=transaksi");
    exit;
}
?>
<div class="card">
  <div class="card-header"><h5 class="mb-0">Transaksi Penyewaan Baru</h5></div>
  <div class="card-body">
    <form method="post">
      <div class="mb-3"><label class="form-label">Pelanggan</label>
        <select name="id_pelanggan" class="form-select" required>
          <option value="">-- Pilih pelanggan --</option>
          <?php foreach ($pelanggan as $p) { echo "<option value='" . $p['id'] . "'>" . e($p['nama']) . " (" . e($p['no_hp']) . ")</option>"; } ?>
        </select></div>
      <div class="mb-3"><label class="form-label">Unit PlayStation (hanya yang tersedia)</label>
        <select name="id_unit" class="form-select" required>
          <option value="">-- Pilih unit --</option>
          <?php foreach ($unit_ada as $u) { echo "<option value='" . $u['id'] . "'>" . e($u['nama_unit']) . " - " . rupiah($u['tarif_per_jam']) . "/jam</option>"; } ?>
        </select></div>
      <div class="alert alert-secondary">Waktu mulai otomatis diisi saat tombol Simpan ditekan.</div>
      <button type="submit" name="simpan" class="btn btn-ps">Mulai Sewa</button>
      <a href="index.php?page=transaksi" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
