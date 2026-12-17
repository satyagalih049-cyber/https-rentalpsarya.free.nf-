<?php
if ($role != 'admin') { echo "<div class='alert alert-danger'>Akses ditolak.</div>"; return; }

$id = isset($_GET['id']) ? $_GET['id'] : "";
$unit = $db->get("unit_ps", ['id' => $id]);
if (empty($unit)) {
    $_SESSION['pesan'] = "Data unit tidak ditemukan.";
} elseif ($db->countWhere("transaksi", ['id_unit' => $id]) > 0) {
    $_SESSION['pesan'] = "Unit tidak bisa dihapus karena sudah punya riwayat transaksi.";
} else {
    if (!empty($unit['gambar']) && file_exists("../assets/img2/" . $unit['gambar'])) {
        unlink("../assets/img2/" . $unit['gambar']);
    }
    $db->del("unit_ps", ['id' => $id]);
    $_SESSION['pesan'] = "Unit berhasil dihapus.";
}
header("Location: index.php?page=unit-ps");
exit;
