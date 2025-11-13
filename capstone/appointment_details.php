<?php
session_start();
include "connection.php";

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

$employee_id = $_SESSION['employee_id'];

$sql = "SELECT 
            a.appointment_id,
            a.appointment_date,
            a.time_slot,
            a.status,
            a.concerns,
            a.outcome,
            a.created_at,
            CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        WHERE a.employee_id = ?
        ORDER BY a.appointment_date ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment List</title>
</head>
<body>
  <h2>Appointments</h2>
  <table border="1" cellpadding="6">
    <tr>
      <th>Appointment ID</th>
      <th>Client Name</th>
      <th>Date</th>
      <th>Time Slot</th>
      <th>Status</th>
      <th>Concerns</th>
      <th>Outcome</th>
      <th>Created At</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['appointment_id']); ?></td>
        <td><?php echo htmlspecialchars($row['client_name']); ?></td>
        <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
        <td><?php echo htmlspecialchars($row['time_slot']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td><?php echo htmlspecialchars($row['concerns']); ?></td>
        <td><?php echo htmlspecialchars($row['outcome']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
