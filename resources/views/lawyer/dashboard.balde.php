@extends('layouts.lawyer-dashboard')

@section('title', 'Lawyer Dashboard')
@section('page-title', 'Welcome to Your Dashboard')

@section('content')
<div class="row">
    <!-- My Appointments -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">My Appointments</h5>
            <p>3 Upcoming</p>
            <a href="#" class="btn btn-brown btn-sm mt-2">View All</a>
        </div>
    </div>

    <!-- My Clients -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">My Clients</h5>
            <p>12 Active</p>
            <a href="#" class="btn btn-brown btn-sm mt-2">Manage</a>
        </div>
    </div>

    <!-- Earnings -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">Earnings</h5>
            <p>$2,450 This Month</p>
            <a href="#" class="btn btn-brown btn-sm mt-2">View Report</a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Recent Activity -->
    <div class="col-md-8 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">Recent Activity</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Consultation booked by John Doe</li>
                <li class="list-group-item">Case update for Jane Smith</li>
                <li class="list-group-item">New document uploaded</li>
            </ul>
        </div>
    </div>

    <!-- Profile Summary -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3 text-center">
            <img src="/images/lawyer-avatar.png" alt="Lawyer Avatar" class="img-fluid rounded-circle mb-3" style="width:100px;">
            <h5 class="fw-bold">Adv. Muhammad Ali</h5>
            <p>Corporate & Criminal Law Specialist</p>
            <a href="#" class="btn btn-brown btn-sm">Edit Profile</a>
        </div>
    </div>
</div>
@endsection