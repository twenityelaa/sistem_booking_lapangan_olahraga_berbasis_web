<?php
require '../koneksi.php';
$id = $_GET['id'];

// Karena ada tabel pembayaran yang bergantung pada id_booking, 
// sebaiknya hapus dulu data di tabel pembayaran (jika ada)
$stmt_pay = $pdo->prepare("DELETE FROM pembayaran WHERE id_booking = ?");
$stmt_pay->execute([$id]);

// Baru hapus data booking
$stmt = $pdo->prepare("DELETE FROM booking WHERE id_booking = ?");
$stmt->execute([$id]);

header("Location: kelola-jadwal.php?pesan=hapus_sukses");
?>