<?php
require '../koneksi.php';

// Pastikan urutan dan jumlah kolom sesuai dengan database
$query = $pdo->prepare("INSERT INTO lapangan (id_lapangan, id_kategori, nama_lapangan, harga_per_jam) VALUES (?, ?, ?, ?)");

$query->execute([
    $_POST['id_lapangan'],
    $_POST['id_kategori'],
    $_POST['nama_lapangan'],
    $_POST['harga_per_jam']
]);

header("Location: kelola-lapangan.php?status=sukses");
exit;
?>