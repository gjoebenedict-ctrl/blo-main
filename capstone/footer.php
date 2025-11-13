<?php
// Optional: pass $clientIdParam from the page that includes this file
$clientIdParam = isset($clientIdParam) ? $clientIdParam : '';
?>
<link rel="stylesheet" href="footer.css">

<footer class="bl-footer" role="contentinfo">
  <div class="bl-footer__inner">
    <section class="bl-footer__col">
      <h3 class="bl-footer__title">Quick links</h3>
      <ul class="bl-footer__links">
        <li><a href="#">About Us</a></li>
        <li><a href="attorney.php">Our Attorneys</a></li>
        <li><a href="Inquire.php<?= htmlspecialchars($clientIdParam) ?>">Set Appointment</a></li>
        <li><a href="privacypolicy.php">Privacy Policy</a></li>
        <li><a href="termsofuse.php">Terms of Use</a></li>
      </ul>
    </section>

    <section class="bl-footer__col">
      <h3 class="bl-footer__title">Contact us</h3>
      <address class="bl-footer__address">
        Unit 201 NSR Building<br>
        1837 Dallas St. Corner Evangelista St.<br>
        Brgy. Pio del Pilar, Makati City<br>
        1230 Philippines
      </address>
      <p class="bl-footer__contact"><a href="mailto:info@banicolaw.ph">info@banicolaw.ph</a></p>
      <p class="bl-footer__contact">(632) 8812-0870 <span class="bl-muted">(Connecting all Departments)</span></p>
      <p class="bl-footer__contact">(632) 8815-4652</p>
      <p class="bl-footer__contact">(632) 8811-4382</p>
    </section>
  </div>

  <div class="bl-footer__bottom">
    <p>
      © <?= date('Y') ?> Banico Law Office. All Rights Reserved.
      <span class="sep">•</span>
      Powered by <a href="#" target="_blank" rel="noopener">Your Web Design Company</a>
    </p>
  </div>
</footer>

<button id="backToTopBtn" class="bl-backtotop" aria-label="Back to top">↑</button>

<script>
(function(){
  const btn = document.getElementById('backToTopBtn');
  const toggle = () => {
    if (window.scrollY > 300) { btn.style.opacity = '1'; btn.style.pointerEvents = 'auto'; }
    else { btn.style.opacity = '0'; btn.style.pointerEvents = 'none'; }
  };
  window.addEventListener('scroll', toggle, {passive:true});
  toggle();
  btn.addEventListener('click', () => window.scrollTo({top:0, behavior:'smooth'}));
})();
</script>
