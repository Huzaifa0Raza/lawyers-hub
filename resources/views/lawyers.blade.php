@php use Illuminate\Support\Str; @endphp
@php
    use App\Models\Appointment;

    $appointments = Appointment::latest()->get()->groupBy('lawyer');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Lawyers - Lawyer Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <!--  Our Lawyers CSS  -->
    <style>

body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5efe6;
            color: #3c2f23;
        }
        
.hero {
  background: linear-gradient(to right, #a0522d, #cd853f);
  color: white;
  padding: 80px 0;
  text-align: center;
}

.hero h1 {
  font-size: 48px;
  font-weight: 700;
  margin-bottom: 10px;
}

.hero p {
  font-size: 18px;
  opacity: 0.9;
}

.section-title {
  font-size: 32px;
  font-weight: 600;
  text-align: center;
  margin: 60px 0 40px;
  color: #4b3621;
}

.lawyer-card {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
  overflow: hidden;
  transition: all 0.3s ease-in-out;
  height: 95%;
}

.lawyer-card:hover {
  transform: translateY(-5px);
}

.lawyer-img {
  height: 300px;
  object-fit: cover;
  width: 100%;
}

.card-body {
  padding: 25px;
}

.lawyer-title {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 10px;
}

.lawyer-special {
  font-size: 16px;
  color: #a67c52;
  margin-bottom: 15px;
}

.lawyer-desc {
  font-size: 15px;
  color: #5b4c3e;
}

.btn-profile {
  background-color: #8b6b3c;
  color: white;
  border: none;
}

.btn-profile:hover {
  background-color: #7a5a2c;
}

@media (max-width: 768px) {
  .hero h1 {
      font-size: 34px;
  }
  .hero p {
      font-size: 16px;
  }
}

        /* Footer CSS */

.footer {
  background-color: #3e2f1c;
  color: white;
  padding: 50px 0;
  font-size: 0.9rem;
}
.footer a {
  color: #d2b48c;
  text-decoration: none;
}
.footer a:hover {
  color: white;
}
.footer h5 {
  color: #f8f5f2;
}
.footer hr {
  border-color: #6b4f31;
}

.btn-outline-dark:hover {
    background-color: #5c3d2e !important;
    color: #fff !important;
    border-color: #5c3d2e !important;
}
.navbar {
    padding-top: 0.4rem;
    padding-bottom: 0.4rem;
    background-color: #fffaf5 !important;
    border-bottom: 1px solid #e6dcd1;
}
.navbar-brand img {
    height: 55px;
}
.navbar-brand span {
    font-size: 1.6rem;
    color: #8B4513;
}
.nav-link {
    color: #5a3b1d !important;
}
.nav-link:hover {
    color: #A0522D !important;
}

.navbar-nav .nav-link {
  padding: 0.5rem 1.25rem;
  font-weight: 500;
}

.nav-brown {
  color: #5c3d2e !important;
  font-weight: 600;
  transition: 0.3s;
}

.nav-brown:hover {
  color: #a0522d !important;
  text-decoration: underline;
}

/* Brown Buttons */
.btn-brown {
  background-color: #5c3d2f;
  color: #fff;
  border: none;
}

.btn-brown:hover {
  background-color: #4a2f23;
  color: #fff;
}

.btn-brown-outline {
  background-color: transparent;
  color: #5c3d2e;
  border: 2px solid #5c3d2e;
}

.btn-brown-outline:hover {
  background-color: #5c3d2e;
  color: #fff;
}

</style>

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


<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Meet Our Legal Experts</h1>
        <p>Dedicated professionals with proven expertise in various fields of law.</p>
    </div>
</section>

<!-- Lawyers Section -->
<section class="container">
    <h2 class="section-title">Our Top Lawyers</h2>
    <div class="row g-4">
        <!-- @php
            $lawyers = [
                ['name' => 'Mr. Zain Ahmed', 'slug' => 'zain', 'specialty' => 'Corporate Law Specialist', 'img' => 'images/Lawyer_1.png', 'desc' => '12+ years experience of advising multinational firms.'],
                ['name' => 'Mr. Hassan Raza', 'slug' => 'hassan', 'specialty' => 'Criminal Defense Attorney', 'img' => 'images/Lawyer_2.png', 'desc' => 'Focused on High-Profile, Corporate & Federal Defense'],
                ['name' => 'Mr. Ali Farooq', 'slug' => 'ali', 'specialty' => 'Family & Civil Law Expert', 'img' => 'images/Lawyer_3.png', 'desc' => 'Experienced in family disputes and civil litigation.'],
                ['name' => 'Mr. Usman Tariq', 'slug' => 'usman', 'specialty' => 'Immigration Lawyer', 'img' => 'images/Lawyer_4.png', 'desc' => 'Specialist in visa, asylum & deportation defense.'],
                ['name' => 'Mr. Farhan Qureshi', 'slug' => 'farhan', 'specialty' => 'Tax Consultant', 'img' => 'images/Lawyer_5.png', 'desc' => 'Handles corporate and personal tax strategies.'],
                ['name' => 'Mr. Salman Malik', 'slug' => 'salman', 'specialty' => 'Intellectual Property', 'img' => 'images/Lawyer_6.png', 'desc' => 'Protects your patents, copyrights & trademarks.'],
                ['name' => 'Mr. Danish Khan', 'slug' => 'danish', 'specialty' => 'Real Estate Law', 'img' => 'images/Lawyer_7.png', 'desc' => 'Expert in property transactions and disputes.'],
                ['name' => 'Mr. Imran Shah', 'slug' => 'imran', 'specialty' => 'Environmental Law', 'img' => 'images/Lawyer_8.png', 'desc' => 'Protecting environment through legal advocacy.'],
                ['name' => 'Mr. Taha Khalid', 'slug' => 'taha', 'specialty' => 'Cyber Crime & IT Law', 'img' => 'images/Lawyer_9.png', 'desc' => 'Deals with online fraud, defamation & privacy.']
            ];
        @endphp -->

        @foreach($lawyers as $lawyer)
    <div class="col-md-6 col-lg-4 d-flex">
        <div class="lawyer-card mb-4 shadow rounded p-3 w-100">
            <img src="{{ asset($lawyer['img']) }}" alt="{{ $lawyer['name'] }}" class="img-fluid rounded">
            
            <div class="card-body mt-3">
                <h5 class="lawyer-title text-dark">{{ $lawyer['name'] }}</h5>
                <p class="lawyer-special text-muted"><strong>Specialty:</strong> {{ $lawyer['specialty'] }}</p>
                <p class="lawyer-desc">{{ $lawyer['desc'] }}</p>

                @if($appointments->has($lawyer['name']))
                    <div class="mt-3">
                        <strong>Appointments:</strong>
                        <ul class="list-unstyled ms-2">
                            @foreach($appointments[$lawyer['name']] as $appointment)
                                <li>
                                    <small class="text-success">
                                        {{ $appointment->date }} at {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}
                                        — {{ $appointment->name }}
                                    </small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <a href="{{ route('lawyer.' . $lawyer['slug']) }}" class="btn btn-profile mt-3 btn-sm btn-dark text-gold">View Profile</a>
            </div>
        </div>
    </div>
@endforeach

    </div>
</section>

<!-- Footer -->
<footer class="footer mt-5">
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

</body>
</html>