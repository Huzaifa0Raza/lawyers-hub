<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create Lawyer Profile - Lawyers®</title>
  <link rel="website icon" type="png"
    href="/images/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="/CSS/style.css" />
</head>
<body>


<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">

        <a class="navbar-brand d-flex align-items-center me-auto" href="{{ url('home') }}">
            <div class="logo" style="width: 120px; height: auto;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 100%; height: auto;" />
            </div>
        </a>

        <div class="collapse navbar-collapse justify-content-center mt-3.5" id="navbarNav">
            <ul class="navbar-nav text-center">
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ url('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ url('about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ url('lawyers') }}">Our Lawyers</a></li>
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>

        <div class="d-flex align-items-center">
            <a class="btn btn-brown-outline btn-sm py-2 px-4 me-2" href="{{ url('login') }}">Login</a>
            <a class="btn btn-brown btn-sm py-2 px-4" href="{{ url('register') }}">Register</a>
        </div>

        <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    </div>
</nav>

<header class="hero-section text-center py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0 text-lg-start">
        <h1 class="display-4 fw-bold mb-3">Welcome, Lawyer</h1>
        <p class="lead mb-4">
          As a lawyer, your expertise deserves to reach the right clients. By creating your profile on our platform, 
          you make it easier for people to find and connect with you based on your specialization. 
          Expand your presence, manage appointments effortlessly, and build trust with potential clients — all in one place.
        </p>
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-start">
          <a href="register" class="btn btn-client btn-lg px-4">Register Now</a>
          <a href="register" class="btn btn-lawyer btn-lg px-4">Create my profile</a>
        </div>
      </div>

      <div class="col-lg-6 text-center border-radius: 15px">
      <img src="/images/lawyer-img.png" alt="Legal Illustration"class="img-fluid"
      style="max-width: 100%; height: 500px; border-radius: 15px;" />
      </div>
    </div>
  </div>
</header>


<!-- Form Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Create Your Lawyer Profile</h2>
    <form class="p-4 bg-white shadow rounded" action="/submit-profile" method="POST">
      <div class="row g-3">
        <!-- Personal Info -->
        <div class="col-md-6">
          <label for="fullName" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="fullName" name="fullName" required />
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="email" name="email" required />
        </div>

        <div class="col-md-6">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="tel" class="form-control" id="phone" name="phone" required />
        </div>

        <!-- Specialization -->
        <div class="col-md-6">
          <label for="specialization" class="form-label">Area of Specialization</label>
          <select class="form-select" id="specialization" name="specialization" required>
            <option selected disabled>Choose...</option>
            <option>Family Law</option>
            <option>Criminal Defense</option>
            <option>Corporate Law</option>
            <option>Real Estate</option>
            <option>Civil Litigation</option>
          </select>
        </div>

        <!-- Experience -->
        <div class="col-md-6">
          <label for="experience" class="form-label">Years of Experience</label>
          <input type="number" class="form-control" id="experience" name="experience" min="0" required />
        </div>

        <div class="col-md-6">
          <label for="city" class="form-label">City</label>
          <select class="form-select" id="city" name="city" required>
            <option selected disabled>Choose...</option>
            <option>Karachi</option>
            <option>Lahore</option>
            <option>Islamabad</option>
          </select>
        </div>

        <!-- Profile Description -->
        <div class="col-12">
          <label for="bio" class="form-label">Brief Bio</label>
          <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Tell us about your background, expertise, and what clients can expect." required></textarea>
        </div>

        <!-- Upload Photo -->
        <div class="col-md-6">
          <label for="photo" class="form-label">Profile Photo</label>
          <input type="file" class="form-control" id="photo" name="photo" accept="image/*" />
        </div>

        <!-- Submit -->
        <div class="col-12 text-center">
          <button type="submit" class="btn btn-primary btn-lg mt-3">Create Profile</button>
        </div>
      </div>
    </form>
  </div>
</section>

<!-- Footer -->
<footer class="footer bg-white mt-5 py-4 border-top">
  <div class="container text-center text-dark">
    <p class="mb-0">&copy; 2025 Lawyers®. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
