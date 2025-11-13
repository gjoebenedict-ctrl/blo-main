<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "connection.php";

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

$fullName = "Employee";

try {
    // (Optional) current employee name
    $stmt = $conn->prepare("SELECT full_name FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->bind_result($fullName);
    $stmt->fetch();
    $stmt->close();

    // Ensure employee exists
    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $employeeRes = $stmt->get_result();
    if ($employeeRes->num_rows === 0) {
        die("Employee not found with ID: " . htmlspecialchars($employee_id));
    }
    $employee = $employeeRes->fetch_assoc();
    $stmt->close();

    /* ============================
       Build TODAY's queue (Admin view)
       - Show ALL attorneys
       - Match strictly via preferred_lawyer_id
       - Only status = 'Confirmed'
       ============================ */

    // Prep attorney buckets
    $attorneys = [];
    $res = $conn->query("
        SELECT employee_id, full_name
        FROM employees
        WHERE role = 'Attorney'
        ORDER BY full_name
    ");
    while ($row = $res->fetch_assoc()) {
        $attorneys[(int)$row['employee_id']] = [
            'lawyer_id'   => (int)$row['employee_id'],
            'lawyer_name' => $row['full_name'],
            'am' => [],
            'pm' => [],
        ];
    }
    $res->free();

    // Fetch today's confirmed appts grouped by STRICT preferred_lawyer_id
    $sql = "
        SELECT
            a.appointment_id,
            a.time_slot,
            a.status,
            a.preferred_lawyer_id AS handling_id,
            e.full_name AS lawyer_name,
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
        JOIN employees e
          ON e.employee_id = a.preferred_lawyer_id
        JOIN clients c
          ON c.client_id = a.client_id
        WHERE a.appointment_date = CURDATE()
          AND a.status = 'Confirmed'
          AND a.preferred_lawyer_id IS NOT NULL
          AND e.role = 'Attorney'
        ORDER BY e.full_name, a.time_slot, a.created_at
    ";
    $res = $conn->query($sql);

    while ($row = $res->fetch_assoc()) {
        $hid = (int)$row['handling_id'];
        if (!isset($attorneys[$hid])) continue; // skip non-attorney ids just in case

        $card = [
            'id'     => (int)$row['appointment_id'],
            'name'   => $row['client_name'],
            'phone'  => $row['phone'] ?: '—',
            'email'  => $row['email'] ?: '—',
            'slot'   => ($row['time_slot'] === 'PM' ? 'PM' : 'AM'),
            'status' => $row['status'],  // expose to JS for the pill
        ];

        // Cap at 3 per slot
        if ($card['slot'] === 'AM') {
            if (count($attorneys[$hid]['am']) < 3) $attorneys[$hid]['am'][] = $card;
        } else {
            if (count($attorneys[$hid]['pm']) < 3) $attorneys[$hid]['pm'][] = $card;
        }
    }
    $res->free();

    // Merge AM/PM per attorney for JS
    $queue = [];
    foreach ($attorneys as $att) {
        $merged = array_merge(
            array_map(function($x){ $x['slot']='AM'; return $x; }, $att['am']),
            array_map(function($x){ $x['slot']='PM'; return $x; }, $att['pm'])
        );
        $queue[] = ['lawyer' => $att['lawyer_name'], 'clients' => $merged];
    }

    $queueJson = json_encode(
        $queue,
        JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT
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
  <title>Admin Queue</title>
  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="admin_queue.css" />
</head>

<body>
  <?php include 'sidebar_admin.php'?>

  <!-- SCOPED WRAPPER so sidebar CSS is unaffected -->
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
              <path d="M12 2a10 10 0 1010 10A10 10 0 0012 2zm1 15h-2v-2h2zm0-4h-2V7h2z"/>
            </svg>
            Confirm Action
          </span>
        </header>
        <div class="body">
          <h3 id="modal-title">Are you sure?</h3>
          <div class="meta" id="modal-meta">—</div>
          <label for="modal-text" id="modal-label" class="subtle">Provide details:</label>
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
  <script src="admin_queue.js?v=5" defer></script>
</body>
</html>
