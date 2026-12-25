<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMW World</title>
    <link rel="icon" href="img/logo.png" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"/>
    <style>
        html { scroll-behavior: smooth; }
        #scrollTopBtn { position: fixed; bottom: 25px; right: 25px; display: none; z-index: 999; width: 45px; height: 45px; }
        body, section, .card, footer { transition: background-color 0.3s ease, color 0.3s ease; }
    </style>
</head>
<body class="bg-light text-dark">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="#"><i class="bi bi-speedometer2 me-2"></i>BMW World</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-white align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#article">Models & Series</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Me</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <button id="darkBtn" class="btn btn-dark border-secondary btn-sm me-1" title="Dark Mode"><i class="bi bi-moon-fill"></i></button>
                        <button id="lightBtn" class="btn btn-primary btn-sm" title="Light Mode"><i class="bi bi-brightness-high-fill"></i></button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="hero" class="text-center p-5 bg-dark text-white text-sm-start border-bottom border-primary border-4">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between">
                <img src="img/banner.jpg" class="img-fluid rounded shadow mb-4 mb-sm-0" width="250" alt="BMW Banner">
                <div>
                    <h1 class="fw-bold display-4 text-uppercase">Sheer Driving Pleasure</h1>
                    <h4 class="lead display-6 text-light opacity-75">Menjelajahi keunggulan desain, inovasi teknologi mutakhir, dan performa tanpa kompromi dari BMW.</h4>
                    <div class="mt-3 pt-2 border-top border-secondary d-inline-block text-info fw-semibold">
                        <i class="bi bi-calendar3 me-1"></i> <span id="tanggal"></span> |
                        <i class="bi bi-clock ms-1 me-1"></i> <span id="jam"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Models & Series</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);
          while ($row = $hasil->fetch_assoc()) {
          ?>
            <div class="col">
              <div class="card h-100">
                <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="..." />
                <div class="card-body">
                  <h5 class="card-title"><?= $row['judul'] ?></h5>
                  <p class="card-text"><?= $row['isi'] ?></p>
                </div>
                <div class="card-footer"><small class="text-body-secondary"><?= $row['tanggal'] ?></small></div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>

    <section id="gallery" class="text-center p-5 bg-dark text-white">
        <div class="container">
            <h1 class="fw-bold mb-4">Gallery</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner rounded shadow">
                    <div class="carousel-item active"><img src="img/gallery1.jpg" class="d-block w-100" alt="gallery1"></div>
                    <div class="carousel-item"><img src="img/gallery2.jpeg" class="d-block w-100" alt="gallery2"></div>
                    <div class="carousel-item"><img src="img/gallery3.jpg" class="d-block w-100" alt="gallery3"></div>
                    <div class="carousel-item"><img src="img/gallery4.jpg" class="d-block w-100" alt="gallery4"></div>
                    <div class="carousel-item"><img src="img/gallery5.jpg" class="d-block w-100" alt="gallery5"></div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold mb-4">Schedule</h1>
            <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
                <div class="col"><div class="card h-100 shadow-sm border-0"><div class="card-header bg-dark text-white fw-bold border-bottom border-primary border-2">Senin</div><div class="card-body"><p class="card-text">Kuliah online dari pagi sampai siang, lalu mengerjakan tugas tugas kuliah yang belum selesai</p></div></div></div>
                <div class="col"><div class="card h-100 shadow-sm border-0"><div class="card-header bg-dark text-white fw-bold border-bottom border-primary border-2">Selasa</div><div class="card-body"><p class="card-text">Kuliah lagi lalu main ke kost teman</p></div></div></div>
                <div class="col"><div class="card h-100 shadow-sm border-0"><div class="card-header bg-dark text-white fw-bold border-bottom border-primary border-2">Rabu</div><div class="card-body"><p class="card-text">Kuliah dari pagi sampai siang habis itu pulang buat bermain game</p></div></div></div>
                <div class="col-12 col-sm-8"><div class="card h-100 shadow-sm border-0"><div class="card-header bg-dark text-white fw-bold border-bottom border-primary border-2">Kamis - Jumat</div><div class="card-body"><p class="card-text">Kuliah praktik yang sangat saya sukai lalu pulang dan mengulang materi yang telah di ajarkan</p></div></div></div>
                <div class="col"><div class="card h-100 shadow-sm border-0"><div class="card-header bg-dark text-white fw-bold border-bottom border-primary border-2">Sabtu</div><div class="card-body"><p class="card-text">Biasanya pulang ke kota saya</p></div></div></div>
            </div>
        </div>
    </section>

    <section id="about" class="text-center p-5 bg-secondary-subtle">
        <div class="container">
            <h1 class="fw-bold mb-4">About Me</h1>
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">
                <img src="img/Gambar1.jpg" class="rounded-circle object-fit-cover shadow" width="200" height="200" alt="Foto Profil">
                <div class="text-center text-sm-start" style="max-width: 600px;">
                    <p class="lead">Mahasiswa jurusan Teknik Informatika di Universitas Dian Nuswantoro Semarang yang memiliki minat pada pengembangan aplikasi web, otomotif, dan teknologi modern. Selalu berusaha belajar dan mengembangkan keterampilan secara berkelanjutan.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center p-5 bg-dark text-white border-top border-secondary">
        <div class="mb-2">
            <a href="#"><i class="bi bi-instagram h2 p-2 text-white"></i></a>
            <a href="#"><i class="bi bi-twitter-x h2 p-2 text-white"></i></a>
            <a href="#"><i class="bi bi-youtube h2 p-2 text-white"></i></a>
        </div>
        <div>Ahmad Zimam Fahmi Akbar © 2026</div>
    </footer>

    <button id="scrollTopBtn" class="btn btn-primary rounded-circle shadow" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script type="text/javascript">
        function tampilWaktu() {
            const waktu = new Date();
            const namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
            const namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            document.getElementById("tanggal").innerHTML = `${namaHari[waktu.getDay()]}, ${waktu.getDate()} ${namaBulan[waktu.getMonth()]} ${waktu.getFullYear()}`;
            document.getElementById("jam").innerHTML = `${String(waktu.getHours()).padStart(2, "0")}:${String(waktu.getMinutes()).padStart(2, "0")}:${String(waktu.getSeconds()).padStart(2, "0")} WIB`;
        }
        setInterval(tampilWaktu, 1000); tampilWaktu();

        const scrollTopBtn = document.getElementById("scrollTopBtn");
        window.onscroll = function () { scrollTopBtn.style.display = (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) ? "block" : "none"; };
        scrollTopBtn.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

        const darkBtn = document.getElementById("darkBtn"), lightBtn = document.getElementById("lightBtn"), aboutSection = document.getElementById("about"), allCards = document.querySelectorAll(".card");
        darkBtn.addEventListener("click", function () {
            document.body.classList.replace("bg-light", "bg-dark"); document.body.classList.replace("text-dark", "text-white");
            aboutSection.classList.replace("bg-secondary-subtle", "bg-black"); aboutSection.classList.add("text-white");
            allCards.forEach(card => card.classList.add("bg-secondary", "text-white", "border-secondary"));
            darkBtn.classList.replace("btn-dark", "btn-primary"); lightBtn.classList.replace("btn-primary", "btn-dark");
        });
        lightBtn.addEventListener("click", function () {
            document.body.classList.replace("bg-dark", "bg-light"); document.body.classList.replace("text-white", "text-dark");
            aboutSection.classList.replace("bg-black", "bg-secondary-subtle"); aboutSection.classList.remove("text-white");
            allCards.forEach(card => card.classList.remove("bg-secondary", "text-white", "border-secondary"));
            lightBtn.classList.replace("btn-dark", "btn-primary"); darkBtn.classList.replace("btn-primary", "btn-dark");
        });
    </script>
</body>
</html>