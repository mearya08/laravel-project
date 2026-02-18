<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Green Valley</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
  <div class="container-fluid">

    <!--logo -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{ asset('images/lg.png') }}" alt="Logo" style="height:40px; margin-right:8px;">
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

<!--BANNER-->
<section class="contact-header">
    <h1>Contact Us</h1>    
  </section>

<!-- CONTACT INFO WITH ICONS -->
<section class="contact-info-grid">
  <div class="info-box">
    <i class="bi bi-telephone-fill contact-icon"></i>
    <h3>Phone</h3>
    <p>+91 98765 43210</p>
  </div>

  <div class="info-box">
    <i class="bi bi-envelope-fill contact-icon"></i>
    <h3>Email</h3>
    <p>support@greenvalley.com</p>
  </div>

  <div class="info-box">
    <i class="bi bi-geo-alt-fill contact-icon"></i>
    <h3>Location</h3>
    <p>Green Valley Resort, Kerala</p>
  </div>
</section>


<section class="form-map-section">
  <div class="row-container">

    <!--FORM -->
      <div class="contact-form-wrapper">
      <h2>Send us a Message</h2>

      <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
        @csrf

        <input type="text" name="name" placeholder="Your Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email Address" required>

        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>

        <button type="submit" class="btn-send">
          Send Message
        </button>
      </form>
    </div>

    <!-- MAP -->
    <div class="map-wrapper">
      <h2><center>Find Us</center></h2>

      <div class="map-container">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3913.201328748476!2d75.78178787355913!3d11.24659515034844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba659052a5edf35%3A0xb4c484cffee7ad16!2sZONEMAC%20JOB%20CONSULTANCY%20%26%20PLACEMENTS%20CALICUT!5e0!3m2!1sen!2sin!4v1763640419802!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>
</section>


<!-- Footer -->
<footer id="contact" class="footer text-light pt-5 pb-4">
  <div class="container text-md-left">
    <div class="row text-md-left">

      <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="footer-title mb-4">Green Valley Resort</h5>
        <p>
          Green Valley offers a serene escape 
          into nature with luxurious comfort, warm hospitality, and 
          unforgettable experiences that rejuvenate your soul.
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
@if(session('success'))
    <script>
      alert("{{ session('success') }}");
    </script>
@endif
</body>
</html>


