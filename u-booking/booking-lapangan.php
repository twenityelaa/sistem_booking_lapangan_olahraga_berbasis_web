<?php
// Mengambil koneksi database
require_once '../koneksi.php';

$id_lapangan = $_GET['id_lapangan'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VictorySport – Booking Lapangan</title>
  <link rel="stylesheet" href="booking-lapangan.css"/>
</head>
<body>

<nav>
  <a href="#" class="nav-logo"><span>Victory</span>Sport</a>
  <ul class="nav-links">
    <li><a href="../u-dash/dashboard.php">Beranda</a></li>
    <li><a href="../u-pilih-lapangan/pilih-lapangan.php">Lapangan</a></li>
    <li><a href="../u-booking/booking-lapangan.php" class="active">Booking</a></li>
    <li><a href="../u-kontak/kontak.php">Kontak</a></li>
  </ul>
</nav>

<main>
  <div class="page-header">
    <h1>Booking Lapangan</h1>
  </div>

  <div class="form-section">
    <div class="booking-card">
      <form action="proses-booking.php" method="POST">
        <div class="form-group">
          <label for="lapangan">Pilih Lapangan</label>
          <div class="field-wrap">
            <select id="lapangan" name="id_lapangan" required>
              <option disabled selected>-Pilih Lapangan-</option>
              <?php
              $stmt = $pdo->query("
SELECT id_lapangan,nama_lapangan,harga_per_jam
FROM lapangan
");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)):

$selected = ($id_lapangan == $row['id_lapangan'])
    ? 'selected'
    : '';
?>

<option
  value="<?= $row['id_lapangan']; ?>"
  data-harga="<?= $row['harga_per_jam']; ?>"
  <?= $selected; ?>
>
  <?= $row['nama_lapangan']; ?>
</option>

<?php endwhile; ?>
            </select>
            <span class="field-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </div>
        </div>

        <div class="form-group">
          <label for="tanggal">Pilih Tanggal</label>
          <div class="field-wrap">
            <input
  type="date"
  name="tanggal"
  id="tanggal"
  value="<?= $tanggal ?>"
  required
/>
            <span class="field-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="form-group">
          <label>Pilih Jam</label>
          <div class="jam-row">
            <div class="field-wrap">
              <select id="jam-mulai" name="jam_mulai" required>
                <option disabled selected>jam mulai</option>
                <?php for($i=7; $i<=17; $i++): ?><option value="<?= $i ?>.00"><?= $i ?>.00</option><?php endfor; ?>
              </select>
            </div>
            <span class="jam-sep">—</span>
            <div class="field-wrap">
              <select id="jam-selesai" name="jam_selesai" required>
                <option disabled selected>jam selesai</option>
                <?php for($i=8; $i<=18; $i++): ?><option value="<?= $i ?>.00"><?= $i ?>.00</option><?php endfor; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="total-label">Total Harga :</div>
        <div class="total-value" id="total-harga">harga</div>

        <button type="submit" class="btn-confirm">Konfirmasi Booking</button>
      </form>
    </div>
  </div>
</main>

<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="f-logo"><span>Victory</span>Sport</div>
      <div class="social-row">
        <div class="soc-btn"><svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></div>
        <div class="soc-btn"><svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" fill="#141e38"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke="#141e38" stroke-width="2" stroke-linecap="round"/></svg></div>
        <div class="soc-btn"><svg viewBox="0 0 24 24"><path d="M4 4l16 16M20 4 4 20" stroke="#fff" stroke-width="2.2" stroke-linecap="round" fill="none"/></svg></div>
      </div>
    </div>
    <div class="footer-mid">Pesan lapangan olahraga dengan mudah dan cepat</div>
    <div class="footer-contacts">
      <div class="f-contact"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92V21a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.07 12.68 19.79 19.79 0 0 1 1 4.18 2 2 0 0 1 3 2h4.09a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg> 0812 3456 7890</div>
      <div class="f-contact"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg> victorysport@gmail.com</div>
    </div>
  </div>
  <div class="footer-bottom">© 2024 JudulWebsite. All rights reserved</div>
</footer>

<script>
  // Script update harga agar otomatis mengambil dari atribut data-harga
  const lapanganSelect = document.getElementById('lapangan');
  const totalEl = document.getElementById('total-harga');

  function hitungTotal() {
    const selectedOption = lapanganSelect.options[lapanganSelect.selectedIndex];
    const harga = parseFloat(selectedOption.getAttribute('data-harga'));
    const mulai = parseFloat(document.getElementById('jam-mulai').value);
    const selesai = parseFloat(document.getElementById('jam-selesai').value);

    if (isNaN(harga) || isNaN(mulai) || isNaN(selesai) || selesai <= mulai) {
      totalEl.textContent = 'harga';
      return;
    }
    const total = harga * (selesai - mulai);
    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
  }

  lapanganSelect.addEventListener('change', hitungTotal);
  document.getElementById('jam-mulai').addEventListener('change', hitungTotal);
  document.getElementById('jam-selesai').addEventListener('change', hitungTotal);
</script>
</body>
</html>
