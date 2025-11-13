<?php
// Debug (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connection.php";
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

$client_id = $_SESSION['client_id'] ?? null;

if (!isset($_GET['id'])) {
    die("Attorney ID not specified.");
}
$id = (int) $_GET['id'];

// Prepared statement for safety
$sql = "SELECT full_name, position, about, personalcontactnumber, workcontactnumber,
               workemail, college_university, year_graduated_college, law_school,
               year_graduated_law, bar_admission_date, profile_picture
        FROM employees
        WHERE employee_id = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) { die("Database error: " . mysqli_error($conn)); }
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$lawyer = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$lawyer) { die("Attorney not found."); }

// Resolve profile photo (URL or local, with fallbacks)
function resolve_profile_path($profilePicture, $defaultImage) {
    if ($profilePicture) {
        if (filter_var($profilePicture, FILTER_VALIDATE_URL)) return $profilePicture;
        $candidates = [
            "uploads/profile_pictures/" . $profilePicture,
            "uploads/" . $profilePicture,
            "profile_pictures/" . $profilePicture,
            $profilePicture
        ];
        foreach ($candidates as $p) {
            if (is_string($p) && file_exists($p) && is_readable($p)) return $p;
        }
    }
    return $defaultImage;
}

$defaultImage = "https://placehold.co/400x400/F1EFEC/123458?text=Profile";
$imagePath    = resolve_profile_path($lawyer['profile_picture'] ?? '', $defaultImage);

// Back button safe fallback if no history/referrer
$backHref = !empty($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'attorneys.php';

$titleName = htmlspecialchars($lawyer['full_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo $titleName; ?></title>

  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="aprofile.css">
</head>
<body class="ap-body">

<header class="main-header"></header>

<main class="ap-wrapper">
  <div class="ap-container">

    <!-- Back button (history-aware with fallback) -->
    <div class="ap-backwrap">
      <a href="<?php echo $backHref; ?>"
         class="ap-back"
         onclick="return goBack(event)"
         aria-label="Go back to previous page">
        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="#123458" d="M14 7l-5 5 5 5V7zM5 5h2v14H5z"/>
        </svg>
        <span>Back</span>
      </a>
    </div>

    <!-- Profile header -->
    <section class="ap-hero">
      <div class="ap-photo">
        <img
          src="<?php echo htmlspecialchars($imagePath); ?>"
          alt="<?php echo $titleName; ?>"
          width="160" height="160" loading="lazy"
          onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($defaultImage); ?>';">
      </div>

      <div class="ap-head">
        <h1 class="ap-name"><?php echo $titleName; ?></h1>
        <p class="ap-position"><?php echo htmlspecialchars($lawyer['position']); ?></p>

        <ul class="ap-meta">
          <li class="ap-chip">
            <!-- phone icon -->
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#123458" d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1v3.5a1 1 0 01-.91 1A17 17 0 013 5.91a1 1 0 011-.91H7.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.24 1.01l-2.2 2.2z"/></svg>
            <span><?php echo htmlspecialchars($lawyer['personalcontactnumber'] ?: '—'); ?></span>
          </li>
          <li class="ap-chip">
            <!-- office phone icon -->
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#123458" d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1v3.5a1 1 0 01-.91 1A17 17 0 013 5.91a1 1 0 011-.91H7.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.24 1.01l-2.2 2.2z"/></svg>
            <span><?php echo htmlspecialchars($lawyer['workcontactnumber'] ?: '—'); ?></span>
          </li>
          <li class="ap-chip">
            <!-- mail icon -->
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#123458" d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            <span><?php echo htmlspecialchars($lawyer['workemail'] ?: '—'); ?></span>
          </li>
        </ul>
      </div>
    </section>

    <!-- Legal Philosophy -->
    <section class="ap-card">
      <h2 class="ap-h2">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#123458" d="M18 2H8a4 4 0 00-4 4v12a4 4 0 004 4h10a2 2 0 002-2V4a2 2 0 00-2-2zm0 16H8a2 2 0 010-4h10v4zm0-6H8a2 2 0 010-4h10v4z"/></svg>
        Legal Philosophy & Beliefs
      </h2>
      <p class="ap-text"><?php echo nl2br(htmlspecialchars($lawyer['about'])); ?></p>
    </section>

    <!-- Credentials -->
    <section class="ap-card">
      <h2 class="ap-h2">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#123458" d="M12 2a6 6 0 100 12A6 6 0 0012 2zm0 14c-3.33 0-10 1.67-10 5v1h20v-1c0-3.33-6.67-5-10-5z"/></svg>
        Credentials
      </h2>
      <ul class="ap-list">
        <li>
          <strong>Education</strong>
          <ul class="ap-sublist">
            <li><?php echo htmlspecialchars($lawyer['college_university']); ?> (<?php echo htmlspecialchars($lawyer['year_graduated_college']); ?>)</li>
            <li><?php echo htmlspecialchars($lawyer['law_school']); ?> (<?php echo htmlspecialchars($lawyer['year_graduated_law']); ?>)</li>
          </ul>
        </li>
        <li>
          <strong>Bar Admissions</strong>
          <ul class="ap-sublist">
            <li><?php echo htmlspecialchars($lawyer['bar_admission_date']); ?></li>
          </ul>
        </li>
      </ul>
    </section>

    <!-- CTA 
    <div class="ap-cta">  
      <a
        class="ap-btn"
        href="inquire.php?employee_id=<?php echo urlencode((string)$id); ?>&client_id=<?php echo urlencode((string)$client_id); ?>"
        aria-label="Book an appointment with <?php echo $titleName; ?>"
      >
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#F1EFEC" d="M19 4h-1V2h-2v2H8V2H6v2H5a3 3 0 00-3 3v12a3 3 0 003 3h14a3 3 0 003-3V7a3 3 0 00-3-3zm1 15a1 1 0 01-1 1H5a1 1 0 01-1-1V10h16v9z"/></svg>
        Book an Appointment
      </a>
    </div> -->

  </div>
</main>

<footer class="main-footer"></footer>
<div class="footer-bottom">Copyright © 2025 Banico Law Office. All Rights Reserved.</div>

<script>
  function goBack(e){
    if (document.referrer && document.referrer !== window.location.href) {
      e.preventDefault();
      history.back();
      return false;
    }
    return true; // follow fallback href
  }
  function showSidebar(){ document.getElementById("mySidebar")?.classList.add("show-sidebar"); }
  function hideSidebar(){ document.getElementById("mySidebar")?.classList.remove("show-sidebar"); }
</script>
</body>
</html>
