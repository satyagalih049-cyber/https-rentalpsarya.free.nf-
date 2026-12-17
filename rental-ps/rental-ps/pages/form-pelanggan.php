<?php
$id = isset($_GET['id']) ? $_GET['id'] : "";
$row = ['nama' => '', 'no_hp' => '', 'alamat' => ''];
if (!empty($id)) {
    $d = $db->get("pelanggan", ['id' => $id]);
    if (!empty($d)) { $row = $d; }
}

if (isset($_POST['simpan'])) {
    $data = [
        'nama'   => $_POST['nama'],
        'no_hp'  => $_POST['no_hp'],
        'alamat' => $_POST['alamat'],
    ];
    if (empty($id)) {
        $db->insert("pelanggan", $data);
        $_SESSION['pesan'] = "Pelanggan berhasil ditambahkan.";
    } else {
        $db->save("pelanggan", $data, ['id' => $id]);
        $_SESSION['pesan'] = "Pelanggan berhasil diperbarui.";
    }
    header("Location: index.php?page=pelanggan");
    exit;
}
?>
<div class="card">
  <div class="card-header"><h5 class="mb-0"><?= empty($id) ? "Tambah" : "Edit" ?> Pelanggan</h5></div>
  <div class="card-body">
    <form method="post">
      <div class="mb-3"><label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= e($row['nama']) ?>" required></div>
      <div class="mb-3"><label class="form-label">No. HP</label>
        <input type="text" name="no_hp" class="form-control" value="<?= e($row['no_hp']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3"><?= e($row['alamat']) ?></textarea></div>
      <button type="submit" name="simpan" class="btn btn-ps">Simpan</button>
      <a href="index.php?page=pelanggan" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
