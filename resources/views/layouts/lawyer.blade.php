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
  <style>
    body {
      background-color: #fef9f4;
      font-family: 'Poppins', sans-serif;
    }
    /* Sidebar */
    .sidebar {
      background-color: #8B4513; /* Dark Brown */
      height: 100vh;
      border-right: 1px solid #6f3f01;
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      overflow-y: auto;
      color: white;
    }
    .sidebar a {
      display: block;
      padding: 15px 25px;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease;
      border-left: 4px solid transparent;
    }
    .sidebar a:hover {
      background-color: #cd853f;
      color: #2f1b00;
      border-left: 4px solid #2f1b00;
    }
    .sidebar a.active {
      background-color: #d2a679;
      color: #2f1b00;
      border-left: 4px solid #2f1b00;
    }

    /* Main Content */
    .main-content {
      margin-left: 250px;
      padding: 30px 40px;
      min-height: 100vh;
    }

    /* Header */
    .header {
      background-color: #fff3e6;
      padding: 15px 30px;
      border-bottom: 1px solid #d2a679;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .header .welcome-text {
      font-weight: 700;
      color: #8B4513;
      font-size: 1.25rem;
    }
    .header .date-time {
      color: #a67c00;
      margin-right: 25px;
    }
    .btn-logout {
      background-color: transparent;
      border: 2px solid #8B4513;
      color: #8B4513;
      font-weight: 600;
      padding: 6px 16px;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    .btn-logout:hover {
      background-color: #8B4513;
      color: white;
      border-color: #6f3f01;
    }

    /* Cards */
    .card-box {
      background-color: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(205, 133, 63, 0.2);
      margin-bottom: 25px;
      transition: transform 0.2s ease;
    }
    .card-box:hover {
      transform: translateY(-6px);
    }
    .card-box h5 {
      color: #8B4513;
      font-weight: 700;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <h3 class="text-center py-4" style="border-bottom: 1px solid #6f3f01;">⚖️ Lawyer Panel</h3>
    <a href="{{ route('lawyer.dashboard') }}" class="active"><i class="bi bi-house-door-fill me-2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-person-fill me-2"></i> Profile</a>
    <a href="#"><i class="bi bi-people-fill me-2"></i> Clients</a>
    <a href="#"><i class="bi bi-briefcase-fill me-2"></i> Cases</a>
    <a href="#"><i class="bi bi-calendar-event-fill me-2"></i> Appointments</a>
    <a href="#"><i class="bi bi-folder-fill me-2"></i> Documents</a>
    <a href="#"><i class="bi bi-lock-fill me-2"></i> Change Password</a>
  </div>

  <div class="main-content">
    <div class="header">
      @if(Auth::user() != '')
      <div class="welcome-text">Welcome, {{ Auth::user()->name }}</div>
      @else
      <div class="welcome-text">Welcome, Guest</div>
      @endif
      <div class="d-flex align-items-center">
        <div class="date-time me-4">{{ now()->format('d/m/Y h:i A') }}</div>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-logout d-flex align-items-center gap-2">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </form>
      </div>
    </div>

    {{-- Content Yield --}}
    @yield('profile')

    {{-- Example card --}}
    {{-- <div class="card-box">
      <h5>Upcoming Appointments</h5>
      <p>You have 3 appointments scheduled this week.</p>
    </div> --}}

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
