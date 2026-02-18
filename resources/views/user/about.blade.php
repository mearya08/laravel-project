<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Green Valley</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/about.css') }}">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="weines/lg.png" alt="Logo" style="height:40px; margin-right:8px;">
      <span class="fw-bold brand-text">Green Valley</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('packages') }}">Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
      </ul>
    </div>

  </div>
</nav>

<!-- BANNER -->
<section class="contact-header">
  <h1>About Us</h1>
</section>

<!-- ABOUT-->
<section class="py-5" style="background:#f8f9fa;">
  <div class="container d-flex flex-column flex-md-row align-items-center">

    <div class="me-md-4 mb-4 mb-md-0" style="flex:1;">
      <img src="{{ asset('images/resort.png') }}" class="img-fluid rounded shadow" alt="About Us">
    </div>

    <div style="flex:1;">

      <p style="text-align:justify;">
        Welcome to <b>Green Valley Resort</b> — your peaceful escape surrounded by natural 
        beauty, cool breezes, and lush greenery. We believe that every moment spent here 
        should feel warm, cozy, and refreshing. Nestled in the heart of nature, Green Valley Resort offers a serene escape with luxury accommodations, fine dining, and personalized experiences. Our mission is to provide guests with unforgettable moments in a peaceful and elegant environment.
        From our cozy rooms to our scenic views and exclusive amenities, every detail is designed to ensure comfort, relaxation, and memorable stays. Come and experience the perfect blend of nature and luxury at Green Valley Resort.


      </p>

      <p style="text-align:justify;">
        At Green Valley, we offer a calm environment where families, couples, and travelers 
        can relax and experience nature’s comfort. Our cottages, outdoor spaces, and 
        hospitality are designed to give you a quiet retreat from busy life.
      </p>
    </div>

  </div>
</section>



<section class="border-section section-gap-small">
  <h2>Why Choose Us</h2>
  <p>At Green Valley Resort, simplicity and elegance guide everything. Our environment brings instant calmness.
  We aim to offer a natural retreat where luxury feels effortless and rejuvenating.</p>
</section>


<!-- Footer -->
<footer id="contact" class="footer text-light pt-5 pb-4">
  <div class="container text-md-left">
    <div class="row text-md-left">

      <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="footer-title mb-4">Green Valley Resort</h5>
        <p>
          Green Valley offers a serene escape into nature with luxurious comfort, warm hospitality, and unforgettable experiences.
        </p>
      </div>

      <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
        <h5 class="footer-title mb-4">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('packages') }}">Packages</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('gallery') }}">Gallery</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>

      <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="footer-title mb-4">Popular Amenities</h5>
        <ul class="list-unstyled">
          <li>Free Wi-Fi</li>
          <li>Private Balcony</li>
          <li>Rain Shower</li>
          <li>Mini Bar</li>
          <li>24/7 Room Service</li>
        </ul>
      </div>

      <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
        <h5 class="footer-title mb-4">Contact Us</h5>
        <p><i class="bi bi-telephone-fill"></i> +91 223 334 2234</p>
        <p><i class="bi bi-envelope-fill"></i> info@greenvalleyresort.com</p>
        <p><i class="bi bi-geo-alt-fill"></i> Green Valley Road, Munnar, Kerala</p>
        <div class="social-links mt-3">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-twitter"></i></a>
          <a href="#"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

    </div>
    <hr class="mb-4 mt-4" />
    <div class="row align-items-center text-center">
      <div class="col-12">
        <p class="mb-0">© 2025 Green Valley Resort | All Rights Reserved</p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
