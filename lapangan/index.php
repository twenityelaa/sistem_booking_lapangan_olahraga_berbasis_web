<?php
require '../koneksi.php';

$data = $pdo->query("
SELECT lapangan.*, kategori.nama_kategori
FROM lapangan
LEFT JOIN kategori
ON lapangan.id_kategori = kategori.id_kategori
");
?>

<table border="1">

<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Kategori</th>
</tr>

<?php foreach($data as $d): ?>

<tr>

<td><?= $d['id_lapangan']; ?></td>
<td><?= $d['nama_lapangan']; ?></td>
<td><?= $d['harga_per_jam']; ?></td>
<td><?= $d['status_lapangan'] ?? 'Tidak Ada Status'; ?></td>
<td><?= $d['nama_kategori']; ?></td>

</tr>

<?php endforeach; ?>

</table>