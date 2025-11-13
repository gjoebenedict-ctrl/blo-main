<?php
include "connection.php";
date_default_timezone_set('Asia/Manila');
$today = date("Y-m-d");

$sql = "
    SELECT status, COUNT(*) AS total 
    FROM appointments 
    WHERE appointment_date = ? 
    GROUP BY status
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$result = $stmt->get_result();

$report = [
    "Pending" => 0,
    "Completed" => 0,
    "Cancelled" => 0
];

while ($row = $result->fetch_assoc()) {
    $status = ucfirst(strtolower($row['status']));
    if (array_key_exists($status, $report)) {
        $report[$status] = $row['total'];
    }
}

$stmt->close();
$conn->close();

echo json_encode($report);
?>
