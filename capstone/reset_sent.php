<!-- reset_sent.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Password Reset Sent</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f7f7f7;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .message-box {
      background: #ffffff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }
    .btn-custom {
      background-color: #123458;
      color: #fff;
      border: none;
      padding: 10px 25px;
      border-radius: 5px;
      font-weight: 600;
    }
    .btn-custom:hover {
      background-color: #0f2a4a;
    }
  </style>
</head>
<body>

  <div class="message-box">
    <h3>📩 Check Your Email</h3>
    <p>We’ve sent you a password reset link. Please check your inbox.</p>
    <a href="login.php" class="btn btn-custom mt-3">Back to Login</a>
  </div>

</body>
</html>
