<?php
require '../koneksi.php';

$data = $pdo->query("SELECT * FROM user");
?>

<h2>Data User</h2>

<a href="create.php">Tambah User</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Password</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($data as $row): ?>

    <tr>
        <td><?= $row['id_user']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['password']; ?></td>

        <td>
            <a href="view.php?id=<?= $row['id_user']; ?>">View</a>
            <a href="edit.php?id=<?= $row['id_user']; ?>">Edit</a>
            <a href="delete.php?id=<?= $row['id_user']; ?>">Delete</a>
        </td>
    </tr>

    <?php endforeach; ?>
</table>