<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Geemesin Handmade Hairpin</title>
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
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">Geemesin</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="#about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#products">Products</a>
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

<!-- Featured Products -->
<section class="section bg-soft featured-products">
  <div class="container text-center">
    <h2 class="section-title mb-4">GEEMESIN PRODUCT!</h2>

    <div class="row justify-content-center g-4">

      <!-- Product 1 -->
      <div class="col-md-4">
        <div class="card product-card h-100">
          <img src="{{ asset('assets/img/key.jpeg') }}" class="card-img-top">
          <div class="card-body text-center">
            <h5>Daily Hairpin</h5>
            <p class="price">Rp25.000</p>
            <p class="small">
              Hairpin simple untuk daily outfit.
            </p>
            <a href="{{ url('/order') }}?product=Daily Hairpin" class="btn btn-outline">
              Pesan Sekarang
            </a>
          </div>
        </div>
      </div>

      <!-- Product 2 -->
      <div class="col-md-4">
        <div class="product-card p-3 bg-white">
          <div class="product-img placeholder-custom">?</div>
          <h5 class="mt-3 fw-bold">Custom Your Choice!</h5>
          <p class="price">10k / pcs</p>
          <a href="{{ url('/order') }}" class="btn btn-main btn-sm">
            Order
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Hero -->
<section class="hero">
  <div class="container text-center">
    <h1 class="hero-title">
      Handmade Accessories<br>With Love 🤍
    </h1>
    <p class="hero-text">
      Aksesoris handmade estetik yang bikin daily vibes kamu makin gemes!
    </p>
    <a href="{{ url('/order') }}" class="btn btn-main">
      Order Sekarang
    </a>
  </div>
</section>

<!-- About -->
<section id="about" class="section">
  <div class="container text-center">
    <h2 class="section-title">About Geemesin</h2>
    <p class="section-text">
      Geemesin adalah brand handmade aksesoris yang soft dan dibuat
      dengan penuh cinta untuk daily wear kamu.
    </p>
    <a href="{{ url('/about') }}" class="btn btn-main">
      About Geemesin
    </a>
  </div>
</section>

<!-- Products -->
<section id="products" class="section bg-soft">
  <div class="container text-center">
    <h2 class="section-title mb-3">Our Best Products</h2>
    <p class="section-text">
      Produk handmade favorit dari Geemesin.
    </p>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <div class="container text-center">
    <h2>Siap bikin outfit kamu makin gemes?</h2>
    <a href="{{ url('/order') }}" class="btn btn-main mt-3">
      Pesan Sekarang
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