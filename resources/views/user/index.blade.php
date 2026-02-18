<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Green Valley</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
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


<!-- Carousel-->
<section id="home" class="mt-3 mb-5">
  <div id="resortCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      
      <div class="carousel-item active position-relative">
        <img src="{{ asset('images/paradise.jpg') }}" class="d-block w-100 overlay-img" alt="Resort Image 1">
        <div class="carousel-text">
          <h3>Escape to Luxury, Embrace Serenity</h3>
        </div>
      </div>
     
      <div class="carousel-item position-relative">
        <img src="{{ asset('images/hm.jpg') }}" class="d-block w-100 overlay-img" alt="Resort Image 2">
        <div class="carousel-text">
          <h3>Create Memories That Last Forever</h3>
        </div>
      </div>
     
      <div class="carousel-item position-relative">
        <img src="{{ asset('images/window.jpg') }}" class="d-block w-100 overlay-img" alt="Resort Image 3">
        <div class="carousel-text">
          <h3>Luxury, Comfort, and Adventure Await</h3>
        </div>
      </div>
     
      <div class="carousel-item position-relative">
        <img src="{{ asset('images/cottages.jpg') }}" class="d-block w-100 overlay-img" alt="Resort Image 4">
        <div class="carousel-text">
          <h3>Where Nature Meets Comfort</h3>
        </div>
      </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#resortCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#resortCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>


<!-- overview -->
<section id="about" class="py-5" style="background-color: #fff8f2;">
  <div class="container">
    <div class="row align-items-center">
     
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="{{ asset('images/GR.png') }}" alt="Green Valley Resort" class="img-fluid rounded shadow-sm">
      </div>
     
      <div class="col-md-6">
        <h2 class="fw-bold text-brown mb-3" style="font-family: 'Playfair Display', serif;">Overview</h2>
        <p class="text-dark mb-3" style="font-size: 1.1rem; line-height: 1.6;">
          Nestled in the heart of nature, Green Valley Resort offers a serene escape with luxury accommodations, fine dining, and personalized experiences. Our mission is to provide guests with unforgettable moments in a peaceful and elegant environment.
        </p>
        <p class="text-dark" style="font-size: 1.1rem; line-height: 1.6;">
          From our cozy rooms to our scenic views and exclusive amenities, every detail is designed to ensure comfort, relaxation, and memorable stays. Come and experience the perfect blend of nature and luxury at Green Valley Resort.
        </p>
        <a href="" class="btn btn-brown mt-3">Explore Packages</a>
      </div>

    </div>
  </div>
</section>


  <!-- Grid-->
<section id="accommodation" class="container mb-5">
  <!-- First Row -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('images/pooll.jpg') }}" class="card-img-top" alt="Pool">
        <div class="card-body">
          <h5 class="card-title">Swim in Nature</h5>
          <p class="card-text">A midsummer night’s dream – enjoy the resort's king-size gorgeous pool!</p>
        </div>
      </div>
    </div>  

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('images/sinshine.jpg') }}" class="card-img-top" alt="Lobby">
        <div class="card-body">
          <h5 class="card-title">Lobby of Misty Mount</h5>
          <p class="card-text">Home away from home with a charming lobby in cottage!</p>
        </div>
      </div>
    </div> 

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('images/dinning.jpg') }}" class="card-img-top" alt="Dining">
        <div class="card-body">
          <h5 class="card-title">The Great Dining</h5>
          <p class="card-text">Indulge in different cuisines and enjoy your holiday!</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Second Row -->
  <div class="row">
    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('images/spa.jpg') }}" class="card-img-top" alt="Spa">
        <div class="card-body">
          <h5 class="card-title">Luxury Spa</h5>
          <p class="card-text">Relax and rejuvenate with our signature spa therapies amidst nature.</p>
        </div>
      </div>
    </div> 

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('images/garden.jpg') }}" class="card-img-top" alt="Garden">
        <div class="card-body">
          <h5 class="card-title">Green Garden</h5>
          <p class="card-text">Stroll through lush greenery and enjoy the calm, peaceful surroundings.</p>
        </div>
      </div>
    </div> 

    <div class="col-md-4">
      <div class="card">
        <img src="{{ asset('images/cottage.jpg') }}" class="card-img-top" alt="Cottage">
        <div class="card-body">
          <h5 class="card-title">Private Cottages</h5>
          <p class="card-text">Stay in cozy cottages that blend modern comfort with natural charm.</p>
        </div>
      </div>
    </div>
  </div> 
</section>

<!--Amenities-->
<section id="amenities" class="container my-5">
  <div class="row">
    <div class="col-md-6 mb-4">
      <h2 class="section-title">AMENITIES</h2>
      <p class="section-text">
        Our luxury cottages are fully equipped with all amenities to make your stay pleasant and comfortable. 
        These rooms come with a non-alcoholic mini bar on a chargeable basis, LCD television with satellite channels, 
        free Wi-Fi, and comfortable lounge chairs in a private balcony — perfect for a lazy holiday!
      </p>
      <p class="section-text">
        At Green Valley, every detail is designed to provide you a truly rejuvenating experience. 
        Wake up to the sound of birds, enjoy your morning coffee with a breathtaking view of the valley, 
        and unwind in our thoughtfully designed interiors that blend luxury with nature.        
      </p>
    </div>

    <div class="col-md-6">
      <div class="amenities-list">
        <div class="row">
          <div class="col-sm-6 mb-3">
            <h5>Bed</h5>
            <p>Plush king-sized bed with ergonomic mattress</p>
          </div>
          <div class="col-sm-6 mb-3">
            <h5>Connectivity</h5>
            <p>Free 24-hour Wi-Fi during stay</p>
          </div>
          <div class="col-sm-6 mb-3">
            <h5>Refreshment</h5>
            <p>Chargeable non-alcoholic mini bar, replenished once a day</p>
          </div>
          <div class="col-sm-6 mb-3">
            <h5>Entertainment</h5>
            <p>32” LCD TV with satellite channels</p>
          </div>
          <div class="col-sm-6 mb-3">
            <h5>Recreation</h5>
            <ul>
              <li>Chess board on a marble coffee table</li>
              <li>Recliner sofa on the private sundeck</li>
            </ul>
          </div>
          <div class="col-sm-6 mb-3">
            <h5>... And More</h5>
            <ul>
              <li>Telephone</li>
              <li>Electronic safe</li>
              <li>Air conditioning</li>
              <li>Coffee and tea maker</li>
              <li>Rain shower</li>
              <li>Organic shower supplies</li>
              <li>Hair dryer</li>
              <li>Electric golf car on call</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--Status Grid-->
<section class="resort-stats py-5" style="background-color: #fbfbfb;">
  <div class="container">
    <div class="row text-center">

      <!-- Guests Served -->
      <div class="col-6 col-md-3 mb-4">
        <div class="card shadow-sm border-0 zoom" style="background-color: #f5f0eb; border-radius: 15px;">
          <div class="card-body">
            <h2 class="fw-bold text-brown">5K+</h2>
            <p class="mb-0 text-dark">Guests Served</p>
          </div>
        </div>
      </div>

      <!-- Rooms Available -->
      <div class="col-6 col-md-3 mb-4">
        <div class="card shadow-sm border-0 zoom" style="background-color: #f5f0eb; border-radius: 15px;">
          <div class="card-body">
            <h2 class="fw-bold text-brown">120+</h2>
            <p class="mb-0 text-dark">Rooms Available</p>
          </div>
        </div>
      </div>

      <!-- Happy Visitors -->
      <div class="col-6 col-md-3 mb-4">
        <div class="card shadow-sm border-0 zoom" style="background-color: #f5f0eb; border-radius: 15px;">
          <div class="card-body">
            <h2 class="fw-bold text-brown">10K+</h2>
            <p class="mb-0 text-dark">Happy Visitors</p>
          </div>
        </div>
      </div>

      <!-- Dining Options -->
      <div class="col-6 col-md-3 mb-4">
        <div class="card shadow-sm border-0 zoom" style="background-color: #f5f0eb; border-radius: 15px;">
          <div class="card-body">
            <h2 class="fw-bold text-brown">15+</h2>
            <p class="mb-0 text-dark">Dining Options</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!--Blogs-->
<section id="testimonials" class="blog-testimonials">
  <h2 class="section-title">Guest Testimonials</h2>
  <div class="testimonial-container">
    <div class="progress-bar"></div>
    <div class="fa-quote-right fa-quote"></div>
    <div class="fa-quote-left fa-quote"></div>
    <p class="testimonial">Welcome to our resort! Enjoy a wonderful stay with peace and comfort.</p>
    <div class="user">
      <img src="https://randomuser.me/api/portraits/women/46.jpg" alt="user" class="user-image">
      <div class="user-details">
        <h4 class="username">Lola Smith</h4>
        <p class="place">Kochi</p>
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

  <script src="{{ asset('js/script.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


