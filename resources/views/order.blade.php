<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Order | Geemesin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="order-page">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-pink fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">
      Geemesin
    </a>
  </div>
</nav>

<!-- Header -->
<section class="hero">
  <div class="container text-center">
    <h1 class="hero-title">Order Produk</h1>
    <p class="hero-text">
      Isi form di bawah dan pesanan kamu langsung kami proses 💕
    </p>
  </div>
</section>

<!-- Order Form -->
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card order-card p-4">
          <form id="orderForm">

            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" id="name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Produk</label>
              <input type="text" id="productInput" class="form-control" readonly>
            </div>

            <div class="mb-3">
              <label class="form-label">Jumlah</label>
              <input type="number" id="qty" class="form-control" min="1" value="1">
            </div>

            <div class="mb-3">
              <label class="form-label">Alamat Pengiriman</label>
              <textarea id="address" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn btn-main w-100">
              Kirim ke WhatsApp
            </button>

          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
  <div class="container">
    <p class="mb-0">© 2026 Geemesin Handmade</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('assets/js/order.js') }}"></script>

</body>
</html>