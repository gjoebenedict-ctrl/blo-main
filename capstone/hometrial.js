document.addEventListener('DOMContentLoaded', function() {
    // Existing JavaScript for the carousel functionality
    var nextBtn = document.querySelector('.next'),
        prevBtn = document.querySelector('.prev'),
        carousel = document.querySelector('.carousel'),
        list = document.querySelector('.list'),
        item = document.querySelectorAll('.item'),
        runningTime = document.querySelector('.carousel .timeRunning');

    let timeRunning = 3000;
    let timeAutoNext = 7000;

    nextBtn.onclick = function(){
        showSlider('next');
    };

    prevBtn.onclick = function(){
        showSlider('prev');
    };

    let runTimeOut;

    let runNextAuto = setTimeout(() => {
        nextBtn.click();
    }, timeAutoNext);

    function resetTimeAnimation() {
        runningTime.style.animation = 'none';
        runningTime.offsetHeight; /* trigger reflow */
        runningTime.style.animation = null;
        runningTime.style.animation = 'runningTime 7s linear 1 forwards';
    }

    function showSlider(type) {
        let sliderItemsDom = list.querySelectorAll('.carousel .list .item');
        if(type === 'next'){
            list.appendChild(sliderItemsDom[0]);
            carousel.classList.add('next');
        } else {
            list.prepend(sliderItemsDom[sliderItemsDom.length - 1]);
            carousel.classList.add('prev');
        }

        clearTimeout(runTimeOut);

        runTimeOut = setTimeout( () => {
            carousel.classList.remove('next');
            carousel.classList.remove('prev');
        }, timeRunning);

        clearTimeout(runNextAuto);
        runNextAuto = setTimeout(() => {
            nextBtn.click();
        }, timeAutoNext);

        resetTimeAnimation(); // Reset the running time animation
    }

    // Start the initial animation
    resetTimeAnimation();

    // --- ADDED: JavaScript for Hamburger Menu ---
    const hamburgerMenu = document.querySelector('.hamburger-menu');
    // Ensure this matches the class name in your HTML (changed to .main-nav)
    const mainNav = document.querySelector('.main-nav');

    if (hamburgerMenu && mainNav) { // Check if elements exist before adding event listeners
        hamburgerMenu.addEventListener('click', function() {
            mainNav.classList.toggle('active'); // Toggles the 'active' class on the navigation
        });

        // Optional: Close the menu when a navigation link is clicked
        const navLinks = document.querySelectorAll('.main-nav a'); // Select all anchor tags within .main-nav
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (mainNav.classList.contains('active')) {
                    mainNav.classList.remove('active'); // Remove 'active' class to close the menu
                }
            });
        });
    }
    // --- END ADDED CODE ---
});