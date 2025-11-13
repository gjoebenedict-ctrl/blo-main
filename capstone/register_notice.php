<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Email Verification - Banico Law Office</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
     body {
      font-family: 'Poppins', sans-serif;
      background: #F1EFEC;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .verify-box {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
      max-width: 500px;
      text-align: center;
      border-top: 5px solid #D4C9BE;
    }
    .verify-box h2 {
      color: #123458;
      margin-bottom: 15px;
      font-weight: 600;
    }
    .verify-box p {
      color: #030303;
      font-size: 15px;
    }
    .btn-custom {
      margin-top: 25px;
      background-color: #123458;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: background-color 0.3s ease;
    }
    .btn-custom:hover {
      background-color: #0f2d46;
    }
  </style>
</head>
<body>

<div class="verify-box">
  <h2>Check Your Email</h2>
  <p>We've sent a verification link to your email address.</p>
  <p>Please click the link in the email to complete your registration.</p>
  <a href="login.php" class="btn-custom">Go to Login</a>
</div>

</body>
</html>
