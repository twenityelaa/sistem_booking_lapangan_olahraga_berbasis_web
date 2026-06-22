<?php
require 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi_password'];

if($password != $konfirmasi){
    echo "Konfirmasi password tidak cocok!";
    exit;
}

$query = $pdo->prepare("INSERT INTO user (nama_user, email, password) VALUES (?, ?, ?)");
$query->execute([$nama, $email, $password]);

header("Location: login.php");
exit;
?>