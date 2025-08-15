@extends('layouts.app')

@section('content')
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }
    .topbar {
        background-color: #8b4513;
        color: #fff;
        padding: 8px 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .topbar a {
        color: #ffd27f;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    .topbar a:hover {
        color: #fff;
        text-decoration: underline;
    }
    .section-bg {
        background: linear-gradient(to right, #8B4513, #D2691E);
        color: white;
    }
    .section-title {
        font-weight: 700;
        font-size: 3rem;
    }
    .section-text {
        font-size: 1.15rem;
        line-height: 1.8;
    }
    .custom-btn {
        background-color: white;
        color: #8B4513;
        font-weight: 600;
        transition: all 0.3s ease-in-out;
        border: none;
    }
    .custom-btn:hover {
        background-color: #8B4513;
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    ul li {
        margin-bottom: 10px;
    }
    .img-custom {
        max-height: 410px;
        width: 82%;
        object-fit: cover;
    }
</style>

<div class="topbar">
        <div>📞 Call Us: <a href="tel:+1234567890">+1 234 567 890</a></div>
        <div>
            <a href="{{ url('/home') }}">Home</a> | 
            <a href="{{ route('contact') }}">Contact</a>
        </div>
    </div>
<div class="container-fluid py-5 section-bg">
    <div class="container">
        <h1 class="text-center mb-4">Criminal Defense</h1>

        <div class="mb-4 text-center">
            <img src="{{ asset('images/criminal-defense.png') }}" alt="Criminal Defense" class="img-fluid rounded shadow img-custom">
        </div>

        <p class="section-text">
            Facing a criminal charge can be life-changing. Whether it's a minor offense or a serious accusation,
            your freedom and reputation are at stake. We ensure your rights are protected at every stage.
        </p>

        <h3 class="mt-4 fw-bold">Common Criminal Cases:</h3>
        <ul class="section-text">
            <li>Theft, robbery, burglary</li>
            <li>Drug possession and trafficking</li>
            <li>Homicide and assault</li>
            <li>DUI (Driving under influence)</li>
            <li>White-collar crimes (fraud, cybercrime)</li>
        </ul>

        <h3 class="mt-4 fw-bold">How We Defend You:</h3>
        <p class="section-text">
            We challenge the evidence, negotiate with prosecutors, and prepare a solid defense strategy.
            We handle each case with precision, discretion, and determination.
        </p>

        <div class="text-center mt-5">
            <a href="{{ route('book.now') }}" class="btn custom-btn btn-lg px-5">Get Legal Help</a>
        </div>
    </div>
</div>
@endsection
