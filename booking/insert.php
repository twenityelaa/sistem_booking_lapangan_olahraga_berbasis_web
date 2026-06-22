<?php
require '../koneksi.php';

$query = $pdo->prepare("
INSERT INTO booking(
id_lapangan,
tanggal_main,
jam_mulai,
jam_selesai,
total_harga,
status_booking,
id_user
)
VALUES(?,?,?,?,?,?,?)
");

$query->execute([
    $_POST['id_lapangan'],
    $_POST['tanggal_main'],
    $_POST['jam_mulai'],
    $_POST['jam_selesai'],
    $_POST['total_harga'],
    $_POST['status_booking'],
    $_POST['id_user']
]);

header("Location: index.php");
?>