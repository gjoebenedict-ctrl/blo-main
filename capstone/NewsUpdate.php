<?php
include "connection.php"; 

// Fetch news updates (latest first)
$sql = "SELECT title, description, date FROM `update` ORDER BY date DESC";
$result = $conn->query($sql);

$newsUpdates = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $newsUpdates[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Latest News</title>

  <!-- Bootstrap CSS & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="News.css">
</head>
<body>

<main>
  <section class="news-updates" aria-labelledby="news-updates-title">
    <div class="container position-relative">
      <h3 id="news-updates-title" class="heading-alone text-center mb-4">
        News Updates
      </h3>

      <?php if (!empty($newsUpdates)): ?>
        <div class="news-slider-wrapper">
          <button class="slider-btn left" id="slideLeft" aria-label="Previous">
            <i class="bi bi-arrow-left"></i>
          </button>

          <div class="news-slider" id="newsSlider">
            <?php foreach ($newsUpdates as $index => $news): ?>
              <?php 
                $formattedDate = date("F d, Y", strtotime($news['date']));
                $fullDescription = $news['description'];
                $limitedDescription = strlen($fullDescription) > 250 
                  ? substr($fullDescription, 0, 250) . '...' 
                  : $fullDescription;
              ?>
              <div class="news-card">
                <div class="quote-icon">❝</div>
                <p><?php echo nl2br(htmlspecialchars($limitedDescription)); ?></p>
                
                <?php if (strlen($fullDescription) > 250): ?>
                  <button class="btn btn-sm btn-outline-primary mt-2 see-more-btn"
                    data-bs-toggle="modal" 
                    data-bs-target="#newsModal"
                    data-title="<?php echo htmlspecialchars($news['title']); ?>"
                    data-description="<?php echo htmlspecialchars($fullDescription); ?>"
                    data-date="<?php echo $formattedDate; ?>">
                    See More
                  </button>
                <?php endif; ?>

                <h5><?php echo htmlspecialchars($news['title']); ?></h5>
                <small><?php echo $formattedDate; ?></small>
              </div>
            <?php endforeach; ?>
          </div>

          <button class="slider-btn right" id="slideRight" aria-label="Next">
            <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      <?php else: ?>
        <div class="text-center">
          <p class="text-muted fs-5 m-0">No news updates available at the moment.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<!-- Modal -->
<div class="modal fade" id="newsModal" tabindex="-1" aria-labelledby="newsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="newsModalLabel">News Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="newsModalDate" class="text-muted small"></p>
        <p id="newsModalDescription"></p>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Slider controls
  const slider = document.getElementById('newsSlider');
  const btnLeft = document.getElementById('slideLeft');
  const btnRight = document.getElementById('slideRight');

  btnLeft.addEventListener('click', () => {
    slider.scrollBy({ left: -300, behavior: 'smooth' });
  });
  btnRight.addEventListener('click', () => {
    slider.scrollBy({ left: 300, behavior: 'smooth' });
  });

  // Modal data handling
  const newsModal = document.getElementById('newsModal');
  newsModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const title = button.getAttribute('data-title');
    const description = button.getAttribute('data-description');
    const date = button.getAttribute('data-date');

    document.getElementById('newsModalLabel').textContent = title;
    document.getElementById('newsModalDate').textContent = date;
    document.getElementById('newsModalDescription').textContent = description;
  });
</script>

</body>
</html>