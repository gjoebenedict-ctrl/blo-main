<?php
// check_availability.php — returns JSON like { capacity: 3|N, AM: usedCount, PM: usedCount }
// If attorney_id is given: capacity = 3 (hardcoded per attorney); AM/PM = that attorney's used
// If no attorney_id: capacity = (#active_attorneys * 3); AM/PM = total used across all attorneys

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/config.php'; // optional if you keep APP_TZ here

// --- Configs ---
$APP_TZ = defined('APP_TZ') ? APP_TZ : 'Asia/Manila';
date_default_timezone_set($APP_TZ);

// Which statuses occupy a slot?
$OCCUPY_STATUSES = ['Confirmed']; // add more if needed (e.g. 'Rescheduled')

// Inputs
$date = isset($_GET['date']) ? trim($_GET['date']) : '';
$attorneyId = isset($_GET['attorney_id']) ? trim($_GET['attorney_id']) : '';

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode(['error' => 'Invalid date']);
  exit;
}

try {
  // Helper for IN (...)
  $in = implode(',', array_fill(0, count($OCCUPY_STATUSES), '?'));

  if ($attorneyId !== '') {
    // ----- Per-attorney mode -----
    $capacity = 3; // hardcoded as requested

    // AM
    $sql = "SELECT COUNT(*) AS c FROM appointments
            WHERE appointment_date = ?
              AND time_slot = 'AM'
              AND attorney_id = ?
              AND status IN ($in)";
    $stmt = $conn->prepare($sql);
    $types = 'si' . str_repeat('s', count($OCCUPY_STATUSES));
    $params = array_merge([$date, (int)$attorneyId], $OCCUPY_STATUSES);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $am = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();

    // PM
    $sql = "SELECT COUNT(*) AS c FROM appointments
            WHERE appointment_date = ?
              AND time_slot = 'PM'
              AND attorney_id = ?
              AND status IN ($in)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $pm = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();

    header('Content-Type: application/json');
    echo json_encode([
      'capacity' => $capacity,
      'AM' => $am,
      'PM' => $pm,
    ]);
    exit;
  }

  // ----- No attorney selected: pooled availability across all attorneys -----
  // We’ll detect "active attorneys". Adjust the WHERE if your flag/role differs.
  $attSql = "SELECT COUNT(*) AS n FROM employees WHERE role = 'Attorney'";
  $r = $conn->query($attSql);
  $numAttorneys = (int)($r ? ($r->fetch_assoc()['n'] ?? 0) : 0);
  if ($numAttorneys <= 0) {
    header('Content-Type: application/json');
    echo json_encode(['capacity' => 0, 'AM' => 0, 'PM' => 0]);
    exit;
  }

  $capacity = $numAttorneys * 3;

  $sql = "SELECT time_slot, COUNT(*) AS c
          FROM appointments
          WHERE appointment_date = ?
            AND status IN ($in)
          GROUP BY time_slot";
  $stmt = $conn->prepare($sql);
  $types = 's' . str_repeat('s', count($OCCUPY_STATUSES));
  $stmt->bind_param($types, $date, ...$OCCUPY_STATUSES);
  $stmt->execute();
  $res = $stmt->get_result();

  $usedAM = 0; $usedPM = 0;
  while ($row = $res->fetch_assoc()) {
    if ($row['time_slot'] === 'AM') $usedAM = (int)$row['c'];
    if ($row['time_slot'] === 'PM') $usedPM = (int)$row['c'];
  }
  $stmt->close();

  header('Content-Type: application/json');
  echo json_encode([
    'capacity' => $capacity,
    'AM' => $usedAM,
    'PM' => $usedPM,
  ]);
} catch (Throwable $e) {
  header('Content-Type: application/json');
  echo json_encode(['error' => 'Server error']);
}
