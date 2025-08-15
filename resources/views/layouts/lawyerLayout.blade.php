<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lawyer Dashboard')</title>
    <link rel="website icon" type="png"
    href="/images/logo.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!--   CSS link-->
    <link rel="stylesheet" href="/CSS/style.css">

    <style>
        body {
            background: linear-gradient(to right, #a0522d, #cd853f);
            font-family: 'Poppins', sans-serif;
        }
        .content-area {
            margin-left: 250px; /* space for fixed sidebar */
            padding: 20px;
        }
    </style>
</head>
<body>

    @include('partials.sidebar')
    @include('partials.topbar')

     @yield('profile')
      @yield('content')
@yield('password-change')
@yield('dashboard')

    <div class="content-area">
        @yield('profile')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>