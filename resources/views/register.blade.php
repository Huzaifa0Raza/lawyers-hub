<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Lawyer Hub</title>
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

<div class="register-wrapper">
  
  <div class="left">
    <img src="/images/register-img.png" alt="Professional Gentleman">
    <h2>Unlock Your Legal Network</h2>
    <ul>
      <li>Trusted Platform for Professionals</li>
      <li>Fast & Secure Registration</li>
      <li>Elegant Interface for Clients</li>
      <li>No Extra Fees or Charges</li>
    </ul>
</div>

  <div class="right">
    <div class="form-box">
      <h3>Create Your Account</h3>
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" placeholder="Mr.ABC... " required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">I am a</label>
          <select name="role" class="form-select" required>
            <option value="client">Client</option>
            <option value="lawyer">Lawyer</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Email or Phone</label>
          <input type="text" name="email" class="form-control" placeholder="you@example.com/+92..." required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="********" required>
          @error('password')
          <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
          @error('password_confirmation')
          <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-custom w-100">Register</button>

        <div class="text-center mt-3">
          Already have an account? <a href="/login">Login</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>