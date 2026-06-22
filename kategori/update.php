<?php
require '../koneksi.php';

$id_lama = $_POST['id_lama'];
$id_baru = $_POST['id_kategori'];
$nama = $_POST['nama_kategori'];

$query = $pdo->prepare("
    UPDATE kategori
    SET
        id_kategori = ?,
        nama_kategori = ?
    WHERE id_kategori = ?
");

$query->execute([
    $id_baru,
    $nama,
    $id_lama
]);

header("Location: index.php");
?>