<?php
// monthly_appointment.php

include "connection.php";
session_start(); // Start the session to access $_SESSION
date_default_timezone_set('Asia/Manila'); // Set timezone to Manila

// Default report structure
$report = [
    "Pending" => 0,
    "Completed" => 0,
    "Cancelled" => 0
];

// If user is not logged in, return 0s
if (!isset($_SESSION['employee_id'])) {
    echo json_encode($report);
    exit();
}

$employeeId = $_SESSION['employee_id'];
$currentMonth = date('m');
$currentYear = date('Y');

// Prepare the SQL query to filter by month, year, and employee_id
$sql = "
    SELECT status, COUNT(*) AS total 
    FROM appointments 
    WHERE MONTH(appointment_date) = ? 
      AND YEAR(appointment_date) = ? 
      AND employee_id = ?
    GROUP BY status
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode($report); // Return zero if query fails
    exit();
}

$stmt->bind_param("iii", $currentMonth, $currentYear, $employeeId);
$stmt->execute();
$result = $stmt->get_result();

// Process result
while ($row = $result->fetch_assoc()) {
    $status = ucfirst(strtolower(trim($row['status'])));
    if (array_key_exists($status, $report)) {
        $report[$status] = (int)$row['total'];
    }
}

$stmt->close();
$conn->close();

// Return final report
echo json_encode($report);
?>
