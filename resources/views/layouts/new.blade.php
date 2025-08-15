<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('name') - Lawyer Profile</title>
    <link rel="website icon" type="png"
    href="/images/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fef9f4;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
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
            cursor: pointer;
        }

        .btn-logout:hover {
            background-color: #8B4513;
            color: white;
            border-color: #6f3f01;
        }

        /* Main Content */
        .main-content {
            max-width: 900px;
            margin: auto;
            padding: 40px 20px;
        }

        /* Profile Header */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .profile-header img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-header h1 {
            margin: 0;
            color: #8B4513;
            font-size: 2rem;
        }

        .profile-header h3 {
            margin: 5px 0;
            font-weight: normal;
            color: #a67c00;
        }

        .profile-header p {
            color: #555;
            font-style: italic;
        }

        /* Cards */
        .card-box {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(205, 133, 63, 0.2);
            margin-top: 25px;
            transition: transform 0.2s ease;
        }

        .card-box:hover {
            transform: translateY(-6px);
        }

        .card-box h5 {
            color: #8B4513;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .card-box ul {
            padding-left: 20px;
            color: #444;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <div class="welcome-text">@yield('name')</div>
        <div class="date-time">{{ now()->format('d M Y, h:i A') }}</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div style="margin-bottom: 20px;">
            <a href="{{ url('/lawyers') }}"
                style="display: inline-block; background-color: #8B4513; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: background-color 0.3s ease;">
                ← Back to Lawyers
            </a>
        </div>
        <!-- Lawyer Profile -->
        <div class="profile-header">
            <img src="@yield('image')" alt="@yield('name')">
            <div>
                <h1>@yield('name')</h1>
                <h3>@yield('title')</h3>
                <p>@yield('experience')</p>
            </div>
        </div>

        <!-- Introduction -->
        <div class="card-box">
            <h5>Introduction</h5>
            @yield('introduction')
        </div>

        <!-- Expertise -->
        <div class="card-box">
            <h5>Areas of Expertise</h5>
            @yield('expertise')
        </div>

    </div>

</body>

</html>