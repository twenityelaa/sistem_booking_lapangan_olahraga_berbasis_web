<?php
session_start();
require '../koneksi.php';

$id = $_GET['id'];
$query = $pdo->prepare("SELECT * FROM lapangan WHERE id_lapangan = ?");
$query->execute([$id]);
$data = $query->fetch();

$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Lapangan - VictorySport</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="kelola-lapangan.css" />
    <style>
        .form-card { background: white; border: 1px solid var(--border); border-radius: 12px; padding: 24px; max-width: 600px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; background: white; }
        .btn-update { background: var(--blue); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-update:hover { opacity: 0.9; }
    </style>
</head>
<body>

  <aside class="sidebar">
    <div class="sidebar-brand"><span class="brand-text">Victory<strong>Sport</strong></span></div>
    <nav class="sidebar-nav">
      <a href="../dash/dashboard.php" class="nav-item"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg> Dashboard</a>
      <a href="../user/kelola-user.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg> Kelola User</a>
      <a href="../lapangan/kelola-lapangan.php" class="nav-item active"><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg> Kelola Lapangan</a>
      <a href="../booking/kelola-booking.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg> Kelola Booking</a>
      <a href="../jadwal/kelola-jadwal.php" class="nav-item"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Kelola Jadwal</a>
      <a href="../laporan/laporan.php" class="nav-item"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg> Laporan</a>
      <a href="../pengaturan/pengaturan.php" class="nav-item"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2-2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg> Pengaturan</a>
      <hr style="border: 0; border-top: 1px solid #2d3748; margin: 15px 0;">
      <a href="../logout.php" class="nav-item" style="color: #feb2b2;"><svg viewBox="0 0 24 24" style="stroke: #feb2b2;"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg> Logout</a>
    </nav>
  </aside>

  <div class="main">
    <header class="topbar">
      <nav class="top-nav">
        <a href="../dash/dashboard.php">Beranda</a>
        <a href="../lapangan/kelola-lapangan.php" class="active">Lapangan</a>
        <a href="../booking/kelola-booking.php">Booking</a>
      </nav>
      <div class="admin-info"><span><?= $_SESSION['nama_user'] ?? 'Admin'; ?></span></div>
    </header>

    <div class="page-content" style="padding: 28px;">
        <h1 class="page-title">Edit Lapangan</h1>
        <p class="page-subtitle-dark" style="margin-bottom: 24px;">Ubah detail informasi lapangan.</p>
        
        <div class="form-card">
            <form action="update.php" method="POST">
                <input type="hidden" name="id_lapangan" value="<?= $data['id_lapangan']; ?>">
                
                <div class="form-group">
                    <label class="form-label">Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control" value="<?= htmlspecialchars($data['nama_lapangan']); ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control" value="<?= $data['harga_per_jam']; ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control">
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori']; ?>" <?= ($data['id_kategori'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($k['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kondisi Lapangan</label>
                    <select name="kondisi_lapangan" class="form-control">
                        <option value="aktif" <?= ($data['kondisi_lapangan'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="maintenance" <?= ($data['kondisi_lapangan'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                        <option value="nonaktif" <?= ($data['kondisi_lapangan'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-update">Simpan Perubahan</button>
                <a href="kelola-lapangan.php" style="margin-left: 15px; color: var(--text-muted); text-decoration: none; font-size: 14px;">Batal</a>
            </form>
        </div>
    </div>
  </div>

</body>
</html>