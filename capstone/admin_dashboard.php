<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "connection.php";

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

$employee_id = (int) $_SESSION['employee_id'];
$fullName = "Employee";

try {
    // Get employee full name
    $stmt = $conn->prepare("SELECT full_name FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->bind_result($fullName);
    $stmt->fetch();
    $stmt->close();

    // Get full employee record (for profile picture, etc.)
    $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) { die("Employee not found with ID: " . htmlspecialchars($employee_id)); }
    $employee = $result->fetch_assoc();
    $stmt->close();

    // (Optional) Upcoming appointments (kept for future use)
    $appointment_sql = "
      SELECT
        a.appointment_id,
        a.appointment_date,
        a.time_slot AS timeslot,
        a.status,
        CONCAT(
          c.first_name, ' ',
          IFNULL(CONCAT(c.middle_initial, '. '), ''),
          c.last_name
        ) AS client_name
      FROM appointments a
      JOIN clients c ON c.client_id = a.client_id
      WHERE a.preferred_lawyer_id = ?
        AND a.appointment_date = CURDATE()
      ORDER BY FIELD(a.time_slot,'AM','PM'), a.created_at ASC
    ";

    $appointment_stmt = $conn->prepare($appointment_sql);
    if (!$appointment_stmt) { throw new Exception("Prepare failed for incoming: " . $conn->error); }
    $appointment_stmt->bind_param("i", $employee_id);
    $appointment_stmt->execute();
    $incoming_result = $appointment_stmt->get_result();
    $appointment_stmt->close();

    $todaysCount = 0;
    $stmt = $conn->prepare("
      SELECT COUNT(*)
      FROM appointments
      WHERE appointment_date = CURDATE()
    ");
    if (!$stmt) { throw new Exception("Prepare failed for today's count (all): " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($todaysCount);
    $stmt->fetch();
    $stmt->close();

    $yesterdayCount = 0;
    $stmt = $conn->prepare("
      SELECT COUNT(*)
      FROM appointments
      WHERE appointment_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY)
    ");
    if (!$stmt) { throw new Exception("Prepare failed for yesterday's count: " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($yesterdayCount);
    $stmt->fetch();
    $stmt->close();

    // === KPI: Monthly Appointment Report (ALL appointments in the current month) ===
    $monthCount = 0;
    $stmt = $conn->prepare("
      SELECT COUNT(*)
      FROM appointments
      WHERE appointment_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
        AND appointment_date <  DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01')
    ");
    if (!$stmt) { throw new Exception("Prepare failed for month count (all): " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($monthCount);
    $stmt->fetch();
    $stmt->close();

    $totalClientsCount = 0;
    $stmt = $conn->prepare("SELECT COUNT(*) FROM clients");
    if (!$stmt) { throw new Exception("Prepare failed for total clients: " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($totalClientsCount);
    $stmt->fetch();
    $stmt->close();

    // === List: All appointments for today (any lawyer, any status) — with preferred lawyer name ===
    // UPDATE: Exclude Pending from dashboard list
    $todaysAppts = [];
    $stmt = $conn->prepare("
      SELECT
        a.appointment_id,
        a.appointment_date,
        a.time_slot                     AS timeslot,
        a.status,
        a.concerns                      AS notes,

        -- client info
        c.first_name,
        c.middle_initial,
        c.last_name,
        c.email                         AS client_email,
        c.cellphone_no                  AS client_phone,
        CONCAT_WS(', ', c.bldg_no, c.street, c.barangay, c.city, c.region, c.zip_code) AS client_address,

        -- preferred lawyer (may be NULL)
        e.full_name                     AS lawyer_name,
        e.workemail                     AS lawyer_email,
        e.workcontactnumber             AS lawyer_phone

      FROM appointments a
      JOIN clients c      ON c.client_id = a.client_id
      LEFT JOIN employees e ON e.employee_id = a.preferred_lawyer_id
      WHERE a.appointment_date = CURDATE()
        AND a.status <> 'Pending'              -- hide Pending in dashboard list
      ORDER BY FIELD(a.time_slot,'AM','PM'), a.created_at ASC
    ");
    if (!$stmt) { throw new Exception("Prepare failed for today's appts (all): " . $conn->error); }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) { $todaysAppts[] = $row; }
    $stmt->close();

    // ===== Weekly completion rate (ALL appointments, Mon..Sun) =====
    // Treat 'Confirmed' as "pending/incoming" so the denominator is Completed + (Pending/Confirmed) + Cancelled
    $wkCompleted = $wkPending = $wkCancelled = 0;
    $stmt = $conn->prepare("
      SELECT
        SUM(CASE WHEN status = 'Completed'                THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status IN ('Pending','Confirmed')   THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'Cancelled'                THEN 1 ELSE 0 END) AS cancelled
      FROM appointments
      WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
        AND appointment_date <  DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
    ");
    if (!$stmt) { throw new Exception("Prepare failed for this-week totals (all): " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($wkCompleted, $wkPending, $wkCancelled);
    $stmt->fetch();
    $stmt->close();

    $wkDenom        = (int)$wkCompleted + (int)$wkPending + (int)$wkCancelled;
    $completionPct  = $wkDenom > 0 ? (int)round(($wkCompleted / $wkDenom) * 100) : 0;
    $noShowPct      = $wkDenom > 0 ? round(($wkCancelled / $wkDenom) * 100, 1) : 0.0;

    // ===== Last week: Mon..Sun (ALL appointments) =====
    $lwCompleted = $lwPending = $lwCancelled = 0;
    $stmt = $conn->prepare("
      SELECT
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END)                                               AS completed,
        SUM(CASE WHEN status IN ('Pending','Confirmed') THEN 1 ELSE 0 END)                                   AS pending,
        SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END)                                                AS cancelled
      FROM appointments
      WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) + 7 DAY)
        AND appointment_date <  DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE())     DAY)
    ");
    if (!$stmt) { throw new Exception("Prepare failed for last-week completion (all): " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($lwCompleted, $lwPending, $lwCancelled);
    $stmt->fetch();
    $stmt->close();

    $lwDenom = (int)$lwCompleted + (int)$lwPending + (int)$lwCancelled;
    $lastCompletionPct = $lwDenom > 0 ? (int)round(($lwCompleted / $lwDenom) * 100) : 0;

    $deltaPct = $completionPct - $lastCompletionPct;
    $completionDeltaText = ($deltaPct === 0)
      ? 'same as last week'
      : (($deltaPct > 0 ? '+' : '') . $deltaPct . '% vs last week');

    $noShowPct = $wkDenom > 0 ? round(($wkCancelled / $wkDenom) * 100, 1) : 0.0;

    // === Weekly Capacity: ALL appointments this week (Mon..Sun) out of 72 slots ===
    $tz = new DateTimeZone('Asia/Manila');
    $now = new DateTime('now', $tz);

    $weekStart = clone $now;
    $weekStart->modify('monday this week')->setTime(0,0,0);

    $weekEndExcl = clone $weekStart;
    $weekEndExcl->modify('+1 week');

    $weekStartStr = $weekStart->format('Y-m-d');
    $weekEndStr   = $weekEndExcl->format('Y-m-d');

    $weeklySlotsTotal = 72;

    $weeklySlotsTaken = 0;
    $stmt = $conn->prepare("
      SELECT COUNT(*)
      FROM appointments
      WHERE appointment_date >= ?
        AND appointment_date <  ?
    ");
    if (!$stmt) { throw new Exception("Prepare failed for weekly capacity (all): " . $conn->error); }
    $stmt->bind_param("ss", $weekStartStr, $weekEndStr);
    $stmt->execute();
    $stmt->bind_result($weeklySlotsTaken);
    $stmt->fetch();
    $stmt->close();

    $weeklyCapacityPct = $weeklySlotsTotal > 0
      ? (int) round(min(100, ($weeklySlotsTaken / $weeklySlotsTotal) * 100))
      : 0;

    $weeklyCapacitySub = $weeklySlotsTaken . ' taken of ' . $weeklySlotsTotal . ' slots';

    // Avg. lead time (days) this week: appointment_date - created_at
    $avgLeadDays = 0.0;
    $stmt = $conn->prepare("
      SELECT AVG(GREATEST(DATEDIFF(a.appointment_date, DATE(a.created_at)), 0)) AS avg_days
      FROM appointments a
      WHERE a.appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
        AND a.appointment_date <  DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
    ");
    if (!$stmt) { throw new Exception("Prepare failed for avg lead time (all): " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($avgLeadDays);
    $stmt->fetch();
    $stmt->close();

    $avgLeadDays = $avgLeadDays !== null ? round((float)$avgLeadDays, 1) : 0.0;

    // ===== Weekly Time-of-day mix (ALL appointments, Mon..Sun) =====
    $wkAm = $wkPm = 0;
    $stmt = $conn->prepare("
      SELECT
        SUM(CASE WHEN UPPER(time_slot) = 'AM' THEN 1 ELSE 0 END) AS am_cnt,
        SUM(CASE WHEN UPPER(time_slot) = 'PM' THEN 1 ELSE 0 END) AS pm_cnt
      FROM appointments
      WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
        AND appointment_date <  DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
    ");
    if (!$stmt) { throw new Exception('Prepare failed for AM/PM mix (all): ' . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($wkAm, $wkPm);
    $stmt->fetch();
    $stmt->close();

    $wkTotalSlots = (int)$wkAm + (int)$wkPm;
    $pctAm = $wkTotalSlots > 0 ? (int) round(($wkAm / $wkTotalSlots) * 100) : 0;
    $pctPm = 100 - $pctAm;

    // === Outcomes (ALL appointments this week, Mon..Sun): Completed vs Pending/Confirmed vs Cancelled ===
    $wkCompleted = $wkPending = $wkCancelled = 0;
    $stmt = $conn->prepare("
      SELECT
        SUM(CASE WHEN status = 'Completed'              THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status IN ('Pending','Confirmed') THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'Cancelled'              THEN 1 ELSE 0 END) AS cancelled
      FROM appointments
      WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
        AND appointment_date <  DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
    ");
    if (!$stmt) { throw new Exception("Prepare failed for outcomes (all): " . $conn->error); }
    $stmt->execute();
    $stmt->bind_result($wkCompleted, $wkPending, $wkCancelled);
    $stmt->fetch();
    $stmt->close();

    $outTotal = (int)$wkCompleted + (int)$wkPending + (int)$wkCancelled;

    $pctCompleted = $outTotal > 0 ? (int) round(($wkCompleted / $outTotal) * 100) : 0;
    $pctPending   = $outTotal > 0 ? (int) round(($wkPending   / $outTotal) * 100) : 0;
    $pctCancelled = max(0, 100 - $pctCompleted - $pctPending);

    // ===== Last 7 days (Mon→Sun): % Completed vs % Cancelled — ALL appointments =====
    $daily = [
      ['label'=>'Mon','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
      ['label'=>'Tue','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
      ['label'=>'Wed','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
      ['label'=>'Thu','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
      ['label'=>'Fri','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
      ['label'=>'Sat','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
      ['label'=>'Sun','ok'=>0,'cancel'=>0,'total'=>0,'okPct'=>0,'cancelPct'=>0],
    ];

    $stmt = $conn->prepare("
      SELECT
        DAYOFWEEK(a.appointment_date) AS dow,  -- 1=Sun..7=Sat
        SUM(CASE WHEN a.status='Completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN a.status='Cancelled' THEN 1 ELSE 0 END) AS cancelled,
        COUNT(*) AS total
      FROM appointments a
      WHERE a.appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
        AND a.appointment_date <  DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
      GROUP BY dow
    ");
    if (!$stmt) { throw new Exception('Prepare failed for last 7 days (all): ' . $conn->error); }
    $stmt->execute();
    $res = $stmt->get_result();

    while ($r = $res->fetch_assoc()) {
      $dow  = (int)$r['dow'];                          // 1..7 (Sun..Sat)
      $idx  = ($dow === 1) ? 6 : ($dow - 2);           // map to Mon=0..Sun=6
      $ok   = (int)$r['completed'];
      $can  = (int)$r['cancelled'];
      $tot  = (int)$r['total'];

      $daily[$idx]['ok']     = $ok;
      $daily[$idx]['cancel'] = $can;
      $daily[$idx]['total']  = $tot;

      if ($tot > 0) {
        $okPct = (int) round(($ok / $tot) * 100);
        $canPct = max(0, 100 - $okPct);
      } else {
        $okPct = 0; $canPct = 0;
      }
      $daily[$idx]['okPct']     = $okPct;
      $daily[$idx]['cancelPct'] = $canPct;
    }
    $stmt->close();

    // Convert counts to relative heights for the CSS bars
    $maxTotal = 0;
    foreach($daily as $d){ $maxTotal = max($maxTotal, $d['ok'] + $d['cancel']); }
    $maxTotal = max(1, $maxTotal);
    foreach($daily as $i => $d){
      $daily[$i]['okPct']     = (int)round(($d['ok']     / $maxTotal) * 100);
      $daily[$i]['cancelPct'] = (int)round(($d['cancel'] / $maxTotal) * 100);
    }

    // ===== Employee workload (ALL employees; this week Mon..Sun) =====
    $workload = [];
    $stmt = $conn->prepare("
      SELECT
        e.employee_id,
        e.full_name,
        COUNT(a.appointment_id) AS total_appts,
        SUM(CASE WHEN a.status = 'Completed' THEN 1 ELSE 0 END) AS completed_cnt,
        SUM(CASE WHEN a.status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled_cnt
      FROM employees e
      LEFT JOIN appointments a
        ON a.preferred_lawyer_id = e.employee_id
       AND a.appointment_date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
       AND a.appointment_date <  DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
      GROUP BY e.employee_id, e.full_name
      ORDER BY total_appts DESC, e.full_name ASC
    ");
    if (!$stmt) { throw new Exception("Prepare failed for employee workload (all): " . $conn->error); }
    $stmt->execute();
    $res = $stmt->get_result();

    while ($r = $res->fetch_assoc()) {
      $total = (int)$r['total_appts'];
      $comp  = (int)$r['completed_cnt'];
      $canc  = (int)$r['cancelled_cnt'];

      $workload[] = [
        'name'         => $r['full_name'],
        'total'        => $total,
        'pct_complete' => $total > 0 ? (int) round(($comp / $total) * 100) : 0,
        'pct_cancel'   => $total > 0 ? (int) round(($canc / $total) * 100) : 0,
      ];
    }
    $stmt->close();

    // Build the delta text
    $delta = (int)$todaysCount - (int)$yesterdayCount;
    $todayVsYesterdayText = ($delta > 0)
      ? ('+' . $delta . ' vs yesterday')
      : (($delta < 0) ? ($delta . ' vs yesterday') : 'same as yesterday');

} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

// Server-time fallback greeting; JS will override based on client local time.
$h = (int) date('G');
$serverGreeting = ($h < 12) ? 'Good morning'
                : (($h < 18) ? 'Good afternoon' : 'Good night');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appointments Dashboard</title>

  <!-- Page + Modal styles -->
  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="appointment-modal.css" />
  <!-- NEW: Activity Snapshot modal styles -->
  <link rel="stylesheet" href="snapshot-modal.css" />
  <link rel="stylesheet" href="dashboard.css" />

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
  <?php include 'sidebar_admin.php'?>

  <div class="dashboard-main">
    <div class="dm-shell">
      <!-- Main content -->
      <main class="dm-content">
        <!-- Greeting / hero -->
        <section class="dm-hero card">
          <div class="hero-text">
            <h2><?= htmlspecialchars($serverGreeting) ?>, <span class="hl"><?= htmlspecialchars($fullName) ?></span></h2>
            <p>Today’s appointments at a glance.</p>
          </div>
          <div class="hero-meta">
            <div class="meta-kv">
              <span class="kv-label">Today</span>
              <span class="kv-value" id="todayLabel"></span>
            </div>
          </div>
        </section>

        <!-- KPI cards -->
        <section class="dm-kpis">
          <article class="kpi card">
            <div class="kpi-icon"><i class="fa-regular fa-calendar-check"></i></div>
            <div class="kpi-body">
              <h3>Today’s Appointments</h3>
              <p class="kpi-value"><?= (int) $todaysCount ?></p>
              <span class="kpi-sub"><?= htmlspecialchars($todayVsYesterdayText) ?></span>
            </div>
          </article>

          <article class="kpi card">
            <div class="kpi-icon"><i class="fa-solid fa-chart-column"></i></div>
            <div class="kpi-body">
              <h3>Monthly Appointment Report</h3>
              <p class="kpi-value"><?= (int) $monthCount ?></p>
              <span class="kpi-sub" id="monthLabel"><?= date('F') ?></span>
            </div>
          </article>

          <article class="kpi card">
            <div class="kpi-icon"><i class="fa-solid fa-users"></i></div>
            <div class="kpi-body">
              <h3>Total Clients</h3>
              <p class="kpi-value" id="totalClientsValue"><?= (int) $totalClientsCount ?></p>
              <span class="kpi-sub">all-time</span>
            </div>
          </article>
        </section>

        <!-- Two-column area -->
        <section class="dm-grid-2">
          <!-- Appointments list -->
          <div class="card appointments-card">
            <div class="card-head">
              <h3><i class="fa-regular fa-calendar-days"></i> Appointments Today</h3>
            </div>

            <ul class="dm-list">
              <?php if (empty($todaysAppts)): ?>
                <li class="dm-list-item">
                  <div class="dm-list-main">
                    <div class="dm-list-title"><b>No appointments today.</b></div>
                  </div>
                </li>
              <?php else: ?>
                <?php foreach ($todaysAppts as $row):
                  $mi = trim($row['middle_initial'] ?? '');
                  $clientName = trim(($row['first_name'] ?? '') . ' ' . ($mi ? $mi . '. ' : '') . ($row['last_name'] ?? ''));
                  $chipClass = (strtoupper($row['timeslot']) === 'AM') ? 'is-am' : 'is-pm';
                  $s = strtolower($row['status'] ?? '');
                  $statusClass = ($s === 'pending') ? 'is-pending' : (($s === 'cancelled') ? 'is-cancelled' : 'is-completed');
                ?>
                  <li class="dm-list-item">
                    <div class="dm-list-main">
                      <div class="dm-list-title"><b><?= htmlspecialchars($clientName) ?></b></div>
                      <div class="dm-list-meta">
                        <span class="chip chip-time <?= $chipClass ?>"><?= htmlspecialchars($row['timeslot']) ?></span>
                        • Attorney: <b><?= htmlspecialchars($row['lawyer_name'] ?? '—') ?></b>
                      </div>
                      <div class="dm-list-status">
                        Status: <span class="badge <?= $statusClass ?>"><?= htmlspecialchars(ucfirst($row['status'])) ?></span>
                      </div>
                    </div>
                    <div class="dm-list-cta">
                      <button class="btn btn-ghost sm btn-view"
                        data-id="<?= (int)$row['appointment_id'] ?>"
                        data-status="<?= htmlspecialchars($row['status']) ?>"
                        data-client="<?= htmlspecialchars($clientName) ?>"
                        data-client-address="<?= htmlspecialchars($row['client_address'] ?? '—') ?>"
                        data-client-email="<?= htmlspecialchars($row['client_email'] ?? '') ?>"
                        data-client-phone="<?= htmlspecialchars($row['client_phone'] ?? '') ?>"
                        data-lawyer="<?= htmlspecialchars($row['lawyer_name'] ?? '') ?>"
                        data-lawyer-email="<?= htmlspecialchars($row['lawyer_email'] ?? '') ?>"
                        data-lawyer-phone="<?= htmlspecialchars($row['lawyer_phone'] ?? '') ?>"
                        data-date="<?= htmlspecialchars($row['appointment_date']) ?>"
                        data-ampm="<?= htmlspecialchars($row['timeslot']) ?>"
                        data-notes="<?= htmlspecialchars($row['notes'] ?? '') ?>">
                        <i class="fa-regular fa-eye"></i> View
                      </button>
                    </div>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>

          <!-- Activity Snapshot -->
          <div class="card">
            <div class="card-head">
              <h3><i class="fa-solid fa-chart-column"></i> Activity Snapshot</h3>
              <button class="link btn-snapshot" type="button">
                <i class="fa-regular fa-eye"></i> View
              </button>
            </div>

            <div class="as-wrap">
              <!-- Ops pulse -->
              <div class="as-kpi-row">
                <div class="as-kpi ring" style="--pct:<?= (int)$completionPct ?>">
                  <div class="ring-gfx"><span class="ring-num"><?= (int)$completionPct ?>%</span></div>
                  <div class="ring-text">
                    <div class="as-kpi-label strong">Completion rate</div>
                    <div class="as-kpi-sub"><?= htmlspecialchars($completionDeltaText) ?></div>
                  </div>
                </div>

                <div class="as-kpi">
                  <div class="as-kpi-value"><?= number_format($noShowPct, 1) ?>%</div>
                  <div class="as-kpi-label">No-show rate</div>
                  <div class="as-kpi-sub warning"></div>
                </div>

                <div class="as-kpi ring" style="--pct:<?= (int)$weeklyCapacityPct ?>">
                  <div class="ring-gfx" style="--pct:<?= (int)$weeklyCapacityPct ?>">
                    <span class="ring-num"><?= (int)$weeklyCapacityPct ?>%</span>
                  </div>
                  <div class="ring-text">
                    <div class="as-kpi-label strong">Weekly Capacity</div>
                    <div class="as-kpi-sub"><?= htmlspecialchars($weeklyCapacitySub) ?></div>
                  </div>
                </div>

                <div class="as-kpi">
                  <div class="as-kpi-value"><?= number_format($avgLeadDays, 1) ?>d</div>
                  <div class="as-kpi-label">Avg. lead time</div>
                  <div class="as-kpi-sub">booking → visit</div>
                </div>
              </div>

              <!-- Charts + tables -->
              <div class="as-grid">
                <div class="as-card as-mix">
                  <div class="as-title"><i class="fa-solid fa-clock"></i> Time-of-day mix</div>
                  <div class="stacked">
                    <span class="am" style="width:<?= (int)$pctAm ?>%;">AM <?= (int)$pctAm ?>%</span>
                    <span class="pm" style="width:<?= (int)$pctPm ?>%;">PM <?= (int)$pctPm ?>%</span>
                  </div>
                </div>

                <div class="as-card as-outcomes">
                  <div class="as-title"><i class="fa-solid fa-clipboard-check"></i> Outcomes</div>
                  <div class="stacked multi" aria-label="Outcome distribution">
                    <span class="ok"     style="width:<?= (int)$pctCompleted ?>%"></span>
                    <span class="pend"   style="width:<?= (int)$pctPending ?>%"></span>
                    <span class="cancel" style="width:<?= (int)$pctCancelled ?>%"></span>
                  </div>
                  <ul class="stack-legend">
                    <li><span class="swatch ok"></span> Completed <?= (int)$pctCompleted ?>%</li>
                    <li><span class="swatch pend"></span> Pending <?= (int)$pctPending ?>%</li>
                    <li><span class="swatch cancel"></span> Cancelled <?= (int)$pctCancelled ?>%</li>
                  </ul>
                </div>

                <div class="as-card as-last">
                  <div class="as-title"><i class="fa-solid fa-chart-line"></i> Last 7 days</div>
                  <div class="bar-chart" role="img" aria-label="Completed and Cancelled per day over last 7 days">
                    <?php foreach ($daily as $d): ?>
                      <div class="bar" data-label="<?= htmlspecialchars($d['label']) ?>"
                          style="--ok:<?= (int)$d['okPct'] ?>; --cancel:<?= (int)$d['cancelPct'] ?>;">
                        <div class="seg cancel"><span class="n"><?= (int)$d['cancel'] ?></span></div>
                        <div class="seg ok"><span class="n"><?= (int)$d['ok'] ?></span></div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                  <div class="bar-legend">
                    <span class="dot ok"></span> Completed
                    <span class="dot cancel"></span> Cancelled
                  </div>
                </div>

                <div class="as-card as-work">
                  <div class="as-title"><i class="fa-solid fa-scale-balanced"></i> Attorney workload</div>
                  <table class="as-table">
                    <colgroup>
                      <col style="width:46%">
                      <col style="width:18%">
                      <col style="width:18%">
                      <col style="width:18%">
                    </colgroup>
                    <thead>
                      <tr>
                        <th>Attorney</th>
                        <th class="num">Appts</th>
                        <th class="num">Complete</th>
                        <th class="num">Cancelled</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (empty($workload)): ?>
                        <tr><td class="name" colspan="4">No data for this week.</td></tr>
                      <?php else: ?>
                        <?php foreach ($workload as $w): ?>
                          <tr>
                            <td class="name"><?= htmlspecialchars($w['name']) ?></td>
                            <td class="num"><?= (int)$w['total'] ?></td>
                            <td class="num"><?= (int)$w['pct_complete'] ?>%</td>
                            <td class="num"><?= (int)$w['pct_cancel'] ?>%</td>
                          </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <!-- /as-grid -->
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- Modal component loader (with file:// fallback) -->
  <script src="appointment-modal.js" defer></script>
  <!-- NEW: Activity Snapshot modal script -->
  <script src="snapshot-modal.js" defer></script>

  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      // Date labels
      const d = new Date();
      const todayEl = document.getElementById('todayLabel');
      if (todayEl) todayEl.textContent = d.toLocaleDateString(undefined, {
        weekday:'long', year:'numeric', month:'long', day:'numeric'
      });
      const monthEl = document.getElementById('monthLabel');
      if (monthEl) monthEl.textContent = d.toLocaleString(undefined, { month:'long' });

      // Init modal + wire View buttons
      await AppointmentModal.init();
      AppointmentModal.attach('.btn-view');

      // Init snapshot modal + wire Activity Snapshot "View"
      await SnapshotModal.init();
      SnapshotModal.attach('.btn-snapshot');
    });

    // Clean up any print mode set by modal printing
    window.addEventListener('afterprint', () => {
      document.body.removeAttribute('data-print');
    });
  </script>
</body>
</html>
