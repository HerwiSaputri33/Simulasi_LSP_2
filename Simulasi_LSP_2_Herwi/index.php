<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hewi Travel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .carousel-item {
    height: 420px;
    }
    .carousel-item img {
        object-fit: cover;
        height: 100%;
    }
    .produk-card img {
    height: 350px;
    object-fit: cover;
    }
    iframe{
      width:100%;
      height:480px;
      border-radius:26px;
      border:none;
      box-shadow:0 20px 40px rgba(0,0,0,.3)
    }
    section{padding:100px 80px}
    h2{font-size:36px;margin-bottom:50px}
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary bg-gradient fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Hewi Travel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="#harga">Daftar Harga</a></li>
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- hero -->
<div id="carouselBioskop" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/travel.jpg" class="d-block w-100">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h1 class="fw-bold">Nikmati Liburanmu</h1>
                <p class="fs-5 mb-3">Liburan dengan aman dan nyaman hanya di Hewi Travel</p>
                <a href="#produk" class="btn btn-lg btn-primary fw-semibold">
                    Lihat Paket
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Paket -->
<section id="produk" class="py-5">
  <div class="container">
    <h2 class="text-center mb-5">Paket Wisata</h2>

    <div class="row g-4 produk-card">

      <!-- Bali -->
      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="img/bali.jpg" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Bali</h5>
            <p class="fw-bold">Rp 600.000 / hari</p>
            <a href="pesan.php?wisata=bali" class="btn btn-primary">Pesan</a>
          </div>
        </div>
      </div>

      <!-- Lombok -->
      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="img/lombok.jpg" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Lombok</h5>
            <p class="fw-bold">Rp 450.000 / hari</p>
            <a href="pesan.php?wisata=lombok" class="btn btn-primary">Pesan</a>
          </div>
        </div>
      </div>

      <!-- Raja Ampat -->
      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="img/raja_ampat.jpg" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Raja Ampat</h5>
            <p class="fw-bold">Rp 500.000 / hari</p>
            <a href="pesan.php?wisata=raja ampat" class="btn btn-primary">Pesan</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Video -->
<section id="video">
  <h2 class=" d-flex flex-column justify-content-center align-items-center h-100">Suasana Perjalanan</h2>
  <iframe width="560" height="315" src="https://www.youtube.com/embed/uo0LgCXljYg?si=Z6vONzpEHeVJc_8f" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</section>


<!-- Daftar Harga -->
<section id="harga" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Daftar Harga</h2>

    <table class="table table-bordered table-striped text-center">
      <thead class="table-primary">
        <tr>
          <th>Jenis Paket</th>
          <th>Harga Paket</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Bali</td>
          <td>Rp 600.000</td>
        </tr>
        <tr>
          <td>Lombok</td>
          <td>Rp 450.000</td>
        </tr>
        <tr>
          <td>Raja Ampat</td>
          <td>Rp 500.000</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<!-- Tentang Kami -->
<section id="tentang" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Tentang Kami</h2>

    <div class="text-center">
      <p>
        <b>Hewi Travel</b> adalah tempat dimana anda bisa berlibur dengan aman dan nyaman 
        <b>Jl. Sungai Andai No. 12, Banjarmasin</b>.
      </p>
      <p>
        Kami menyediakan layanan paket wisata untuk anda berlibur.
      </p>
      <p>
        0812-3456-7890 <br>
        hewitravel@gmail.com
      </p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-primary text-white text-center py-3">
  2026 Hewi Travel
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>