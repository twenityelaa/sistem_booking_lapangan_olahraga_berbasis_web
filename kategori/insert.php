<?php
require '../koneksi.php';

$id = $_POST['id_kategori'];
$nama = $_POST['nama_kategori'];

$query = $pdo->prepare("
    INSERT INTO kategori
    VALUES (?, ?)
");

$query->execute([$id, $nama]);

header("Location: index.php");
?>