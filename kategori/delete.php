<?php
require '../koneksi.php';

$id = $_GET['id'];

$query = $pdo->prepare("
    DELETE FROM kategori
    WHERE id_kategori = ?
");

$query->execute([$id]);

header("Location: index.php");
?>