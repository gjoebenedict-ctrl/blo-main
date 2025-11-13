<?php
session_start(); // Start the session

// Check if the client is logged in (client_id session variable is set)
$isLoggedIn = isset($_SESSION['client_id']);

if ($isLoggedIn) {
    $loginText = "Logout";
    $loginLink = "logout.php";  // Link to logout page
    $clientIdParam = "?client_id=" . $_SESSION['client_id']; // Append client_id if logged in
} else {
    $loginText = "Login";
    $loginLink = "Login.php";  // Link to login page
    $clientIdParam = ""; // No client_id if logged out
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area of Specialization</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="specialization.css">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>

    <header class="main-header">
        <div class="header-left">
            <div class="menu-icon" onclick="showSidebar()">☰</div>
        </div>
        <div class="logo-container">
            <img src="https://live.staticflickr.com/65535/54481544782_64fbc90af3_h.jpg" alt="Banico Law Office Logo" class="logo">
        </div>
    </header>

    <div id="mySidebar" class="sidebar">
        <div class="x-button" onclick="hideSidebar()">X</div>
        <div class="menu-items">
            <a href="Login.html" class="menu-item">Login</a>
            <a href="#" class="menu-item">About Us</a>
            <a href="attorney.html" class="menu-item">Our Attorneys</a>
            <a href="privacypolicy.html" class="menu-item">Privacy Policy</a>
            <a href="termsofuse.html" class="menu-item">Terms of Use</a>
            <a href="#" class="menu-item">Frequently Asked Questions</a>
        </div>
    </div>


    <section class="specialization-section">
        <div class="specialization-content-wrapper">
            <h2 class="specialization-title">Intellectual Property</h2>
            <div class="specialization-image">
                <img src="https://live.staticflickr.com/65535/54472599934_545454ceb3_m.jpg" alt="Intellectual Property Lightbulb">
            </div>
            <p class="specialization-description">
                We deal with the full spectrum of Intellectual Property practice, which includes filing, enforcement, litigation, and prosecution of patents, trademarks, and copyrights, domain names, licensing, electronic commerce, cyberspace, and software issues.
            </p>
        </div>

        <div class="practice-areas-wrapper">
            <h3 class="practice-areas-title">Areas of Practice</h3>
            <ul class="practice-areas-list">
                <li><a href="#">Banking & Finance</a></li>
                <li><a href="#">Corporate</a></li>
                <li><a href="#">Intellectual Property</a></li>
                <li><a href="#">Labor & Immigration</a></li>
                <li><a href="#">Litigation & Arbitration</a></li>
                <li><a href="#">Technology, Media & Telecom</a></li>
                <li><a href="#">Project Development & Finance</a></li>
                <li><a href="#">Real Estate & Natural Resources</a></li>
                <li><a href="#">Securities</a></li>
                <li><a href="#">Taxation</a></li>
                <li><a href="#">Transportation</a></li>
            </ul>
        </div>
    </section>

    <footer class="main-footer">
        
        <div class="footer-section footer-links">
            <p><a href="#">About Us</a></p>
            <p><a href="attorney.html">Our Attorneys</a></p>
            <p><a href="#">Frequently Asked Questions</a></p>
            <p><a href="privacypolicy.html">Privacy Policy</a></p>
            <p><a href="termsofuse.html">Terms of Use</a></p>
        </div>
        <div class="footer-section footer-contact">
            <h3>CONTACT US</h3>
            <p>Unit 201 NSR Building<br>
            1837 Dallas St. Corner Evangelista St.<br>
            Brgy. Pio del Pilar, Makati City<br>
            1230 Philippines</p>
            <p><a href="mailto:info@banicolaw.ph">info@banicolaw.ph</a></p>
            <p>(632) 8812-0870<br>(Connecting all Departments)</p>
            <p>(632) 8815-4652</p>
            <p>(632) 8811-4382</p>
        </div>
    </footer>

    <div class="footer-bottom">
        Copyright © 2025 Banico Law Office. All Rights Reserved. &nbsp;&nbsp;&nbsp; Powered by <a href="#" target="_blank">Your Web Design Company</a>
    </div>

    <script>
        function showSidebar() {
          document.getElementById("mySidebar").classList.add("show-sidebar");
        }
  
        function hideSidebar() {
          document.getElementById("mySidebar").classList.remove("show-sidebar");
        }
      </script>

</body>
</html>
