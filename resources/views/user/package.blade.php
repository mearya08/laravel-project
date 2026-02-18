<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Green Valley</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/package.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
    <h1>Exclusive Suits</h1>    
</section>


<!-- PACKAGES GRID -->
<section id="packages" class="py-5 bg-light">
  <div class="container">

    <!-- SEARCH BAR (LEFT, ABOVE CARDS) -->
    <div class="row mb-4">
      <div class="col-md-4">
        <form method="GET" action="{{ route('packages') }}">
          <div class="input-group">
            <input
              type="text"
              name="search"
              class="form-control"
              placeholder="Search packages..."
              value="{{ request('search') }}"
              style="padding-top: 0.5rem; border-radius: 0.375rem; padding-bottom: 0.5rem;"
            > &nbsp; &nbsp;
            <button class="search-input" 
              type="submit" 
              style="padding-top: 0.5rem; 
                padding-bottom: 0.5rem; 
                padding-left: 1rem; 
                padding-right: 1rem; 
                border-radius: 0.375rem;
                background: #ba7042;">
              <i class="bi bi-search" style="color: white;"></i>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- PACKAGES CARDS -->
    <div class="row">

      @if($packages->count() > 0)
        @foreach($packages as $package)
          <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm" style="background:#fffdf4;">

              <img src="{{ asset($package->img_name) }}"
                   class="card-img-top"
                   alt="Package Image">

              <div class="card-body">
                <h5 class="card-title">{{ $package->package_name }}</h5>

                <p class="card-text">
                  <strong>Price:</strong> ₹{{ $package->price }}<br>
                  <strong>Days:</strong> {{ $package->days }}<br>
                  <strong>Offer:</strong> {{ $package->offer }}
                </p>
              </div>

            </div>
          </div>
        @endforeach
      @else
        <div class="col-12 text-center">
          <p>No packages found.</p>
        </div>
      @endif

    </div>
  </div>
</section>


<!-- BOOKING FORM -->
<section class="py-5" style="background: url('{{ asset('/images/blur.jpg') }}') no-repeat center; background-size: cover;">

  <div class="container">

    <h2 class="text-center mb-4" style="color:#1b593e;">
      Book Your Stay
    </h2>

    <div class="row justify-content-center">
      <div class="col-md-8">

        <form action="{{ route('packages.book') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label>Select Package</label>
            <select class="form-select" name="package_name" required>
              <option value="" disabled selected>Choose a package</option>
              @foreach($packages as $package)
                <option value="{{ $package->package_name }}">
                  {{ $package->package_name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label>Your Name</label>
            <input type="text" class="form-control" name="username" required>
          </div>

          <div class="mb-3">
            <label>Phone Number</label>
            <input type="text" class="form-control" name="phone" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>

          <div class="mb-3">
            <label>Number of Rooms</label>
            <input type="number" class="form-control" name="no_of_rooms" min="1" required>
          </div>

          <div class="mb-3">
            <label>Check-in Date</label>
            <input type="date" class="form-control" name="check_in" required>
          </div>

          <div class="mb-3">
            <label>Check-out Date</label>
            <input type="date" class="form-control" name="check_out" required>
          </div>

          <button type="submit" class="btn w-30 mt-3">
            Book Now
          </button>

        </form>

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

@if(session('error'))
  <script>
    alert("{{ session('error') }}");
  </script>
@endif

@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

</body>
</html>


