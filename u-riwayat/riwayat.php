<?php
require_once '../koneksi.php'; 
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php"); 
    exit;
}
$id_user = $_SESSION['id_user']; 

$query = "SELECT b.tanggal_main, l.nama_lapangan, b.jam_mulai, b.jam_selesai, b.total_harga, b.status_booking 
          FROM booking b 
          JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
          WHERE b.id_user = ? ORDER BY b.tanggal_main DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$id_user]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Riwayat Booking – VictorySport</title>
  <link rel="stylesheet" href="riwayat.css"/> 
</head>
<body>

<nav>
  <a href="../u-dash/dashboard.php" class="nav-logo"><span>Victory</span>Sport</a>
  <ul class="nav-links">
    <li><a href="../u-dash/dashboard.php">Beranda</a></li>
    <li><a href="../u-pilih-lapangan/pilih-lapangan.php">Lapangan</a></li>
    <li><a href="../u-booking/booking-lapangan.php">Booking</a></li>
    <li><a href="../u-kontak/kontak.php">Kontak</a></li>
</ul>
</nav>

<main>
  <div class="page-header"><h1>Riwayat Booking Saya</h1></div>
  
  <input type="text" class="search-bar" placeholder="Cari booking..." id="search"/>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Lapangan</th>
          <th>Jam</th>
          <th>Total Harga</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="table-body">
        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
          <td><?= htmlspecialchars($row['tanggal_main']) ?></td>
          <td><?= htmlspecialchars($row['nama_lapangan']) ?></td>
          <td><?= substr($row['jam_mulai'],0,5) ?> - <?= substr($row['jam_selesai'],0,5) ?></td>
          <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
          <td>
            <span class="badge <?= $row['status_booking'] == 'selesai' ? 'badge-selesai' : 'badge-booked' ?>">
                <?= ucfirst($row['status_booking']) ?>
            </span>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</main>

<footer>
  <div class="footer-top">
    <div class="footer-brand"><div class="f-logo"><span>Victory</span>Sport</div></div>
    <div class="footer-mid">Pesan lapangan olahraga dengan mudah dan cepat</div>
    <div class="footer-contacts">
      <div class="f-contact">0812 3456 7890</div>
      <div class="f-contact">victorysport@gmail.com</div>
    </div>
  </div>
  <div class="footer-bottom">© 2024 VictorySport. All rights reserved</div>
</footer>

<script>
function toggleDropdown() { document.getElementById("userDropdown").classList.toggle("show"); }
document.getElementById('search').addEventListener('input', function() {
  const term = this.value.toLowerCase();
  document.querySelectorAll('#table-body tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
  });
});
</script>
</body>
</html>