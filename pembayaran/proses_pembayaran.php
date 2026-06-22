<?php
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan variabel diambil dari $_POST, bukan $_GET atau tempat lain
    $id_booking = $_POST['id_booking'];
    
    // 1. Proses Upload File
    $nama_file = $_FILES['bukti_transfer']['name'];
    $tmp_name  = $_FILES['bukti_transfer']['tmp_name'];
    $folder    = "../uploads/";
    
    // Memberi nama unik agar tidak bentrok
    $nama_baru = time() . '_' . $nama_file;
    
    if (move_uploaded_file($tmp_name, $folder . $nama_baru)) {
        
        // 2. Simpan ke tabel pembayaran
        // Tambahkan NOW() untuk mengisi tanggal_pembayaran
        $sql = "INSERT INTO pembayaran (id_booking, tanggal_pembayaran, bukti_transfer, status_pembayaran) 
                VALUES (?, NOW(), ?, 'pending')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_booking, $nama_baru]);
        
        echo "Bukti berhasil dikirim! Menunggu konfirmasi admin.";
    } else {
        echo "Gagal upload gambar.";
    }
}
?>