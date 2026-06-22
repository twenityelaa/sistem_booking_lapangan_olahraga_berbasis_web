<?php
require '../koneksi.php';

$id = $_GET['id'];

$query = $pdo->prepare("
UPDATE booking
SET status_booking='dibatalkan'
WHERE id_booking=?
");

$query->execute([$id]);

header("Location: kelola-booking.php");
?>