<?php
require '../koneksi.php';

$nama = $_POST['nama_user'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = $pdo->prepare("
    INSERT INTO user(nama_user,email,password)
    VALUES(?,?,?)
");

$query->execute([$nama,$email,$password]);

header("Location: index.php");
?>