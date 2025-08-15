<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find a Lawyer - Lawyer Hub</title>
    <link rel="website icon" type="png"
    href="/images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #8B4513, #D2B48C);
            font-family: 'Segoe UI', sans-serif;
        }

        .lawyer-card {
            background-color: #fff8f0;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            padding: 25px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .lawyer-card:hover {
            transform: translateY(-5px);
        }

        .btn-gold {
            background-color: #a0522d;
            color: white;
            border-radius: 50px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-gold:hover {
            background-color: #cd853f;
        }

        .form-control {
            border-radius: 30px;
            padding: 10px 20px;
        }

        h2.page-title {
            font-size: 40px;
            font-weight: bold;
            color: #fff8f0;
            text-shadow: 2px 2px 5px #5c3d1a;
        }

        .no-result {
            font-size: 18px;
            font-weight: 500;
            color: #fff8f0;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="text-center page-title mb-5">Find a Lawyer</h2>

    <form action="{{ route('find.lawyer') }}" method="GET" class="mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6 mb-2">
                <input type="text" name="query" class="form-control" placeholder="Search by name, specialty, or city" value="{{ $query ?? '' }}">
            </div>
            <div class="col-md-2 mb-2">
                <button type="submit" class="btn btn-gold w-100">Search Now</button>
            </div>
        </div>
    </form>

    @if($lawyers->count())
        <div class="row">
            @foreach($lawyers as $lawyer)
                <div class="col-md-4">
                    <div class="lawyer-card">
                        <h5 class="mb-2">{{ $lawyer->name }}</h5>
                        <p><strong>Specialty:</strong> {{ $lawyer->specialty }}</p>
                        <p><strong>City:</strong> {{ $lawyer->city }}</p>
                        <a href="{{ route('lawyers.profile', ['id' => $lawyer->id]) }}" class="btn btn-gold btn-sm mt-3">View Profile</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="no-result">No lawyers found matching your search.</p>
    @endif
</div>
</body>
</html>
