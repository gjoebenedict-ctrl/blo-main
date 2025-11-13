document.addEventListener('DOMContentLoaded', function() {
    const hamburgerMenu = document.querySelector('.hamburger-menu');
    const mainNav = document.querySelector('.main-nav');
    const body = document.body; // Reference sa body element

    if (hamburgerMenu && mainNav) {
        hamburgerMenu.addEventListener('click', function() {
            mainNav.classList.toggle('active');
            body.classList.toggle('no-scroll'); // Toggle no-scroll class sa body
        });

        // Close the menu when a navigation link is clicked and remove no-scroll
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (mainNav.classList.contains('active')) {
                    mainNav.classList.remove('active');
                    body.classList.remove('no-scroll'); // Remove no-scroll
                }
            });
        });
    }
});
