<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>About Us | Geemesin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-pink fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">Geemesin</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-order ms-2" href="{{ url('/order') }}">
            Order
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Header About -->
<section class="hero">
  <div class="container text-center">
    <h1 class="hero-title">About Geemesin</h1>
    <p class="hero-text">
      Handmade with love, made to make you feel pretty.
    </p>
  </div>
</section>

<!-- Story -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">Our Story</h2>
    <p class="section-text mt-4">
      Geemesin lahir dari kecintaan terhadap hal-hal kecil yang bisa bikin
      hari terasa lebih menyenangkan. Kami percaya bahwa aksesoris sederhana
      seperti hairpin bisa memberikan sentuhan manis pada penampilan sehari-hari.
    </p>
    <p class="section-text">
      Setiap produk Geemesin dibuat secara handmade dengan perhatian pada detail,
      pemilihan warna yang soft, dan desain yang timeless agar bisa dipakai kapan saja.
    </p>
  </div>
</section>

<!-- Vision -->
<section class="section bg-soft">
  <div class="container">
    <h2 class="section-title text-center">Vision & Mission</h2>

    <div class="row mt-4">
      <div class="col-md-6">
        <h5 class="fw-bold">Our Vision</h5>
        <p>
          Menjadi brand handmade aksesoris lokal yang menghadirkan produk
          estetik, berkualitas, dan penuh makna bagi setiap penggunanya.
        </p>
      </div>

      <div class="col-md-6">
        <h5 class="fw-bold">Our Mission</h5>
        <ul>
          <li>Membuat produk handmade dengan kualitas terbaik</li>
          <li>Menghadirkan desain soft dan feminine</li>
          <li>Memberikan pengalaman belanja yang nyaman</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">Why Geemesin?</h2>

    <div class="row text-center mt-4">
      <div class="col-md-4">
        <h5>Handmade</h5>
        <p>Setiap produk dibuat satu per satu dengan penuh ketelitian.</p>
      </div>
      <div class="col-md-4">
        <h5>Soft Design</h5>
        <p>Warna pastel dan desain simple yang cocok untuk daily wear.</p>
      </div>
      <div class="col-md-4">
        <h5>Made with Love</h5>
        <p>Bukan sekadar produk, tapi hasil dari passion dan cinta.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <div class="container text-center">
    <h2>Temukan aksesoris favoritmu di Geemesin</h2>
    <a href="{{ url('/order') }}" class="btn btn-main mt-3">
      Order Sekarang
    </a>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <p>© 2026 Geemesin Handmade</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>