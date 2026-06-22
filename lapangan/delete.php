<?php
require '../koneksi.php';

$query = $pdo->prepare("
DELETE FROM lapangan
WHERE id_lapangan = ?
");

$query->execute([
    $_GET['id']
]);

header("Location: kelola-lapangan.php");