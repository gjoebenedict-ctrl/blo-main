<?php
include "connection.php";
include "philsms.php"; // sendSMS()
date_default_timezone_set('Asia/Manila');
@$conn->query("SET time_zone = '+08:00'"); // align MySQL session tz

// CONFIG: real time mapping for AM/PM
$AM_TIME = '09:00:00';
$PM_TIME = '13:00:00';

// ---------- Helpers for CLI args ----------
function cli_arg($name) {
  if (PHP_SAPI !== 'cli' || empty($_SERVER['argv'])) return null;
  $argv = $_SERVER['argv'];
  foreach ($argv as $i => $v) {
    if ($v === $name && isset($argv[$i+1])) return $argv[$i+1];
    if (strpos($v, $name.'=') === 0) return substr($v, strlen($name) + 1);
  }
  return null;
}

// ---------- Force flags (web or CLI) ----------
$force = (isset($_GET['force']) && $_GET['force']=='1')
      || (PHP_SAPI==='cli' && in_array('--force', $_SERVER['argv']));
$apptId = isset($_GET['appt']) ? (int)$_GET['appt'] : (int)(cli_arg('--appt') ?? 0);

// ---------- Base SELECT with dedup via NOT EXISTS ----------
$base = "
  SELECT a.appointment_id, a.client_id, a.appointment_date, a.time_slot,
         c.first_name, c.middle_initial, c.last_name, c.cellphone_no
  FROM appointments a
  JOIN clients c ON a.client_id = c.client_id
  WHERE a.status = 'Confirmed'
    AND NOT EXISTS (
      SELECT 1 FROM reminders r
      WHERE r.appointment_id = a.appointment_id
        AND r.reminder_sent = 1
        AND r.status = 'Sent'
    )
";

$params = [];
$types  = '';

if ($force && $apptId > 0) {
  // Force a single appointment now (no time window)
  $sqlTxt = $base . " AND a.appointment_id = ? ORDER BY a.appointment_date ASC, a.time_slot ASC";
  $types .= 'i'; $params[] = $apptId;
} else {
  // Normal mode: 23h..24h window; if force w/o appt id, widen to 0..48h for catch-up testing
  $minMins = ($force ? 0 : 1380);    // 0 or 23h
  $maxMins = ($force ? 2880 : 1440); // 48h or 24h
  $sqlTxt = $base . "
    AND TIMESTAMPDIFF(
          MINUTE,
          NOW(),
          CONCAT(
            a.appointment_date, ' ',
            CASE WHEN a.time_slot='AM' THEN ? ELSE ? END
          )
        ) BETWEEN ? AND ?
    ORDER BY a.appointment_date ASC, a.time_slot ASC
  ";
  $types .= 'ssii';
  $params[] = $AM_TIME;
  $params[] = $PM_TIME;
  $params[] = $minMins;
  $params[] = $maxMins;
}

$sql = $conn->prepare($sqlTxt);
if (!$sql) { die("Prepare failed: " . $conn->error); }
if ($types) { $sql->bind_param($types, ...$params); }
$sql->execute();
$result = $sql->get_result();

$sentCount = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $mi = trim($row['middle_initial'] ?? '');
        $mi = ($mi !== '') ? $mi . '. ' : '';
        $client_name   = trim(($row['first_name'] ?? '') . ' ' . $mi . ($row['last_name'] ?? ''));
        $client_number = $row['cellphone_no'];
        $appt_date     = date("F j, Y", strtotime($row['appointment_date']));
        $time_slot     = $row['time_slot'];

        $sms_message = "Hello $client_name, this is a reminder of your appointment on $appt_date at $time_slot. - Banico Law Office";

        // Send SMS
        try {
            $sms_result = sendSMS($client_number, $sms_message);
        } catch (Throwable $e) {
            $sms_result = ['status' => 'error', 'error' => $e->getMessage()];
        }

        $ok = isset($sms_result['status']) && strtolower($sms_result['status']) === "success";
        $statusStr = $ok ? 'Sent' : 'Failed'; // ENUM('Pending','Sent','Failed')

        // Log 24h reminder (reminder_sent = 1)
        $log = $conn->prepare("
            INSERT INTO reminders (appointment_id, reminder_sent, status, sent_at)
            VALUES (?, 1, ?, NOW())
        ");
        if ($log) {
            $log->bind_param("is", $row['appointment_id'], $statusStr);
            $log->execute();
        }

        if ($ok) $sentCount++;
    }
}

echo $force
  ? "Force reminder run done. Sent OK: $sentCount\n"
  : "Reminder job done. Sent OK: $sentCount\n";
