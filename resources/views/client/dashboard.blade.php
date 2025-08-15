@extends('layouts.client-dashboard')
@section('title', 'Client Dashboard')
@section('page-title', 'Welcome to Your Dashboard')

@section('dashboard')

{{-- Client Info Section --}}
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Hello, {{ Auth::user()->name }} 👋</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Email:</strong> {{ Auth::user()->email }}</li>
            <li class="list-group-item"><strong>Gender:</strong> {{ Auth::user()->gender ?? 'Not set' }}</li>
            <li class="list-group-item"><strong>Country:</strong> {{ Auth::user()->country ?? 'Not set' }}</li>
            <li class="list-group-item"><strong>City:</strong> {{ Auth::user()->city ?? 'Not set' }}</li>
            <li class="list-group-item"><strong>Address:</strong> {{ Auth::user()->address ?? 'Not set' }}</li>
        </ul>
    </div>
</div>

{{-- Dashboard Summary Cards --}}
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">My Appointments</h5>
            <p>0 Upcoming</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">Messages</h5>
            <p>No unread messages</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">Saved Lawyers</h5>
            <p>0 Saved</p>
        </div>
    </div>
</div>

@endsection