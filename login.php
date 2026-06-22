<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>

  <link rel="stylesheet" href="login.css">
</head>

<body>

<div class="card">

  <h2>Form Login</h2>

  <div class="tab">

    <button type="button" class="active">
      Login
    </button>

    <a href="register.php">
      <button type="button">
        Registrasi
      </button>
    </a>

  </div>

  <form action="proses_login.php" method="POST">

    <input type="email"
           name="email"
           placeholder="Masukkan Email"
           required>

    <input type="password"
           name="password"
           placeholder="Masukkan Password"
           required>


    <button type="submit" class="btn">
      Login
    </button>

  </form>

  <p class="text">

    Belum punya akun?

    <a href="register.php">
      Daftar sekarang
    </a>

  </p>

</div>

</body>
</html>