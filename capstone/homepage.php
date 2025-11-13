<?php
session_start();

include "connection.php";
$isLoggedIn = isset($_SESSION['client_id']);

if ($isLoggedIn) {
    $loginText = "Logout";
    $loginLink = "logout.php";
    $clientIdParam = "?client_id=" . $_SESSION['client_id'];
} else {
    $loginText = "Login";
    $loginLink = "Login.php";
    $clientIdParam = "";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animated Image Slider</title>

    <link rel="stylesheet" href="hometrial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="wsua.css">

</head>
<body>
    <header>
        <div class="logo">
            <a href="homepage.php"> <img src="uploads/BloLogo.png" alt="Your Company Logo">
            </a>
        </div>

        <div class="hamburger-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <nav class="main-nav">
            <a href="homepage.php" class="active">Home</a>
            <a href="about.php">About</a>
            <a href="attorney.php<?php echo $clientIdParam; ?>">Our Attorneys</a>
            <a href="privacypolicy.php">Privacy Policy</a>
            <a href="termsofuse.php">Terms of Use</a>
            <a href="Inquire.php<?php echo $clientIdParam; ?>">Set Appointment</a>
            <a href="userprofile.php">Profile</a>
            <a href="<?php echo $loginLink . $clientIdParam; ?>"><?php echo $loginText; ?></a>
        </nav>
    </header>

    <div class="carousel">
        <div class="list">
            <div class="item" style="background-image: url(uploads/bg1.png);">
                <div class="content">
                    <div class="title">TRUST</div>
                    <div class="name">COUNSEL</div>
                    <div class="des">We listen first and turn your goals into clear, practical legal steps.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg2.png);">
                <div class="content">
                    <div class="title">LITIGATION</div>
                    <div class="name">ADVOCATES</div>
                    <div class="des">Seasoned courtroom representation backed by meticulous case preparation.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg3.png);">
                <div class="content">
                    <div class="title">CONTRACTS</div>
                    <div class="name">STARTUPS</div>
                    <div class="des">Enforceable agreements and compliance guidance tailored for growing businesses.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg4.png);">
                <div class="content">
                    <div class="title">FAMILY</div>
                    <div class="name">GUIDANCE</div>
                    <div class="des">Compassionate help with annulment, custody, and support—discreet and humane.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg5.png);">
                <div class="content">
                    <div class="title">NOTARIAL</div>
                    <div class="name">DOCUMENTS</div>
                    <div class="des">Fast, accurate notarization and drafting of affidavits, deeds, and certifications.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg6.png);">
                <div class="content">
                    <div class="title">PROPERTY</div>
                    <div class="name">TITLES</div>
                    <div class="des">Due diligence, transfers, and dispute resolution for secure ownership.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg7.png);">
                <div class="content">
                    <div class="title">DEFENSE</div>
                    <div class="name">RIGHTS</div>
                    <div class="des">From inquest to trial, we protect your rights at every stage.</div>
                </div>
            </div>

            <div class="item" style="background-image: url(uploads/bg8.png);">
                <div class="content">
                    <div class="title">IMMIGRATION</div>
                    <div class="name">VISAS</div>
                    <div class="des">Streamlined petitions, waivers, and appeals for families and workers.</div>
                </div>
            </div>
        </div>

        <div class="arrows">
            <button class="prev"><</button>
            <button class="next">></button>
        </div>

        <div class="timeRunning"></div>
    </div>

    <?php
        // Include the wsua_carousel.php file right here
        // Assuming wsua_carousel.php is in the same directory as hometrial.php
        include 'wsua_carousel.php';
    ?>

    <?php
        // Include the wsua_carousel.php file right here
        // Assuming wsua_carousel.php is in the same directory as hometrial.php
        include 'practice.php';
    ?>

    <?php
        // Include the wsua_carousel.php file right here
        // Assuming wsua_carousel.php is in the same directory as hometrial.php
        include 'NewsUpdate.php';
    ?>

     <?php
        // Include the wsua_carousel.php file right here
        // Assuming wsua_carousel.php is in the same directory as hometrial.php
        include 'reviews.php';
    ?>

     <?php
        // Include the wsua_carousel.php file right here
        // Assuming wsua_carousel.php is in the same directory as hometrial.php
        include 'footer.php';
    ?>
    <script src="hometrial.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>