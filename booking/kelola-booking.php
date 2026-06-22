<?php
require '../koneksi.php';
$limit = 5; 
$halaman_aktif = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($halaman_aktif - 1) * $limit;

// Menghitung total data untuk pagination
$total_data = $pdo->query("SELECT COUNT(*) FROM booking")->fetchColumn();
$total_halaman = ceil($total_data / $limit);

$query = "SELECT booking.*, user.nama_user, lapangan.nama_lapangan, pembayaran.bukti_transfer 
          FROM booking 
          LEFT JOIN user ON booking.id_user = user.id_user 
          LEFT JOIN lapangan ON booking.id_lapangan = lapangan.id_lapangan 
          LEFT JOIN pembayaran ON booking.id_booking = pembayaran.id_booking 
          ORDER BY booking.id_booking DESC 
          LIMIT $limit OFFSET $offset";
$data = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>VictorySport - Kelola Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="kelola-booking.css" />
</head>
<body>

  <aside class="sidebar">
    <div class="sidebar-brand"><span class="brand-text">Victory<strong>Sport</strong></span></div>
    <nav class="sidebar-nav">

  <a href="../dash/dashboard.php" class="nav-item">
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

  <a href="../booking/kelola-booking.php" class="nav-item active">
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

  <main class="main">
    <header class="topbar">
      <nav class="top-nav">
        <a href="../dash/dashboard.php">Beranda</a>
        <a href="../lapangan/kelola-lapangan.php">Lapangan</a>
        <a href="../booking/kelola-booking.php" class="active">Booking</a>
      </nav>
    </header>

    <div class="page-content">
      <h1 class="page-title">Kelola Booking</h1>
      <div class="card" style="margin-top:20px;">
        <table class="booking-table">
          <thead>
            <tr><th>ID</th><th>User</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Bukti</th><th>Status</th><th>Tindakan</th></tr>
          </thead>
          <tbody>
            <?php foreach($data as $d): ?>
            <tr>
              <td><?= $d['id_booking']; ?></td>
              <td><?= htmlspecialchars($d['nama_user'] ?? 'Umum'); ?></td>
              <td><?= htmlspecialchars($d['nama_lapangan'] ?? '-'); ?></td>
              <td><?= date('d-m-Y', strtotime($d['tanggal_main'])); ?></td>
              <td><?= substr($d['jam_mulai'],0,5).' - '.substr($d['jam_selesai'],0,5); ?></td>
              <td class="col-price">Rp <?= number_format($d['total_harga'] ?? 0, 0, ',', '.'); ?></td>
              <td><?php if (!empty($d['bukti_transfer'])): ?><button class="btn-view" onclick="showImage('../assets/bukti/<?= $d['bukti_transfer']; ?>')">Lihat</button><?php else: ?>-<?php endif; ?></td>
              <td><span class="badge badge-<?= $d['status_booking']; ?>"><?= ucfirst($d['status_booking']); ?></span></td>
              <td>
                <div class="btn-group">
                  <a href="setuju.php?id=<?= $d['id_booking']; ?>" class="btn btn-green">Setuju</a>
                  <a href="tolak.php?id=<?= $d['id_booking']; ?>" class="btn btn-red">Tolak</a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-top: 1px solid #e2e8f0; margin-top: 10px;">
            
            <span style="font-size: 14px; color: #718096; font-weight: 500;">
                Halaman <?= $halaman_aktif; ?> dari <?= $total_halaman; ?>
            </span>

            <div style="display: flex; gap: 5px;">
                <a href="?page=<?= max(1, $halaman_aktif - 1); ?>" 
                   style="padding: 6px 12px; border: 1px solid #e2e8f0; border-radius: 4px; text-decoration: none; color: #4a5568; background: <?= ($halaman_aktif == 1) ? '#f7fafc' : '#fff'; ?>; pointer-events: <?= ($halaman_aktif == 1) ? 'none' : 'auto'; ?>;">
                   &#8249;
                </a>

                <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                    <a href="?page=<?= $i; ?>" 
                       style="padding: 6px 12px; border: 1px solid <?= ($halaman_aktif == $i) ? '#4a90e2' : '#e2e8f0'; ?>; border-radius: 4px; text-decoration: none; color: <?= ($halaman_aktif == $i) ? '#fff' : '#4a5568'; ?>; background: <?= ($halaman_aktif == $i) ? '#4a90e2' : '#fff'; ?>;">
                       <?= $i; ?>
                    </a>
                <?php endfor; ?>

                <a href="?page=<?= min($total_halaman, $halaman_aktif + 1); ?>" 
                   style="padding: 6px 12px; border: 1px solid #e2e8f0; border-radius: 4px; text-decoration: none; color: #4a5568; background: <?= ($halaman_aktif == $total_halaman) ? '#f7fafc' : '#fff'; ?>; pointer-events: <?= ($halaman_aktif == $total_halaman) ? 'none' : 'auto'; ?>;">
                   &#8250;
                </a>
            </div>
        </div>
      </div>
    </div>
  </main>

  <div id="imageModal" onclick="this.style.display='none'"><img id="modalImg"></div>
  <script>function showImage(src) { document.getElementById('modalImg').src = src; document.getElementById('imageModal').style.display = 'flex'; }</script>
</body>
</html>