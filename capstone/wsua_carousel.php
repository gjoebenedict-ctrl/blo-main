<?php
include "connection.php";

$sql = "SELECT content_title, content_description, content_subdesc FROM `wsua` ORDER BY created DESC LIMIT 4";
$result = $conn->query($sql);

$wsuaContents = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $wsuaContents[] = $row;
    }
}
$conn->close();
?>

<section class="wsua-section py-5">
  <div class="container text-center">
    <h2 class="wsua-heading mb-4">What Sets Us Apart</h2>
    <p class="wsua-subheading mb-5">Discover our unique strengths that make us stand out from the rest.</p>

    <?php if (!empty($wsuaContents)): ?>
      <div class="wsua-carousel-wrapper">
        <?php foreach ($wsuaContents as $index => $pillar): ?>
          <div class="wsua-card <?= $index === 0 ? 'active' : '' ?>">
            <div class="wsua-logo">
              <img src="logo.png" alt="Logo" />
            </div>
            <h4><?= htmlspecialchars($pillar['content_title']) ?></h4>
            <p><?= nl2br(htmlspecialchars($pillar['content_description'])) ?></p>
            <small><?= nl2br(htmlspecialchars($pillar['content_subdesc'])) ?></small>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="wsua-dots">
        <?php foreach ($wsuaContents as $index => $pillar): ?>
          <span class="dot <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>"></span>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-muted">No content available at the moment.</p>
    <?php endif; ?>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".wsua-card");
  const dots = document.querySelectorAll(".wsua-dots .dot");
  let current = 0;
  const total = cards.length;

  function showSlide(index) {
    cards.forEach((card, i) => {
      card.classList.toggle("active", i === index);
    });
    dots.forEach((dot, i) => {
      dot.classList.toggle("active", i === index);
    });
  }

  function nextSlide() {
    current = (current + 1) % total;
    showSlide(current);
  }

  let slideInterval = setInterval(nextSlide, 8000); // 8 seconds per slide

  dots.forEach(dot => {
    dot.addEventListener("click", () => {
      clearInterval(slideInterval);
      current = parseInt(dot.dataset.index);
      showSlide(current);
      slideInterval = setInterval(nextSlide, 8000);
    });
  });
});
</script>
    