<?php
// verify.php — Code 2 + SMS confirmation + 24h reminder logging
// NOW shows Attorney NAME instead of ID on the success page.

require_once "connection.php";
require_once "config.php";     // expects APP_TZ and (optionally) CAP_PER_SLOT
require_once "philsms.php";    // provides sendSMS($to, $message)

$token = $_GET['token'] ?? '';
$page_state = ['type'=>'error','msg'=>'Invalid or expired verification link.'];
$data = null;

// Timezone (for PHP time math)
$APP_TZ = defined('APP_TZ') ? APP_TZ : 'Asia/Manila';
date_default_timezone_set($APP_TZ);

// Fallback capacity per attorney/slot if not defined in config.php
$CAP_PER_SLOT = defined('CAP_PER_SLOT') ? (int)CAP_PER_SLOT : 3;

if ($token && preg_match('/^[a-f0-9]{64}$/', $token)) {
  $conn->begin_transaction();
  try {
    // 1) Load + lock token row
    $sel = $conn->prepare("
      SELECT * FROM appointment_tokens WHERE token = ? FOR UPDATE
    ");
    $sel->bind_param("s", $token);
    $sel->execute();
    $tokRes = $sel->get_result();
    $sel->close();

    if (!$tokRes || !$tokRes->num_rows) {
      throw new RuntimeException('Invalid or already used verification link.');
    }
    $row = $tokRes->fetch_assoc();

    // 2) Check expiry
    $now = new DateTime('now', new DateTimeZone($APP_TZ));
    if ($now > new DateTime($row['expires_at'], new DateTimeZone($APP_TZ))) {
      // Remove expired token
      $del = $conn->prepare("DELETE FROM appointment_tokens WHERE token = ?");
      $del->bind_param("s", $token);
      $del->execute();
      $del->close();
      throw new RuntimeException('This verification link has expired. Please book again.');
    }

    // 3) Normalize inputs from token row
    $client_id        = (int)$row['client_id'];
    $employee_id      = (int)$row['employee_id']; // the selected attorney
    $appointment_date = $row['appointment_date']; // 'YYYY-MM-DD'
    $time_slot        = strtoupper($row['time_slot']); // 'AM'|'PM'
    $category         = $row['category'] ?: null;
    $representation   = $row['representation'] ?: null;
    $concerns         = $row['concerns'] ?: null;

    // 4) Duplicate booking by same client/date/slot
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

    if ($dupRes->num_rows) {
      // Consume token to prevent reuse
      $del = $conn->prepare("DELETE FROM appointment_tokens WHERE token = ?");
      $del->bind_param("s", $token);
      $del->execute();
      $del->close();
      throw new RuntimeException('You already have a booking for this slot.');
    }

    // 5) Capacity per attorney per slot (lock rowset for race safety)
    $cap = $conn->prepare("
      SELECT COUNT(*) AS used
      FROM appointments
      WHERE appointment_date = ? AND time_slot = ? AND attorney_id = ?
        AND status IN ('Pending','Confirmed','Completed')
      FOR UPDATE
    ");
    $cap->bind_param("ssi", $appointment_date, $time_slot, $employee_id);
    $cap->execute();
    $used = (int)$cap->get_result()->fetch_assoc()['used'];
    $cap->close();

    if ($used >= $CAP_PER_SLOT) {
      // Consume token to prevent reuse
      $del = $conn->prepare("DELETE FROM appointment_tokens WHERE token = ?");
      $del->bind_param("s", $token);
      $del->execute();
      $del->close();
      throw new RuntimeException("Sorry, the selected {$time_slot} slot on {$appointment_date} is fully booked.");
    }

    // 5b) Fetch Attorney NAME now (to show on success page)
    $attorney_name = null;
    $attSel = $conn->prepare("SELECT full_name FROM employees WHERE employee_id = ?");
    if ($attSel) {
      $attSel->bind_param("i", $employee_id);
      $attSel->execute();
      $attRes = $attSel->get_result();
      if ($attRes && $attRes->num_rows) {
        $attorney_name = $attRes->fetch_assoc()['full_name'] ?? null;
      }
      $attSel->close();
    }

    // 6) Insert appointment as Confirmed (per-attorney)
    $sql = "
      INSERT INTO appointments
        (client_id, employee_id, preferred_lawyer_id, attorney_id,
         appointment_date, time_slot, status, category, representation, concerns)
      VALUES
        (?, ?, ?, ?, ?, ?, 'Confirmed', ?, ?, ?)
    ";
    $pref_id = $employee_id; // you can set differently if needed
    $att_id  = $employee_id;

    $ins = $conn->prepare($sql);
    $ins->bind_param(
      "iiiisssss",
      $client_id,
      $employee_id,
      $pref_id,
      $att_id,
      $appointment_date,
      $time_slot,
      $category,
      $representation,
      $concerns
    );
    if (!$ins->execute()) {
      throw new RuntimeException("Database error: ".$ins->error);
    }
    $appointment_id = (int)$ins->insert_id;
    $ins->close();

    // 7) Remove token (one-time use)
    $del = $conn->prepare("DELETE FROM appointment_tokens WHERE token = ?");
    $del->bind_param("s", $token);
    $del->execute();
    $del->close();

    // 8) Commit DB changes BEFORE sending SMS
    $conn->commit();

    // ==== POST-COMMIT: SMS confirmation + reminders ====

    // 8a) Fetch client details (name + phone)
    $client_name = null;
    $client_number = null;

    $client_sql = $conn->prepare("
      SELECT first_name, middle_initial, last_name, cellphone_no
      FROM clients
      WHERE client_id = ?
    ");
    if ($client_sql) {
      $client_sql->bind_param("i", $client_id);
      $client_sql->execute();
      $client_res = $client_sql->get_result();
      if ($client_res && $client_res->num_rows) {
        $c = $client_res->fetch_assoc();
        $mi = trim($c['middle_initial'] ?? "");
        $mi = $mi !== "" ? rtrim($mi, ".") . ". " : "";
        $client_name = trim(($c['first_name'] ?? "") . " " . $mi . ($c['last_name'] ?? ""));
        $client_number = $c['cellphone_no'] ?? null;
      }
      $client_sql->close();
    }

    // 8b) Send confirmation SMS + log to reminders(reminder_sent=0)
    if ($client_number) {
      $sms_message =
        "Hello {$client_name}, your appointment on " .
        date("F j, Y", strtotime($appointment_date)) .
        " at " . $time_slot .
        " has been successfully booked. - Banico Law Office";

      try {
        $sms_result = sendSMS($client_number, $sms_message);
      } catch (Throwable $e) {
        $sms_result = ['status' => 'error', 'error' => $e->getMessage()];
      }

      $okConfirm = isset($sms_result['status']) && strtolower($sms_result['status']) === 'success';
      $statusConfirm = $okConfirm ? 'Sent' : 'Failed';

      $log_stmt = $conn->prepare("
        INSERT INTO reminders (appointment_id, reminder_sent, status, sent_at)
        VALUES (?, 0, ?, NOW())
      ");
      if ($log_stmt) {
        $log_stmt->bind_param("is", $appointment_id, $statusConfirm);
        $log_stmt->execute();
        $log_stmt->close();
      }
    }

    // 8c) Immediate 24h REMINDER catch-up if within next 24h
    $AM_TIME = '09:00:00';
    $PM_TIME = '13:00:00';
    $schedStr = $appointment_date . ' ' . ($time_slot === 'AM' ? $AM_TIME : $PM_TIME);
    $minsUntil = (int) round((strtotime($schedStr) - time()) / 60);

    if ($minsUntil >= 0 && $minsUntil <= 1440 && $client_number) {
      // Ensure no previous SENT 24h reminder for this appointment
      $chk = $conn->prepare("
        SELECT 1 FROM reminders
        WHERE appointment_id = ? AND reminder_sent = 1 AND status = 'Sent'
        LIMIT 1
      ");
      if ($chk) {
        $chk->bind_param("i", $appointment_id);
        $chk->execute();
        $alreadySent = $chk->get_result()->num_rows > 0;
        $chk->close();

        if (!$alreadySent) {
          $reminder_text =
            "Hello {$client_name}, this is a reminder of your appointment on " .
            date("F j, Y", strtotime($appointment_date)) .
            " at " . $time_slot .
            ". - Banico Law Office";

          try {
            $r = sendSMS($client_number, $reminder_text);
          } catch (Throwable $e) {
            $r = ['status' => 'error', 'error' => $e->getMessage()];
          }

          $okRem = isset($r['status']) && strtolower($r['status']) === 'success';
          $statusRem = $okRem ? 'Sent' : 'Failed';

          $insR = $conn->prepare("
            INSERT INTO reminders (appointment_id, reminder_sent, status, sent_at)
            VALUES (?, 1, ?, NOW())
          ");
          if ($insR) {
            $insR->bind_param("is", $appointment_id, $statusRem);
            $insR->execute();
            $insR->close();
          }
        }
      }
    }

    // Success UI state — include attorney name
    $page_state = ['type'=>'success','msg'=>'Your appointment has been confirmed successfully.'];
    $data = [
      'appointment_date' => $appointment_date,
      'time_slot'        => $time_slot,
      'employee_id'      => $employee_id,
      'attorney_name'    => $attorney_name ?: ('Attorney #'.$employee_id),
      'category'         => $category,
      'representation'   => $representation
    ];
  } catch (Throwable $e) {
    $conn->rollback();
    $page_state = ['type'=>'error','msg'=>$e->getMessage()];
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Confirmation</title>
  <style>
    :root{--light:#F1EFEC;--blue:#123458;--ink:#030303;--card:#fff;--border:1px solid rgba(0,0,0,.12);--r:16px}
    *{box-sizing:border-box}
    body{
      margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;color:var(--ink);
      background:radial-gradient(1600px 700px at 50% 0%, #1e3853 0%, #0e2337 70%) no-repeat,#0e2337;
      min-height:100vh;display:grid;place-items:center;padding:24px
    }
    .wrap{width:min(720px,94vw);background:var(--card);border:var(--border);border-radius:var(--r);padding:24px}
    .head{display:flex;align-items:center;gap:12px;margin-bottom:12px}
    .badge{display:inline-grid;place-items:center;width:42px;height:42px;border-radius:12px;background:var(--blue);color:var(--light);font-weight:800}
    h1{margin:0;color:var(--blue);font-size:1.5rem}
    .msg{border-radius:12px;padding:14px 16px;margin:12px 0 6px;border:var(--border)}
    .msg.success{background:#e8f5ee;color:#0a5230;border-color:#c7e6d4}
    .msg.error{background:#fde8e8;color:#7a1f1f;border-color:#f5c6c6}
    .details{margin-top:8px;padding:12px;border-radius:12px;background:#fafafa;border:var(--border)}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .label{font-weight:700;color:#4b5563}.val{color:#111827}
    .actions{display:flex;gap:10px;margin-top:16px}
    .btn{text-decoration:none;display:inline-block;padding:12px 16px;border-radius:12px;border:1px solid #2b3f55;background:#123458;color:#F1EFEC;font-weight:700}
    .btn.alt{background:#e5e7eb;color:#111827;border-color:#cbd5e1}.btn:hover{filter:brightness(1.05)}
    @media (max-width:560px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="head"><div class="badge">BL</div><h1>Appointment Confirmation</h1></div>
    <div class="msg <?= htmlspecialchars($page_state['type']) ?>"><?= htmlspecialchars($page_state['msg']) ?></div>

    <?php if ($data && $page_state['type']==='success'): ?>
      <div class="details">
        <div class="grid">
          <div><div class="label">Date</div><div class="val"><?= htmlspecialchars($data['appointment_date']) ?></div></div>
          <div><div class="label">Time Slot</div><div class="val"><?= htmlspecialchars($data['time_slot']) ?></div></div>
          <div><div class="label">Attorney</div><div class="val"><?= htmlspecialchars($data['attorney_name']) ?></div></div>
          <?php if (!empty($data['category'])): ?>
            <div><div class="label">Category</div><div class="val"><?= htmlspecialchars($data['category']) ?></div></div>
          <?php endif; ?>
          <?php if (!empty($data['representation'])): ?>
            <div><div class="label">Representation</div><div class="val"><?= htmlspecialchars($data['representation']) ?></div></div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="actions">
      <a class="btn" href="homepage.php">Go back to homepage</a>
      <a class="btn alt" href="userprofile.php?section=appts">View my appointments</a>
    </div>
  </div>
</body>
</html>
