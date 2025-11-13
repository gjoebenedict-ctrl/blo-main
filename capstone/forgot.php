<?php
session_start();
$forgot_error = $_SESSION['forgot_error'] ?? '';
$forgot_success = $_SESSION['forgot_success'] ?? '';
unset($_SESSION['forgot_error'], $_SESSION['forgot_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forgot Password - Law Office</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="login.css" />
</head>
<body>
  <div class="page-wrapper">
    <div class="illustrative-background"></div>
    
    <div class="login-container">
      <div class="logo-container">
        <img src="uploads/BLOLOGO.png" alt="Law Firm Logo" class="login-logo" />
      </div>

      <h2>FORGOT PASSWORD</h2>

      <?php if ($forgot_error): ?>
        <div class="alert-message error-message mb-3"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($forgot_error) ?></div>
      <?php elseif ($forgot_success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($forgot_success) ?></div>
      <?php endif; ?>

      <form action="forgotcontroller.php" method="POST">
        <div class="mb-4 input-group-flex">
          <label for="forgotEmail" class="form-label">Enter your registered email</label>
          <div class="input-field-wrapper">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" class="form-control" id="forgotEmail" name="email" placeholder="example@example.com" required />
          </div>
        </div>

        <button type="submit" class="btn btn-illustrative-2d w-100">Send Reset Link</button>

        <p class="text-center mt-4">
          <a href="login.php" class="link-text">Back to Login</a>
        </p>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
