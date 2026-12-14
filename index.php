<?php
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />

    <!-- Bootstrap 5.3.3 CSS via CDN -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />

    <!-- Bootstrap Icons via CDN -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />

    <style>
      body {
        transition: background-color 0.3s ease, color 0.3s ease;
      }
      [data-bs-theme="dark"] .text-dark {
        color: #f8f9fa !important;
      }
      [data-bs-theme="dark"] .bg-danger-subtle {
        background-color: rgba(220, 53, 69, 0.15) !important;
      }
      [data-bs-theme="dark"] .card {
        border-color: rgba(255, 255, 255, 0.12);
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#aboutme">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>

          <!-- Theme Switcher Buttons -->
          <div class="d-flex ms-lg-3">
            <button
              class="btn btn-dark me-2"
              id="dark"
              type="button"
              title="Dark Mode"
            >
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button
              class="btn btn-danger"
              id="light"
              type="button"
              title="Light Mode"
            >
              <i class="bi bi-brightness-high-fill"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img
            src="img/banner.jpg"
            class="img-fluid"
            width="300"
            alt="Banner Daily Journal"
          />
          <div>
            <h1 class="fw-bold display-4">
              Create Memories, Save Memories, Everyday
            </h1>
            <h4 class="lead display-6">
              Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
            </h4>
            <h6>
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          while ($row = $hasil->fetch_assoc()) {
          ?>
            <div class="col">
              <div class="card h-100">
                <?php if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) { ?>
                  <img
                    src="img/<?= htmlspecialchars($row["gambar"]) ?>"
                    class="card-img-top"
                    alt="<?= htmlspecialchars($row["judul"]) ?>"
                  />
                <?php } ?>
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($row["judul"]) ?></h5>
                  <p class="card-text">
                    <?= htmlspecialchars($row["isi"]) ?>
                  </p>
                </div>
                <div class="card-footer">
                  <small class="text-body-secondary">
                    <?= htmlspecialchars($row["tanggal"]) ?>
                  </small>
                </div>
              </div>
            </div>
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img
                src="img/gallery1.jpg"
                class="d-block w-100"
                alt="Galeri Kampus 1"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/gallery2.jpg"
                class="d-block w-100"
                alt="Galeri Kampus 2"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/gallery3.jpg"
                class="d-block w-100"
                alt="Galeri Kampus 3"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/gallery4.jpg"
                class="d-block w-100"
                alt="Galeri Kampus 4"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/gallery5.jpg"
                class="d-block w-100"
                alt="Galeri Kampus 5"
              />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger text-white">SENIN</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">
                  Basis Data<br />09.00-10.30 | H.3.4
                </li>
                <li class="list-group-item">
                  Dasar Pemrograman<br />13.00-15.00 | H.3.1
                </li>
              </ul>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger text-white">SELASA</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">
                  Pemrograman Berbasis Web<br />08.00-09.30 | D.2.A
                </li>
                <li class="list-group-item">
                  Basis Data<br />14.00-16.00 | D.3.M
                </li>
              </ul>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger text-white">RABU</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">
                  Rekayasa Perangkat Lunak<br />10.00-12.00 | D.2.A
                </li>
                <li class="list-group-item">
                  Pemrograman Berbasis Web<br />13.30-15.00 | D.2.A
                </li>
              </ul>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger text-white">KAMIS</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">
                  Pengantar Teknologi Informasi<br />08.00-10.00 | D.3.N
                </li>
                <li class="list-group-item">
                  Praktikum Pemrograman Berbasis Web<br />11.00-13.00 | Lab 1
                </li>
              </ul>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger text-white">JUMAT</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">
                  Data Mining<br />09.00-11.00 | G.2.3
                </li>
                <li class="list-group-item">
                  Informasi Berbasis Web<br />13.00-15.00 | G.2.4
                </li>
              </ul>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger text-white">SABTU</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">FREE</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about me begin -->
    <section id="aboutme" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <div class="d-sm-flex align-items-center justify-content-center">
          <div class="p-3">
            <img
              src="img/profil.jpg"
              class="rounded-circle border shadow"
              width="300"
              alt="Foto Profil"
            />
          </div>
          <div class="p-md-5 text-sm-start">
            <h3 class="lead">A11.2025.16251</h3>
            <h1 class="fw-bold">Andhika Hisyam M Rafi</h1>
            Program Studi Teknik Informatika<br />
            <a
              href="https://dinus.ac.id/"
              target="_blank"
              class="fw-bold text-decoration-none"
              >Universitas Dian Nuswantoro</a
            >
          </div>
        </div>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer id="footer" class="text-center p-5">
      <div>
        <a href="https://instagram.com" target="_blank"
          ><i class="bi bi-instagram h2 p-2 text-dark"></i
        ></a>
        <a href="https://twitter.com" target="_blank"
          ><i class="bi bi-twitter h2 p-2 text-dark"></i
        ></a>
        <a href="https://whatsapp.com" target="_blank"
          ><i class="bi bi-whatsapp h2 p-2 text-dark"></i
        ></a>
      </div>
      <div>
        Andhika Hisyam M Rafi &copy; 2023
      </div>
    </footer>
    <!-- footer end -->

    <!-- Bootstrap 5.3.3 JS Bundle via CDN -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>

    <!-- Live Waktu Script -->
    <script type="text/javascript">
      window.setTimeout("tampilWaktu()", 1000);

      function tampilWaktu() {
        var waktu = new Date();
        var bulan = waktu.getMonth() + 1;

        setTimeout("tampilWaktu()", 1000);
        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          waktu.getHours() +
          ":" +
          waktu.getMinutes() +
          ":" +
          waktu.getSeconds();
      }
    </script>

    <!-- Theme Switcher JavaScript (Manipulasi CSS) -->
    <script>
      // Ambil elemen tombol berdasarkan ID
      const darkBtn = document.getElementById("dark");
      const lightBtn = document.getElementById("light");

      // Tombol Dark: Mengubah warna background menjadi gelap dan teks menjadi terang
      darkBtn.onclick = function () {
        document.body.style.backgroundColor = "#212529";
        document.body.style.color = "#f8f9fa";
        document.documentElement.setAttribute("data-bs-theme", "dark");
      };

      // Tombol Light: Mengembalikan ke tema default (background terang dan teks gelap)
      lightBtn.onclick = function () {
        document.body.style.backgroundColor = "#ffffff";
        document.body.style.color = "#212529";
        document.documentElement.setAttribute("data-bs-theme", "light");
      };
    </script>
  </body>
</html>
