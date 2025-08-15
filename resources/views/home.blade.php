@extends('layouts.app')

<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>LAWYERS_HUB</title>
<link rel="website icon" type="png"
    href="/images/logo.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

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
            <a class="btn btn-brown btn-sm py-2 px-4" href="{{route('register')}}">Register</a>
        </div>

        <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    </div>
</nav>

<!-- Hero Section -->
<header class="hero-section text-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Start Your Legal Journey</h1>
                <p class="lead mb-4">
                Today everyone need legal services for some or the other reason. It is very difficult to find lawyers with respective specialization.
                 Getting appointment is also very difficult. 
                <br> There is a need to have a website for doing all this.
                </p>
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="add-client" class="btn btn-client btn-lg px-4">👤 I am a Client</a>
                <a href="add-lawyer" class="btn btn-lawyer btn-lg px-4">⚖️ I am a Lawyer</a>
                </div>
            </div>
            <div class="col-lg-6">
            <img src="/images/home-img.png" alt="Legal Illustration"
                class="hero-img-overlap d-none d-lg-block"
                style="height: 610px; width: 780px;" />
            </div>
        </div>
    </div>
</header>

<!-- Search Section -->
<section class="search-section py-5">
    <div class="container">
        <h2 class="text-center section-heading mb-4">Find Your Legal Expert</h2>
        <p class="text-center section-subheading mb-5">
            Easily connect with verified lawyers specializing in your needs.
        </p>
                    
                    <form action="{{ route('lawyers') }}" method="GET">
    <div class="row g-3">
        <div class="col-md-4">
            <input
                type="text"
                class="form-control form-control-lg"
                name="name"
                placeholder="Search by Lawyer's Name"
            />
        </div>
        <div class="col-md-4">
            <select class="form-select form-select-lg" name="specialty">
                <option value="Corporate Law Specialist">Corporate Law Specialist</option>
                <option value="Criminal Defense Attorney">Criminal Defense Attorney</option>
                <option value="Family & Civil Law Expert">Family & Civil Law Expert</option>
                <option value="Immigration Lawyer">Immigration Lawyer</option>
                <option value="Tax Consultant">Tax Consultant</option>
                <option value="Intellectual Property">Intellectual Property</option>
                 <option value="Real Estate Law">Real Estate Law</option>
                <option value="Environmental Law">Environmental Law</option>
                <option value="Cyber Crime & IT Law">Cyber Crime & IT Law</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select form-select-lg" name="city" disabled>
                <option selected disabled>City not supported</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-brown btn-lg">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
</form>

                <div class="text-center mt-3">
                    <a href="#" class=" text-decoration-none fw-bold"
                        ><i class="bi bi-sliders"></i> Advanced Search</a
                    >
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center section-heading mb-4">How It Works</h2>
        <p class="text-center section-subheading mb-5">
            Simple steps to find the right legal help.
        </p>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4">
                    <div class="card-body">
                        <i class="bi bi-search display-4 mb-3"></i>
                        <h5 class="card-title fw-bold mb-2">1. Search & Filter</h5>
                        <p class="card-text">
                            Easily search for lawyers by name, law area, or city.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4">
                    <div class="card-body">
                        <i class="bi bi-person-check display-4  mb-3"></i>
                        <h5 class="card-title fw-bold mb-2">2. Review Profiles</h5>
                        <p class="card-text">
                            Browse detailed lawyer profiles, experience, and reviews.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4">
                    <div class="card-body">
                        <i class="bi bi-chat-dots display-4  mb-3"></i>
                        <h5 class="card-title fw-bold mb-2">3. Contact & Consult</h5>
                        <p class="card-text">
                            Contact your chosen lawyer directly and start your consultation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Practice Areas Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center section-heading mb-4">Practice Areas</h2>
        <p class="text-center section-subheading mb-5">
            Explore the different areas of law we cover.
        </p>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Family Law</h5>
                        <p class="card-text">
                            Legal services related to divorce, custody, and family disputes.
                        </p>
                        <a href="{{ route('family.law') }}" class="btn btn-link px-0">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Criminal Defense</h5>
                        <p class="card-text">
                            Expert defense services for criminal charges and cases.
                        </p>
                        <a href="{{ route('criminal.defense') }}" class="btn btn-link px-0">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Corporate Law</h5>
                        <p class="card-text">
                            Assistance with business, formation and contracts.
                        </p>
                        <a href="{{ route('corporate.law') }}" class="btn btn-link px-0">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 text-center text-white">
    <div class="container">
        <h2 class="mb-3 text-dark">Need More Information?</h2>
        <p class="mb-4 lead text-dark">
            Contact us or register to get personalized legal help today.
        </p>
        <a href="contact" class="btn btn-light btn-lg me-3">Contact Us</a>
        <a href="register" class="btn btn-light btn-lg">Register Now</a>
    </div>
</section>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>