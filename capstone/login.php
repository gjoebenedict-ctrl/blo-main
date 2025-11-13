<?php 
// Determine if request is over HTTPS (including common proxy header)
$isHttps = (
  (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
  || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);

// Ensure session cookie params are secure before starting the session
session_set_cookie_params([
  'lifetime' => 0,
  'path'     => '/',
  'secure'   => $isHttps,
  'httponly' => true,
  'samesite' => 'Lax',
]);

session_start();

// Role-aware redirect if already logged in
if (isset($_SESSION['employee_id'])) {
    $role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
    if ($role === 'admin') {
        header("Location: admin_dashboard.php"); exit();
    }
    header("Location: dashboard.php"); exit();
}
if (isset($_SESSION['client_id'])) {
    header("Location: homepage.php"); exit();
}

// Generate a per-render CSRF token (single-use)
$_SESSION['csrf_login'] = bin2hex(random_bytes(32));

// Prefill email from cookie (escape on output)
$email_value_raw = isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : '';
$email_value = $email_value_raw;

// Flash error message (already escaped on output below)
$login_error_message = '';
if (isset($_SESSION['login_error'])) {
    $login_error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']); 
}

/* ---------- Safe fallback for the Back button ----------
   Prefer history.back() in JS; if user landed directly here,
   fall back to a same-origin referrer or homepage.php.        */
$ref = $_SERVER['HTTP_REFERER'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
$refParts = $ref ? parse_url($ref) : [];
$back_fallback = (!empty($refParts['host']) && $refParts['host'] === $host)
  ? (($refParts['path'] ?? '/') . (isset($refParts['query']) ? '?' . $refParts['query'] : ''))
  : 'homepage.php';
?> 
<!DOCTYPE html>
<html lang="en"> 
<head> 
  <meta charset="UTF-8" /> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
  <title>Law Office Login</title> 

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" /> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" /> 
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" /> 
  <link rel="stylesheet" href="login.css" /> 
</head> 
<body>
  <div class="page-wrapper"> 
    <div class="illustrative-background" aria-hidden="true"></div> 

    <div class="back-button-container">
      <a href="<?= htmlspecialchars($back_fallback, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
         class="back-button"
         id="backBtn"
         aria-label="Go back to previous page">
        <i class="bi bi-arrow-left-circle-fill" aria-hidden="true"></i>
      </a>
    </div>

    <div class="login-container"> 
      <div class="logo-container"> 
        <img src="uploads/BLOLOGO.png" alt="Law Firm Logo" class="login-logo" /> 
      </div> 

      <h2 class="login-title">
        <i class="bi bi-shield-lock-fill me-2" aria-hidden="true"></i>LOGIN
      </h2> 

      <form action="logincontroller.php" method="POST">
        <!-- CSRF -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_login'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

        <?php if (!empty($login_error_message)): ?> 
          <div id="errorMessage" class="alert alert-danger d-flex align-items-center mb-3" role="alert"> 
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
            <?= htmlspecialchars($login_error_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> 
          </div> 
        <?php endif; ?> 

        <div class="mb-4 input-group-flex"> 
          <label for="inputEmail" class="form-label">Email Address</label> 
          <div class="input-field-wrapper"> 
            <i class="bi bi-person input-icon" aria-hidden="true"></i> 
            <input
              type="email"
              class="form-control"
              id="inputEmail"
              name="email"
              placeholder="Enter your email"
              value="<?= htmlspecialchars($email_value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
              autocomplete="username"
              autocapitalize="none"
              spellcheck="false"
              required
            />
          </div> 
        </div> 

        <div class="mb-4 input-group-flex"> 
          <label for="inputPassword" class="form-label">Password</label> 
          <div class="input-field-wrapper"> 
            <i class="bi bi-lock input-icon" aria-hidden="true"></i> 
            <input
              type="password"
              class="form-control"
              id="inputPassword"
              name="password"
              placeholder="Enter your password"
              autocomplete="current-password"
              required
            />
            <!-- Accessible toggle button -->
            <button
              type="button"
              class="toggle-password"
              id="togglePassword"
              aria-label="Show password"
              aria-pressed="false"
              title="Show/Hide password"
            >
              <i class="bi bi-eye-slash" aria-hidden="true"></i>
            </button>
          </div> 
        </div> 

        <div class="form-row-slim d-flex justify-content-between align-items-center mb-4"> 
          <div class="form-check"> 
            <input
              type="checkbox"
              class="form-check-input"
              id="rememberMe"
              name="remember"
              <?= isset($_COOKIE['remember_email']) ? 'checked' : '' ?>
            /> 
            <label class="form-check-label" for="rememberMe">Remember me</label> 
          </div> 
          <a href="forgot.php" class="link-text"><i class="bi bi-key me-1"></i>Forgot Password?</a> 
        </div> 

        <button type="submit" class="btn btn-illustrative-2d w-100">
          <i class="bi bi-box-arrow-in-right me-1"></i>Login
        </button> 

        <p class="text-center mt-4 mb-0"> 
          <span class="link-text">Don't have an account? </span> 
          <a href="clientreg.php" class="link-text fw-semibold"><i class="bi bi-person-plus me-1"></i>Register Here</a> 
        </p> 
      </form> 
    </div> 
  </div> 

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Prefer going back in history; if none, follow the fallback href
      var backBtn = document.getElementById('backBtn');
      if (backBtn) {
        backBtn.addEventListener('click', function (e) {
          e.preventDefault();
          if (window.history.length > 1) {
            window.history.back();
          } else {
            window.location.href = backBtn.getAttribute('href');
          }
        });
      }

      // Focus logic: if email prefilled, focus password; else focus email
      const emailPrefilled = <?= json_encode($email_value !== '') ?>;
      const emailField = document.getElementById('inputEmail');
      const passwordField = document.getElementById('inputPassword');
      (emailPrefilled ? passwordField : emailField)?.focus();

      // Password visibility toggle (accessible)
      const toggleBtn = document.getElementById('togglePassword');
      if (toggleBtn && passwordField) {
        toggleBtn.addEventListener('click', () => {
          const currentType = passwordField.getAttribute('type');
          const newType = currentType === 'text' ? 'password' : 'text';
          passwordField.setAttribute('type', newType);
          const isVisible = newType === 'text';
          toggleBtn.setAttribute('aria-pressed', String(isVisible));

          // Swap icon class explicitly for clarity
          const icon = toggleBtn.querySelector('i');
          if (isVisible) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
          } else {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
          }
          // Update aria-label text to describe the action
          toggleBtn.setAttribute('aria-label', isVisible ? 'Hide password' : 'Show password');
        });
      }
    });
  </script>
</body> 
</html>
