document.addEventListener('DOMContentLoaded', function() {
    const practiceAreaCards = document.querySelectorAll('.practice-area-card');
    const slideshowImage = document.getElementById('slideshow-image');
    const slideshowTitle = document.getElementById('slideshow-title');
    const slideshowDescription = document.getElementById('slideshow-description');
    const scrollContainer = document.querySelector('.scrollable-practice-areas'); // This is the viewport for cards
    const cardsWrapper = document.querySelector('.cards-wrapper'); // *** NEW: The element we will translate ***
    const practiceAreasSection = document.querySelector('.practice-areas'); // The main section
    const body = document.body;

    let currentCardIndex = 0;
    let isSectionActive = false;

    // Function to update the slideshow image
    function updateSlideshowImage(imageSrc, altText) {
        if (slideshowImage.src !== imageSrc) {
            slideshowImage.style.opacity = 0;
            setTimeout(() => {
                slideshowImage.src = imageSrc;
                slideshowImage.alt = altText;
                slideshowImage.style.opacity = 1;
            }, 300);
        }
    }

    // Function to update the slideshow TEXT
    function updateSlideshowText(title, description) {
        slideshowTitle.textContent = title;
        slideshowDescription.innerHTML = description;
    }

    // Function to update active card class and slideshow content AND translate the cards wrapper
    function updateActiveCard(index) {
        if (index < 0 || index >= practiceAreaCards.length) {
            return;
        }

        // Only proceed if the active card has actually changed
        if (currentCardIndex === index && practiceAreaCards[index].classList.contains('active')) {
            return;
        }

        // 1. Remove active class from all cards, add to new active
        practiceAreaCards.forEach(card => card.classList.remove('active'));
        const newActiveCard = practiceAreaCards[index];
        newActiveCard.classList.add('active');

        // 2. Update slideshow image and text
        updateSlideshowImage(newActiveCard.dataset.image, newActiveCard.dataset.alt);
        updateSlideshowText(newActiveCard.querySelector('h3').textContent, newActiveCard.querySelector('p').innerHTML);

        // 3. *** NEW: Translate the cardsWrapper to show the active card ***
        // Calculate the target Y position based on the new active card's offsetTop
        // We want the new active card to be at the top of the scrollContainer's viewport
        const targetOffset = newActiveCard.offsetTop;
        cardsWrapper.style.transform = `translateY(-${targetOffset}px)`;
        // Adjust the transition duration for smoother movement if needed
        cardsWrapper.style.transition = 'transform 0.5s ease-out';


        currentCardIndex = index; // Update the global current index
    }

    // --- Initial Setup and Observers ---

    // Initialize with the first practice area's data on load
    if (practiceAreaCards.length > 0) {
        updateActiveCard(0); // This sets active class and updates slideshow for the first card
    }

    // Intersection Observer to detect when the .practice-areas section is fully in view
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.target === practiceAreasSection) {
                if (entry.isIntersecting && entry.intersectionRatio >= 0.99) { // Section is almost fully visible
                    if (!isSectionActive) {
                        isSectionActive = true;
                        body.classList.add('no-scroll');

                        // Force scroll/translate to the first card when entering the section
                        currentCardIndex = 0;
                        updateActiveCard(0); // This will call translateY(0)
                    }
                } else if (!entry.isIntersecting && isSectionActive) { // Section leaves viewport
                    isSectionActive = false;
                    body.classList.remove('no-scroll');
                }
            }
        });
    }, {
        threshold: [0, 0.99, 1]
    });

    sectionObserver.observe(practiceAreasSection);

    // --- Global Wheel Event Listener for Custom Scroll ---
    window.addEventListener('wheel', function(e) {
        if (isSectionActive) {
            e.preventDefault();

            const scrollDirection = e.deltaY > 0 ? 1 : -1;

            let nextCardIndex = currentCardIndex + scrollDirection;

            // Clamp nextCardIndex and handle exiting the section
            if (nextCardIndex < 0) { // Scrolling up past the first card
                nextCardIndex = 0; // Stay at first card
                isSectionActive = false;
                body.classList.remove('no-scroll');
                window.scrollBy(0, e.deltaY); // Allow page to scroll further up
                return;
            } else if (nextCardIndex >= practiceAreaCards.length) { // Scrolling down past the last card
                nextCardIndex = practiceAreaCards.length - 1; // Stay at last card
                isSectionActive = false;
                body.classList.remove('no-scroll');
                window.scrollBy(0, e.deltaY); // Allow page to scroll further down
                return;
            }

            // Update the active card, which will also translate the wrapper
            updateActiveCard(nextCardIndex);

        }
    }, { passive: false });

    // --- Click event listener for direct scroll to card ---
    practiceAreaCards.forEach((card, index) => {
        card.addEventListener('click', function(e) {
            e.preventDefault();

            // Update the active card, which will also translate the wrapper
            updateActiveCard(index);
        });
    });

    // --- Window Resize Listener ---
    window.addEventListener('resize', function() {
        if (isSectionActive) {
            // Re-translate to current active card to maintain its position on resize
            if (practiceAreaCards[currentCardIndex]) {
                 updateActiveCard(currentCardIndex); // This will recalculate offset and re-translate
            }
        }
    });
});
