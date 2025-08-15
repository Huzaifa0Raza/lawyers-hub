<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lawyer Dashboard</title>
  <link rel="website icon" type="png"
    href="/images/logo.png">
  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/CSS/style.css">

  <style>
    body {
      background-color: #f8f9fa;
    }
    /* Sidebar */
    .sidebar {
      background-color: #fff;
      height: 100vh;
      border-right: 1px solid #dee2e6;
    }
    .sidebar a {
      display: block;
      padding: 15px;
      color: #333;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .sidebar a:hover {
      background-color: #f7e8dd;
      color: #8b4513;
    }
    .sidebar .active {
      background-color: #cd853f;
      color: #fff !important;
    }
    /* Card Box */
    .card-box {
      border: none;
      border-radius: 12px;
      padding: 20px;
      background-color: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 15px;
      transition: transform 0.2s ease;
    }
    .card-box:hover {
      transform: translateY(-4px);
    }
    .card-box h6 {
      color: #8b4513;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    
    <!-- Sidebar -->
    <div class="col-md-2 sidebar p-0">
      <a class="active" href="{{ route('home') }}"><i class="bi bi-house-door-fill me-2"></i> Home</a>
      <a href="{{ route('client.dashboard') }}"><i class="bi bi-person-fill me-2"></i> Dashboard </a>
      <a href="{{ route('client.profile') }}"><i class="bi bi-person-fill me-2"></i> Profile</a>
      <a href="{{ route('client.appointments') }}"><i class="bi bi-calendar-event-fill me-2"></i> Appointments</a>
      <a href="{{ route('client.inquiries') }}"><i class="bi bi-question-circle-fill me-2"></i> Inquiries</a>
      <a href="{{ route('client.cause-list') }}"><i class="bi bi-bar-chart-fill me-2"></i> Cause List</a>
      <a href="{{ route('client.documents') }}"><i class="bi bi-folder-fill me-2"></i> Documents</a>
      <a href="{{ route('client.change-password') }}"><i class="bi bi-lock-fill me-2"></i> Change Password</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-brown">Welcome</h4>
        <div>
          <span class="text-muted me-3">{{ now()->format('d/m/Y h:i A') }}</span>
          @auth
          <!-- Logout Button -->
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" class="btn btn-danger btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
          </button>
</form>
          @endauth
        </div>
      </div>
      @yield('profile')
      @yield('content')
@yield('password-change')
@yield('dashboard')
    </div>
  </div>
</div>

@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Logout Successful',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>