@extends('layouts.client-dashboard')

@section('profile')

<!-- Profile Card -->
      <div class="card mb-4 shadow-sm border-0">
        <div class="card-body d-flex align-items-center">
          @auth 
          <div class="bg-brown text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px; background-color:#cd853f;">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
          </div>
          @endauth
          <div class="ms-3">
            @auth
            <h5 class="mb-0">{{ Auth::user()->name }}</h5>
            <p class="mb-0 text-muted">{{ Auth::user()->email }}</p>
            @endauth
          </div>
        </div>
      </div>

      <!-- Dashboard Cards -->
      <div class="row">
        <div class="col-md-4">
          <div class="card-box">
            <h6><i class="bi bi-person-lines-fill me-2"></i>Profile</h6>
            <p class="text-muted mb-0">Create and update your profile.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-box">
            <h6><i class="bi bi-lock me-2"></i>Change Password</h6>
            <p class="text-muted mb-0">Update login account password.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-box">
            <h6><i class="bi bi-question-square me-2"></i>Inquiries</h6>
            <p class="text-muted mb-0">Get replies from lawyers.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-box">
            <h6><i class="bi bi-calendar2-check me-2"></i>Appointments</h6>
            <p class="text-muted mb-0">Book appointment with lawyers.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-box">
            <h6><i class="bi bi-bar-chart me-2"></i>Cause List</h6>
            <p class="text-muted mb-0">Get updates about court hearings.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-box">
            <h6><i class="bi bi-folder2-open me-2"></i>Documents</h6>
            <p class="text-muted mb-0">View uploaded documents.</p>
          </div>
        </div>
      </div>
@endsection