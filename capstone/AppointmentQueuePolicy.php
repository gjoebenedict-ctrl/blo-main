<?php
session_start(); // Start the session if it hasn't been started already
include "connection.php"; // Siguraduhin na tama ang path ng connection.php
$client_id = isset($_SESSION['client_id']) ? $_SESSION['client_id'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment & Queueing Policy - Banico Law Office</title>
    <link rel="stylesheet" href="privacy-policy.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>
    <div class="my-custom-app-wrapper">
        <?php include 'headertrial.php'; // Siguraduhin na tama ang path ng headertrial.php ?>

        <div class="privacy-page-wrapper">
            <div class="privacy-container">
                <h2>Appointment & Queueing Policies</h2>

                <p>These policies outline the procedures for scheduling appointments and managing client flow at Banico Law Office to ensure efficient service and minimize waiting times.</p>

                <div class="privacy-section"> <div class="section-header">
                        <span class="accordion-icon">+</span> Appointment Scheduling
                    </div>
                    <div class="section-content">
                        <p>To ensure dedicated attention to each client, Banico Law Office operates primarily on an appointment basis for consultations, meetings, and other legal services. We strive to provide personalized service and minimize wait times.</p>
                        <ul>
                            <li>Appointments can be scheduled through our online appointment system, which is the most efficient way to secure your preferred time.</li>
                            <li>When scheduling an appointment, clients are required to provide their full name, contact information (phone number and email address), and a concise description of the legal matter for which they seek assistance. This information allows our attorneys to prepare for the consultation and provide the most effective service.</li>
                            <li>We will make reasonable efforts to accommodate your preferred appointment time. However, please note that appointment availability is subject to the schedules of our attorneys and the demands of our practice.</li>
                            <li>Clients will receive a confirmation of their appointment via SMS and email immediately upon completion of the online appointment form process. Please ensure that the contact information you provide is accurate to facilitate timely confirmation.</li>
                            <li>A maximum of six (6) clients can be accommodated per day for scheduled appointments: three (3) in the morning (8:00 AM - 12:00 PM) and three (3) in the afternoon (1:00 PM - 5:00 PM).</li>
                        </ul>
                    </div>
                </div>

                <div class="privacy-section">
                    <div class="section-header">
                        <span class="accordion-icon">+</span> Rescheduling and Cancellation
                    </div>
                    <div class="section-content">
                        <p>We understand that unforeseen circumstances may arise. To allow us to serve all clients effectively, we request the following:</p>
                        <ul>
                            <li>Clients must notify Banico Law Office at least 24 to 48 hours in advance to reschedule or cancel a scheduled appointment. This advance notice enables us to offer the time slot to another client.</li>
                            <li>Failure to provide the required notice of rescheduling or cancellation may result in the cancellation of your appointment.</li>
                            <li>Banico Law Office reserves the right to reschedule or cancel appointments due to unforeseen circumstances, such as attorney unavailability due to court hearings, illness, or other emergencies. In such cases, we will make every effort to notify affected clients as soon as possible and offer alternative arrangements.</li>
                        </ul>
                    </div>
                </div>

                <div class="privacy-section">
                    <div class="section-header">
                        <span class="accordion-icon">+</span> Punctuality
                    </div>
                    <div class="section-content">
                        <p>To ensure that all clients receive the full attention they deserve, and to minimize disruptions to our schedule, we adhere to the following:</p>
                        <ul>
                            <li>Clients are expected to arrive at Banico Law Office punctually for their scheduled appointments.</li>
                            <li>Clients arriving more than fifteen (15) minutes after their scheduled appointment time may be required to reschedule, subject to attorney availability. This policy helps us maintain the schedule for other clients who have made timely arrangements.</li>
                            <li>Our attorneys will make reasonable efforts to begin appointments at the scheduled time. However, clients should be aware that delays may occasionally occur due to court schedules, prior client meetings that run longer than expected, or other professional obligations. We appreciate your understanding in such situations.</li>
                        </ul>
                    </div>
                </div>

                <div class="privacy-section">
                    <div class="section-header">
                        <span class="accordion-icon">+</span> Queueing System
                    </div>
                    <div class="section-content">
                        <p>While our services are primarily by appointment, we understand that some clients may require immediate assistance. In such cases, we offer a limited walk-in service, subject to attorney availability, with scheduled appointments taking priority.</p>
                        <ul>
                            <li>Clients with scheduled appointments will be given priority. If an attorney becomes available before the next scheduled appointment due to an earlier appointment finishing ahead of time, a walk-in client may be seen.</li>
                            <li>Clients without appointments will be seen on a first-come, first-served basis *after* those with scheduled appointments, subject to the availability of an attorney.</li>
                            <li>To manage walk-in clients, a queueing system may be implemented.</li>
                            <li>We will accommodate a maximum of three (3) walk-in clients in the morning (8:00 AM - 12:00 PM) and three (3) walk-in clients in the afternoon (1:00 PM - 5:00 PM). This ensures that clients with scheduled appointments are seen in a timely manner and that walk-in clients receive appropriate attention.</li>
                            <li>Upon arrival, walk-in clients will be given a queue number and provided with an estimated waiting time. We appreciate your patience, and we will do our best to minimize any inconvenience.</li>
                        </ul>
                    </div>
                </div>

                <div class="privacy-section">
                    <div class="section-header">
                        <span class="accordion-icon">+</span> Client Conduct
                    </div>
                    <div class="section-content">
                        <p>To maintain a professional and respectful environment for all clients and staff, we expect the following standards of conduct:</p>
                        <ul>
                            <li>Clients are expected to conduct themselves in a respectful and professional manner while at Banico Law Office.</li>
                            <li>Banico Law Office reserves the right to refuse service, reschedule appointments, or request that a client leave the premises if their behavior is disruptive, disrespectful, or interferes with our operations or the ability to provide effective legal services to other clients.</li>
                        </ul>
                    </div>
                </div>

                <div class="privacy-section">
                    <div class="section-header">
                        <span class="accordion-icon">+</span> Policy Updates
                    </div>
                    <div class="section-content">
                        <p>These policies may be updated or modified at any time to ensure the continued efficiency and quality of our services. We will provide notification of any material changes through our website or other appropriate communication channels. We encourage clients to review these policies periodically.</p>
                    </div>
                </div>
            </div>
        </div>

        <?php
            include 'footer.php';
        ?>

        <div class="footer-bottom">
            Copyright © 2025 Banico Law Office. All Rights Reserved. &nbsp;&nbsp;&nbsp; Powered by <a href="#" target="_blank">Your Web Design Company</a>
        </div>

        <button onclick="scrollToTop()" id="backToTopBtn" title="Go to top">↑</button>
    </div>

    <script>
        const sectionHeaders = document.querySelectorAll('.section-header');
        const privacySections = document.querySelectorAll('.privacy-section');

        // Function to close all sections except the one being opened
        function closeAllSectionsExcept(currentSection) {
            privacySections.forEach(section => {
                if (section !== currentSection && section.classList.contains('expanded')) {
                    section.classList.remove('expanded');
                    const otherHeader = section.querySelector('.section-header');
                    const otherIcon = otherHeader.querySelector('.accordion-icon');
                    otherHeader.classList.remove('expanded');
                    otherHeader.nextElementSibling.style.display = 'none';
                    otherIcon.textContent = '+';
                }
            });
        }

        sectionHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const currentSection = header.parentNode;
                const isExpanded = currentSection.classList.contains('expanded');

                closeAllSectionsExcept(currentSection); // Close other open sections

                currentSection.classList.toggle('expanded');
                header.classList.toggle('expanded');
                header.nextElementSibling.style.display = isExpanded ? 'none' : 'block';

                const icon = header.querySelector('.accordion-icon');
                icon.textContent = header.classList.contains('expanded') ? '-' : '+';
            });
        });

        // Removed the code that expanded the first section on page load.
        // Now, all sections will be collapsed by default.

        let backToTopButton = document.getElementById("backToTopBtn");

        window.onscroll = function() {scrollFunction()};

        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                backToTopButton.style.display = "block";
            } else {
                backToTopButton.style.display = "none";
            }
        }

        function scrollToTop() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }

        function showSidebar() {
            document.getElementById("mySidebar").classList.add("show-sidebar");
        }
 
        function hideSidebar() {
            document.getElementById("mySidebar").classList.remove("show-sidebar");
        }
    </script>
</body>
</html>