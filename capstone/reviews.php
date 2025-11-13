<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include "connection.php";

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

/* Handle POST: submit testimonial */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!isset($_SESSION['client_id'])) {
    header("Location: reviews.php?error=" . urlencode("Please log in to share a testimonial."));
    exit();
  }

  $client_id = (int) $_SESSION['client_id'];
  $rating    = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;
  $comment   = trim($_POST['comment'] ?? '');

  if ($rating < 1 || $rating > 5) {
    header("Location: reviews.php?error=" . urlencode("Invalid rating."));
    exit();
  }
  if ($comment === '') {
    header("Location: reviews.php?error=" . urlencode("Testimonial is required."));
    exit();
  }

  // Check if client exists
  if ($stmt = $conn->prepare("SELECT 1 FROM clients WHERE client_id = ? LIMIT 1")) {
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$res || $res->num_rows === 0) {
      $stmt->close();
      header("Location: reviews.php?error=" . urlencode("Client account not found."));
      exit();
    }
    $stmt->close();
  }

  // Insert testimonial
  if ($stmt = $conn->prepare("INSERT INTO reviews (client_id, rating, comment) VALUES (?, ?, ?)")) {
    $stmt->bind_param("iis", $client_id, $rating, $comment);
    if ($stmt->execute()) {
      $stmt->close();
      header("Location: homepage.php?success=1#reviews");
      exit();
    } else {
      $err = $conn->error;
      $stmt->close();
      header("Location: homepage.php?error=" . urlencode($err));
      exit();
    }
  } else {
    header("Location: homepage.php?error=" . urlencode("Server error (prepare insert)."));
    exit();
  }
}

/* Fetch testimonials list */
$sql = "SELECT r.review_id,
               c.first_name, c.middle_initial, c.last_name,
               r.rating, r.comment, r.created_at
        FROM reviews r
        JOIN clients c ON r.client_id = c.client_id
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Testimonials</title>
  <link rel="stylesheet" href="reviews.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<div class="page-container">

<h2 class="heading-alones">Client Testimonials</h2>
<div class="review-header">
  <button id="openModalBtn" class="leave-review-btn">
    <i class="fa-solid fa-pen-to-square"></i> Share a Testimonial
  </button>
</div>

<div class="review-carousel-container">
  <button class="carousel-btn prev-btn"><i class="fa fa-chevron-left"></i></button>
  <div class="review-container">
  <?php
  if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $mi = trim((string)$row["middle_initial"]);
      $fullName = trim(htmlspecialchars($row["first_name"])) .
                  ($mi !== '' ? ' ' . htmlspecialchars($mi) . '.' : '') .
                  ' ' . trim(htmlspecialchars($row["last_name"]));

      $ratingStars = str_repeat('<i class="fa fa-star"></i>', (int)$row["rating"]);

      echo "
        <div class='review-card'>
          <div class='review-content'>
            <h3>{$fullName}</h3>
            <div class='review-stars'>{$ratingStars}</div>
            <p class='review-quote'>&ldquo;" . nl2br(htmlspecialchars($row["comment"])) . "&rdquo;</p>
            <small>" . date("F j, Y", strtotime($row["created_at"])) . "</small>
          </div>
        </div>";
    }
  } else {
    echo "<p class='no-reviews'>No testimonials yet. Be the first to share one!</p>";
  }
  $conn->close();
  ?>
  </div>
  <button class="carousel-btn next-btn"><i class="fa fa-chevron-right"></i></button>
</div>

<!-- MODAL POPUP FORM -->
<div id="reviewModal" class="modal">
  <div class="modal-content">
    <span class="closeBtn">&times;</span>
    <h2>Share a Testimonial</h2>
    <form method="POST" action="reviews.php">
      <label>Your Rating:</label>
      <div class="star-rating" id="rating-input">
        <input type="radio" id="star5" name="rating" value="5" required><label for="star5"><i class="fa fa-star"></i></label>
        <input type="radio" id="star4" name="rating" value="4"><label for="star4"><i class="fa fa-star"></i></label>
        <input type="radio" id="star3" name="rating" value="3"><label for="star3"><i class="fa fa-star"></i></label>
        <input type="radio" id="star2" name="rating" value="2"><label for="star2"><i class="fa fa-star"></i></label>
        <input type="radio" id="star1" name="rating" value="1"><label for="star1"><i class="fa fa-star"></i></label>
      </div>

      <label for="comment">Your Testimonial:</label>
      <textarea name="comment" id="comment" rows="4" required></textarea>

      <button type="submit" class="submit-btn">Submit</button>
    </form>
  </div>
</div>

</div>

<script src="reviews.js"></script>
</body>
</html>
