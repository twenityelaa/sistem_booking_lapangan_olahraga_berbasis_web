<?php
session_start();
require '../koneksi.php';

// 1. Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit();
}

// 2. Cek apakah form dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['id_user'];
    $status = $_SESSION['status']; // 'admin' atau 'user'
    
    // Ambil data dari form
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    try {
        // 3. Tentukan query berdasarkan role
        if ($status == 'admin') {
            // Update tabel admin
            $sql = "UPDATE admin SET username = :nama, email = :email WHERE id_admin = :id";
        } else {
            // Update tabel user
            $sql = "UPDATE user SET nama_user = :nama, email = :email WHERE id_user = :id";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nama'  => $nama, 
            'email' => $email, 
            'id'    => $id
        ]);

        // 4. Berikan feedback dan kembali ke halaman pengaturan
        echo "<script>
                alert('Profil berhasil diperbarui!'); 
                window.location='pengaturan.php';
              </script>";
        exit();

    } catch (PDOException $e) {
        // Jika ada error database (misal: email duplikat)
        echo "<script>
                alert('Gagal memperbarui profil: " . $e->getMessage() . "'); 
                window.location='pengaturan.php';
              </script>";
        exit();
    }
} else {
    // Jika user mengakses file ini langsung tanpa kirim form, arahkan kembali
    header("Location: pengaturan.php");
    exit();
}
?>