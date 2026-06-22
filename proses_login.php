<?php
session_start();
// Pastikan file koneksi.php Anda menggunakan koneksi PDO
require 'koneksi.php'; 

$email = $_POST['email'];
$password = $_POST['password'];

// 1. Cek di tabel 'admin'
$stmtAdmin = $pdo->prepare("SELECT * FROM admin WHERE email = :email");
$stmtAdmin->execute(['email' => $email]);
$dataAdmin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

if ($dataAdmin && $password == $dataAdmin['password']) {
    $_SESSION['login'] = true;
    $_SESSION['status'] = 'admin';
    $_SESSION['nama_user'] = $dataAdmin['username'];
    $_SESSION['id_user'] = $dataAdmin['id_admin'];
    header("Location: dash/dashboard.php");
    exit;
}

// 2. Cek di tabel 'user'
$stmtUser = $pdo->prepare("SELECT * FROM user WHERE email = :email");
$stmtUser->execute(['email' => $email]);
$dataUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

if ($dataUser && $password == $dataUser['password']) {
    $_SESSION['login'] = true;
    $_SESSION['status'] = 'user';
    $_SESSION['nama_user'] = $dataUser['nama_user'];
    $_SESSION['id_user'] = $dataUser['id_user'];
    header("Location: u-dash/dashboard.php");
    exit;
}

// Jika tidak ada yang cocok
echo "Email atau password salah!";
?>