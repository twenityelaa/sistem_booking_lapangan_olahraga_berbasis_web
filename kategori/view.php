<?php
require '../koneksi.php';

$id = $_GET['id'];

$query = $pdo->prepare("
    SELECT * FROM kategori
    WHERE id_kategori = ?
");

$query->execute([$id]);

$data = $query->fetch();
?>

<h2>Detail Kategori</h2>

<p>ID : <?= $data['id_kategori']; ?></p>

<p>Nama : <?= $data['nama_kategori']; ?></p>