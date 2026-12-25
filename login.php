<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['username'])) {
    header("Location: admin.php");
    exit;
}

$pesanGagal = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = $_POST['user'];
    $passInput = $_POST['pass'];

    $username = $userInput;
    $password = md5($passInput);

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $hasil = $stmt->get_result();
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    if (!empty($row)) {
        $_SESSION['username'] = $username;
        header("Location: admin.php");
        exit;
    } else {
        $pesanGagal = "Username dan Password Salah";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | BMW World</title>
  <link rel="icon" href="img/logo.png" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <style>
    body { min-height: 100vh; display: flex; align-items: center; padding: 2rem 0; }
    .login-card { border-top: 4px solid var(--bs-primary) !important; }
  </style>
</head>
<body class="bg-dark text-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-8 col-md-6 col-lg-5">
        <div class="card bg-secondary bg-opacity-10 text-white border-0 shadow-lg rounded-4 login-card">
          <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
              <i class="bi bi-person-circle display-4 text-primary"></i>
              <h4 class="fw-bold text-uppercase mt-2 mb-0">Welcome to BMW World</h4>
              <small class="text-light opacity-75">Silakan masuk ke akun Anda</small>
              <hr class="border-secondary mt-3" />
            </div>

            <?php if ($pesanGagal !== ""): ?>
              <div class="alert alert-danger py-2 small rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <?= htmlspecialchars($pesanGagal, ENT_QUOTES, 'UTF-8'); ?>
              </div>
            <?php endif; ?>

            <form action="" method="post" id="loginForm">
              <div class="mb-3">
                <label for="user" class="form-label small text-light opacity-75">Username</label>
                <div class="input-group">
                  <span class="input-group-text bg-dark border-secondary text-light opacity-75"><i class="bi bi-person"></i></span>
                  <input type="text" name="user" id="user" class="form-control bg-dark text-white border-secondary py-2" placeholder="Masukkan username" autocomplete="username" />
                </div>
              </div>

              <div class="mb-4">
                <label for="pass" class="form-label small text-light opacity-75">Password</label>
                <div class="input-group">
                  <span class="input-group-text bg-dark border-secondary text-light opacity-75"><i class="bi bi-lock"></i></span>
                  <input type="password" name="pass" id="pass" class="form-control bg-dark text-white border-secondary py-2" placeholder="Masukkan password" autocomplete="current-password" />
                </div>
              </div>

              <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary fw-semibold py-2 rounded-3">
                  <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
              </div>

              <div class="text-center">
                <a href="index - Tugas.php" class="text-decoration-none small text-info">
                  <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("loginForm").addEventListener("submit", function (event) {
      const user = document.getElementById("user").value.trim();
      const pass = document.getElementById("pass").value.trim();
      if (user === "") { alert("Username tidak boleh kosong!"); event.preventDefault(); return; }
      if (pass === "") { alert("Password tidak boleh kosong!"); event.preventDefault(); return; }
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>