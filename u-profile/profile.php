<?php
session_start();
// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php'; // Sesuaikan lokasi file koneksi.php Anda

// Ambil data user
$id_user = $_SESSION['id_user'];
$stmt = $pdo->prepare("SELECT id_user, nama_user, email FROM user WHERE id_user = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika user tidak ditemukan
if (!$user) {
    echo "User tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profil Saya – VictorySport</title>
  <link rel="stylesheet" href="profil.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a href="#" class="nav-logo"><span>Victory</span>Sport</a>
  <ul class="nav-links">
    <li><a href="../u-dash/dashboard.php" class="active">Beranda</a></li>
    <li><a href="../u-pilih-lapangan/pilih-lapangan.php">Lapangan</a></li>
    <li><a href="../u-booking/booking-lapangan.php">Booking</a></li>
    <li><a href="../u-kontak/kontak.php">Kontak</a></li>
  </ul>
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
<!-- MAIN -->
<div class="main">

  <div class="page-header">
    <h1>Profil saya</h1>
  </div>

  <!-- INFO PROFIL -->
  <form method="POST" action="proses_update.php">
  <div class="card">
    <div class="field-row">
      <label>Nama</label>
      <input type="text" name="nama_user" id="nama" value="<?= htmlspecialchars($user['nama_user']) ?>" readonly/>
      <a class="edit-link" onclick="toggleEdit('nama', this)">edit</a>
    </div>
    <div class="field-row">
      <label>Id</label>
      <input type="text" value="<?= htmlspecialchars($user['id_user']) ?>" readonly/>
    </div>
    <div class="field-row">
      <label>Email</label>
      <input type="text" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly/>
      <a class="edit-link" onclick="toggleEdit('email', this)">edit</a>
    </div>
  </div>

  <div class="btn-wrap">
    <button class="btn-simpan">Simpan</button>
  </div>
</form>
</div>
<!-- FOOTER -->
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
  function toggleEdit(id, link) {
    const input = document.getElementById(id);
    if (input.hasAttribute('readonly')) {
      input.removeAttribute('readonly');
      input.focus();
      link.textContent = 'simpan';
    } else {
      input.setAttribute('readonly', true);
      link.textContent = 'edit';
    }
  }
</script>

</body>
</html>