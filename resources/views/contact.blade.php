<!doctype html>
<html lang="en">
<head>
    <title>Contact Us - Lawyers®</title>
    <link rel="website icon" type="png"
    href="/images/logo.png">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid" style="max-width: 130px;" />
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ url('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ url('about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link nav-brown" href="{{ url('lawyers') }}">Our Lawyers</a></li>
                <li class="nav-item"><a class="nav-link nav-brown active" href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>

        <div class="d-flex">
            <a class="btn btn-brown-outline btn-sm me-2" href="{{ url('login') }}">Login</a>
            <a class="btn btn-brown btn-sm" href="{{ url('register') }}">Register</a>
        </div>
    </div>
</nav>

<!-- Contact Section -->
<section class="contact-section py-5">
    <div class="container">
        <h2 class="text-center text-brown mb-3">📬 Contact Us</h2>
        <p class="lead text-center text-muted mb-5">
            Have questions or need help? Fill out the form below and we'll get back to you.
        </p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="{{ route('contact.submit') }}" method="POST" class="shadow-sm p-4 rounded bg-light">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="contactName" class="form-label fw-bold">Full Name *</label>
                            <input type="text" class="form-control" id="contactName" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contactEmail" class="form-label fw-bold">Email Address *</label>
                            <input type="email" class="form-control" id="contactEmail" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contactPhone" class="form-label fw-bold">Phone Number</label>
                            <input type="tel" class="form-control" id="contactPhone" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label for="contactSubject" class="form-label fw-bold">Subject</label>
                            <input type="text" class="form-control" id="contactSubject" name="subject">
                        </div>
                        <div class="col-12">
                            <label for="contactMessage" class="form-label fw-bold">Your Message *</label>
                            <textarea class="form-control" id="contactMessage" name="message" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-brown btn-lg px-5">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer py-4 bg-dark text-light">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5 class="text-gold">About Lawyers Hub</h5>
                <p>Connecting clients with the best legal professionals since 2023.</p>
            </div>
            <div class="col-md-4">
                <h5 class="text-gold">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="home" class="text-light">Home</a></li>
                    <li><a href="about" class="text-light">About Us</a></li>
                    <li><a href="lawyers" class="text-light">Our Lawyers</a></li>
                    <li><a href="contact" class="text-light">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-gold">Contact</h5>
                <p>Email: info@lawyershubb.com<br>
                   Phone: +92 300 1234567<br>
                   Address: 123 Legal St, Karachi, Pakistan
                </p>
            </div>
        </div>
        <hr class="border-light" />
        <p class="text-center mb-0">&copy; 2025 Lawyers Hub. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>