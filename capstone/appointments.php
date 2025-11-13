<?php
session_start();
include "connection.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];

$stmt = $conn->prepare("
    SELECT a.appointment_id, a.appointment_date, a.time_slot, a.status, e.full_name AS employee_name
    FROM appointments a
    INNER JOIN clients c ON a.client_id = c.client_id
    INNER JOIN employees e ON a.employee_id = e.employee_id
    WHERE c.email = ?
    ORDER BY a.appointment_date DESC, a.time_slot DESC
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Appointments</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="appointments.css">
</head>
<body>
  <?php include 'headertrial.php'; ?>

  <main class="app-shell">
    <section class="card">
      <header class="card__header">
        <div class="card__title">
          <!-- Calendar icon -->
          <svg class="icon icon--lg" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="6" fill="currentColor" opacity=".08"></rect>
            <path d="M7 3v3M17 3v3M4 9h16M6 12h4M6 16h4M13 12h5M13 16h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          <h1>Your Appointments</h1>
        </div>

        <a class="link-back" href="userprofile.php">
          <!-- Arrow-left icon -->
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M10 6l-6 6 6 6M4 12h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          </svg>
          Back to Profile
        </a>
      </header>

      <?php if (empty($appointments)): ?>
        <div class="empty">
          <!-- Clipboard / calendar-ish icon -->
          <svg class="icon icon--xl" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="5" y="3" width="14" height="18" rx="2.5" fill="currentColor" opacity=".08"></rect>
            <path d="M9 7h6M8 11h8M8 15h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M12 3v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          <h2>No appointments yet</h2>
          <p>When you book, your schedule will appear here.</p>
          <a class="btn" href="setappointment.php">Set an Appointment</a>
        </div>
      <?php else: ?>
        <div class="table-wrapper" role="region" aria-label="Appointments table">
          <table class="table">
            <thead>
              <tr>
                <th scope="col">Date</th>
                <th scope="col">Time</th>
                <th scope="col">Attorney</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($appointments as $appt): 
                $status = strtolower($appt['status']);
                $statusClass = 'badge--neutral';
                if ($status === 'pending')   $statusClass = 'badge--pending';
                elseif ($status === 'cancelled') $statusClass = 'badge--cancelled';
                elseif ($status === 'completed') $statusClass = 'badge--completed';
                elseif ($status === 'confirmed') $statusClass = 'badge--confirmed';
              ?>
                <tr>
                  <td>
                    <div class="cell-with-icon">
                      <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v3M17 3v3M4 9h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/></svg>
                      <?php echo htmlspecialchars(date('F j, Y', strtotime($appt['appointment_date']))); ?>
                    </div>
                  </td>
                  <td>
                    <div class="cell-with-icon">
                      <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/></svg>
                      <?php echo htmlspecialchars(date('g:i A', strtotime($appt['time_slot']))); ?>
                    </div>
                  </td>
                  <td>
                    <div class="cell-with-icon">
                      <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm-7 9a7 7 0 0114 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" fill="none"/></svg>
                      <?php echo htmlspecialchars($appt['employee_name']); ?>
                    </div>
                  </td>
                  <td>
                    <span class="badge <?php echo $statusClass; ?>">
                      <?php echo htmlspecialchars(ucfirst($appt['status'])); ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <?php include 'footer.php'; ?>
</body>
</html>
