<?php
session_start();
require_once '../koneksi.php';

// 1. Logika Proses (Jalankan hanya jika form disubmit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_booking = $_POST['id_booking'] ?? null;
    
    // Pastikan file diupload
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] === 0) {
        $nama_file = $_FILES['bukti_transfer']['name'];
        $tmp_name  = $_FILES['bukti_transfer']['tmp_name'];
        $folder    = "../uploads/"; 
        $nama_baru = time() . '_' . $nama_file;
        
        if (move_uploaded_file($tmp_name, $folder . $nama_baru)) {
            // Gunakan NOW() untuk mengisi tanggal_pembayaran secara otomatis
            $sql = "INSERT INTO pembayaran (id_booking, tanggal_pembayaran, bukti_transfer, status_pembayaran) 
                    VALUES (?, NOW(), ?, 'pending')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_booking, $nama_baru]);
            
            echo "<script>alert('Bukti berhasil dikirim!'); window.location='../index.php';</script>";
        } else {
            echo "Gagal upload gambar.";
        }
    } else {
        echo "Harap pilih file bukti transfer.";
    }
}

// 2. Logika Tampilan Form
$id_booking_get = $_GET['id'] ?? null;
if (!$id_booking_get) { die("Booking tidak ditemukan!"); }

$stmt = $pdo->prepare("SELECT * FROM booking WHERE id_booking = ?");
$stmt->execute([$id_booking_get]);
$booking = $stmt->fetch();
?>

<h2>Konfirmasi Pembayaran</h2>
<p>Total yang harus dibayar: <strong>Rp <?= number_format($booking['total_harga'] ?? 0, 0, ',', '.') ?></strong></p>

<form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_booking" value="<?= $id_booking_get ?>">
    
    <label>Upload Bukti Transfer (Foto):</label>
    <input type="file" name="bukti_transfer" accept="image/*" required>
    
    <button type="submit">Kirim Bukti Pembayaran</button>
</form>