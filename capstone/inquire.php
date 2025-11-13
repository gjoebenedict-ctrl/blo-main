<?php
session_start();
$employee_id = isset($_GET['employee_id']) ? $_GET['employee_id'] : null;
$isLoggedIn  = isset($_SESSION['client_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Get Started — Banico Law Office</title>

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Styles -->
  <link rel="stylesheet" href="style.css"/>

  <style>
    /* Page-only fade animations */
    body.fade-out { animation: fadeOut .45s forwards ease; }
    @keyframes fadeOut { to { opacity:.0; transform:scale(.985); } }
  </style>
</head>
<body class="page-intro">
  <!-- Close -->
  <button class="close-btn" id="close-btn" aria-label="Close and go back">
    <i class="fa-solid fa-xmark"></i>
  </button>

  <!-- App Bar -->
  <header class="topbar" role="banner">
    <div class="brand">
      <img src="uploads/BLO LOGOS.png" alt="Banico Law Office logo" />
      <span class="brand-name">Banico Law Office</span>
    </div>
  </header>

  <!-- Hero -->
  <main class="hero" role="main">
    <div class="hero-card" role="region" aria-labelledby="hero-title">
      <h1 id="hero-title">Thank you for your interest in working with us</h1>
      <p class="lede">
        The following questions will serve as a foundation for our process.<br>
        We look forward to meeting and working with you.
      </p>

      <div class="cta-row">
        <?php if ($isLoggedIn): ?>
          <button id="start-btn" class="btn btn-primary">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Get started</span>
          </button>
        <?php else: ?>
          <button id="start-btn" class="btn btn-primary">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Get started</span>
          </button>
          <a class="btn btn-ghost" href="Login.php" id="login-link">
            <i class="fa-regular fa-user"></i>
            <span>Log in first</span>
          </a>
        <?php endif; ?>
      </div>

      <div class="tiny-note" aria-live="polite">
        <i class="fa-regular fa-clock"></i>
        It only takes a minute to begin.
      </div>
    </div>
  </main>

  <script>
  // Close button -> fade + go back (fallback to homepage if no history)
  document.getElementById('close-btn').addEventListener('click', () => {
    document.body.classList.add('fade-out');
    setTimeout(() => {
      if (window.history.length > 1 && document.referrer) {
        window.history.back();
      } else {
        window.location.href = 'homepage.php'; // fallback when opened directly
      }
    }, 450);
  });

  // Start -> fade + route depending on auth (unchanged)
  document.getElementById('start-btn').addEventListener('click', () => {
    document.body.classList.add('fade-out');
    setTimeout(()=> {
      <?php if ($isLoggedIn): ?>
        window.location.href = 'apptrial.php?client_id=<?php echo (int)$_SESSION['client_id']; ?>&employee_id=<?php echo urlencode((string)$employee_id); ?>';
      <?php else: ?>
        window.location.href = 'Login.php';
      <?php endif; ?>
    }, 450);
  });

  // Enter key triggers start (unchanged)
  document.addEventListener('keydown', (e)=>{
    if (e.key === 'Enter') document.getElementById('start-btn').click();
  });
</script>

</body>
</html>
