<?php
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_booking = $_POST['id_booking'];

    // 1. Cek apakah ada file yang diupload
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
        $nama_file = time() . '_' . $_FILES['bukti_transfer']['name'];
        $folder_tujuan = '../uploads/' . $nama_file;

        // 2. Pindahkan file ke folder uploads
        if (move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], $folder_tujuan)) {
            
            // 3. Simpan data ke tabel pembayaran
            $sql = "INSERT INTO pembayaran (id_booking, bukti_transfer, tanggal_pembayaran, status_pembayaran) 
                    VALUES (?, ?, NOW(), 'pending')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_booking, $nama_file]);

            // 4. Update status di tabel booking menjadi 'dibayar' (atau pending tergantung alurmu)
            $update = $pdo->prepare("UPDATE booking SET status_booking = 'dibayar' WHERE id_booking = ?");
            $update->execute([$id_booking]);

            echo "Pembayaran berhasil dikirim!";
            header("Location: ../u-dash/dashboard.php?pesan=sukses");
            exit;
        } else {
            echo "Gagal mengupload file.";
        }
    } else {
        echo "Tidak ada file atau terjadi kesalahan.";
    }
}
?>