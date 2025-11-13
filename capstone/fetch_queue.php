<?php
include 'connection.php';

$timeSlot = isset($_GET['time_slot']) ? $_GET['time_slot'] : 'AM';
$dateToday = date('Y-m-d');

$sql = "SELECT 
            a.appointment_id,
            a.client_id,
            c.first_name,
            c.middle_initial,
            c.last_name,
            e.full_name AS lawyer_full_name
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        LEFT JOIN employees e ON a.employee_id = e.employee_id
        WHERE a.appointment_date = ?
          AND a.time_slot = ?
          AND a.status = 'Pending'
        ORDER BY a.created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $dateToday, $timeSlot);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode($appointments);

$stmt->close();
$conn->close();
?>
