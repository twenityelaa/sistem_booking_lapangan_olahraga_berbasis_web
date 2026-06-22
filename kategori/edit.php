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

<form action="update.php" method="POST">

    <input type="hidden"
           name="id_lama"
           value="<?= $data['id_kategori']; ?>">

    <input type="text"
           name="id_kategori"
           value="<?= $data['id_kategori']; ?>">

    <input type="text"
           name="nama_kategori"
           value="<?= $data['nama_kategori']; ?>">

    <button type="submit">Update</button>

</form>