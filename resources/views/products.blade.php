<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Products | Geemesin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="products-page">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-pink fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">Geemesin</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/about') }}">About</a>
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

<!-- Header -->
<section class="hero">
    <div class="container text-center">
        <h1 class="hero-title">Our Products</h1>
        <p class="hero-text">
            Handmade hairpin dengan desain soft & estetik.
        </p>
    </div>
</section>

<!-- Products -->
<section class="section">
    <div class="container">
        <div class="row g-4">

            <!-- Product 1 -->
            <div class="col-md-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('assets/img/product1.jpg') }}" 
                         class="card-img-top" 
                         alt="Daily Hairpin">

                    <div class="card-body text-center">
                        <h5>Daily Hairpin</h5>
                        <p class="price">Rp25.000</p>
                        <p class="small">
                            Hairpin simple untuk daily outfit.
                        </p>

                        <a href="{{ url('/order?product=Daily%20Hairpin') }}" 
                           class="btn btn-outline">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-md-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('assets/img/product2.jpg') }}" 
                         class="card-img-top" 
                         alt="Flower Hairpin">

                    <div class="card-body text-center">
                        <h5>Flower Hairpin</h5>
                        <p class="price">Rp30.000</p>
                        <p class="small">
                            Sentuhan floral yang manis & feminine.
                        </p>

                        <a href="{{ url('/order?product=Flower%20Hairpin') }}" 
                           class="btn btn-outline">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-md-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('assets/img/product3.jpg') }}" 
                         class="card-img-top" 
                         alt="Pastel Set">

                    <div class="card-body text-center">
                        <h5>Pastel Set</h5>
                        <p class="price">Rp45.000</p>
                        <p class="small">
                            Paket hairpin pastel untuk koleksi.
                        </p>

                        <a href="{{ url('/order?product=Pastel%20Set') }}" 
                           class="btn btn-outline">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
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
<footer class="footer text-center">
    <div class="container">
        <p class="mb-0">© 2026 Geemesin Handmade</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>