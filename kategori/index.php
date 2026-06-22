<?php
require '../koneksi.php';

$data = $pdo->query("SELECT * FROM kategori");
?>

<h2>Data Kategori</h2>

<a href="create.php">Tambah Lapangan</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($data as $row): ?>

    <tr>
        <td><?= $row['id_kategori']; ?></td>
        <td><?= $row['nama_kategori']; ?></td>

        <td>
            <a href="view.php?id=<?= $row['id_kategori']; ?>">View</a>
            <a href="edit.php?id=<?= $row['id_kategori']; ?>">Edit</a>
            <a href="delete.php?id=<?= $row['id_kategori']; ?>">Delete</a>
        </td>
    </tr>

    <?php endforeach; ?>
</table>