<?php
require '../koneksi.php';

$id = $_POST['id_user'];
$nama = $_POST['nama_user'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = $pdo->prepare("
    UPDATE user
    SET
        nama_user=?,
        email=?,
        password=?
    WHERE id_user=?
");

$query->execute([
    $nama,
    $email,
    $password,
    $id
]);

header("Location: kelola-user.php");
?>