<?php
session_start();

/* ---------- Require client login ---------- */
if (empty($_SESSION['client_id'])) {
  // Build a safe return URL to this page
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $uri    = $_SERVER['REQUEST_URI'] ?? '/';
  $return = $scheme . '://' . $host . $uri;

  header('Location: login.php?next=' . urlencode($return));
  exit;
}

/* Deep link: pass client_id (and optionally employee_id) from previous page */
if (isset($_GET['client_id'])) {
  $_SESSION['inquiry_data'] = [
    'client_id'   => (int)$_GET['client_id'],
    'employee_id' => isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null,
  ];
}

require_once 'connection.php';
require_once 'config.php'; // OPEN_DOW, HOLIDAYS, CAP_PER_SLOT, etc.

/* Convert PHP OPEN_DOW (1=Mon..7=Sun) -> JS CLOSED weekdays (0=Sun..6=Sat) */
$closedWeekdaysJs = [];
for ($js = 0; $js <= 6; $js++) {
  $phpDow = ($js === 0) ? 7 : $js;
  if (!in_array($phpDow, OPEN_DOW, true)) $closedWeekdaysJs[] = $js;
}
$holidaysJs = defined('HOLIDAYS') ? HOLIDAYS : [];

/* Load attorneys */
$attorneys = [];
$res = $conn->query("SELECT employee_id, full_name FROM employees WHERE role='attorney' ORDER BY full_name");
if ($res && $res->num_rows) {
  while ($row = $res->fetch_assoc()) $attorneys[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book an Appointment</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="apptrial.css">
</head>
<body class="fade-in">
  <button id="close-btn" class="close-btn" aria-label="Close">&times;</button>

  <header class="topbar">
    <div class="brand">
      <img src="logo.png" alt="Firm Logo">
      <h1>Book an Appointment</h1>
    </div>
  </header>

  <main class="grid">
    <!-- Calendar side -->
    <section class="panel calendar-panel">
      <div class="card calendar-card">
        <div class="section-title">Select Date and Time</div>

        <div class="calendar-shell">
          <div class="cal-header">
            <button id="prev" class="icon-btn" aria-label="Previous month">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <div id="month-year" class="month-label">—</div>
            <button id="next" class="icon-btn" aria-label="Next month">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>

          <div class="cal-grid">
            <div class="dow">Sun</div><div class="dow">Mon</div><div class="dow">Tue</div>
            <div class="dow">Wed</div><div class="dow">Thu</div><div class="dow">Fri</div><div class="dow">Sat</div>
            <div id="days" class="days" aria-live="polite"></div>
          </div>

          <div class="legend">
            <span><i class="dot available"></i> Bookable</span>
            <span><i class="dot closed"></i> Closed / Holiday</span>
            <span><i class="dot past"></i> Past</span>
          </div>
        </div>
      </div>
    </section>

    <aside class="panel control-panel">
      <div class="card form-card">
        <div class="field">
          <label for="attorney" class="label">Select an Attorney</label>
          <select id="attorney" name="attorney" class="select">
            <option value="">--</option>
            <?php foreach ($attorneys as $at): ?>
              <option value="<?= htmlspecialchars($at['employee_id']) ?>">
                <?= htmlspecialchars($at['full_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <input type="hidden" id="fallback-attorney" value="<?= isset($_SESSION['inquiry_data']['employee_id']) && $_SESSION['inquiry_data']['employee_id'] ? (int)$_SESSION['inquiry_data']['employee_id'] : '' ?>">

        <div class="pill muted" id="selected-date">Select a date</div>

        <div class="slots">
          <button class="slot" data-time="AM" disabled>
            <span class="slot-title">AM</span>
            <small id="am-available-slots" class="slot-sub">—</small>
          </button>

          <button class="slot" data-time="PM" disabled>
            <span class="slot-title">PM</span>
            <small id="pm-available-slots" class="slot-sub">—</small>
          </button>
        </div>

        <div class="divider"></div>

        <div class="group">
          <div class="group-title">Appointment Details</div>

          <div class="field">
            <label class="label" for="matter">Category (optional)</label>
            <select id="matter" class="select">
              <option value="">Select matter type...</option>
              <option>Consultation</option>
              <option>Document Review</option>
              <option>Contract</option>
              <option>Litigation</option>
            </select>
          </div>

          <div class="field">
            <label class="label" for="rep">Representation (optional)</label>
            <select id="rep" class="select">
              <option value="">Who is this for...</option>
              <option>Myself</option>
              <option>Family</option>
              <option>Company</option>
            </select>
          </div>

          <div class="field">
            <label class="label" for="desc">Briefly describe your concern <span class="req">*</span></label>
            <textarea id="desc" class="textarea" rows="6" placeholder="Example: I received a demand letter and need advice on my options."></textarea>
            <div class="help">Minimum 20 characters. Avoid sensitive data.</div>
          </div>

          <label class="check">
            <input type="checkbox" id="agree" />
            <span>
              I agree to the
              <a href="#" id="openTerms" class="link-text">Terms</a>
              and
              <a href="#" id="openPrivacy" class="link-text">Privacy Policy</a>.
            </span>
          </label>
        </div>

        <button id="confirm" class="cta" disabled>
          <i class="fa-solid fa-calendar-check"></i>
          Confirm Appointment
        </button>

        <div id="toast" class="toast" role="status" aria-live="polite"></div>
      </div>
    </aside>
  </main>

  <!-- ===== Privacy Policy Modal ===== -->
  <div id="ppModal" class="pp-modal" aria-hidden="true">
    <div class="pp-modal__backdrop" data-close="true"></div>

    <div class="pp-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="ppModalTitle">
      <header class="pp-modal__header">
        <h3 id="ppModalTitle" class="pp-modal__title">
          <svg class="pp-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M7 2h8l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
            <path d="M15 2v4h4M8 9h8M8 13h8M8 17h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
          Privacy Policy
        </h3>
        <button type="button" class="pp-modal__close" id="ppCloseBtn" aria-label="Close privacy policy">
          &times;
        </button>
      </header>

      <div class="pp-modal__body">
        <iframe id="ppFrame" class="pp-modal__frame" title="Privacy Policy"
                src="about:blank" loading="lazy" referrerpolicy="no-referrer"></iframe>
      </div>
    </div>
  </div>

  <!-- ===== Terms of Use Modal (EMBED) ===== -->
  <div id="termsModal" class="pp-modal" aria-hidden="true">
    <div class="pp-modal__backdrop" data-close="true"></div>

    <div class="pp-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="termsModalTitle">
      <header class="pp-modal__header">
        <h3 id="termsModalTitle" class="pp-modal__title">
          <svg class="pp-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M7 2h8l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
            <path d="M15 2v4h4M8 10h8M8 14h8M8 18h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
          Terms of Use
        </h3>
        <button type="button" class="pp-modal__close" id="termsCloseBtn" aria-label="Close terms of use">
          &times;
        </button>
      </header>

      <div class="pp-modal__body">
        <iframe id="termsFrame" class="pp-modal__frame" title="Terms of Use"
                src="about:blank" loading="lazy" referrerpolicy="no-referrer"></iframe>
      </div>
    </div>
  </div>

  <!-- Business rules for the calendar -->
  <script>
    window.BUSINESS_CLOSED = {
      weekdays: <?= json_encode($closedWeekdaysJs, JSON_UNESCAPED_SLASHES) ?>,
      holidays: <?= json_encode(array_values($holidaysJs), JSON_UNESCAPED_SLASHES) ?>
    };
  </script>

  <script src="apptrial.js"></script>

  <script>
    // Close button
    document.getElementById('close-btn').addEventListener('click', ()=> {
      window.location.href = 'homepage.php';
    });

    // Generic modal wiring (Privacy + Terms)
    (function () {
      function wireModal(triggerId, modalId, frameId, url, closeBtnId) {
        const trigger = document.getElementById(triggerId);
        const modal   = document.getElementById(modalId);
        const frame   = document.getElementById(frameId);
        const closeBn = document.getElementById(closeBtnId);
        let lastFocus = null;

        function openModal(e){
          if (e) e.preventDefault();
          lastFocus = document.activeElement;
          frame.src = url;
          modal.classList.add('is-open');
          modal.setAttribute('aria-hidden','false');
          setTimeout(()=> closeBn?.focus(), 50);
          document.body.style.overflow = 'hidden';
        }
        function closeModal(){
          modal.classList.remove('is-open');
          modal.setAttribute('aria-hidden','true');
          document.body.style.overflow = '';
          frame.src = 'about:blank';
          lastFocus?.focus();
        }

        trigger?.addEventListener('click', openModal);
        trigger?.addEventListener('keydown', (e)=> {
          if (e.key === 'Enter' || e.key === ' ') openModal(e);
        });
        closeBn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (e)=> {
          if (e.target.dataset.close === 'true') closeModal();
        });
        window.addEventListener('keydown', (e)=> {
          if (modal?.classList.contains('is-open') && e.key === 'Escape') closeModal();
        });
      }

      // Privacy Policy embed
      wireModal('openPrivacy', 'ppModal', 'ppFrame', 'privacy_policy_embed.php', 'ppCloseBtn');

      // Terms of Use embed
      wireModal('openTerms', 'termsModal', 'termsFrame', 'termsofuse_embed.php', 'termsCloseBtn');
    })();
  </script>
</body>
</html>
