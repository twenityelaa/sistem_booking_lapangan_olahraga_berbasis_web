<?php
require '../koneksi.php';

$user = $pdo->query("SELECT * FROM user");
$lapangan = $pdo->query("SELECT * FROM lapangan");
?>

<form action="insert.php" method="POST">

<select name="id_user">

<?php foreach($user as $u): ?>

<option value="<?= $u['id_user']; ?>">
    <?= $u['nama_user']; ?>
</option>

<?php endforeach; ?>

</select>

<select name="id_lapangan">

<?php foreach($lapangan as $l): ?>

<option value="<?= $l['id_lapangan']; ?>">
    <?= $l['nama_lapangan']; ?>
</option>

<?php endforeach; ?>

</select>

<input type="date" name="tanggal_main">

<input type="time" name="jam_mulai">

<input type="time" name="jam_selesai">

<input type="number" name="total_harga">

<select name="status_booking">
    <option value="pending">Pending</option>
    <option value="selesai">Selesai</option>
    <option value="dibatalkan">Dibatalkan</option>
</select>

<button type="submit">Simpan</button>

</form>