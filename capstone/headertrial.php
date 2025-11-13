<?php
// headertrial.php (recommended refactor: partial include)
if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = (
      (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
      (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
include "connection.php";

$isLoggedIn   = isset($_SESSION['client_id']);
$loginText    = $isLoggedIn ? "Logout" : "Login";
$loginLink    = $isLoggedIn ? "logout.php" : "Login.php";
$clientIdParam= $isLoggedIn ? ("?client_id=" . $_SESSION['client_id']) : "";
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="headertrial.css">

<header>
  <div class="logo">
    <a href="homepage.php"><img src="uploads/BloLogo.png" alt="Your Company Logo"></a>
  </div>

  <div class="hamburger-menu">
    <i class="fa-solid fa-bars"></i>
  </div>

  <nav class="main-nav">
    <a href="homepage.php" class="<?= $currentPage=='homepage.php' ? 'active' : '' ?>">Home</a>
    <a href="about.php" class="<?= $currentPage=='about.php' ? 'active' : '' ?>">About</a>
    <a href="attorney.php<?= $clientIdParam ?>" class="<?= $currentPage=='attorney.php' ? 'active' : '' ?>">Our Attorneys</a>
    <a href="privacypolicy.php" class="<?= $currentPage=='privacypolicy.php' ? 'active' : '' ?>">Privacy Policy</a>
    <a href="termsofuse.php" class="<?= $currentPage=='termsofuse.php' ? 'active' : '' ?>">Terms of Use</a>
    <a href="Inquire.php<?= $clientIdParam ?>" class="<?= $currentPage=='Inquire.php' ? 'active' : '' ?>">Set Appointment</a>
    <a href="userprofile.php" class="<?= $currentPage=='userprofile.php' ? 'active' : '' ?>">Profile</a>
    <a href="<?= $loginLink . $clientIdParam ?>"><?= $loginText ?></a>
  </nav>
</header>

<script src="headertrial.js"></script>
