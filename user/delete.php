<?php
require '../koneksi.php';

$id = $_GET['id'];

$query = $pdo->prepare("
    DELETE FROM user
    WHERE id_user=?
");

$query->execute([$id]);

header("Location: kelola-user.php");
?>