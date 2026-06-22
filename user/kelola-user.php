<?php
session_start();
require '../koneksi.php';

$query = $pdo->query("SELECT * FROM user");
$semua_user = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>VictorySport - Kelola User</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  
  <link rel="stylesheet" href="kelola-user.css" />
  
  <style>
    .btn-custom-edit {
      background: var(--navy) !important;
      color: white !important;
    }
    .btn-custom-hapus {
      background: #b91c1c !important;
      color: white !important;
    }
    .toolbar-title-wrap {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
    }
  </style>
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

  <a href="../user/kelola-user.php" class="nav-item active">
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
        <a href="../dash/dashboard.php">Beranda</a>
        <a href="../lapangan/kelola-lapangan.php">Lapangan</a>
        <a href="../booking/kelola-booking.php">Booking</a>
      </nav>
    </header>

    <div class="page-content">
      <div style="margin-bottom: 24px;">
        <h1 class="page-title">Kelola User</h1>
        <p class="page-subtitle-dark">Kelola dan pantau data akun pengguna VictorySport.</p>
      </div>

      <div class="card">
        <div class="toolbar">
          <div class="toolbar-title-wrap">
            <h2 style="font-size: 15px; font-weight: 700; color: var(--text); margin: 0;">Daftar Akun Pengguna</h2>
          </div>
        </div>
        
        <table>
          <thead>
            <tr>
              <th style="width: 80px;">ID</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Password</th>
              <th style="width: 280px; text-align: center;">Tindakan</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($semua_user)): ?>
              <tr>
                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">Belum ada data akun terdaftar.</td>
              </tr>
            <?php endif; ?>

            <?php foreach($semua_user as $user): ?>
            <tr>
              <td><strong><?= $user['id_user']; ?></strong></td>
              <td><?= htmlspecialchars($user['nama_user']); ?></td>
              <td><?= htmlspecialchars($user['email']); ?></td>
              <td style="color: var(--text-muted);">••••••••</td>
              <td>
                <div class="btn-group" style="justify-content: center;">
                  <a href="view.php?id=<?= $user['id_user']; ?>" class="btn btn-green">View</a>
                  <a href="edit.php?id=<?= $user['id_user']; ?>" class="btn btn-custom-edit">Edit</a>
                  <a href="delete.php?id=<?= $user['id_user']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini?')" class="btn btn-custom-hapus">Hapus</a>
                </div>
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