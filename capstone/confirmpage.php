<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Appointment Confirmation Sent</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="confirmpage.css" />
</head>
<body>
  <main class="page">
    <section class="card" role="status" aria-live="polite">
      <div class="icon-wrap" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="icon">
          <circle cx="12" cy="12" r="11" class="icon-ring"/>
          <path d="M7 12.5l3 3 7-7" class="icon-check" />
        </svg>
      </div>

      <h1 class="title">Confirmation Email Sent</h1>
      <p class="subtitle">
        We’ve sent a confirmation link to your email. Please click it to finalize your appointment.
      </p>

      <div class="details">
        <p class="hint">Didn’t receive the email?</p>
        <ul class="list">
          <li>Check your Spam or Promotions folder.</li>
          <li>Verify that your mailbox isn’t full.</li>
        </ul>
      </div>

      <div class="actions">
        <a href="homepage.php" id="back-home" class="btn">Back to Home</a>
      </div>
    </section>
  </main>

  <script>
    document.getElementById('back-home').addEventListener('click', function (e) {
      e.preventDefault();
      document.body.classList.add('fade-out');
      setTimeout(() => { window.location.href = 'homepage.php'; }, 500);
    });
  </script>
</body>
</html>
