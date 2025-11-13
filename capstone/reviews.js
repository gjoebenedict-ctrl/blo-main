document.addEventListener('DOMContentLoaded', function() {
    // ============================
    // ⭐ STAR RATING SYSTEM
    // ============================
    const starRatingContainer = document.getElementById('rating-input');
    const hiddenRatingValue = document.createElement('input');
    hiddenRatingValue.type = 'hidden';
    hiddenRatingValue.id = 'hidden_rating_value';
    hiddenRatingValue.name = 'rating_selection';
    starRatingContainer.appendChild(hiddenRatingValue);

    const starLabels = starRatingContainer.querySelectorAll('label');

    function updateStarColors(rating) {
        starLabels.forEach(label => {
            const inputForLabel = document.getElementById(label.getAttribute('for'));
            if (parseInt(inputForLabel.value) <= rating) {
                label.style.color = '#f9c74f';
            } else {
                label.style.color = '#ccc';
            }
        });
    }

    starRatingContainer.addEventListener('click', function(e) {
        const clickedStarLabel = e.target.closest('label');
        if (clickedStarLabel) {
            const clickedInput = document.getElementById(clickedStarLabel.getAttribute('for'));
            if (clickedInput) {
                hiddenRatingValue.value = clickedInput.value;
                updateStarColors(parseInt(clickedInput.value));
            }
        }
    });

    starRatingContainer.addEventListener('mouseover', function(e) {
        const hoveredStarLabel = e.target.closest('label');
        if (hoveredStarLabel) {
            const hoveredInput = document.getElementById(hoveredStarLabel.getAttribute('for'));
            if (hoveredInput) {
                updateStarColors(parseInt(hoveredInput.value));
            }
        }
    });

    starRatingContainer.addEventListener('mouseout', function() {
        const currentRating = hiddenRatingValue.value ? parseInt(hiddenRatingValue.value) : 0;
        updateStarColors(currentRating);
    });

    // ============================
    // 🖱️ DRAG SCROLL FOR CARDS
    // ============================
    const reviewContainer = document.querySelector('.review-container');

    if (reviewContainer) {
        let isDown = false;
        let startX;
        let scrollLeft;

        reviewContainer.addEventListener('mousedown', (e) => {
            isDown = true;
            reviewContainer.classList.add('active');
            startX = e.pageX - reviewContainer.offsetLeft;
            scrollLeft = reviewContainer.scrollLeft;
        });

        reviewContainer.addEventListener('mouseleave', () => {
            isDown = false;
            reviewContainer.classList.remove('active');
        });

        reviewContainer.addEventListener('mouseup', () => {
            isDown = false;
            reviewContainer.classList.remove('active');
        });

        reviewContainer.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - reviewContainer.offsetLeft;
            const walk = (x - startX) * 1;
            reviewContainer.scrollLeft = scrollLeft - walk;
        });

        reviewContainer.addEventListener('wheel', (e) => {
            if (e.deltaY !== 0) {
                e.preventDefault();
                reviewContainer.scrollLeft += e.deltaY;
            }
        });
    }

    // ============================
    // 🔹 CAROUSEL ARROWS FUNCTION
    // ============================
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');

    if (prevBtn && nextBtn && reviewContainer) {
        const cardWidth = reviewContainer.querySelector('.review-card').offsetWidth + 20;

        prevBtn.addEventListener('click', () => {
            reviewContainer.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });

        nextBtn.addEventListener('click', () => {
            reviewContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
        });
    }

    // ============================
    // 🔹 MODAL OPEN / CLOSE
    // ============================
    const modal = document.getElementById("reviewModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.querySelector(".closeBtn");

    openBtn.onclick = () => modal.style.display = "block";
    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = (e) => { if (e.target === modal) modal.style.display = "none"; }
});
