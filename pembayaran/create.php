<?php
require '../koneksi.php';

$booking = $pdo->query("SELECT * FROM booking");
?>

<form action="insert.php" method="POST">

<select name="id_booking">

<?php foreach($booking as $b): ?>

<option value="<?= $b['id_booking']; ?>">
    Booking <?= $b['id_booking']; ?>
</option>

<?php endforeach; ?>

</select>

<input type="date" name="tanggal_pembayaran">

<input type="text"
       name="bukti_transfer"
       placeholder="Bukti Transfer">

<select name="status_pembayaran">
    <option value="pending">Pending</option>
    <option value="berhasil">Berhasil</option>
    <option value="gagal">Gagal</option>
</select>

<button type="submit">Simpan</button>

</form>