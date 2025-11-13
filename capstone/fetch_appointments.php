<?php
// fetch_appointments.php
session_start();
include "connection.php";

// Check if employee is logged in
if (!isset($_SESSION['employee_id'])) {
    echo '<p>Please log in to view appointments.</p>';
    exit();
}

// Get today's date
date_default_timezone_set("Asia/Manila");
$today = date("Y-m-d");
$employeeId = $_SESSION['employee_id'];

// Fetch appointments for this employee
$sql = "
    SELECT 
        a.appointment_id,
        a.appointment_date,
        a.time_slot,
        a.created_at,
        CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name,
        e.full_name AS lawyer_name
    FROM appointments a
    JOIN clients c ON a.client_id = c.client_id
    JOIN employees e ON a.employee_id = e.employee_id
    WHERE DATE(a.appointment_date) = ? AND a.employee_id = ?
    ORDER BY a.created_at ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL prepare failed: " . $conn->error);
}

$stmt->bind_param("si", $today, $employeeId);
$stmt->execute();
$result = $stmt->get_result();

$count = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="appointment-card">';
        echo '<p><strong>Appointment #' . $count++ . '</strong></p>';
        echo '<p>Client: ' . htmlspecialchars($row["client_name"]) . '</p>';
        echo '<p>Handling Lawyer: ' . htmlspecialchars($row["lawyer_name"]) . '</p>';
        echo '<p>Date: ' . htmlspecialchars($row["appointment_date"]) . '</p>';
        echo '<p>Time: ' . htmlspecialchars($row["time_slot"]) . '</p>';
        echo '<button>View Appointment</button>';
        echo '</div>';
    }
} else {
    echo '<p>No appointments scheduled for today.</p>';
}

$stmt->close();
$conn->close();
?>
