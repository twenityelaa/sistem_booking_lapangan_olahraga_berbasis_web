<?php
session_start();
require_once '../koneksi.php';

$id_booking = isset($_GET['id']) ? $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT b.*, l.nama_lapangan 
                       FROM booking b 
                       JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                       WHERE b.id_booking = ?");
$stmt->execute([$id_booking]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { die("Data booking tidak ditemukan!"); }

$jam_mulai_tampil   = date("H:i", strtotime($data['jam_mulai']));
$jam_selesai_tampil = date("H:i", strtotime($data['jam_selesai']));

$random_suffix = 100 + $data['id_booking']; 
$no_rek = "123 456 7" . $random_suffix;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VictorySport – Konfirmasi & Pembayaran</title>
  <link rel="stylesheet" href="pembayaran.css"/>
  <style>
    /* Styling untuk preview file */
    .file-preview { display: flex; align-items: center; gap: 10px; margin-top: 10px; font-weight: bold; color: #141e38; }
    .btn-hapus { cursor: pointer; color: red; font-size: 12px; margin-left: 5px; text-decoration: underline; }

    /* Efek Blur & Modal */
    .blur-content { filter: blur(5px); pointer-events: none; transition: 0.3s; }
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; z-index: 9999; }
    .modal-box { background: white; padding: 30px; border-radius: 15px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
  </style>
</head>
<body>

<nav>
  <a href="#" class="nav-logo"><span>Victory</span>Sport</a>
  <ul class="nav-links">
    <li><a href="../u-dash/dashboard.php">Beranda</a></li>
    <li><a href="../u-pilih-lapangan/pilih-lapangan.php" class="active">Lapangan</a></li>
    <li><a href="../u-booking/booking-lapangan.php">Booking</a></li>
    <li><a href="../u-kontak/kontak.php">Kontak</a></li>
  </ul>
  <div class="nav-user">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
      <circle cx="12" cy="7" r="4"/>
    </svg>
    User
  </div>
</nav>

<main>
  <div class="page-header">
    <h1>Konfirmasi & Pembayaran</h1>
    <div class="timer-line">Selesaikan pembayaran dalam: <span class="timer-badge" id="timer">29:59</span></div>
  </div>

  <form action="proses-pembayaran.php" method="POST" enctype="multipart/form-data" class="payment-wrap">
    <input type="hidden" name="id_booking" value="<?= $id_booking ?>">
    
    <div>
      <div class="section-title">Detail Booking</div>
      <div class="court-box">
        <div class="c-name"><?= htmlspecialchars($data['nama_lapangan']) ?></div>
      </div>
      <div class="detail-row"><span>Tanggal Main</span><span><?= $data['tanggal_main'] ?></span></div>
      <div class="detail-row"><span>Jam Main</span><span><?= $jam_mulai_tampil ?> - <?= $jam_selesai_tampil ?></span></div>
      <hr class="detail-divider"/>
      <div class="total-row"><span>Total Pembayaran</span><span>Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></span></div>
    </div>

    <div class="col-divider">
      <div class="section-title">Informasi Pembayaran</div>
      <div class="bank-box">
        <div class="rek-row">
          <span>No. Rekening: <span class="rek-number" id="no-rek"><?= $no_rek ?></span></span>
        </div>
        <div class="an-rek">A/N Victory Sport Center</div>
      </div>

      <div class="section-title">Bukti Pembayaran</div>
      <div class="upload-box" id="upload-box">
        <button type="button" class="btn-pilih-file" onclick="document.getElementById('file-input').click()">Pilih File</button>
        <div class="file-preview" id="file-preview"></div>
        <input type="file" name="bukti_transfer" id="file-input" accept=".jpg,.jpeg,.png" required hidden/>
      </div>
      <button type="submit" class="btn-confirm-pay">Konfirmasi Pembayaran</button>
    </div>
  </form>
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
  let time = 30 * 60;
  const timerEl = document.getElementById('timer');
  const countdown = setInterval(() => {
    let m = Math.floor(time / 60);
    let s = time % 60;
    timerEl.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    if(time <= 0) { clearInterval(countdown); alert("Waktu pembayaran habis!"); window.location='dashboard.php'; }
    time--;
  }, 1000);

  const fileInput = document.getElementById('file-input');
  const filePreview = document.getElementById('file-preview');
  const form = document.querySelector('.payment-wrap');
  const modal = document.getElementById('loadingModal');
  const mainContent = document.querySelector('main');

  fileInput.addEventListener('change', () => {
    if (fileInput.files.length > 0) {
      filePreview.innerHTML = `
        <span style="color:green">✔ ${fileInput.files[0].name}</span>
        <span class="btn-hapus" onclick="hapusFile()">Hapus</span>
      `;
    }
  });

  function hapusFile() {
    fileInput.value = "";
    filePreview.innerHTML = "";
  }

  // Trigger Blur dan Modal
  form.addEventListener('submit', () => {
    mainContent.classList.add('blur-content');
    modal.style.display = 'flex';
  });
</script>

<div class="modal-overlay" id="loadingModal">
    <div class="modal-box">
        <h3>Sedang Diproses...</h3>
        <p style="font-size: 24px; font-weight: bold; margin: 20px 0;">Harap Tunggu</p>
        <a href="../u-dash/dashboard.php" class="btn-confirm-pay" style="text-decoration:none; display:inline-block; padding: 10px 20px;">
            Kembali ke halaman
        </a>
    </div>
</div>
</body>
</html>