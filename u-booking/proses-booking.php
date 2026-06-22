<?php
session_start(); 
require_once '../koneksi.php';

// 1. Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    die("Anda belum login! Silakan login terlebih dahulu.");
}

// 2. Ambil data dari form dan session
$id_user     = $_SESSION['id_user']; // Mengambil dari session
$id_lapangan = $_POST['id_lapangan'];
$tanggal     = $_POST['tanggal'];
$jam_mulai   = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];

// 3. Ambil harga per jam dari database
$stmt = $pdo->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
$stmt->execute([$id_lapangan]);
$lapangan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lapangan) { die("Lapangan tidak ditemukan."); }

$harga_per_jam = $lapangan['harga_per_jam'];

// 4. Hitung durasi dan total
$durasi = (float)$jam_selesai - (float)$jam_mulai;
$total_harga = $harga_per_jam * $durasi;

// 5. Format jam untuk database
$jam_mulai_db = sprintf("%02d:00:00", (int)$jam_mulai);
$jam_selesai_db = sprintf("%02d:00:00", (int)$jam_selesai);

// 6. Masukkan ke database
// PENTING: Gunakan 'id_user' sesuai nama kolom di tabel kamu
$sql = "INSERT INTO booking (id_user, id_lapangan, tanggal_main, jam_mulai, jam_selesai, total_harga, status_booking) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending')";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_user, $id_lapangan, $tanggal, $jam_mulai_db, $jam_selesai_db, $total_harga]);

$id_booking = $pdo->lastInsertId();

header("Location: ../pembayarann/pembayaran.php?id=" . $id_booking);
exit;
?>