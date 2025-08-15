<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Lawyer Hub</title>
    <link rel="website icon" type="png"
    href="/images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--   CSS link-->
    <link rel="stylesheet" href="/CSS/style.css">   
       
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




<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="section-title">About Our Law Firm</h1>
        <p class="lead px-5">Welcome to <strong>Lawyer Hub</strong> — where experience meets excellence. We are a prestigious law firm committed to delivering justice with professionalism, trust, and unwavering commitment.</p>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <div class="highlight-box">
                <h3>Our Legacy</h3>
                <p>With over 15 years of legal experience, our firm has established a reputation as a leader in Pakistan’s legal landscape. From high-stakes corporate litigation to individual criminal defense, we represent with strategy and strength.</p>
            </div>
            <div class="highlight-box">
                <h3>Our Vision</h3>
                <p>We aim to redefine legal representation — making quality legal counsel accessible, ethical, and client-focused across all domains of law.</p>
            </div>
        </div>
        <div class="col-md-6 text-center">
            <img src="/images/about-img.png" alt="Law Firm Team" 
            class="img-fluid rounded shadow-lg mb-4" style="height: 450px; object-fit: cover;">
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4">
            <div class="value-card">
                <h5 class="text-light">💼 Professionalism</h5>
                <p>We hold ourselves to the highest standards of legal ethics and excellence in every case we handle.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="value-card">
                <h5 class="text-light">🔒 Client Trust</h5>
                <p>Your privacy and trust are our top priorities. We build lifelong relationships, not just cases.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="value-card">
                <h5 class="text-light">⚖️ Smart Advocacy</h5>
                <p>We combine deep legal knowledge with real-world strategy to win complex legal battles.</p>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <h2 class="mb-4">Firm Achievements</h2>
    </div>
    <div class="row text-center mb-5">
        <div class="col-md-3">
            <div class="stat-box">
                <h2>1500+</h2>
                <p>Clients Served</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h2>9</h2>
                <p>Top-Ranked Lawyers</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h2>25+</h2>
                <p>Practice Areas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h2>98%</h2>
                <p>Success Rate</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <h2>We Don’t Just Represent You — We Fight For You.</h2>
        <p class="mt-3">Whether you're a multinational corporation or an individual seeking justice, our lawyers are ready to guide, represent, and protect your legal rights with dignity and strength.</p>
    </div>
</div>
<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5>About Lawyers Hub</h5>
                <p>Connecting clients with the best legal professionals since 2023.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="home">Home</a></li>
                    <li><a href="about">About Us</a></li>
                    <li><a href="lawyers">Our Lawyers</a></li>
                    <li><a href="contact">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact</h5>
                <p>
                    Email: info@lawyershubb.com<br />
                    Phone: +92 300 1234567<br />
                    Address: 123 Legal St, Karachi, Pakistan
                </p>
            </div>
        </div>
        <hr />
        <p class="text-center mb-0">&copy; 2025 Lawyers Hub. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>