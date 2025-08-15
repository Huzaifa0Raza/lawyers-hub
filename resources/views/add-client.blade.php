@extends('layouts.app')

@section('title', 'Client Dashboard')

@section('content')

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


<!-- Client Welcome Banner -->
<header class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="fw-bold display-5 mb-3">Welcome, Client!</h1>
        <p class="lead text-muted">Explore legal services, manage your appointments, and connect with trusted lawyers.</p>
    </div>
</header>

<!-- Client Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 h-100">
                    <div class="card-body">
                        <i class="bi bi-search display-4 mb-3 text-primary"></i>
                        <h5 class="fw-bold mb-2">Find a Lawyer</h5>
                        <p>Search by name, specialization, or location to find the right lawyer for your needs.</p>
                        <a href="find-lawyer" class="btn btn-primary btn-sm">Search Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
    <div class="card card-custom p-4 h-100">
        <div class="card-body">
            <i class="bi bi-calendar-check display-4 mb-3 text-success"></i>
            <h5 class="fw-bold mb-2">Book Appointment</h5>
            <p>Schedule consultations with available lawyers at your preferred time and location.</p>

            @auth
                <a href="{{ url('book-now') }}" class="btn btn-success btn-sm">Book Now</a>
            @endauth

            @guest
                <a href="{{ url('register') }}" class="btn btn-success btn-sm">Book Now</a>
            @endguest
        </div>
    </div>
</div>


            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 h-100">
                    <div class="card-body">
                        <i class="bi bi-person-lines-fill display-4 mb-3 text-warning"></i>
                        <h5 class="fw-bold mb-2">My Profile</h5>
                        <p>Update your profile information, manage your bookings and track chat history.</p>
                        <a href="register" class="btn btn-warning btn-sm text-white">View Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Why Choose Lawyers?</h2>
        <p class="text-center text-muted mb-5">
            Trusted by hundreds of clients across Pakistan, we simplify your legal search.
        </p>
        <div class="row text-center">
            <div class="col-md-3">
                <h3 class="fw-bold">100+</h3>
                <p class="text-muted">Verified Lawyers</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold">500+</h3>
                <p class="text-muted">Successful Consultations</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold">24/7</h3>
                <p class="text-muted">Client Support</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold">100%</h3>
                <p class="text-muted">Privacy Secured</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center text-white bg-dark">
    <div class="container">
        <h2 class="mb-3">Need Legal Assistance Now?</h2>
        <p class="lead mb-4">Get in touch with top-rated lawyers right away.</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg me-3">Contact Support</a>
        <a href="book-now" class="btn btn-outline-light btn-lg">Start a Case</a>
    </div>
</section>

<!-- Footer -->
<footer class="footer bg-white mt-5 py-4 border-top">
  <div class="container text-center text-dark">
    <p class="mb-0">&copy; 2025 Lawyers Hub. All rights reserved.</p>
  </div>
</footer>

@endsection       