<?php
session_start(); // HARUS DITAMBAHKAN DI SINI
require_once '../koneksi.php';

// Cek apakah user benar-benar sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php"); // Arahkan ke login kalau belum ada session
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VictorySport – Pesan Lapangan Olahraga</title>
  <link rel="stylesheet" href="dashboard.css"/>
</head>
<body>

<nav>
  <a href="#" class="nav-logo"><span>Victory</span>Sport</a>
  <ul class="nav-links">
    <li><a href="../u-dash/dashboard.php" class="active">Beranda</a></li>
    <li><a href="../u-pilih-lapangan/pilih-lapangan.php">Lapangan</a></li>
    <li><a href="../u-booking/booking-lapangan.php">Booking</a></li>
    <li><a href="../u-kontak/kontak.php">Kontak</a></li>
  </ul>
  
  <div class="user-menu-wrapper">
    <div class="user-icon" onclick="toggleDropdown()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
        <circle cx="12" cy="7" r="4"></circle>
      </svg>
    </div>
    <div class="dropdown-menu" id="userDropdown">
      <a href="../u-profile/profile.php">Profile</a>
      <a href="../u-riwayat/riwayat.php">Riwayat booking</a>
      <a href="../logout.php" class="logout-link">Keluar</a>
    </div>
  </div>
</nav>

<script>
function toggleDropdown() {
  document.getElementById("userDropdown").classList.toggle("show");
}
// Tutup dropdown jika klik di luar
window.onclick = function(event) {
  if (!event.target.matches('.user-icon') && !event.target.closest('.user-icon')) {
    var dropdowns = document.getElementsByClassName("dropdown-menu");
    for (var i = 0; i < dropdowns.length; i++) {
      dropdowns[i].classList.remove('show');
    }
  }
}
</script>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <h1>Pesan Lapangan Olahraga<br>dengan <em>Mudah!</em></h1>
    <p>Booking cepat untuk <strong>futsal</strong>, <strong>badminton</strong>, dan <strong>padel</strong></p>
  </div>
</section>

<div class="step-bar">
  <div class="step-item">
    <div class="step-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="4" width="18" height="18" rx="2"/>
        <line x1="16" y1="2" x2="16" y2="6"/>
        <line x1="8"  y1="2" x2="8"  y2="6"/>
        <line x1="3"  y1="10" x2="21" y2="10"/>
      </svg>
    </div>
    <div>
      <div class="step-title">Pilih Jadwal</div>
      <div class="step-desc">Lihat jadwal lapangan</div>
    </div>
  </div>
  <div class="step-item">
    <div class="step-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/>
        <polyline points="12 6 12 12 16 14"/>
      </svg>
    </div>
    <div>
      <div class="step-title">Booking Online</div>
      <div class="step-desc">Pesan lapangan dengan mudah dan cepat</div>
    </div>
  </div>
  <div class="step-item">
    <div class="step-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
        <polyline points="22 4 12 14.01 9 11.01"/>
      </svg>
    </div>
    <div>
      <div class="step-title">Main dan Nikmati</div>
      <div class="step-desc">Datang dan nikmati permainan</div>
    </div>
  </div>
</div>

<section class="popular">
  <div class="sec-header">
    <h2>Lapangan Populer</h2>
    <p>Tempat Favorit yang sering di booking</p>
  </div>
  <div class="cards-row">
    <?php
    // Query untuk mengambil nama lapangan berdasarkan frekuensi booking terbanyak
    $query = "SELECT l.nama_lapangan, l.harga_per_jam, COUNT(b.id_lapangan) as total_booked 
              FROM lapangan l
              JOIN booking b ON l.id_lapangan = b.id_lapangan
              GROUP BY l.id_lapangan, l.nama_lapangan, l.harga_per_jam
              ORDER BY total_booked DESC
              LIMIT 3";
    
    $stmt = $pdo->query($query);
    
    if ($stmt->rowCount() > 0) {
        while ($lapangan = $stmt->fetch(PDO::FETCH_ASSOC)) :
    ?>
      <div class="court-card">
        <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=600&auto=format&fit=crop" alt="<?= htmlspecialchars($lapangan['nama_lapangan']); ?>"/>
        <div class="card-body">
          <div class="card-name"><?= htmlspecialchars($lapangan['nama_lapangan']); ?></div>
          <div class="card-price">
            Mulai Rp <strong><?= number_format($lapangan['harga_per_jam'], 0, ',', '.'); ?></strong> / jam
          </div>
        </div>
      </div>
    <?php 
        endwhile; 
    } else {
        echo "<p style='text-align:center;'>Belum ada data booking untuk menampilkan lapangan populer.</p>";
    }
    ?>
  </div>
</section>

<section class="sched-section">
  <div class="sched-bg"></div>

  <h2>Booking Lapangan Sekarang</h2>

  <form class="sched-form"
        action="../u-booking/booking-lapangan.php"
        method="GET">

    <input
      type="date"
      name="tanggal"
      class="sched-select"
      min="<?= date('Y-m-d'); ?>"
      required
    >

    <select
      name="id_lapangan"
      class="sched-select"
      required
    >
      <option value="">Pilih Lapangan</option>

      <?php
      $lapangan = $pdo->query("
        SELECT id_lapangan, nama_lapangan
        FROM lapangan
        WHERE kondisi_lapangan='aktif'
        ORDER BY nama_lapangan
      ");

      while($row = $lapangan->fetch(PDO::FETCH_ASSOC)):
      ?>

      <option value="<?= $row['id_lapangan']; ?>">
        <?= $row['nama_lapangan']; ?>
      </option>

      <?php endwhile; ?>

    </select>

    <button type="submit" class="btn-cari-now">
      Cari Sekarang
    </button>

  </form>
</section>

<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="f-logo"><span>Victory</span>Sport</div>
    </div>
    <div class="footer-mid">Pesan lapangan olahraga dengan mudah dan cepat</div>
    <div class="footer-contacts">
      <div class="f-contact">0812 3456 7890</div>
      <div class="f-contact">victorysport@gmail.com</div>
    </div>
  </div>
  <div class="footer-bottom">© 2024 JudulWebsite. All rights reserved</div>
</footer>

</body>
</html>