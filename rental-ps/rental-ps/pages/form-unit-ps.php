<?php
if ($role != 'admin') { echo "<div class='alert alert-danger'>Akses ditolak.</div>"; return; }

$id = isset($_GET['id']) ? $_GET['id'] : "";
$row = ['nama_unit' => '', 'jenis_ps' => 'PS4', 'tarif_per_jam' => '', 'status' => 'tersedia', 'gambar' => ''];
if (!empty($id)) {
    $d = $db->get("unit_ps", ['id' => $id]);
    if (!empty($d)) { $row = $d; }
}

if (isset($_POST['simpan'])) {
    $data = [
        'nama_unit'     => $_POST['nama_unit'],
        'jenis_ps'      => $_POST['jenis_ps'],
        'tarif_per_jam' => $_POST['tarif_per_jam'],
        'status'        => $_POST['status'],
    ];
    // upload gambar (opsional)
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $nama = time() . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img2/" . $nama);
            $data['gambar'] = $nama;
        }
    }
    if (empty($id)) {
        $db->insert("unit_ps", $data);
        $_SESSION['pesan'] = "Unit berhasil ditambahkan.";
    } else {
        $db->save("unit_ps", $data, ['id' => $id]);
        $_SESSION['pesan'] = "Unit berhasil diperbarui.";
    }
    header("Location: index.php?page=unit-ps");
    exit;
}
?>
<div class="card">
  <div class="card-header"><h5 class="mb-0"><?= empty($id) ? "Tambah" : "Edit" ?> Unit PlayStation</h5></div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3"><label class="form-label">Nama Unit</label>
        <input type="text" name="nama_unit" class="form-control" value="<?= e($row['nama_unit']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Jenis PlayStation</label>
        <select name="jenis_ps" class="form-select">
          <?php foreach (['PS3', 'PS4', 'PS5'] as $j) { $s = ($row['jenis_ps'] == $j) ? "selected" : ""; echo "<option $s>$j</option>"; } ?>
        </select></div>
      <div class="mb-3"><label class="form-label">Tarif per Jam (Rp)</label>
        <input type="number" name="tarif_per_jam" class="form-control" min="0" value="<?= e($row['tarif_per_jam']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="tersedia" <?= $row['status'] == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
          <option value="disewa" <?= $row['status'] == 'disewa' ? 'selected' : '' ?>>Sedang Disewa</option>
        </select></div>
      <div class="mb-3"><label class="form-label">Gambar (jpg/png/webp)</label>
        <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if (!empty($row['gambar'])) { echo "<img src='../assets/img2/" . e($row['gambar']) . "' class='unit-img mt-2'>"; } ?></div>
      <button type="submit" name="simpan" class="btn btn-ps">Simpan</button>
      <a href="index.php?page=unit-ps" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
