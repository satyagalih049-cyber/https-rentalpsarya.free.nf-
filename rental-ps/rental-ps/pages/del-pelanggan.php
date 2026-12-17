<?php
if ($role != 'admin') { echo "<div class='alert alert-danger'>Akses ditolak.</div>"; return; }

$id = isset($_GET['id']) ? $_GET['id'] : "";
if ($db->countWhere("transaksi", ['id_pelanggan' => $id]) > 0) {
    $_SESSION['pesan'] = "Pelanggan tidak bisa dihapus karena sudah punya riwayat transaksi.";
} else {
    $db->del("pelanggan", ['id' => $id]);
    $_SESSION['pesan'] = "Pelanggan berhasil dihapus.";
}
header("Location: index.php?page=pelanggan");
exit;
