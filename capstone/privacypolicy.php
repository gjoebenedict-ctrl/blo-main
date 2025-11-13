<?php
include "connection.php";

// Ensure session is available before reading $_SESSION
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$client_id = $_SESSION['client_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Privacy Policy</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>

    <!-- Styles -->
    <link rel="stylesheet" href="privacy-policy.css" />
    <link rel="stylesheet" href="header.css" />
    <link rel="stylesheet" href="footer.css" />
</head>
<body>
    <?php include 'headertrial.php'; ?>

    <main class="privacy-page-wrapper" role="main">
        <div class="privacy-container" role="region" aria-labelledby="pp-title">
            <h2 id="pp-title" class="page-title">
                <!-- file-contract -->
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M7 2h8l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
                  <path d="M15 2v4h4M8 9h8M8 13h8M8 17h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Privacy Statement
            </h2>

            <p>At Banico Law Office, located in Makati City, Philippines, we treat the privacy of our visitors with the highest importance. This policy details the measures we take to preserve and safeguard the privacy of our visitors when they communicate with our site or personnel. This Privacy Policy has been approved and provided based on legal advice resources.</p>

            <p>In general, this website does not require its visitors to provide any personal information in order to consult the site. However, if visitors choose to contact our law office by the information provided in our Lawyer Biographies page and Contact Us page, we ask that visitors provide us with their name, contact number, and e-mail address.</p>

            <!-- Accordion Section: Cookies -->
            <section class="privacy-section expanded">
                <h3 class="sr-only">Cookies</h3>
                <button
                    class="section-header expanded"
                    type="button"
                    aria-expanded="true"
                    aria-controls="sec-cookies"
                    id="hdr-cookies"
                >
                    <span class="accordion-icon" aria-hidden="true">−</span>
                    <span class="section-title-text">
                      <!-- cookie-bite -->
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 12a8 8 0 0 1-8 8A8 8 0 0 1 4 8a8 8 0 0 0 8 0 4 4 0 0 0 4 4 4 4 0 0 0 4 0Z"/>
                        <circle cx="10" cy="10.5" r="1.1" fill="#fff"/>
                        <circle cx="13.5" cy="13" r="1.1" fill="#fff"/>
                        <circle cx="8.5" cy="14.5" r="1.1" fill="#fff"/>
                      </svg>
                      Cookies
                    </span>
                </button>
                <div id="sec-cookies" class="section-content" role="region" aria-labelledby="hdr-cookies">
                    <p>The Banico Law Office website may occasionally collect information regarding our visitors’ computer as they enter our website.</p>
                    <p>The data gathered will not identify anyone personally. It is strictly aggregate statistical data about our visitors and how they use resources on our site. No identifying personal information will be shared at any time via cookies.</p>
                    <p>Close to the above, data gathering can be about general online usage through files of cookies. When used, cookies are automatically placed on our visitors’ hard drives where information transferred to their computer can be found.</p>
                    <p>These cookies are designed to help us correct and improve our site’s service.</p>
                    <p>Visitors may elect to decline all cookies via their computer. Every computer has the ability to decline file downloads like cookies.</p>
                </div>
            </section>

            <!-- Accordion Section: Use of Information -->
            <section class="privacy-section">
                <h3 class="sr-only">Use of Information</h3>
                <button
                    class="section-header"
                    type="button"
                    aria-expanded="false"
                    aria-controls="sec-use"
                    id="hdr-use"
                >
                    <span class="accordion-icon" aria-hidden="true">+</span>
                    <span class="section-title-text">
                      <!-- circle-info -->
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 11v6M12 7.5h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                      </svg>
                      Use of Information
                    </span>
                </button>
                <div id="sec-use" class="section-content" role="region" aria-labelledby="hdr-use">
                    <p>Primarily, we collect and store data from our visitors to help us provide better service and products. The following are purposes we may use your information for:</p>
                    <ul>
                        <li>When you request information from us via a form or other electronic transmission, we may use your information to fulfil that request relating to our services.</li>
                        <li>We may notify you of changes to our website, products, or services that could affect our service to you.</li>
                    </ul>
                </div>
            </section>

            <!-- Accordion Section: Third Party Links -->
            <section class="privacy-section">
                <h3 class="sr-only">Third Party Links</h3>
                <button
                    class="section-header"
                    type="button"
                    aria-expanded="false"
                    aria-controls="sec-links"
                    id="hdr-links"
                >
                    <span class="accordion-icon" aria-hidden="true">+</span>
                    <span class="section-title-text">
                      <!-- up-right-from-square -->
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14 3h7v7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 3 10 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                      </svg>
                      Third Party Links
                    </span>
                </button>
                <div id="sec-links" class="section-content" role="region" aria-labelledby="hdr-links">
                    <p>The Banico Law Office website may contain links to third-party websites. Please be aware that we are not responsible for the privacy practices of these other sites. We encourage our users to be aware when they leave our site and to read the privacy statements of each and every website that collects personally identifiable information. This privacy policy applies solely to information collected by our website.</p>
                </div>
            </section>

            <!-- Accordion Section: Contacting Us -->
            <section class="privacy-section">
                <h3 class="sr-only">Contacting Us</h3>
                <button
                    class="section-header"
                    type="button"
                    aria-expanded="false"
                    aria-controls="sec-contact"
                    id="hdr-contact"
                >
                    <span class="accordion-icon" aria-hidden="true">+</span>
                    <span class="section-title-text">
                      <!-- envelope-open-text -->
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 4H4a2 2 0 0 0-2 2v1l10 6 10-6V6a2 2 0 0 0-2-2Z"/>
                        <path d="M22 9.5 12 15 2 9.5V18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2Z"/>
                        <path d="M7 9h5M7 12h3" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                      </svg>
                      Contacting Us
                    </span>
                </button>
                <div id="sec-contact" class="section-content" role="region" aria-labelledby="hdr-contact">
                    <p>If there are any questions regarding this privacy policy, you may contact us using the information provided on our “Contact Us” page.</p>
                    <p>
                        Banico Law Office<br>
                        Unit 201 NSR Building, 1837 Dallas St. corner Evangelista St., Brgy. Pio del Pilar, Makati City 1230, Philippines<br>
                        [Your Phone Number]<br>
                        [Your Email Address]
                    </p>
                </div>
            </section>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <!-- Back to Top -->
    <button id="backToTopBtn" class="back-to-top" type="button" aria-label="Back to top">
        <!-- arrow-up -->
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 4 5 11h4v9h6v-9h4L12 4Z"/>
        </svg>
    </button>

    <script>
        // Accessible accordion
        const headers = document.querySelectorAll('.section-header');
        headers.forEach((btn) => {
            btn.addEventListener('click', () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                // close all others
                headers.forEach((other) => {
                    if (other !== btn) {
                        other.classList.remove('expanded');
                        other.setAttribute('aria-expanded', 'false');
                        const otherIcon = other.querySelector('.accordion-icon');
                        if (otherIcon) otherIcon.textContent = '+';
                        const otherPanel = document.getElementById(other.getAttribute('aria-controls'));
                        if (otherPanel) otherPanel.style.display = 'none';
                        const otherSection = other.closest('.privacy-section');
                        if (otherSection) otherSection.classList.remove('expanded');
                    }
                });
                // toggle current
                btn.classList.toggle('expanded', !expanded);
                btn.setAttribute('aria-expanded', String(!expanded));
                const icon = btn.querySelector('.accordion-icon');
                if (icon) icon.textContent = !expanded ? '−' : '+';
                const panel = document.getElementById(btn.getAttribute('aria-controls'));
                if (panel) panel.style.display = !expanded ? 'block' : 'none';
                const section = btn.closest('.privacy-section');
                if (section) section.classList.toggle('expanded', !expanded);
            });
        });

        // Back to top
        const backToTopButton = document.getElementById("backToTopBtn");
        const onScroll = () => {
            const show = (document.body.scrollTop > 40) || (document.documentElement.scrollTop > 40);
            backToTopButton.classList.toggle('show', show);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        backToTopButton.addEventListener('click', () => {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    </script>
    
</body>
</html>
