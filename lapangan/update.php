<?php
require '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query = $pdo->prepare("
        UPDATE lapangan
        SET
        nama_lapangan = ?,
        harga_per_jam = ?,
        kondisi_lapangan = ?,
        id_kategori = ?
        WHERE id_lapangan = ?
    ");

    $query->execute([
        $_POST['nama_lapangan'],
        $_POST['harga_per_jam'],
        $_POST['kondisi_lapangan'],
        $_POST['id_kategori'],
        $_POST['id_lapangan']
    ]);

    header("Location: kelola-lapangan.php?status=sukses");
    exit;
}
?>