<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Lawyer Hub</title>
  <link rel="website icon" type="png"
    href="/images/logo.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  
  <!--   CSS link-->
  <link rel="stylesheet" href="/CSS/style.css">

</head>
<body>

<div class="login-wrapper">
  <!-- Left Side with Image + Points -->
  <div class="left">
    <img src="/images/login-img.png" alt="Gentleman Lawyer">
    <h2>Welcome Back, Counselor</h2>
    <ul>
      <li>Manage your cases securely</li>
      <li>Fast access to your dashboard</li>
      <li>Elegant and responsive design</li>
      <li>Trusted by professionals</li>
    </ul>
  </div>

  <!-- Right Side - Login Form -->
  <div class="right">
    <div class="form-box">
      <h3>Login to your Account</h3>
      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Email or Phone</label>
          <input type="text" name="email" class="form-control" placeholder="you@example.com/+92..." required>
          @error('email')
                <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Passwo.rd</label>
          <input type="password" name="password" class="form-control" placeholder="********" required>
          @error('password')
                <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-custom w-100">Login</button>

        <div class="text-center mt-3">
          Don’t have an account yet? <a href="/register">Register here</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>