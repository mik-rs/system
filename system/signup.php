<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes" />
  <title>Sign Up - Bluelife</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/signup.css" />
</head>
<body>
  <div class="signup-container">
    <!-- Left Side - Branding/Product -->
    <div class="signup-left">
      <div class="branding">
        <div class="logo-mark">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2.5C10.1 5.5 5.5 9.6 5.5 14.1C5.5 17.8 8.4 20.5 12 20.5C15.6 20.5 18.5 17.8 18.5 14.1C18.5 9.6 13.9 5.5 12 2.5Z" fill="#27b1ff"/>
          </svg>
        </div>
        <h1>PURE <span class="highlight">WATER</span>,<br>REFRESHED <span class="highlight">LIFE</span></h1>
        <p class="tagline">Convenient & Sustainable Water Refilling Solution</p>
      </div>
      <div class="product-showcase">
        <img src="picture/ChatGPT%20Image%20Oct%2010,%202025,%2002_07_12%20PM.png" alt="Water Bottles" class="product-image" />
      </div>
      <div class="water-effect"></div>
    </div>

    <!-- Right Side - Signup Form -->
    <div class="signup-right">
      <div class="signup-form-wrapper">
        <div class="form-header">
          <h2>Join the Flow — Sign Up Today!</h2>
          <p>Create your account and start enjoying convenient water refilling service today.</p>
        </div>

        <form class="signup-form" method="POST" action="#">
          <div class="form-group">
            <label for="email">Email</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              required 
              placeholder="Enter your email"
              autocomplete="email"
            />
          </div>

          <div class="form-group">
            <label for="contact">Contact No.</label>
            <input 
              type="tel" 
              id="contact" 
              name="contact" 
              required 
              placeholder="Enter your contact number"
              autocomplete="tel"
            />
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input 
              type="password" 
              id="password" 
              name="password" 
              required 
              placeholder="Enter your password"
              autocomplete="new-password"
            />
          </div>

          <div class="form-group">
            <label for="confirm-password">Confirm Password</label>
            <input 
              type="password" 
              id="confirm-password" 
              name="confirm-password" 
              required 
              placeholder="Confirm your password"
              autocomplete="new-password"
            />
          </div>

          <div class="form-options">
            <label class="checkbox-label">
              <input type="checkbox" name="show-password" id="show-password" />
              <span class="checkbox-custom"></span>
              <span>Show Password</span>
            </label>
          </div>

          <button type="submit" class="signup-btn">Sign Up</button>
        </form>

        <div class="form-footer">
          <p>Already have an account? <a href="login.php" class="login-link">Log In</a></p>
        </div>

        <div class="copyright">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2.5C10.1 5.5 5.5 9.6 5.5 14.1C5.5 17.8 8.4 20.5 12 20.5C15.6 20.5 18.5 17.8 18.5 14.1C18.5 9.6 13.9 5.5 12 2.5Z" fill="#27b1ff"/>
          </svg>
          <span>© 2025 PureWaterSys. All Rights Reserved</span>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Show/hide password functionality
    const showPasswordCheckbox = document.getElementById('show-password');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    
    showPasswordCheckbox.addEventListener('change', function() {
      if (this.checked) {
        passwordInput.type = 'text';
        confirmPasswordInput.type = 'text';
      } else {
        passwordInput.type = 'password';
        confirmPasswordInput.type = 'password';
      }
    });

    // Password validation
    const signupForm = document.querySelector('.signup-form');
    
    signupForm.addEventListener('submit', function(e) {
      const password = passwordInput.value;
      const confirmPassword = confirmPasswordInput.value;
      
      if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match. Please try again.');
        confirmPasswordInput.focus();
      }
    });
  </script>
</body>
</html>
