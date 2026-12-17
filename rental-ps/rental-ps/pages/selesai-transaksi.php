<?php
$id = isset($_GET['id']) ? $_GET['id'] : "";
$t = $db->get("transaksi", ['id' => $id]);

if (!empty($t) && $t['status'] == 'berjalan') {
    $selesai = date('Y-m-d H:i:s');
    $detik   = strtotime($selesai) - strtotime($t['waktu_mulai']);
    $durasi  = (int) ceil($detik / 3600);      // dibulatkan ke atas per jam
    if ($durasi < 1) { $durasi = 1; }          // minimal 1 jam
    $total   = $durasi * $t['tarif_per_jam'];  // total = durasi x tarif

    $db->save("transaksi", [
        'waktu_selesai' => $selesai,
        'durasi_jam'    => $durasi,
        'total_biaya'   => $total,
        'status'        => 'selesai',
    ], ['id' => $id]);
    $db->save("unit_ps", ['status' => 'tersedia'], ['id' => $t['id_unit']]);

    $_SESSION['pesan'] = "Transaksi selesai. Durasi $durasi jam, total " . rupiah($total) . ".";
} else {
    $_SESSION['pesan'] = "Transaksi tidak ditemukan atau sudah selesai.";
}
header("Location: index.php?page=transaksi");
exit;
