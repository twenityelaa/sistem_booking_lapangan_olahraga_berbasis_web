<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi</title>

  <link rel="stylesheet" href="register.css">
</head>

<body>

<div class="card">

  <h2>Form Registrasi</h2>

  <div class="tab">

    <a href="login.php">

      <button type="button">
        Login
      </button>

    </a>

    <button type="button" class="active">
      Registrasi
    </button>

  </div>

  <form action="proses_register.php" method="POST">

    <input type="text"
           name="nama"
           placeholder="Nama lengkap"
           required>

    <input type="email"
           name="email"
           placeholder="Masukkan Email"
           required>

    <input type="password"
           name="password"
           placeholder="Masukkan Password"
           required>

    <input type="password"
           name="konfirmasi_password"
           placeholder="Ulangi Password"
           required>

    <button type="submit" class="btn">
      Registrasi
    </button>

  </form>

  <p class="text">

    Sudah punya akun?

    <a href="login.php">
      Login sekarang
    </a>

  </p>

</div>

</body>
</html>