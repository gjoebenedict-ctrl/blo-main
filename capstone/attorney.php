<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connection.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$client_id = isset($_SESSION['client_id']) ? $_SESSION['client_id'] : null;

$query = "SELECT employee_id, full_name, position, about, profile_picture FROM employees WHERE role = 'attorney' ORDER BY full_name ASC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}

function name_to_email_local($name) {
    $local = strtolower(trim($name));
    $local = preg_replace('/[^a-z0-9\s\.]/', '', $local);
    $local = preg_replace('/\s+/', '.', $local);
    $local = preg_replace('/\.{2,}/', '.', $local);
    return $local ?: 'attorney';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Our Attorneys - Banico Law Office</title>

    <!-- Local Styles -->
    <link rel="stylesheet" href="attorney.css">
</head>

<body class="attorney-page">
  <?php include 'headertrial.php'; ?>

  <main class="main-section">
    <!-- ================= Responsive Header Box ================= -->
    <section class="team-header">
      <div class="team-header-content">
        <h1>Our Team</h1>
        <p>Meet our attorneys committed to efficient, client-focused legal services.</p>
      </div>
    </section>

    <!-- ================= Attorney Cards ================= -->
    <section class="attorney-section">
      <div class="container">
        <div class="attorney-grid">
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
              $defaultImage = "https://placehold.co/400x400/F1EFEC/123458?text=Profile";
              $profilePicture = $row['profile_picture'] ?? '';
              $profilePath = $defaultImage;

              if (!empty($profilePicture)) {
                  if (filter_var($profilePicture, FILTER_VALIDATE_URL)) {
                      $profilePath = $profilePicture;
                  } else {
                      $potentialPaths = [
                          "uploads/profile_pictures/" . $profilePicture,
                          "uploads/" . $profilePicture,
                          "profile_pictures/" . $profilePicture,
                          $profilePicture
                      ];
                      foreach ($potentialPaths as $path) {
                          if (is_string($path) && file_exists($path) && is_readable($path)) {
                              $profilePath = $path;
                              break;
                          }
                      }
                  }
              }

              $emailLocal = name_to_email_local($row['full_name']);
              $displayAbout = trim($row['about'] ?? '');
              $excerpt = mb_strlen($displayAbout) > 160
                  ? mb_substr($displayAbout, 0, 160) . '…'
                  : $displayAbout;
            ?>

            <article class="attorney-card">
              <div class="card-header">
                <img src="<?php echo htmlspecialchars($profilePath); ?>" 
                     alt="<?php echo htmlspecialchars($row['full_name']); ?>"
                     onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($defaultImage); ?>'">
                <div>
                  <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>
                  <p class="position"><?php echo htmlspecialchars($row['position']); ?></p>
                </div>
              </div>
              <p class="about"><?php echo nl2br(htmlspecialchars($excerpt)); ?></p>
              <ul class="info-list">
                <li><strong>Office:</strong> Manila Office</li>
                <li><strong>Contact:</strong> (02) 8-555-XXXX</li>
                <li><strong>Email:</strong> <?php echo htmlspecialchars($emailLocal); ?>@banicolaw.com</li>
              </ul>
              <a href="lawyerprofile.php?id=<?php echo urlencode($row['employee_id']); ?>&client_id=<?php echo urlencode((string)$client_id); ?>" class="profile-btn">View Profile</a>
            </article>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>
</body>
</html>
