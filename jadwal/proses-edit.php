<?php
require '../koneksi.php';

// 1. Tangkap data dari form
$id = $_POST['id_booking'];
$tanggal = $_POST['tanggal_main']; // Pastikan ini ada
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$status = $_POST['status_booking'];

// 2. Query UPDATE (Pastikan tanggal_main masuk di sini)
$stmt = $pdo->prepare("UPDATE booking 
                       SET tanggal_main = ?, 
                           jam_mulai = ?, 
                           jam_selesai = ?, 
                           status_booking = ? 
                       WHERE id_booking = ?");

$stmt->execute([$tanggal, $jam_mulai, $jam_selesai, $status, $id]);

// 3. Redirect balik
header("Location: kelola-jadwal.php");
exit();
?>