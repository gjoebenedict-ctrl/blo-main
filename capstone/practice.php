<?php
include "connection.php";

// ✅ Check if client is logged in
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

// ✅ Fetch practice content (from BLOB table)
$sql = "SELECT title, description, image, alt_text FROM practice ORDER BY pr_created ASC";
$result = $conn->query($sql);
$contentBlocks = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $contentBlocks[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Our Field of Expertise</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="practice.css" rel="stylesheet" />
</head>
<body>

<section class="expertise-section py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="wsua-heading">Our Field of Expertise</h2>
    </div>

    <?php if (!empty($contentBlocks)): ?>
      <?php foreach ($contentBlocks as $index => $item): ?>
        <div class="expertise-container mb-5 <?= $index === 0 ? 'active' : 'hidden' ?>" data-index="<?= $index ?>">

          <div class="expertise-image text-center">
            <?php if (!empty($item['image'])): ?>
              <img src="data:image/png;base64,<?= base64_encode($item['image']) ?>" 
                   alt="<?= htmlspecialchars($item['alt_text']) ?>"
                   class="img-fluid rounded shadow-sm"
                   style="max-height:400px; object-fit:cover;">
            <?php else: ?>
              <img src="placeholder.jpg" 
                   alt="No image available"
                   class="img-fluid rounded shadow-sm"
                   style="max-height:400px; object-fit:cover;">
            <?php endif; ?>

            <div class="expertise-content shadow mt-3 p-4 bg-white rounded">
              <h3 class="fw-bold"><?= htmlspecialchars($item['title']) ?></h3>
              <p class="mb-0"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
            </div>
          </div>

        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">No Practice Areas Found</p>
    <?php endif; ?>
  </div>
</section>

<script>
  // Auto-rotate between practice sections every 6 seconds
  const blocks = document.querySelectorAll('.expertise-container');
  let currentIndex = 0;

  function showNextBlock() {
    blocks[currentIndex].classList.remove('active');
    blocks[currentIndex].classList.add('hidden');
    currentIndex = (currentIndex + 1) % blocks.length;
    blocks[currentIndex].classList.add('active');
    blocks[currentIndex].classList.remove('hidden');
  }

  if (blocks.length > 1) {
    setInterval(showNextBlock, 6000);
  }
</script>

</body>
</html>
