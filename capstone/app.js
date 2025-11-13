const toggleButton = document.getElementById('toggle-btn');
const sidebar = document.getElementById('sidebar');

function toggleSidebar() {
    sidebar.classList.toggle('close');
    toggleButton.classList.toggle('rotate');
    closeAllSubMenus();
}

function toggleSubMenu(button) {
    if (!button.nextElementSibling.classList.contains('show')) {
        closeAllSubMenus();
    }

    button.nextElementSibling.classList.toggle('show');
    button.classList.toggle('rotate');

    if (sidebar.classList.contains('close')) {
        sidebar.classList.remove('close');
        toggleButton.classList.toggle('rotate');
    }
}

function closeAllSubMenus() {
    Array.from(sidebar.getElementsByClassName('show')).forEach(ul => {
        ul.classList.remove('show');
        ul.previousElementSibling.classList.remove('rotate');
    });
}

function updateDateTime() {
    const now = new Date();
    const formattedDateTime = now.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        second: '2-digit'
    });
    document.getElementById('datetime').textContent = formattedDateTime;
}

function sortTableByDate(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = Array.from(tbody.getElementsByTagName('tr'));

    rows.sort((a, b) => {
        const dateA = new Date(a.cells[0].textContent);
        const dateB = new Date(b.cells[0].textContent);
        return dateA - dateB;
    });

    tbody.innerHTML = '';
    rows.forEach(row => tbody.appendChild(row));
}

function paginateTable(tableId, rowsPerPage = 10) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = tbody.getElementsByTagName('tr');
    const numRows = rows.length;
    const numPages = Math.ceil(numRows / rowsPerPage);
    let currentPage = 1;

    function displayRows(page) {
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        for (let i = 0; i < numRows; i++) {
            rows[i].style.display = (i >= start && i < end) ? '' : 'none';
        }
    }

    function createPaginationButtons() {
        let existingPagination = table.parentNode.querySelector('.pagination');
        if (existingPagination) existingPagination.remove();

        const paginationContainer = document.createElement('div');
        paginationContainer.className = 'pagination';

        const prevButton = document.createElement('button');
        prevButton.textContent = 'Previous';
        prevButton.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                displayRows(currentPage);
                updateActiveButton();
            }
        });
        paginationContainer.appendChild(prevButton);

        for (let i = 1; i <= numPages; i++) {
            const pageButton = document.createElement('button');
            pageButton.textContent = i;
            pageButton.addEventListener('click', () => {
                currentPage = i;
                displayRows(currentPage);
                updateActiveButton();
            });
            paginationContainer.appendChild(pageButton);
        }

        const nextButton = document.createElement('button');
        nextButton.textContent = 'Next';
        nextButton.addEventListener('click', () => {
            if (currentPage < numPages) {
                currentPage++;
                displayRows(currentPage);
                updateActiveButton();
            }
        });
        paginationContainer.appendChild(nextButton);

        table.parentNode.insertBefore(paginationContainer, table.nextSibling);
        displayRows(currentPage);
        updateActiveButton();
    }

    function updateActiveButton() {
        const paginationButtons = table.parentNode.querySelector('.pagination').getElementsByTagName('button');
        for (let i = 1; i < paginationButtons.length - 1; i++) {
            paginationButtons[i].classList.remove('active');
            if (parseInt(paginationButtons[i].textContent) === currentPage) {
                paginationButtons[i].classList.add('active');
            }
        }
    }

    if (numPages > 1) {
        createPaginationButtons();
    } else {
        displayRows(currentPage);
    }
}

window.toggleProfilePictureActions = function () {
    const actionsContainer = document.getElementById('profilePictureActions');
    const form = document.getElementById('profilePictureUploadForm');

    if (form.style.display === 'block') {
        form.style.display = 'none';
    }

    if (actionsContainer.style.display === 'flex') {
        actionsContainer.style.display = 'none';
    } else {
        actionsContainer.style.display = 'flex';
        actionsContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
};

window.showUploadForm = function () {
    const form = document.getElementById('profilePictureUploadForm');
    const actionsContainer = document.getElementById('profilePictureActions');

    actionsContainer.style.display = 'none';
    form.style.display = 'block';
    form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
};

window.cancelUpload = function () {
    const form = document.getElementById('profilePictureUploadForm');
    const actionsContainer = document.getElementById('profilePictureActions');

    form.style.display = 'none';
    document.getElementById('profile_picture_input').value = '';
    actionsContainer.style.display = 'flex';
    actionsContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
};

document.addEventListener('DOMContentLoaded', () => {
    updateDateTime();
    setInterval(updateDateTime, 1000);

    sortTableByDate('appointmentTable');
    paginateTable('appointmentTable');

    const messageElement = document.querySelector('.form-message');
    const profilePictureUploadForm = document.getElementById('profilePictureUploadForm');
    const profilePictureActions = document.getElementById('profilePictureActions');
    const profileImageWrapper = document.querySelector('.profile-image-wrapper');

    if (messageElement) {
        if (profilePictureUploadForm) profilePictureUploadForm.style.display = 'block';
        else if (profilePictureActions) profilePictureActions.style.display = 'flex';
        messageElement.scrollIntoView({ behavior: 'smooth', block: 'center' });

        setTimeout(() => {
            messageElement.style.opacity = '0';
            messageElement.style.transition = 'opacity 1s ease-out';
            setTimeout(() => {
                messageElement.remove();
            }, 1000);
        }, 5000);
    }

    document.addEventListener('click', function (event) {
        if (profileImageWrapper && profilePictureActions && profilePictureUploadForm) {
            if (
                !profileImageWrapper.contains(event.target) &&
                !profilePictureActions.contains(event.target) &&
                !profilePictureUploadForm.contains(event.target) &&
                profilePictureActions.style.display === 'flex'
            ) {
                profilePictureActions.style.display = 'none';
            }
        }
    });
});
