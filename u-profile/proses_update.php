<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_user'];
    $nama = $_POST['nama_user'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE user SET nama_user = ?, email = ? WHERE id_user = ?");
    $stmt->execute([$nama, $email, $id_user]);

    // Redirect kembali ke profil setelah update
    header("Location: profile.php?status=success");
    exit;
}
?>