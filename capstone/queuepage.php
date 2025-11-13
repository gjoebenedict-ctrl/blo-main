<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "connection.php";
require_once __DIR__ . '/philsms.php';

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}
$employee_id = (int)$_SESSION['employee_id'];

/* --- tiny CSRF token for POSTs --- */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];

function mapEmployeeRoleToEnum(?string $role): string {
    $r = strtolower(trim((string)$role));
    if (strpos($r, 'attorney') !== false || strpos($r, 'lawyer') !== false) {
        return 'lawyer';
    }
    if (strpos($r, 'admin') !== false || strpos($r, 'secretary') !== false) {
        return 'secretary';
    }
    // default fallback para sa non-matching roles
    return 'secretary';
}

$json = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Accept JSON or form submits from the queue page
    $raw = file_get_contents('php://input');
    if ($raw) {
        $try = json_decode($raw, true);
        if (is_array($try)) $json = $try;
    }

    $action = strtolower((string)($json['action'] ?? $_POST['action'] ?? ''));
    if ($action === 'cancel') {
        header('Content-Type: application/json');

        // CSRF
        $inCsrf = (string)($json['csrf'] ?? $_POST['csrf'] ?? '');
        if (!$inCsrf || !hash_equals($csrf, $inCsrf)) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'error' => 'CSRF token mismatch']);
            exit;
        }

        $apptId  = (int)($json['id'] ?? $_POST['appointment_id'] ?? 0);
        // Reason text from modal textarea (dating outcome)
        $reason = trim((string)($json['notes'] ?? $_POST['outcome'] ?? ''));

        if ($apptId <= 0 || $reason === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Missing appointment id or reason']);
            exit;
        }

        // Determine who cancelled (this page is employee-only → map to 'lawyer' or 'secretary')
        $cancelledByRole = 'secretary';
        if ($rs = $conn->prepare("SELECT role FROM employees WHERE employee_id = ? LIMIT 1")) {
            $rs->bind_param("i", $employee_id);
            $rs->execute();
            $rres = $rs->get_result();
            if ($rres && ($rrow = $rres->fetch_assoc())) {
                $cancelledByRole = mapEmployeeRoleToEnum($rrow['role'] ?? '');
            }
            $rs->close();
        }

        // Load appointment + client
        $infoSql = "SELECT a.appointment_date, a.time_slot, 
                           c.first_name, c.middle_initial, c.last_name, c.cellphone_no
                    FROM appointments a
                    JOIN clients c ON c.client_id = a.client_id
                    WHERE a.appointment_id = ?
                    LIMIT 1";
        if (!($inf = $conn->prepare($infoSql))) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            exit;
        }
        $inf->bind_param("i", $apptId);
        $inf->execute();
        $r = $inf->get_result();
        if (!$r || !($row = $r->fetch_assoc())) {
            $inf->close();
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Appointment not found']);
            exit;
        }
        $inf->close();

        $date  = (string)($row['appointment_date'] ?? '');
        $slot  = (string)($row['time_slot'] ?? '');
        $fname = trim((string)($row['first_name'] ?? ''));
        $mi    = trim((string)($row['middle_initial'] ?? ''));
        $lname = trim((string)($row['last_name'] ?? ''));

        $nameParts = [];
        if ($fname !== '') $nameParts[] = $fname;
        if ($mi !== '')    $nameParts[] = $mi . '.';
        if ($lname !== '') $nameParts[] = $lname;
        $clientName = trim(implode(' ', $nameParts)) ?: 'Client';

        $phone = trim((string)($row['cellphone_no'] ?? ''));

        // Update appointment (save to REASON instead of OUTCOME)
        if (!($up = $conn->prepare("UPDATE appointments
                                     SET status='Cancelled',
                                         reason=?,
                                         cancelled_by_role=?,
                                         cancelled_by_id=?,
                                         cancelled_at=NOW()
                                   WHERE appointment_id=? LIMIT 1"))) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Update failed: ' . $conn->error]);
            exit;
        }
        $up->bind_param("ssii", $reason, $cancelledByRole, $employee_id, $apptId);
        if (!$up->execute()) {
            $up->close();
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Update failed: ' . $up->error]);
            exit;
        }
        $up->close();

        // Insert into outcomes table (log pa rin sa outcome column doon)
        if ($ins = $conn->prepare("INSERT INTO outcomes
              (appointment_id, client_name, status, outcome, canceled_by_role, created_at)
               VALUES (?, ?, 'Canceled', ?, ?, NOW())")) {
            $ins->bind_param("isss", $apptId, $clientName, $reason, $cancelledByRole);
            $ins->execute();
            $ins->close();
        } else {
            error_log('queuepage.php: outcomes insert failed: ' . $conn->error);
        }

        // Send SMS
        if ($phone !== '') {
            $normalized = preg_replace('/\D+/', '', $phone);

            if (strpos($normalized, '09') === 0 && strlen($normalized) === 11) {
                $normalized = '63' . substr($normalized, 1);
            } elseif (strpos($normalized, '9') === 0 && strlen($normalized) === 10) {
                $normalized = '63' . $normalized;
            } elseif (strlen($normalized) === 11 && strpos($normalized, '63') !== 0) {
                $normalized = '63' . substr($normalized, -10);
            }

            $datePretty = $date ? date('F j, Y', strtotime($date)) : '';
            $byLabel = ucfirst($cancelledByRole); // "Lawyer", "Secretary"
            $smsMsg = "Dear {$clientName}, your appointment on {$datePretty} ({$slot}) has been cancelled by {$byLabel}. Reason: {$reason}";

            try {
                if (function_exists('sendSMS')) {
                    @sendSMS($normalized, $smsMsg);
                } elseif (function_exists('sendPhilSMS')) {
                    @sendPhilSMS($normalized, $smsMsg);
                }
            } catch (Throwable $e) {
                error_log('queuepage.php SMS error: ' . $e->getMessage());
            }
        }

        echo json_encode([
            'ok'      => true,
            'status'  => 'Cancelled',
            'message' => 'Appointment cancelled and SMS sent'
        ]);
        exit;
    }
}

$fullName = "Employee";
$employee = []; // for sidebar.php

try {
    // Get name + role first
    $stmt = $conn->prepare("SELECT full_name, role FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->bind_result($fullName, $employeeRole);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("Employee not found with ID: " . htmlspecialchars($employee_id));
    }
    $stmt->close();

    // Sidebar fallback
    $_SESSION['employee_name'] = $fullName;

    // Full employee row for sidebar.php (profile_picture, etc.)
    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        $stmt->close();
        die("Employee not found with ID: " . htmlspecialchars($employee_id));
    }
    $employee = $res->fetch_assoc();
    $stmt->close();

    /* ============================
       TODAY's queue — ONLY for logged-in employee,
       STRICT: preferred_lawyer_id match + status = 'Confirmed'
       ============================ */

    // Initialize buckets
    $attorneys = [
        $employee_id => [
            'lawyer_id'   => $employee_id,
            'lawyer_name' => $fullName,
            'am' => [],
            'pm' => [],
        ]
    ];

    // Build client label like "F.M. Lastname"
    $sql = "
        SELECT
            a.appointment_id,
            a.time_slot,
            a.status,
            c.client_id,
            CONCAT(
                LEFT(TRIM(c.first_name), 1), '.',
                CASE
                    WHEN c.middle_initial IS NULL OR c.middle_initial = '' THEN ''
                    ELSE CONCAT(LEFT(c.middle_initial,1), '.')
                END,
                ' ',
                c.last_name
            ) AS client_name,
            COALESCE(NULLIF(c.cellphone_no,''), c.home_office_no) AS phone,
            c.email,
            a.created_at
        FROM appointments a
        JOIN clients c
          ON c.client_id = a.client_id
        WHERE a.appointment_date = CURDATE()
          AND a.status = 'Confirmed'
          AND a.preferred_lawyer_id = ?
        ORDER BY a.time_slot, a.created_at
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $card = [
            'id'     => (int)$row['appointment_id'],
            'name'   => $row['client_name'],
            'phone'  => $row['phone'] ?: '—',
            'email'  => $row['email'] ?: '—',
            'slot'   => ($row['time_slot'] === 'PM' ? 'PM' : 'AM'),
            'status' => $row['status'],  // include status so UI can show CONFIRMED
        ];

        // Cap at 3 per slot (UI cap)
        if ($card['slot'] === 'AM') {
            if (count($attorneys[$employee_id]['am']) < 3) {
                $attorneys[$employee_id]['am'][] = $card;
            }
        } else {
            if (count($attorneys[$employee_id]['pm']) < 3) {
                $attorneys[$employee_id]['pm'][] = $card;
            }
        }
    }
    $stmt->close();

    // Assemble payload for JS
    $att = $attorneys[$employee_id];
    $merged = array_merge(
        array_map(function($x){ $x['slot'] = 'AM'; return $x; }, $att['am']),
        array_map(function($x){ $x['slot'] = 'PM'; return $x; }, $att['pm'])
    );
    $queue = [['lawyer' => $att['lawyer_name'], 'clients' => $merged]];

    $queueJson = json_encode(
        $queue,
        JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_HEX_TAG
        | JSON_HEX_APOS
        | JSON_HEX_AMP
        | JSON_HEX_QUOT
    );

} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Queue</title>
  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="admin_queue.css" />
</head>

<body>
  <?php include 'sidebar.php' ?>

  <main class="admin-queue">
    <div class="container">
      <!-- AM Timeslot -->
      <section class="timeslot" id="slot-am">
        <div class="slot-header">
          <span class="slot-badge">
            <svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M6.76 4.84l-1.8-1.79-1.41 1.41 1.79 1.8 1.42-1.42zM1 13h3v-2H1v2zm10-9h2V1h-2v3zm7.04 2.46l1.79-1.8-1.41-1.41-1.8 1.79 1.42 1.42zM17 13h6v-2h-6v2zm-5 8h2v-3h-2v3zm7.66-2.34l1.8 1.79 1.41-1.41-1.79-1.8-1.42 1.42zM4.24 17.66L2.45 19.45l1.41 1.41 1.79-1.79-1.41-1.41zM12 6a6 6 0 100 12A6 6 0 0012 6z"/>
            </svg>
            AM
          </span>
          <div class="slot-desc">08:00–11:59</div>
        </div>
        <div class="lawyer-groups" id="am-groups"></div>
      </section>

      <!-- PM Timeslot -->
      <section class="timeslot" id="slot-pm" style="margin-top:24px;">
        <div class="slot-header">
          <span class="slot-badge">
            <svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12.76 2a8.76 8.76 0 1010.2 10.2A9.76 9.76 0 0112.76 2z"/>
            </svg>
            PM
          </span>
          <div class="slot-desc">12:00–17:00</div>
        </div>
        <div class="lawyer-groups" id="pm-groups"></div>
      </section>
    </div>

    <!-- Modal -->
    <div class="modal" id="decisionModal" aria-hidden="true">
      <div class="backdrop" data-close></div>
      <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <header>
          <span class="badge" id="modal-badge">
            <svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12 2a10 10 0 1010 10A10 10 0 0012 2z"/>
            </svg>
            Confirm Action
          </span>
        </header>
        <div class="body">
          <h3 id="modal-title">Are you sure?</h3>
          <div class="meta" id="modal-meta">—</div>
          <label for="modal-text" id="modal-label" class="subtle">Provide reason/details:</label>
          <textarea id="modal-text" placeholder=""></textarea>
        </div>
        <footer>
          <button class="btn-secondary" data-close>Close</button>
          <button class="btn-primary" id="modal-confirm">Confirm</button>
        </footer>
      </div>
    </div>
  </main>

  <!-- Data + CSRF for JS -->
  <script>
    window.__QUEUE__ = <?php echo $queueJson ?: '[]'; ?>;
    window.__CSRF__  = "<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>";
  </script>
  <script src="admin_queue.js?v=3" defer></script>
</body>
</html>
