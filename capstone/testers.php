<?php
session_start();

include "connection.php";

$isLoggedIn = isset($_SESSION['client_id']);

if ($isLoggedIn) {
    $loginText = "Logout";
    $loginLink = "logout.php";
    $clientIdParam = "?client_id=" . $_SESSION['client_id'];
} else {
    $loginText = "Login";
    $loginLink = "Login.php";
    $clientIdParam = "";
}

$practice_areas = [];

try {
    if (isset($conn) && $conn instanceof PDO) {
        $stmt = $conn->prepare("SELECT practice_id, title, description, image, alt_text FROM practice ORDER BY practice_id ASC");
        $stmt->execute();
        $practice_areas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif (isset($conn) && $conn instanceof mysqli) {
        $query = "SELECT practice_id, title, description, image, alt_text FROM practice ORDER BY practice_id ASC";
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->execute();
            $stmt->bind_result($practice_id, $title, $description, $image, $alt_text);

            while ($stmt->fetch()) {
                $practice_areas[] = [
                    'practice_id' => $practice_id,
                    'title' => $title,
                    'description' => $description,
                    'image' => $image,
                    'alt_text' => $alt_text
                ];
            }
            $stmt->close();
        } else {
            error_log("MySQLi Prepare Error: " . $conn->error);
        }
    } else {
        error_log("Database connection object (\$conn) is not a valid PDO or MySQLi instance or is not set.");
    }
} catch (PDOException $e) {
    error_log("Database Error (PDO): " . $e->getMessage());
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Scroll Section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="testers.css">
</head>
<body>

    <header class="main-header">
        <div class="header-left">
            <div class="menu-icon" onclick="showSidebar()">☰</div>
        </div>
        <div class="logo-container">
            <img src="https://live.staticflickr.com/65535/54481544782_64fbc90af3_h.jpg" alt="Banico Law Office Logo" class="logo">
        </div>
    </header>

    <?php include 'usersidebar.php'; ?>

    <div class="sticky-wrapper" id="stickyWrapper">
        <section id="dynamicScrollSection" class="dynamic-scroll-section d-flex align-items-center justify-content-center">
            <div class="container">
                <div class="row align-items-center" id="contentRow">
                    <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                        <h2 id="contentTitle" class="display-3 fw-bold mb-3"></h2>
                        <p id="contentDescription" class="lead fs-4"></p>
                    </div>
                    <div class="col-md-6 d-flex justify-content-center align-items-center">
                        <div class="image-container rounded-4 shadow-lg overflow-hidden">
                            <img id="contentImage" src="" alt="" class="img-fluid rounded-4">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div style="height: 100vh; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d;">
        <h1>More Content Below...</h1>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSidebar() {
            document.getElementById("mySidebar").classList.add("show-sidebar");
        }

        function hideSidebar() {
            document.getElementById("mySidebar").classList.remove("show-sidebar");
        }

        document.addEventListener('DOMContentLoaded', () => {
            const stickyWrapper = document.getElementById('stickyWrapper');
            const dynamicScrollSection = document.getElementById('dynamicScrollSection');
            const contentTitle = document.getElementById('contentTitle');
            const contentDescription = document.getElementById('contentDescription');
            const contentImage = document.getElementById('contentImage');
            const contentRow = document.getElementById('contentRow');

            const contentData = <?php echo json_encode($practice_areas); ?>;

            console.log('--- Debugging Dynamic Scroll ---');
            console.log('contentData (from PHP):', contentData);
            console.log('Number of items:', contentData.length);

            let currentContentIndex = -1;

            if (contentData.length > 0) {
                stickyWrapper.style.height = `calc(100vh * ${contentData.length + 1})`;
                console.log('Sticky wrapper height set to:', stickyWrapper.style.height);
            } else {
                stickyWrapper.style.height = `100vh`;
                console.log('No content data, sticky wrapper height set to default:', stickyWrapper.style.height);
            }

            function updateContent(index) {
                if (index < 0 || index >= contentData.length || index === currentContentIndex) {
                    return;
                }

                const item = contentData[index];
                console.log('Updating content to index:', index, 'Title:', item.title);

                contentTitle.style.opacity = 0;
                contentDescription.style.opacity = 0;
                contentImage.style.opacity = 0;

                setTimeout(() => {
                    contentTitle.textContent = item.title;
                    contentDescription.textContent = item.description;

                    if (item.image && item.image.length > 0) {
                        const imageMimeType = 'image/jpeg';
                        contentImage.src = `data:${imageMimeType};base64,${item.image}`;
                        console.log('Image source set (Base64).');
                    } else {
                        contentImage.src = "https://via.placeholder.com/600x400/CCCCCC/000000?text=No+Image";
                        console.log('Image source set to placeholder (no BLOB data).');
                    }
                    contentImage.alt = item.alt_text || item.title;

                    if (index % 2 === 1) {
                        contentRow.classList.add('flex-row-reverse');
                        contentRow.classList.remove('flex-row');
                        console.log('Layout: Image on left.');
                    } else {
                        contentRow.classList.add('flex-row');
                        contentRow.classList.remove('flex-row-reverse');
                        console.log('Layout: Image on right.');
                    }

                    contentTitle.style.opacity = 1;
                    contentDescription.style.opacity = 1;
                    contentImage.style.opacity = 1;
                    console.log('Content faded in.');

                    currentContentIndex = index;
                }, 500);
            }

            let ticking = false;
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        const wrapperTop = stickyWrapper.offsetTop;
                        const scrollPosition = window.scrollY;
                        const viewportHeight = window.innerHeight;

                        const scrollProgressInWrapper = Math.max(0, scrollPosition - wrapperTop);

                        let newIndex = Math.floor(scrollProgressInWrapper / viewportHeight);

                        newIndex = Math.max(0, Math.min(contentData.length - 1, newIndex));

                        updateContent(newIndex);
                        ticking = false;
                    });
                    ticking = true;
                }
            });

            updateContent(0);
            console.log('Initial content update triggered for index 0.');
        });
    </script>

</body>
</html>