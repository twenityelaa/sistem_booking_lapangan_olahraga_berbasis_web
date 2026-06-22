<?php
require '../koneksi.php';

$data = $pdo->query("
    SELECT
        booking.*,
        user.nama AS nama_user, -- Menggunakan ALIAS agar nama array di bawah tidak perlu diubah
        lapangan.nama_lapangan
    FROM booking
    LEFT JOIN user ON booking.id_user = user.id_user
    LEFT JOIN lapangan ON booking.id_lapangan = lapangan.id_lapangan
");
?>

<table border="1">

<tr>
    <th>User</th>
    <th>Lapangan</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php foreach($data as $d): ?>

<tr>

<td><?= $d['nama_user']; ?></td>
<td><?= $d['nama_lapangan']; ?></td>
<td><?= $d['tanggal_main']; ?></td>
<td><?= $d['status_booking']; ?></td>

</tr>

<?php endforeach; ?>

</table>