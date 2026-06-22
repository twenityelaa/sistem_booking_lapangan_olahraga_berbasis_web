<?php

session_start();
require '../koneksi.php';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$stmt = $pdo->prepare("SELECT b.*, u.nama_user, l.nama_lapangan 
                       FROM booking b 
                       LEFT JOIN user u ON b.id_user = u.id_user 
                       LEFT JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                       WHERE b.tanggal_main = :tanggal ORDER BY b.jam_mulai ASC");
$stmt->execute(['tanggal' => $tanggal]);
$dataJadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="kelola-jadwal.css" />
</head>
<body>
  <aside class="sidebar">
    <div class="sidebar-brand">
      <span class="brand-text">Victory<strong>Sport</strong></span>
    </div>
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

      <a href="../booking/kelola-booking.php" class="nav-item">
        <svg viewBox="0 0 24 24">
          <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
          <rect x="9" y="3" width="6" height="4" rx="1"/>
        </svg>
        Kelola Booking
      </a>

      <a href="../jadwal/kelola-jadwal.php" class="nav-item active">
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
    <div class="page-content">
      <h1 class="page-title">Kelola Jadwal</h1>
      <div class="card">
        <div class="toolbar">
           <form method="get"><input type="date" name="tanggal" value="<?= $tanggal ?>" onchange="this.form.submit()" class="date-input"></form>
        </div>
        <table>
          <thead>
            <tr>
                <th>Jam</th>
                <th>Lapangan</th>
                <th>Penyewa</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
          </thead>
         <tbody>
    <?php foreach($dataJadwal as $d): 
        $status = strtolower($d['status_booking']); ?>
    <tr>
        <td><strong><?= substr($d['jam_mulai'],0,5) ?></strong> - <strong><?= substr($d['jam_selesai'],0,5) ?></strong></td>
        <td><?= htmlspecialchars($d['nama_lapangan']) ?></td>
        <td><?= htmlspecialchars($d['nama_user'] ?? '-') ?></td>
        <td><span class="badge status-<?= $status ?>"><?= ucfirst($status) ?></span></td>
        
        <td>
            <a href="edit.php?id=<?= $d['id_booking'] ?>" class="btn-action btn-edit">Edit</a>
            <a href="proses-hapus.php?id=<?= $d['id_booking'] ?>" 
               class="btn-action btn-hapus" 
               onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</a>
        </td>
        </tr>
    <?php endforeach; ?>
</tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>