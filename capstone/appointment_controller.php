<?php
header('Content-Type: application/json');
session_start();
include "connection.php";

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['error' => 'Not authorized']);
    exit;
}

$appointments = array();
$error = '';

$sql = "
    SELECT 
        a.appointment_id,
        a.appointment_date,
        a.time_slot,
        a.status,
        CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name,
        c.email AS client_email,
        c.cellphone_no AS client_phone,   -- fixed column name here
        e.full_name AS lawyer_name
    FROM appointments a
    JOIN clients c ON a.client_id = c.client_id
    JOIN employees e ON a.employee_id = e.employee_id
    ORDER BY a.appointment_date DESC
";


$result = $conn->query($sql);

if ($result === false) {
    $error = "Database error: " . $conn->error;
    error_log($error);
} else {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    }
}

$conn->close();

if (!empty($error)) {
    echo json_encode(['error' => $error]);
} else {
    echo json_encode($appointments);
}
?>
