<?php
require '../koneksi.php';

$kategori = $_GET['kategori'] ?? '';

$stmt = $pdo->prepare("
    SELECT 
        k.nama_kategori,
        MIN(l.harga_per_jam) AS harga
    FROM kategori k
    JOIN lapangan l ON k.id_kategori = l.id_kategori
    WHERE k.id_kategori = ?
    GROUP BY k.id_kategori
");
$stmt->execute([$kategori]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$data){
    die("Kategori tidak ditemukan");
}

$namaKategori = $data['nama_kategori'];
$harga = number_format($data['harga'], 0, ',', '.');

switch($kategori){

    case 'KAT02':
        $gambar = "https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800&auto=format&fit=crop";

        $deskripsi = "Lapangan badminton indoor yang nyaman dengan lantai vinyl berkualitas dan pencahayaan yang terang. Dalam satu ruangan terdapat 3 lapangan badminton yang dapat digunakan secara bersamaan, cocok untuk bermain bersama teman maupun latihan.";
        break;

    case 'KAT03':
        $gambar = "https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=800&auto=format&fit=crop";

        $deskripsi = "Lapangan padel indoor dengan area yang luas dan nyaman untuk bermain. Dalam satu ruangan terdapat 3 lapangan padel yang dapat digunakan secara bersamaan, cocok untuk bermain bersama teman maupun latihan. Lapangan dilengkapi dengan lantai sintetis yang aman untuk bergerak, serta pencahayaan yang terang agar permainan tetap nyaman di segala waktu.";
        break;

    case 'KAT01':
        $gambar = "https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=800&auto=format&fit=crop";

        $deskripsi = "Lapangan futsal yang luas dan nyaman untuk berbagai aktivitas olahraga. Dalam satu area tersedia 2 lapangan futsal yang dapat digunakan secara bersamaan, cocok untuk pertandingan antar tim maupun latihan. Lapangan menggunakan rumput sintetis berkualitas dengan pencahayaan yang terang serta area yang lega agar pemain dapat bergerak dengan nyaman selama permainan berlangsung.";
        break;

    default:
        $gambar = "";
        $deskripsi = "";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VictorySport – <?= $namaKategori ?></title>
  <link rel="stylesheet" href="deskripsi.css"/>
</head>
<body>

<!-- ░░ NAVBAR ░░ -->
<nav>
  <a href="#" class="nav-logo"><span>Victory</span>Sport</a>
  <ul class="nav-links">
    <li><a href="../u-dash/dashboard.php">Beranda</a></li>
    <li><a href="../u-pilih-lapangan/pilih-lapangan.php" class="active">Lapangan</a></li>
    <li><a href="../u-booking/booking-lapangan.php">Booking</a></li>
    <li><a href="../u-kontak/kontak.php">Kontak</a></li>
  </ul>
</nav>

<!-- ░░ MAIN ░░ -->
<main>
  <div class="page-header">
    <h1>Lapangan <?= $namaKategori ?></h1>
    <div class="breadcrumb">
        Lapangan / Lapangan <?= $namaKategori ?>
    </div>
</div>

  <div class="detail-wrap">
    <!-- Image column -->
    <div>
      <img class="detail-image" src="<?= $gambar ?>" alt="<?= $namaKategori ?>"/>
      <a href="../u-booking/booking-lapangan.php" class="btn-booking-detail">
    Booking Sekarang
</a>
    </div>

    <!-- Info column -->
    <div class="detail-info">
      <p>Jenis Lapangan: <strong><?= $namaKategori ?></strong></p>
<p>Harga per jam:</p>
<p><strong>Rp <?= $harga ?></strong></p>

      <hr class="detail-divider"/>

      <h2>Deskripsi</h2>
      <p class="desc">
  <?= $deskripsi ?>
</p>
    </div>
  </div>
</main>

<!-- ░░ FOOTER ░░ -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="f-logo"><span>Victory</span>Sport</div>
      <div class="social-row">
        <div class="soc-btn">
          <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        </div>
        <div class="soc-btn">
          <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" fill="#141e38"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke="#141e38" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <div class="soc-btn">
          <svg viewBox="0 0 24 24"><path d="M4 4l16 16M20 4 4 20" stroke="#fff" stroke-width="2.2" stroke-linecap="round" fill="none"/></svg>
        </div>
      </div>
    </div>
    <div class="footer-mid">Pesan lapangan olahraga dengan mudah dan cepat</div>
    <div class="footer-contacts">
      <div class="f-contact">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 16.92V21a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.07 12.68 19.79 19.79 0 0 1 1 4.18 2 2 0 0 1 3 2h4.09a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
        </svg>
        0812 3456 7890
      </div>
      <div class="f-contact">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
          <polyline points="22,6 12,13 2,6"/>
        </svg>
        victorysport@gmail.com
      </div>
    </div>
  </div>
  <div class="footer-bottom">© 2024 JudulWebsite. All rights reserved</div>
</footer>

</body>
</html>