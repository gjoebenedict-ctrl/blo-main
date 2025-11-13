<?php
include "connection.php";

// session (only if you really need client_id elsewhere)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$client_id = $_SESSION['client_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Terms of Use</title>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>

  <!-- Styles -->
  <link rel="stylesheet" href="header.css"/>
  <link rel="stylesheet" href="tou.css"/>
  <link rel="stylesheet" href="footer.css"/>
</head>
<body>
  <?php include 'headertrial.php'; ?>

  <main class="terms-page-wrapper" role="main">
    <section class="terms-container" role="region" aria-labelledby="tou-title">
      <h1 id="tou-title" class="page-title">
        <!-- document icon -->
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M7 2h8l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
          <path d="M15 2v4h4M8 10h8M8 14h8M8 18h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        Terms of Use
      </h1>

      <p class="intro-text">
        These are the terms and conditions for your use of our website. Please read them carefully.
        By using this website, you indicate your acceptance of these terms and conditions.
      </p>

      <!-- SECTION 1 -->
      <section class="terms-section expanded">
        <h2 class="sr-only">Site Access</h2>
        <button
          class="terms-header expanded"
          type="button"
          aria-expanded="true"
          aria-controls="sec-access"
          id="hdr-access"
        >
          <span class="terms-icon" aria-hidden="true">−</span>
          <span class="terms-title-text">
            <!-- door icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M5 21h14v-2H5v2ZM7 3h10v14H7z"/>
              <circle cx="10" cy="10" r="1.2" fill="#fff"/>
            </svg>
            Site Access
          </span>
        </button>
        <div id="sec-access" class="terms-content" role="region" aria-labelledby="hdr-access" style="display:block;">
          <p>1.1 You will be able to access the majority of this Website without having to register any details with us.</p>
        </div>
      </section>

      <!-- SECTION 2 -->
      <section class="terms-section">
        <h2 class="sr-only">Use of Website</h2>
        <button
          class="terms-header"
          type="button"
          aria-expanded="false"
          aria-controls="sec-use"
          id="hdr-use"
        >
          <span class="terms-icon" aria-hidden="true">+</span>
          <span class="terms-title-text">
            <!-- cursor icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="m4 3 8 18 2-7 7-2L4 3z"/>
            </svg>
            Use of Website
          </span>
        </button>
        <div id="sec-use" class="terms-content" role="region" aria-labelledby="hdr-use">
          <p>2.1 You are permitted to use our website for your own purposes and to download material from this Website provided that you do not modify any content without our consent. Material on this website must not be republished online or offline without our permission.</p>
          <p>2.2 Unless otherwise indicated, the copyright and other intellectual property rights in all material on this Website are owned by us and must not be reproduced without our prior consent.</p>
          <p>2.3 Subject to paragraph 2.1, no part of this Website may be reproduced without our prior written permission.</p>
        </div>
      </section>

      <!-- SECTION 3 -->
      <section class="terms-section">
        <h2 class="sr-only">Site Uptime</h2>
        <button
          class="terms-header"
          type="button"
          aria-expanded="false"
          aria-controls="sec-uptime"
          id="hdr-uptime"
        >
          <span class="terms-icon" aria-hidden="true">+</span>
          <span class="terms-title-text">
            <!-- clock icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/>
              <path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Site Uptime
          </span>
        </button>
        <div id="sec-uptime" class="terms-content" role="region" aria-labelledby="hdr-uptime">
          <p>3.1 We take all reasonable steps to ensure that this Website is available 24 hours every day, 365 days per year. However, websites do sometimes encounter downtime due to server, maintenance, and other technical issues. Therefore we will not be liable if this website is unavailable at any time.</p>
          <p>3.2 This Website may be temporarily unavailable due to issues such as system failure, maintenance or repair or for reasons beyond our control. Where possible we will try to give our visitors advance warning of maintenance issues but shall not be obliged to do so.</p>
        </div>
      </section>

      <!-- SECTION 4 -->
      <section class="terms-section">
        <h2 class="sr-only">Visitor Conduct</h2>
        <button
          class="terms-header"
          type="button"
          aria-expanded="false"
          aria-controls="sec-conduct"
          id="hdr-conduct"
        >
          <span class="terms-icon" aria-hidden="true">+</span>
          <span class="terms-title-text">
            <!-- user-shield icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M12 2 4 5v6c0 5 4 8 8 9 4-1 8-4 8-9V5l-8-3z"/>
              <path d="M9.5 12.5 11 14l3.5-3.5" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            Visitor Conduct
          </span>
        </button>
        <div id="sec-conduct" class="terms-content" role="region" aria-labelledby="hdr-conduct">
          <p>4.1 With the exception of personally identifiable information, the use of which is covered under our Privacy Policy, any material you send to or through this Website shall be considered non-proprietary and not confidential, unless you are obtaining legal advice, or in any case where an attorney-client privilege may arise.</p>
          <p>4.2 When using this website you shall not send to or from this Website any material:</p>
          <ul>
            <li>(a) for which you have not obtained all necessary consents;</li>
            <li>(b) that is discriminatory, obscene, pornographic, defamatory, liable to incite racial hatred, in breach of confidentiality or privacy, which may cause annoyance or inconvenience to others, which encourages or constitutes conduct that would be deemed a criminal offense, give rise to a civil liability, or otherwise is contrary to law;</li>
            <li>(c) which is harmful in nature including, and without limitation, computer viruses, Trojan horses, corrupted data, or other potentially harmful software or data.</li>
          </ul>
        </div>
      </section>

      <!-- SECTION 5 -->
      <section class="terms-section">
        <h2 class="sr-only">Links</h2>
        <button
          class="terms-header"
          type="button"
          aria-expanded="false"
          aria-controls="sec-links"
          id="hdr-links"
        >
          <span class="terms-icon" aria-hidden="true">+</span>
          <span class="terms-title-text">
            <!-- external-link icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M14 3h7v7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 3 10 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Links
          </span>
        </button>
        <div id="sec-links" class="terms-content" role="region" aria-labelledby="hdr-links">
          <p>5.1 Any links to third party websites located on this website are provided for your convenience only. We have not reviewed each third party website and have no responsibility for such third party websites or their content. We do not endorse the third party websites or make representations about them or any material contained in them. If you choose to access a third party website linked to from this Website, it is at your own risk.</p>
          <p>5.2 If you would like to link to this Website, you may only do so on the basis that you link to, but do not replicate, any page on this Website, and subject to the following conditions:</p>
          <ul>
            <li>(a) you do not in any way imply that we are endorsing any services or products unless this has been specifically agreed with us;</li>
            <li>(b) you do not misrepresent your relationship with us or present any false information about us;</li>
            <li>(c) you do not link from a website that is not owned by you; and</li>
            <li>(d) your website does not contain content that is offensive, indecent, controversial, or infringes any intellectual property rights or other rights of any person.</li>
          </ul>
          <p>5.3 If you choose to link to our website in breach of Paragraph 5.2 you shall fully indemnify us for any loss or damage suffered as a result of your actions.</p>
        </div>
      </section>

      <!-- SECTION 6 -->
      <section class="terms-section">
        <h2 class="sr-only">Disclaimer</h2>
        <button
          class="terms-header"
          type="button"
          aria-expanded="false"
          aria-controls="sec-disclaimer"
          id="hdr-disclaimer"
        >
          <span class="terms-icon" aria-hidden="true">+</span>
          <span class="terms-title-text">
            <!-- info-shield icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M12 2 4 5v6c0 5 4 8 8 9 4-1 8-4 8-9V5l-8-3z"/>
              <path d="M12 10v6M12 7.5h.01" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            Disclaimer
          </span>
        </button>
        <div id="sec-disclaimer" class="terms-content" role="region" aria-labelledby="hdr-disclaimer">
          <p>6.1 We take all reasonable steps to ensure that all information posted on this website is correct. However, we do not guarantee the correctness or completeness of material on this website. We may make changes to the material on this website at any time and without notice. The material on this website may be out of date, or on rare occasions incorrect and we make no commitment to ensure that such material is correct or up to date.</p>
          <p>6.2 The material at this website is provided without any conditions or warranties of any kind. To the maximum extent permitted by law, we provide access and use of this website on the basis that we exclude all representations, warranties and conditions which but for these Terms may have effect in relation to this Website.</p>
        </div>
      </section>

      <!-- SECTION 7 -->
      <section class="terms-section">
        <h2 class="sr-only">Exclusion of Liability</h2>
        <button
          class="terms-header"
          type="button"
          aria-expanded="false"
          aria-controls="sec-liability"
          id="hdr-liability"
        >
          <span class="terms-icon" aria-hidden="true">+</span>
          <span class="terms-title-text">
            <!-- scale icon -->
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M11 4V2h2v2h5v2h-5.05c.03.33.18.66.43.91l4.62 4.62a3.5 3.5 0 1 1-4.95 0L14 9.53V20h3v2H7v-2h3V9.53L6.95 7.53a2.5 2.5 0 0 1-.43-.91H1V4h5V2h2v2h3zM17.5 10.5L15 8l-2.5 2.5h5zM8.5 10.5L7 8 4.5 10.5h4z"/>
            </svg>
            Exclusion of Liability
          </span>
        </button>
        <div id="sec-liability" class="terms-content" role="region" aria-labelledby="hdr-liability">
          <p>7.1 Neither we nor any other party (whether or not involved in producing, maintaining or delivering this Website), shall be liable or responsible for any kind of loss or damage that may result to you or a third party as a result of your or their use of our website. This exclusion shall include servicing or repair costs and, without limitation, any other direct, indirect or consequential loss, and whether in tort or contract or otherwise in connection with this website.</p>
          <p>7.2 Nothing in these Terms shall exclude or limit liability for (i) death or personal injury caused by negligence; (ii) fraud; (iii) misrepresentation as to a fundamental matter; or (iv) any liability which cannot be excluded or limited under the law of the Philippines.</p>
        </div>
      </section>
    </section>
  </main>

  <?php include 'footer.php'; ?>

  <!-- Back to Top -->
  <button id="backToTopBtn" class="back-to-top" type="button" aria-label="Back to top">
    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M12 4 5 11h4v9h6v-9h4L12 4Z"/>
    </svg>
  </button>

  <script>
    // Accessible accordion
    const headers = document.querySelectorAll('.terms-header');
    headers.forEach(btn => {
      btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';

        // close others
        headers.forEach(other => {
          if (other !== btn) {
            other.classList.remove('expanded');
            other.setAttribute('aria-expanded', 'false');
            const otherIcon = other.querySelector('.terms-icon');
            if (otherIcon) otherIcon.textContent = '+';
            const otherPanel = document.getElementById(other.getAttribute('aria-controls'));
            if (otherPanel) otherPanel.style.display = 'none';
            const otherSection = other.closest('.terms-section');
            if (otherSection) otherSection.classList.remove('expanded');
          }
        });

        // toggle this one
        btn.classList.toggle('expanded', !expanded);
        btn.setAttribute('aria-expanded', String(!expanded));
        const icon = btn.querySelector('.terms-icon');
        if (icon) icon.textContent = !expanded ? '−' : '+';
        const panel = document.getElementById(btn.getAttribute('aria-controls'));
        if (panel) panel.style.display = !expanded ? 'block' : 'none';
        const section = btn.closest('.terms-section');
        if (section) section.classList.toggle('expanded', !expanded);
      });
    });

    // Back to Top
    const backToTopButton = document.getElementById('backToTopBtn');
    const onScroll = () => {
      const show = (document.body.scrollTop > 40) || (document.documentElement.scrollTop > 40);
      backToTopButton.classList.toggle('show', show);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    backToTopButton.addEventListener('click', () => {
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    });
  </script>
</body>
</html>
