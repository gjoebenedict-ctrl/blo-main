<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "connection.php";

$isLoggedIn = isset($_SESSION['employee_id']);

if (!$isLoggedIn) {
    header("Location: login.php");
    exit;
}

$loginText = "Logout";
$loginLink = "logout.php";

$employee_id = $_SESSION['employee_id'];
$fullName = "Employee";

try {
    $stmt = $conn->prepare("SELECT full_name FROM employees WHERE employee_id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->bind_result($fullName);
    $stmt->fetch();
    $stmt->close();

    $sql = "SELECT * FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Employee not found with ID: " . htmlspecialchars($employee_id));
    }

    $employee = $result->fetch_assoc();
    $stmt->close();

    $appointment_sql = "SELECT 
            a.appointment_id,
            a.appointment_date,
            a.time_slot AS timeslot,
            a.status,
            CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name,
            e.full_name AS lawyer_name,
            c.cellphone_no AS client_phone,
            c.email AS client_email
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        JOIN employees e ON a.employee_id = e.employee_id
        ORDER BY a.appointment_date ASC 
        LIMIT 10";

    $appointment_stmt = $conn->prepare($appointment_sql);
    if (!$appointment_stmt) {
        throw new Exception("Prepare failed for appointments: " . $conn->error);
    }

    $appointment_stmt->execute();
    $appointment_result = $appointment_stmt->get_result();
    $appointment_stmt->close();

} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queues</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="queue.css">
    <link rel="stylesheet" href="sidebarextra.css">
    <script type="text/javascript" src="app.js" defer></script>
    <script>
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

        let currentQueues = [ // Using a global variable to hold the queue data
            { time: 'AM', number: 1, client: 'Alice Smith', contact: '123-456-7890', email: 'alice.smith@example.com', lawyer: 'John Doe' }
        ];

        function handleCancel(queueType, queueNumber) {
            console.log(`Cancel clicked for ${queueType} Queue Number: ${queueNumber}`);
            currentQueues = currentQueues.filter(item => !(item.time === queueType && item.number === queueNumber));
            rearrangeQueue(queueType);
            displayQueues();
        }

        function handleFinish(queueType, queueNumber) {
            console.log(`Finish clicked for ${queueType} Queue Number: ${queueNumber}`);
            currentQueues = currentQueues.filter(item => !(item.time === queueType && item.number === queueNumber));
            rearrangeQueue(queueType);
            displayQueues();
        }

        function rearrangeQueue(queueType) {
            const filteredQueue = currentQueues.filter(item => item.time === queueType);
            filteredQueue.sort((a, b) => a.number - b.number); // Ensure they are sorted by current number

            let newQueueNumber = 1;
            filteredQueue.forEach(item => {
                item.number = newQueueNumber++;
            });

            currentQueues = currentQueues.map(item => {
                const found = filteredQueue.find(fqItem => fqItem.client === item.client && fqItem.time === item.time);
                return found || item;
            });
        }

        function displayQueues() {
            const amQueueContainer = document.getElementById('am-queue');
            const pmQueueContainer = document.getElementById('pm-queue');

            const amQueue = currentQueues.filter(queue => queue.time === 'AM').sort((a, b) => a.number - b.number).slice(0, 3);
            const pmQueue = currentQueues.filter(queue => queue.time === 'PM').sort((a, b) => a.number - b.number).slice(0, 3);

            function renderQueue(queueData, container, queueType) {
                container.innerHTML = '';
                queueData.forEach(item => {
                    const queueItem = document.createElement('div');
                    queueItem.classList.add('queue-item');
                    queueItem.innerHTML = `
                        <div class="queue-number">Queue: ${item.number}</div>
                        <div class="client-name">Client: ${item.client}</div>
                        <div class="contact-details">Contact: ${item.contact}</div>
                        <div class="email-address">Email: ${item.email}</div>
                        <div class="handling-lawyer">Lawyer: ${item.lawyer}</div>
                        <div class="queue-actions">
                            <button class="cancel-btn" onclick="handleCancel('${queueType}', ${item.number})">Cancel</button>
                            <button class="finish-btn" onclick="handleFinish('${queueType}', ${item.number})">Finish</button>
                        </div>
                    `;
                    container.appendChild(queueItem);
                });
                if (queueData.length === 0) {
                    container.innerHTML = '<div class="empty-queue">No clients in this queue.</div>';
                }
            }

            renderQueue(amQueue, amQueueContainer, 'AM');
            renderQueue(pmQueue, pmQueueContainer, 'PM');
        }
    </script>
</head>
<body onload="updateDateTime(); setInterval(updateDateTime, 1000); displayQueues();">
    <?php include 'sidebar_admin.php'; ?>

    <main class="main-content">
        <header>
            <div class="datetime" id="datetime"></div>
        </header>
        <section class="queues-section">
            <h2>Today's Queues</h2>
            <div class="queue-container">
                <div class="queue-group">
                    <h3>AM Queue (Max 3)</h3>
                    <div id="am-queue" class="queue"></div>
                </div>
                <div class="queue-group">
                    <h3>PM Queue (Max 3)</h3>
                    <div id="pm-queue" class="queue"></div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function loadQueue(timeSlot) {
            fetch(`fetch_queue.php?time_slot=${timeSlot}`)
                .then(response => response.json())
                .then(data => {
                    const listId = timeSlot === 'AM' ? 'am-queue' : 'pm-queue';
                    const container = document.getElementById(listId);
                    container.innerHTML = '';

                    if (data.length === 0) {
                        container.innerHTML = '<p>No pending appointments.</p>';
                        return;
                    }

                    data.forEach((item, index) => {
                        const queueItem = document.createElement('div');
                        queueItem.innerHTML = `
                            <p><strong>Queue #${index + 1}</strong></p>
                            <p>Client Name: ${item.first_name} ${item.middle_initial}. ${item.last_name}</p>
                            <p>Attorney: ${item.lawyer_full_name}</p>
                            <button onclick="finishAppointment(${item.appointment_id})">Finish</button>
                            <button onclick="cancelAppointment(${item.appointment_id})">Cancel</button>
                            <hr>
                        `;
                        container.appendChild(queueItem);
                    });
                })
                .catch(err => console.error('Error:', err));
        }

        function finishAppointment(id) {
            fetch('finish.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `appointment_id=${id}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    loadQueue('AM');
                    loadQueue('PM');
                } else {
                    alert('Error finishing appointment.');
                }
            })
            .catch(err => console.error('Error:', err));
        }

        function cancelAppointment(id) {
            fetch('cancel.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `appointment_id=${id}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    loadQueue('AM');
                    loadQueue('PM');
                } else {
                    alert('Error cancelling appointment.');
                }
            })
            .catch(err => console.error('Error:', err));
        }

        window.onload = function() {
            loadQueue('AM');
            loadQueue('PM');
            setInterval(() => {
                loadQueue('AM');
                loadQueue('PM');
            }, 5000); 
        };
    </script>
</body>
</html>