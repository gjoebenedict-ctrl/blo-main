<?php
include "connection.php";  
$isLoggedIn = isset($_SESSION['client_id']);

$loginText = $isLoggedIn ? "Logout" : "Login";
$loginLink = $isLoggedIn ? "logout.php" : "Login.php";
$clientIdParam = $isLoggedIn ? "?client_id=" . $_SESSION['client_id'] : "";
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="usersidebar.css">
</head>
<body>

<div id="mySidebar" class="sidebar">
    <div class="x-button" onclick="hideSidebar()">X</div>
    <div class="menu-items">
        <a href="<?php echo $loginLink; ?>" class="menu-item"><?php echo $loginText; ?></a>
        <a href="homepage.php" class="menu-item">Home</a>
        <a href="#" class="menu-item">About Us</a>
        <a href="attorney.php<?php echo $clientIdParam; ?>" class="menu-item">Our Attorneys</a>
        <a href="privacypolicy.php" class="menu-item">Privacy Policy</a>
        <a href="termsofuse.php" class="menu-item">Terms of Use</a>
        <a href="Inquire.php<?php echo $clientIdParam; ?>" class="menu-item">Set Appointment</a>
        <a href="userprofile.php" class="menu-item">Profile</a>
    </div>
</div>

</body>
</html>