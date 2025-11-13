<?php
// sendconfirmation.php — Attorney-based capacity + token + PHPMailer email (restored)
// Flow: validate → pick/validate attorney (least-loaded if none) → soft cap check → create token → email confirm link

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/PHPMailer/src/Exception.php';

session_start();
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/config.php';

$APP_TZ             = defined('APP_TZ') ? APP_TZ : 'Asia/Manila';
$CAP_PER_SLOT       = defined('CAP_PER_SLOT') ? (int)CAP_PER_SLOT : 3;
$TOKEN_TTL_MINUTES  = defined('TOKEN_TTL_MINUTES') ? (int)TOKEN_TTL_MINUTES : 120;
date_default_timezone_set($APP_TZ);

// --- Helpers ---
function str_or_empty($v){ return isset($v) ? trim((string)$v) : ''; }
function app_url(): string {
  if (defined('APP_URL') && APP_URL) return rtrim(APP_URL, '/');
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $base   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
  return $scheme . '://' . $host . ($base && $base !== '.' ? $base : '');
}

// Inputs (keep compatibility with your previous session usage)
if (empty($_SESSION['inquiry_data']) || empty($_POST['date']) || empty($_POST['time_slot'])) {
  http_response_code(400); echo "Missing data."; exit;
}
$inquiry          = $_SESSION['inquiry_data'];
$client_id        = (int)($inquiry['client_id'] ?? 0);
$appointment_date = str_or_empty($_POST['date']);
$time_slot        = strtoupper(str_or_empty($_POST['time_slot']));
$attorney_id_in   = str_or_empty($_POST['attorney_id'] ?? '');
$attorney_id      = ($attorney_id_in !== '') ? (int)$attorney_id_in : 0;
if (!$attorney_id && !empty($inquiry['employee_id'])) $attorney_id = (int)$inquiry['employee_id'];

$category         = str_or_empty($_POST['category'] ?? '');
$representation   = str_or_empty($_POST['representation'] ?? '');
$concerns         = str_or_empty($_POST['concerns'] ?? '');

// Basic validation
if ($client_id <= 0) { http_response_code(403); echo "No client session."; exit; }
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointment_date)) { http_response_code(400); echo "Invalid date."; exit; }
if (!in_array($time_slot, ['AM','PM'], true)) { http_response_code(400); echo "Invalid time slot."; exit; }
if (mb_strlen(trim($concerns)) < 20) { http_response_code(400); echo "Please describe your concern (min 20 chars)."; exit; }

// Optional normalization of dropdowns (keep same as your old file)
$allowCat = ['Consultation','Document Review','Contract','Litigation'];
$allowRep = ['Myself','Family','Company'];
if ($category !== '' && !in_array($category, $allowCat, true)) $category = null;
if ($representation !== '' && !in_array($representation, $allowRep, true)) $representation = null;

// Prevent duplicate for same client/date/slot
$dup = $conn->prepare("
  SELECT 1 FROM appointments
  WHERE client_id = ? AND appointment_date = ? AND time_slot = ?
    AND status IN ('Confirmed')
  LIMIT 1
");
$dup->bind_param("iss", $client_id, $appointment_date, $time_slot);
$dup->execute();
$dupRes = $dup->get_result();
$dup->close();
if ($dupRes && $dupRes->num_rows) {
  http_response_code(409);
  echo "You already have an appointment on $appointment_date at $time_slot.";
  exit;
}

// Resolve attorney (auto-assign least-loaded with spare capacity if none provided)
$conn->begin_transaction();

try {
  // collect attorneys (accept both 'Attorney' and 'attorney' roles)
  $attRes = $conn->query("SELECT employee_id, LOWER(role) AS r FROM employees WHERE LOWER(role) = 'attorney'");
  $attList = [];
  while ($row = $attRes->fetch_assoc()) $attList[] = (int)$row['employee_id'];
  if (!$attList) throw new RuntimeException('No attorneys available.');

  // If none chosen, pick least-loaded; else ensure chosen has capacity
  $targetAttorneys = $attorney_id > 0 ? [$attorney_id] : $attList;

  // Soft capacity check(s)
  $placeholders = implode(',', array_fill(0, count($targetAttorneys), '?'));
  $sql = "
      SELECT attorney_id, COUNT(*) AS used
      FROM appointments
      WHERE appointment_date = ? AND time_slot = ?
        AND attorney_id IN ($placeholders)
        AND status IN ('Pending','Confirmed','Completed')
      GROUP BY attorney_id
      FOR UPDATE
  ";
  $types = 'ss' . str_repeat('i', count($targetAttorneys));
  $stmt  = $conn->prepare($sql);
  $stmt->bind_param($types, $appointment_date, $time_slot, ...$targetAttorneys);
  $stmt->execute();
  $res = $stmt->get_result();
  $usedMap = array_fill_keys($targetAttorneys, 0);
  while ($r = $res->fetch_assoc()) $usedMap[(int)$r['attorney_id']] = (int)$r['used'];
  $stmt->close();

  if ($attorney_id > 0) {
    if ($usedMap[$attorney_id] >= $CAP_PER_SLOT) {
      throw new RuntimeException("Selected $time_slot on $appointment_date is fully booked for this attorney.");
    }
  } else {
    asort($usedMap); // by used asc
    $picked = null;
    foreach ($usedMap as $aid => $u) {
      if ($u < $CAP_PER_SLOT) { $picked = (int)$aid; break; }
    }
    if ($picked === null) throw new RuntimeException("All attorneys are fully booked for $time_slot on $appointment_date.");
    $attorney_id = $picked;
  }

  // Create verification token row
  $token = bin2hex(random_bytes(32));
  $exp   = (new DateTime('now', new DateTimeZone($APP_TZ)))
              ->add(new DateInterval('PT' . $TOKEN_TTL_MINUTES . 'M'))
              ->format('Y-m-d H:i:s');

  $ins = $conn->prepare("
    INSERT INTO appointment_tokens
      (token, client_id, employee_id, appointment_date, time_slot, category, representation, concerns, expires_at)
    VALUES
      (?, ?, ?, ?, ?, ?, ?, ?, ?)
  ");
  $ins->bind_param(
    "siissssss",
    $token, $client_id, $attorney_id, $appointment_date, $time_slot,
    $category, $representation, $concerns, $exp
  );
  if (!$ins->execute()) {
    throw new RuntimeException('Could not create verification token.');
  }
  $ins->close();

  // Keep session values for back-compat (your old flow)
  $_SESSION['pending_appointment'] = [
      'client_id'        => $client_id,
      'employee_id'      => $attorney_id,
      'appointment_date' => $appointment_date,
      'time_slot'        => $time_slot,
      'category'         => $category,
      'representation'   => $representation,
      'concerns'         => $concerns
  ];
  $_SESSION['appointment_token'] = $token;

  // Load client email + name
  $client_email = null;
  $client_name  = 'Client';
  $q = $conn->prepare("SELECT email, first_name, middle_initial, last_name FROM clients WHERE client_id = ? LIMIT 1");
  $q->bind_param("i", $client_id);
  $q->execute();
  $res = $q->get_result();
  $q->close();
  if (!$res || !$res->num_rows) throw new RuntimeException('Client not found.');
  $client = $res->fetch_assoc();
  $mi = trim($client['middle_initial'] ?? '');
  $client_name  = trim(($client['first_name'] ?? '') . ' ' . ($mi ? rtrim($mi, '.') . '. ' : '') . ($client['last_name'] ?? ''));
  $client_email = $client['email'] ?? null;
  if (!$client_email) throw new RuntimeException('Client email not found.');

  // Build confirmation link
  // If your app is in a subfolder, app_url() handles it.
  $confirmation_link = app_url() . "/verify.php?token=" . urlencode($token);

  // We commit BEFORE sending the email so the token exists even if SMTP hiccups
  $conn->commit();

  // Send email (same SMTP settings you used)
  $subject = "Confirm Your Appointment";
  $prettyDate = date('F j, Y', strtotime($appointment_date));
  $body = "
  <html>
  <head>
    <style>
      .email-container { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; background-color: #f4f4f4; }
      .box { background: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #e0e0e0; box-shadow: 0 4px 12px rgba(0,0,0,0.05); max-width: 600px; margin: auto; text-align: center; }
      .btn { background-color: #007BFF; color: #ffffff !important; padding: 14px 24px; text-decoration: none; border-radius: 8px; font-size: 16px; font-weight: 600; display: inline-block; margin-top: 20px; }
      h2 { color: #222; margin-bottom: 16px; }
      p { color: #555; line-height: 1.5; }
    </style>
  </head>
  <body>
    <div class='email-container'>
      <div class='box'>
        <h2>Hello, ".htmlspecialchars($client_name)."!</h2>
        <p>Thank you for your inquiry. Please confirm your appointment on <strong>".htmlspecialchars($prettyDate)." (".htmlspecialchars($time_slot).")</strong> by clicking the button below:</p>
        <p><a class='btn' href='".htmlspecialchars($confirmation_link)."'>Confirm Appointment</a></p>
        <p>If you didn't request this, you can ignore this email.</p>
        <p><em>- Banico Law Office</em></p>
      </div>
    </div>
  </body>
  </html>";

  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'banicolawoffice2@gmail.com';
    $mail->Password   = 'fyyr ucqo rfdq wmkh'; // app password (same as your old file)
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('banicolawoffice2@gmail.com', 'Banico Law Office');
    $mail->addAddress($client_email, $client_name);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = "Hello, {$client_name}!\n\nPlease confirm your appointment on {$prettyDate} ({$time_slot}) via this link:\n{$confirmation_link}\n\n- Banico Law Office";

    $mail->send();
    echo "success";
  } catch (Exception $e) {
    http_response_code(500);
    echo "We created your verification link but failed to send the email. Please try again. Error: {$mail->ErrorInfo}";
  }

} catch (Throwable $e) {
  $conn->rollback();
  http_response_code(409);
  echo $e->getMessage();
}
