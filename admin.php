<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
	header("location:login.php");
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BMW World | Admin</title>
  <link rel="icon" href="img/logo.png" />

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
</head>
<body class="min-vh-100 d-flex flex-column bg-dark text-white">

  <nav class="navbar navbar-expand-sm navbar-dark bg-dark border-bottom border-primary border-2 sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-uppercase" target="_blank" href="index - Tugas.php"><i class="bi bi-speedometer2 me-2 text-primary"></i>BMW World</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-white align-items-sm-center">
          <li class="nav-item"><a class="nav-link" href="admin.php?page=dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="admin.php?page=article">Article</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-info fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= $_SESSION['username'] ?></a>
            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section id="content" class="p-5 flex-grow-1">
    <div class="container">
      <?php
      $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
      echo '<h4 class="lead display-6 pb-2 border-bottom border-primary">' . ucfirst($page) . '</h4>';
      include($page . ".php");
      ?>
    </div>
  </section>

  <footer class="text-center p-4 bg-dark text-white border-top border-secondary">
    <div class="mb-2">
      <a href="#"><i class="bi bi-instagram h2 p-2 text-white"></i></a>
      <a href="#"><i class="bi bi-twitter-x h2 p-2 text-white"></i></a>
      <a href="#"><i class="bi bi-youtube h2 p-2 text-white"></i></a>
    </div>
    <div>Ahmad Zimam Fahmi Akbar © 2026</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>