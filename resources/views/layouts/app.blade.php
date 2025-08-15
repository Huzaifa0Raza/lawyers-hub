<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Lawyers')</title>
  <link rel="website icon" type="png"
    href="/images/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

  <!-- ✅ Fade-in animation for success box -->
  <style>
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translate(-50%, -60%);
      }
      to {
        opacity: 1;
        transform: translate(-50%, -50%);
      }
    }
  </style>
</head>
<body>
  <main>
    @yield('content')
  </main>

  <!-- ✅ Feedback Popup -->
  <div id="feedback-popup" style="display: none;
    position: fixed; top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 9999;">
    <div id="feedback-modal" style="
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        background-color: #ffffff;
        border-radius: 16px;
        padding: 30px;
        width: 400px;
        max-width: 90%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        font-family: 'Segoe UI', sans-serif;
        text-align: center;">
      <!-- Close Button -->
      <button onclick="closePopup()" style="
          position: absolute;
          top: 15px;
          right: 15px;
          background: none;
          border: none;
          font-size: 20px;
          cursor: pointer;">&times;</button>

      <h4 style="font-weight: 700;">We appreciate your feedback.</h4>
      <p style="color: #666; font-size: 14px;">
        We are always looking for ways to improve your experience.<br />
        Please take a moment to evaluate and tell us what you think.
      </p>

      <!-- ⭐ Yellow Stars -->
      <div id="star-rating" style="font-size: 24px; color: #ffc107; cursor: pointer; margin: 15px 0;">
        <i class="bi bi-star" data-value="1"></i>
        <i class="bi bi-star" data-value="2"></i>
        <i class="bi bi-star" data-value="3"></i>
        <i class="bi bi-star" data-value="4"></i>
        <i class="bi bi-star" data-value="5"></i>
      </div>

      <!-- 📝 Message Box with Light Brown Border -->
      <textarea id="feedback-message" rows="4" style="
          width: 100%;
          padding: 10px;
          border-radius: 8px;
          border: 1px solid #d2b48c; /* light brown */
          resize: none;
          font-size: 14px;" placeholder="What can we do to improve your experience?"></textarea>

      <!-- Submit Button -->
      <button onclick="submitFeedback()" style="
          margin-top: 15px;
          background-color: #2d4373;
          color: white;
          border: none;
          padding: 10px 20px;
          border-radius: 8px;
          cursor: pointer;
          font-weight: 500;">Submit My Feedback</button>
    </div>
  </div>

  <!-- ✅ Improved Success Message Box -->
  <div id="success-message" style="display: none;
      position: fixed;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      background: #ffffff;
      border: 2px solid #28a745;
      padding: 30px 35px;
      width: 420px;
      max-width: 90%;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 128, 0, 0.2);
      z-index: 10000;
      font-family: 'Segoe UI', sans-serif;
      text-align: center;
      animation: fadeIn 0.4s ease-in-out;">
    <strong style="
        font-size: 20px;
        color: #28a745;
        display: block;
        margin-bottom: 15px;">Lawyers Hub says:</strong>

    <div id="success-text" style="
        font-size: 15.5px;
        color: #333;
        line-height: 1.5;"></div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Show feedback popup after 30 seconds
    setTimeout(function () {
      document.getElementById('feedback-popup').style.display = 'block';
    }, 15000);

    function closePopup() {
      document.getElementById('feedback-popup').style.display = 'none';
    }

    // Star rating logic
    const stars = document.querySelectorAll('#star-rating i');
    let selectedRating = 0;

    stars.forEach(star => {
      star.addEventListener('click', function () {
        selectedRating = this.getAttribute('data-value');
        stars.forEach(s => {
          s.classList.remove('bi-star-fill');
          s.classList.add('bi-star');
        });
        for (let i = 0; i < selectedRating; i++) {
          stars[i].classList.remove('bi-star');
          stars[i].classList.add('bi-star-fill');
        }
      });
    });

    function submitFeedback() {
      const message = document.getElementById('feedback-message').value;
      closePopup();
      showSuccessMessage(`⭐ Rating: ${selectedRating} stars<br>💬 ${message}`);
    }

    function showSuccessMessage(text) {
      const successBox = document.getElementById('success-message');
      document.getElementById('success-text').innerHTML = text;
      successBox.style.display = 'block';

      // Hide after 5 seconds
      setTimeout(() => {
        successBox.style.display = 'none';
      }, 1000);
    }
  </script>
</body>
</html>