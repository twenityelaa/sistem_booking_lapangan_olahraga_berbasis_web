<?php
// 1. PROTEKSI LOGIN (Dari codingan lamamu)
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php"); // Keluar folder dash lalu ke login.php
    exit;
}

// Mengaktifkan laporan error untuk melacak jika ada kendala
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../koneksi.php';

$daftar_lapangan = $pdo->query("
    SELECT id_lapangan, nama_lapangan
    FROM lapangan
    WHERE kondisi_lapangan = 'aktif'
");

// 2. AMBIL DATA ANGKA UNTUK KOTAK STATISTIK
$total_lapangan = $pdo->query("SELECT COUNT(*) FROM lapangan")->fetchColumn();
$total_user = $pdo->query("SELECT COUNT(*) FROM user")->fetchColumn();

// Ambil semua data booking secara aman
$semua_booking_res = $pdo->query("SELECT * FROM booking")->fetchAll(PDO::FETCH_ASSOC);
$total_booking = count($semua_booking_res);

// Hitung jumlah booking yang masih pending
$menunggu_konfirmasi = $pdo->query("SELECT COUNT(*) FROM booking WHERE status_booking = 'pending'")->fetchColumn();

// Ambil data riwayat booking terbaru (dipakai di 2 tabel di bawah)
$riwayat_booking = $pdo->query("
    SELECT b.id_booking, b.tanggal_main, b.jam_mulai, b.jam_selesai, b.total_harga, b.status_booking,
           u.nama_user, l.nama_lapangan
    FROM booking b
    LEFT JOIN user u ON b.id_user = u.id_user 
    LEFT JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    ORDER BY b.id_booking DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>VictorySport - Dashboard Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="dashboard-style.css" />
</head>
<body>

  <aside class="sidebar">
    <div class="sidebar-brand">
      <span class="brand-text">Victory<strong>Sport</strong></span>
    </div>
    <nav class="sidebar-nav">

      <a href="dashboard.php" class="nav-item active">
        <svg viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1.5"/>
          <rect x="14" y="3" width="7" height="7" rx="1.5"/>
          <rect x="3" y="14" width="7" height="7" rx="1.5"/>
          <rect x="14" y="14" width="7" height="7" rx="1.5"/>
        </svg>
        Dashboard
      </a>

      <a href="../user/kelola-user.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
        </svg>
        Kelola User
      </a>

      <a href="../lapangan/kelola-lapangan.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
          <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        Kelola Lapangan
      </a>

      <a href="../booking/kelola-booking.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
          <rect x="9" y="3" width="6" height="4" rx="1"/>
        </svg>
        Kelola Booking
      </a>

      <a href="../jadwal/kelola-jadwal.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/>
          <polyline points="12 6 12 12 16 14"/>
        </svg>
        Kelola Jadwal
      </a>

      <a href="../laporan/laporan.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <line x1="16" y1="13" x2="8" y2="13"/>
          <line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
        Laporan
      </a>

      <a href="../pengaturan/pengaturan.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="3"/>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
        </svg>
        Pengaturan
      </a>

      <hr style="border: 0; border-top: 1px solid #2d3748; margin: 15px 0;">

      <a href="../logout.php" class="nav-item" style="color: #feb2b2;">
        <svg viewBox="0 0 24 24" style="stroke: #feb2b2;"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </nav>
  </aside>

  <div class="main">

    <header class="topbar">
      <nav class="top-nav">
        <a href="dashboard.php" class="active">Beranda</a>
        <a href="../lapangan/kelola-lapangan.php">Lapangan</a>
        <a href="../booking/kelola-booking.php">Booking</a>
      </nav>
    </header>

    <section class="hero">
      <div class="hero-overlay"></div>
      <div class="hero-text">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang kembali, <strong><?= $_SESSION['nama_user']; ?></strong>. Pantau aktivitas VictorySport di sini.</p>
      </div>
    </section>



    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon icon-blue">
          <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
        </div>
        <div>
          <div class="stat-label">Lapangan</div>
          <div class="stat-value"><?= $total_lapangan; ?> lapangan aktif</div>
          <div class="stat-sub">0 maintenance</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon icon-green">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div>
          <div class="stat-label">Akun Terdaftar</div>
          <div class="stat-value"><?= $total_user; ?> total pengguna</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon icon-yellow">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <div class="stat-label">Menunggu Konfirmasi</div>
          <div class="stat-value"><?= $menunggu_konfirmasi; ?></div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon icon-purple">
          <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
        </div>
        <div>
          <div class="stat-label">Total Booking</div>
          <div class="stat-value"><?= $total_booking; ?> total booking</div>
        </div>
      </div>
    </div>

    <div class="content">

      <div class="card">
        <div class="card-header">
          <h2>Riwayat Booking Terbaru</h2>
          <a href="../booking/kelola-booking.php">lihat selengkapnya</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Lapangan</th>
              <th>Tanggal</th>
              <th>Jam</th>
              <th>Total Harga</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($riwayat_booking)): ?>
              <tr>
                <td colspan="7" style="text-align: center; color: #a0aec0;">Belum ada riwayat booking.</td>
              </tr>
            <?php else: ?>
              <?php foreach($riwayat_booking as $rb): ?>
              <tr>
                <td><?= $rb['id_booking']; ?></td>
                <td><?= !empty($rb['nama_user']) ? $rb['nama_user'] : 'Umum'; ?></td>
                <td><?= !empty($rb['nama_lapangan']) ? $rb['nama_lapangan'] : 'Tanpa Nama'; ?></td>
                <td><?= !empty($rb['tanggal_main']) ? date('d-m-Y', strtotime($rb['tanggal_main'])) : '-'; ?></td>
                <td><?= !empty($rb['jam_mulai']) ? substr($rb['jam_mulai'], 0, 5) : '-'; ?></td>
                <td>Rp <?= !empty($rb['total_harga']) ? number_format($rb['total_harga'], 0, ',', '.') : '0'; ?></td>
                <td>
                  <span class="badge badge-blue"><?= ucfirst($rb['status_booking']); ?></span>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</body>
</html>