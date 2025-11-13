<?php
include "connection.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['appointment_id'])) {
        echo "Appointment ID not found in session.";
        exit;
    }

    $appointment_id = $_SESSION['appointment_id'];
    $appointment_date = $_POST['date'];
    $time_slot = $_POST['time_slot'];

    $query = "UPDATE appointments SET appointment_date = ?, time_slot = ? WHERE appointment_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $appointment_date, $time_slot, $appointment_id);

    if ($stmt->execute()) {
        echo "Appointment date and time confirmed!";
        unset($_SESSION['appointment_id']);
    } else {
        echo "Error updating appointment: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
