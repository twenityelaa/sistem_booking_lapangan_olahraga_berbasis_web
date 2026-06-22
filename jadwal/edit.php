<?php
session_start();
require '../koneksi.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM booking WHERE id_booking = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) { die("Data tidak ditemukan"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <title>Edit Jadwal - VictorySport</title>
  <style>
    /* --- CSS TETAP KONSISTEN --- */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    :root {
      --navy: #1b2d55; --navy-dark: #162244; --white: #ffffff; --bg: #f0f3f8;
      --text: #1e293b; --text-muted: #64748b; --border: #dde3ef; --blue: #3b82f6;
      --sidebar-w: 210px;
    }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar { width: var(--sidebar-w); background: var(--navy-dark); position: fixed; height: 100vh; display: flex; flex-direction: column; }
    .sidebar-brand { padding: 22px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); }
    .brand-text { font-size: 20px; color: var(--white); letter-spacing: 0.3px; font-weight: 400; }
    .brand-text strong { font-weight: 700; }
    .sidebar-nav { padding: 14px 12px; display: flex; flex-direction: column; gap: 2px; }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: rgba(255,255,255,0.55); font-size: 14px; font-weight: 500; text-decoration: none; }
    .nav-item.active { background: rgba(255,255,255,0.12); color: var(--white); }
    .nav-item svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.8; }

    /* TOPBAR */
    .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
    .topbar { background: var(--navy); height: 56px; display: flex; align-items: center; justify-content: space-between; padding: 0 28px; }
    .top-nav { display: flex; gap: 24px; }
    .top-nav a { color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 500; text-decoration: none; }
    .admin-info { color: white; font-size: 14px; font-weight: 600; }

    /* FORM CONTENT */
    .page-content { padding: 28px 32px; }
    .page-title { font-size: 26px; font-weight: 700; color: var(--text); margin-bottom: 20px; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 24px; max-width: 500px; }
    .form-group { margin-bottom: 16px; }
    label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
    input, select { width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; }
    .btn-submit { background: var(--blue); color: white; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
    .btn-cancel { color: var(--text-muted); text-decoration: none; margin-left: 15px; font-size: 14px; }
  </style>
</head>
<body>

  <aside class="sidebar">
    <div class="sidebar-brand"><span class="brand-text">Victory<strong>Sport</strong></span></div>
    <nav class="sidebar-nav">
      <a href="../dash/dashboard.php" class="nav-item"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>Dashboard</a>
      <a href="../user/kelola-user.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Kelola User</a>
      <a href="../lapangan/kelola-lapangan.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Kelola Lapangan</a>
      <a href="../booking/kelola-booking.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>Kelola Booking</a>
      <a href="../jadwal/kelola-jadwal.php" class="nav-item active"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Kelola Jadwal</a>
      <a href="../laporan/laporan.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Laporan</a>
      <a href="../pengaturan/pengaturan.php" class="nav-item"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2-2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>Pengaturan</a>
      <hr style="border: 0; border-top: 1px solid #2d3748; margin: 15px 0;">
      <a href="../logout.php" class="nav-item" style="color: #feb2b2;"><svg viewBox="0 0 24 24" style="stroke: #feb2b2;"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Logout</a>
    </nav>
  </aside>

  <div class="main">
    <header class="topbar">
      <nav class="top-nav">
        <a href="../dash/dashboard.php">Beranda</a>
        <a href="../lapangan/kelola-lapangan.php">Lapangan</a>
        <a href="../booking/kelola-booking.php">Booking</a>
      </nav>
      <div class="admin-info"><span><?= $_SESSION['nama_user'] ?? 'Admin'; ?></span></div>
    </header>

    <div class="page-content">
      <h1 class="page-title">Edit Jadwal</h1>
      <div class="card">
        <form action="proses-edit.php" method="POST">
            <input type="hidden" name="id_booking" value="<?= $data['id_booking'] ?>">
            
            <div class="form-group">
                <label>Tanggal Main:</label>
                <input type="date" name="tanggal_main" value="<?= $data['tanggal_main'] ?>" required>
            </div>

            <div class="form-group">
                <label>Jam Mulai:</label>
                <input type="time" name="jam_mulai" value="<?= $data['jam_mulai'] ?>" required>
            </div>
            
            <div class="form-group">
                <label>Jam Selesai:</label>
                <input type="time" name="jam_selesai" value="<?= $data['jam_selesai'] ?>" required>
            </div>
            
            <div class="form-group">
                <label>Status Booking:</label>
                <select name="status_booking">
                    <option value="pending" <?= $data['status_booking']=='pending'?'selected':'' ?>>Pending</option>
                    <option value="dibayar" <?= $data['status_booking']=='dibayar'?'selected':'' ?>>Dibayar</option>
                    <option value="selesai" <?= $data['status_booking']=='selesai'?'selected':'' ?>>Selesai</option>
                    <option value="dibatalkan" <?= $data['status_booking']=='dibatalkan'?'selected':'' ?>>Dibatalkan</option>
                </select>
            </div>
            <button type="submit" class="btn-submit">Update Jadwal</button>
            <a href="kelola-jadwal.php" class="btn-cancel">Batal</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>