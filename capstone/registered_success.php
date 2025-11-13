<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Successful</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f1efec;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .card {
      padding: 40px;
      border-radius: 12px;
      background-color: #fff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      max-width: 500px;
      text-align: center;
    }
    .success-icon {
      font-size: 3.5rem;
      color: #28a745;
      margin-bottom: 20px;
    }
    .btn-login {
      background-color: #123458;
      color: #fff;
      font-weight: 600;
      border: none;
      padding: 12px 24px;
      border-radius: 6px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .btn-login:hover {
      background-color: #0c2642;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="success-icon">✅</div>
    <h2 class="mb-3">You're now registered!</h2>
    <p class="mb-4">Thank you for verifying your email. You can now log in to your account.</p>
    <a href="login.php" class="btn btn-login">Go to Login</a>
  </div>
</body>
</html>
