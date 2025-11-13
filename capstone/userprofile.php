<?php
declare(strict_types=1);
include "connection.php";

/* ---------- Secure session + CSRF token ---------- */
$isHttps = (
  (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
  (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' || empty($_SESSION['csrf_profile'])) {
    $_SESSION['csrf_profile'] = bin2hex(random_bytes(32));
}

/* ---------- Require login ---------- */
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}
$email = $_SESSION['email'];

/* ---------- Helpers ---------- */
function v_err($arr, $key, $msg){ $arr[$key][] = $msg; return $arr; }
function str_between($s, $min, $max){ $len = mb_strlen($s, 'UTF-8'); return $len >= $min && $len <= $max; }

/* ---------- AJAX: update profile (JSON) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
    header('Content-Type: application/json');

    $csrf = $_POST['csrf_token'] ?? '';
    if (!$csrf || !hash_equals($_SESSION['csrf_profile'] ?? '', $csrf)) {
        echo json_encode(['success'=>false,'message'=>'Invalid or missing CSRF token. Please refresh.']);
        exit;
    }

    // Collect
    $first_name     = trim($_POST['first_name']     ?? '');
    $middle_initial = trim($_POST['middle_initial'] ?? '');
    $last_name      = trim($_POST['last_name']      ?? '');
    $bldg_no        = trim($_POST['bldg_no']        ?? '');
    $street         = trim($_POST['street']         ?? '');
    $barangay       = trim($_POST['barangay']       ?? '');
    $city           = trim($_POST['city']           ?? '');
    $region         = trim($_POST['region']         ?? '');
    $zip_code       = trim($_POST['zip_code']       ?? '');
    $home_office_no = trim($_POST['home_office_no'] ?? '');
    $cellphone_no   = trim($_POST['cellphone_no']   ?? '');

    $current_password = $_POST['current_password']  ?? '';
    $new_password     = $_POST['new_password']      ?? '';
    $confirm_password = $_POST['confirm_password']  ?? '';

    /* Validation */
    $errors = [];
    if (!preg_match('/^[A-Za-z\s.\-]{1,50}$/', $first_name)) $errors = v_err($errors,'first_name','First name must be 1–50 letters, spaces, dots or dashes.');
    if ($middle_initial !== '' && !preg_match('/^[A-Za-z]$/', $middle_initial)) $errors = v_err($errors,'middle_initial','Middle initial must be a single letter (A–Z).');
    if (!preg_match('/^[A-Za-z\s.\-]{1,50}$/', $last_name)) $errors = v_err($errors,'last_name','Last name must be 1–50 letters, spaces, dots or dashes.');
    if (!preg_match('/^\d{1,10}$/', $bldg_no)) $errors = v_err($errors,'bldg_no','Home Number must be 1–10 digits.');
    if ($street === '' || !str_between($street,1,100)) $errors = v_err($errors,'street','Street is required and must be at most 100 characters.');
    if ($region === '')   $errors = v_err($errors,'region','Province is required.');
    if ($city === '')     $errors = v_err($errors,'city','City is required.');
    if ($barangay === '') $errors = v_err($errors,'barangay','Barangay is required.');
    if (!preg_match('/^\d{4}$/', $zip_code)) $errors = v_err($errors,'zip_code','Zip code must be exactly 4 digits.');
    if ($home_office_no !== '' && !preg_match('/^\d{7,11}$/', $home_office_no)) $errors = v_err($errors,'home_office_no','Home/Office No. must be 7–11 digits.');
    if (!preg_match('/^\d{7,11}$/', $cellphone_no)) $errors = v_err($errors,'cellphone_no','Cellphone No. must be 7–11 digits.');

    $wants_password_change = ($current_password !== '') || ($new_password !== '') || ($confirm_password !== '');
    if ($wants_password_change) {
        if ($current_password === '') $errors = v_err($errors,'current_password','Current password is required to change your password.');
        if ($new_password === '' || $confirm_password === '') $errors = v_err($errors,'new_password','New and confirm password are both required.');
        if ($new_password !== '' && !preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^\w\s]).{8,12}$/', $new_password)) $errors = v_err($errors,'new_password','Password must be 8–12 chars with upper, lower, digit, and symbol.');
        if ($new_password !== $confirm_password) $errors = v_err($errors,'confirm_password','Confirm password does not match.');
    }

    if (!empty($errors)) { echo json_encode(['success'=>false,'message'=>'Please fix the highlighted errors.', 'errors'=>$errors]); exit; }

    // Verify current password if changing
    if ($wants_password_change) {
        $stmt = $conn->prepare("SELECT password FROM clients WHERE email = ?");
        if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Prepare failed (auth): '.$conn->error]); exit; }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($stored_hash);
        if (!$stmt->fetch()) { $stmt->close(); echo json_encode(['success'=>false,'message'=>'Account not found.']); exit; }
        $stmt->close();
        if (!password_verify($current_password, $stored_hash)) {
            echo json_encode(['success'=>false,'message'=>'Current password is incorrect.','errors'=>['current_password'=>['Current password is incorrect.']]]); exit;
        }
    }

    // Update profile fields
    $stmt = $conn->prepare("
        UPDATE clients SET
            first_name = ?, middle_initial = ?, last_name = ?,
            bldg_no = ?, street = ?, barangay = ?, city = ?, region = ?,
            zip_code = ?, home_office_no = ?, cellphone_no = ?
        WHERE email = ?
    ");
    if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Prepare failed (profile): '.$conn->error]); exit; }
    $stmt->bind_param("ssssssssssss",
        $first_name, $middle_initial, $last_name,
        $bldg_no, $street, $barangay, $city, $region,
        $zip_code, $home_office_no, $cellphone_no,
        $email
    );
    if (!$stmt->execute()) { echo json_encode(['success'=>false,'message'=>'Error updating profile: '.$stmt->error]); $stmt->close(); exit; }
    $stmt->close();

    // Update password
    if ($wants_password_change) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE clients SET password = ? WHERE email = ?");
        if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Prepare failed (password): '.$conn->error]); exit; }
        $stmt->bind_param("ss", $hashed, $email);
        if (!$stmt->execute()) { echo json_encode(['success'=>false,'message'=>'Error updating password: '.$stmt->error]); $stmt->close(); exit; }
        $stmt->close();
        echo json_encode(['success'=>true,'message'=>'Profile and password updated successfully!']); exit;
    }

    echo json_encode(['success'=>true,'message'=>'Profile updated successfully!']); exit;
}

/* ---------- AJAX: cancel appointment (JSON) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel_appointment') {
    header('Content-Type: application/json');

    $csrf = $_POST['csrf_token'] ?? '';
    if (!$csrf || !hash_equals($_SESSION['csrf_profile'] ?? '', $csrf)) {
        echo json_encode(['success'=>false,'message'=>'Invalid or missing CSRF token.']);
        exit;
    }

    $appt_id = isset($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 0;
    $reason  = trim($_POST['cancel_reason'] ?? '');

    if ($appt_id <= 0) { echo json_encode(['success'=>false,'message'=>'Invalid appointment.']); exit; }
    if (!str_between($reason, 5, 300)) { echo json_encode(['success'=>false,'message'=>'Reason must be 5–300 characters.']); exit; }

    // Get client_id first
    $stmt = $conn->prepare("SELECT client_id FROM clients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($client_id);
    if (!$stmt->fetch()) { $stmt->close(); echo json_encode(['success'=>false,'message'=>'Account not found.']); exit; }
    $stmt->close();

    // Ensure the appointment belongs to the client and is cancellable
    $stmt = $conn->prepare("SELECT status FROM appointments WHERE appointment_id = ? AND client_id = ? LIMIT 1");
    $stmt->bind_param("ii", $appt_id, $client_id);
    $stmt->execute();
    $stmt->bind_result($cur_status);
    if (!$stmt->fetch()) { $stmt->close(); echo json_encode(['success'=>false,'message'=>'Appointment not found.']); exit; }
    $stmt->close();

    if (in_array(strtolower($cur_status), ['completed','cancelled'], true)) {
        echo json_encode(['success'=>false,'message'=>'This appointment cannot be cancelled.']);
        exit;
    }

    // Perform cancel (schema as given)
    $stmt = $conn->prepare("
      UPDATE appointments
         SET status = 'Cancelled',
             reason = ?,
             cancelled_by_role = 'client',
             cancelled_by_id   = ?,
             cancelled_at      = NOW()
       WHERE appointment_id = ? AND client_id = ?
    ");
    if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Server error: '.$conn->error]); exit; }

    $stmt->bind_param("siii", $reason, $client_id, $appt_id, $client_id);
    if (!$stmt->execute()) { echo json_encode(['success'=>false,'message'=>'Cancel failed: '.$stmt->error]); $stmt->close(); exit; }
    $stmt->close();

    echo json_encode(['success'=>true,'message'=>'Appointment has been cancelled.']);
    exit;
}

/* ---------- Fetch current user ---------- */
$stmt = $conn->prepare("
    SELECT client_id, first_name, middle_initial, last_name, bldg_no, street, barangay, city, region, zip_code,
           email, home_office_no, cellphone_no, created_at
    FROM clients WHERE email = ?
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) { echo "<p style='color:#b91c1c'>Error: User profile not found.</p>"; session_destroy(); exit; }
$current_user_data = $result->fetch_assoc();
$stmt->close();

/* ---------- Fetch appointments ---------- */
$appointments = [];
if ($st = $conn->prepare("
  SELECT a.appointment_id,
         a.appointment_date,
         a.time_slot,
         a.status,
         a.reason,
         a.cancelled_by_role,
         a.cancelled_by_id,
         a.cancelled_at,
         COALESCE(law.full_name,'') AS lawyer,
         CASE
           WHEN a.cancelled_by_role = 'client' THEN
             CONCAT(c2.first_name, ' ',
                    COALESCE(CONCAT(NULLIF(c2.middle_initial,''), '. '), ''),
                    c2.last_name)
           WHEN a.cancelled_by_role IN ('lawyer','secretary') THEN emp2.full_name
           ELSE NULL
         END AS cancelled_by_name
  FROM appointments a
  LEFT JOIN employees law  ON a.attorney_id = law.employee_id
  LEFT JOIN clients   c2   ON a.cancelled_by_role = 'client' AND a.cancelled_by_id = c2.client_id
  LEFT JOIN employees emp2 ON a.cancelled_by_role IN ('lawyer','secretary') AND a.cancelled_by_id = emp2.employee_id
  WHERE a.client_id = ?
    AND a.status <> 'Pending'            -- 👈 exclude Pending
  ORDER BY a.appointment_date DESC, a.time_slot ASC
  LIMIT 50
")) {
  $st->bind_param("i", $current_user_data['client_id']);
  $st->execute();
  $rs = $st->get_result();
  while ($row = $rs->fetch_assoc()) { $appointments[] = $row; }
  $st->close();
}

/* ---------- Name helpers ---------- */
$miSafe = $current_user_data['middle_initial'] ? (trim($current_user_data['middle_initial'])[0] . '. ') : '';
$fullName = trim($current_user_data['first_name'] . ' ' . $miSafe . $current_user_data['last_name']);
$initials = strtoupper(substr($current_user_data['first_name'],0,1) . substr($current_user_data['last_name'],0,1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($fullName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Styles -->
  <link rel="stylesheet" href="userprofile.css">
  <style>
    .badge.pending{ background:#fde68a; color:#92400e; }
    .badge.completed{ background:#bbf7d0; color:#065f46; }
    .badge.cancelled{ background:#fecaca; color:#7f1d1d; }
    .badge.rescheduled{ background:#ddd6fe; color:#5b21b6; }
    .badge.no-show{ background:#e5e7eb; color:#374151; }
  </style>
</head>
<body class="font-[Inter]">
  <?php include 'headertrial.php'; ?>

  <div class="up-layout">
    <!-- Sidebar -->
    <aside class="up-sidebar">
      <div class="up-brand">
        <div class="up-brand-logo">BL</div>
        <div class="up-brand-text">Banico Law</div>
      </div>

      <nav class="up-nav">
        <button class="up-nav-item is-active" data-target="sec-profile">
          <i class="fa-solid fa-user"></i>
          <span>Profile</span>
        </button>
        <button class="up-nav-item" data-target="sec-appts">
          <i class="fa-solid fa-calendar-check"></i>
          <span>Appointments</span>
        </button>
        <button class="up-nav-item" data-target="sec-settings">
          <i class="fa-solid fa-gear"></i>
          <span>Settings</span>
        </button>
      </nav>

      <div class="up-sidebar-footer">
        <small>© <?= date('Y') ?> Banico Law</small>
      </div>
    </aside>

    <!-- Main content -->
    <main class="up-main">
      <!-- Top bar -->
      <header class="up-main-header">
        <div class="up-title">
          <h1>Client Portal</h1>
          <p>Welcome back, <?= htmlspecialchars($current_user_data['first_name']) ?>.</p>
        </div>
        <div class="up-user">
          <div class="up-user-avatar"><?= $initials ?></div>
          <div class="up-user-meta">
            <div class="up-user-name"><?= htmlspecialchars($fullName) ?></div>
            <div class="up-user-email"><?= htmlspecialchars($current_user_data['email']) ?></div>
          </div>
        </div>
      </header>

      <!-- PROFILE SECTION -->
      <section id="sec-profile" class="up-section is-visible">
        <div class="card -hero">
          <div class="avatar-lg"><?= $initials ?></div>
          <div class="hero-text">
            <h2><?= htmlspecialchars($fullName) ?></h2>
            <p><?= htmlspecialchars($current_user_data['email']) ?></p>
            <div class="hero-actions"></div>
          </div>
        </div>

        <div class="card">
          <h3 class="card-title">Account Information</h3>
          <div class="grid-2">
            <div class="detail-row">
              <span class="detail-label">Email</span>
              <span class="detail-value"><?= htmlspecialchars($current_user_data['email']) ?></span>
            </div>
            <div class="detail-row">
              <span class="detail-label">Cellphone No.</span>
              <span class="detail-value"><?= htmlspecialchars($current_user_data['cellphone_no']) ?></span>
            </div>
            <div class="detail-row">
              <span class="detail-label">Home/Office No.</span>
              <span class="detail-value"><?= htmlspecialchars($current_user_data['home_office_no']) ?></span>
            </div>
            <div class="detail-row">
              <span class="detail-label">Account Created</span>
              <span class="detail-value"><?= htmlspecialchars(date('F j, Y', strtotime($current_user_data['created_at']))) ?></span>
            </div>
          </div>

          <h3 class="card-title" style="margin-top:1rem">Address</h3>
          <div class="grid-3">
            <div class="detail-row"><span class="detail-label">Home No.</span><span class="detail-value"><?= htmlspecialchars($current_user_data['bldg_no']) ?></span></div>
            <div class="detail-row"><span class="detail-label">Street</span><span class="detail-value"><?= htmlspecialchars($current_user_data['street']) ?></span></div>
            <div class="detail-row"><span class="detail-label">Barangay</span><span class="detail-value"><?= htmlspecialchars($current_user_data['barangay']) ?></span></div>
            <div class="detail-row"><span class="detail-label">City</span><span class="detail-value"><?= htmlspecialchars($current_user_data['city']) ?></span></div>
            <div class="detail-row"><span class="detail-label">Province</span><span class="detail-value"><?= htmlspecialchars($current_user_data['region']) ?></span></div>
            <div class="detail-row"><span class="detail-label">Zip Code</span><span class="detail-value"><?= htmlspecialchars($current_user_data['zip_code']) ?></span></div>
          </div>
        </div>
      </section>

      <!-- APPOINTMENTS SECTION -->
      <section id="sec-appts" class="up-section">
        <div class="card">
          <div class="card-header">
            <div>
              <h3 class="card-title">Your Appointments</h3>
              <p class="card-subtitle">Latest 50 appointments</p>
            </div>
          </div>

          <?php if (count($appointments) === 0): ?>
            <p class="empty-note">No appointments yet.</p>
          <?php else: ?>
            <div class="table-wrap">
              <table class="up-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Reason</th>
                    <th>Lawyer</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($appointments as $a):
                    $statusSlug = strtolower(str_replace(' ', '-', $a['status'] ?? ''));
                    $cancellable = !in_array(strtolower($a['status'] ?? ''), ['completed','cancelled'], true);
                  ?>
                    <tr>
                      <td>#<?= (int)$a['appointment_id'] ?></td>
                      <td><?= htmlspecialchars(date('F j, Y', strtotime($a['appointment_date']))) ?></td>
                      <td><?= htmlspecialchars($a['time_slot']) ?></td>
                      <td><span class="badge <?= $statusSlug ?>"><?= htmlspecialchars($a['status']) ?></span></td>
                      <td class="reason-cell">
                        <?php if (!empty($a['reason'])): ?>
                          <?= htmlspecialchars($a['reason']) ?>
                          <?php if (!empty($a['cancelled_by_role'])):
                            $who  = ucfirst($a['cancelled_by_role']);
                            $name = $a['cancelled_by_name'] ? " ({$a['cancelled_by_name']})" : '';
                            $when = $a['cancelled_at'] ? ' on '.date('M j, Y g:i a', strtotime($a['cancelled_at'])) : '';
                            $tip  = "Cancelled by: {$who}{$name}{$when}";
                          ?>
                            <span class="info-tip" data-tip="<?= htmlspecialchars($tip, ENT_QUOTES) ?>" title="<?= htmlspecialchars($tip, ENT_QUOTES) ?>">i</span>
                          <?php endif; ?>
                        <?php else: ?>
                          —
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($a['lawyer']) ?></td>
                      <td class="actions-cell">
                        <?php if ($cancellable): ?>
                          <button class="btn btn-cancel" data-appt="<?= (int)$a['appointment_id'] ?>">Cancel</button>
                        <?php else: ?>
                          <span class="muted">—</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- SETTINGS SECTION -->
      <section id="sec-settings" class="up-section">
        <div class="card">
          <h3 class="card-title">Edit Information</h3>

          <form id="profileEditForm" class="settings-form" novalidate>
            <input type="hidden" name="action" value="update_profile">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_profile'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

            <div class="grid-2">
              <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" value="<?= htmlspecialchars($current_user_data['email']) ?>" disabled readonly>
              </div>
            </div>

            <div class="grid-3">
              <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name"
                       value="<?= htmlspecialchars($current_user_data['first_name']) ?>"
                       required pattern="[A-Za-z\s.\-]{1,50}" minlength="1" maxlength="50">
                <div class="error-msg" data-for="first_name"></div>
              </div>

              <div class="form-group">
                <label for="middle_initial">M.I.</label>
                <input type="text" id="middle_initial" name="middle_initial"
                       maxlength="1" pattern="[A-Za-z]"
                       value="<?= htmlspecialchars($current_user_data['middle_initial']) ?>">
                <div class="error-msg" data-for="middle_initial"></div>
              </div>

              <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name"
                       value="<?= htmlspecialchars($current_user_data['last_name']) ?>"
                       required pattern="[A-Za-z\s.\-]{1,50}" minlength="1" maxlength="50">
                <div class="error-msg" data-for="last_name"></div>
              </div>
            </div>

            <div class="grid-3">
              <div class="form-group">
                <label for="home_office_no">Home/Office No.</label>
                <input
                  type="text"
                  id="home_office_no"
                  name="home_office_no"
                  value="<?= htmlspecialchars($current_user_data['home_office_no']) ?>"
                  inputmode="numeric"
                  maxlength="11"
                  pattern="\d{7,11}"
                  oninput="this.value=this.value.replace(/\D/g,'')"
                >
                <div class="error-msg" data-for="home_office_no"></div>
              </div>

              <div class="form-group">
                <label for="cellphone_no">Cellphone No. *</label>
                <input
                  type="text"
                  id="cellphone_no"
                  name="cellphone_no"
                  value="<?= htmlspecialchars($current_user_data['cellphone_no']) ?>"
                  required
                  inputmode="numeric"
                  maxlength="11"
                  pattern="\d{7,11}"
                  oninput="this.value=this.value.replace(/\D/g,'')"
                >
                <div class="error-msg" data-for="cellphone_no"></div>
              </div>
            </div>

            <h4 class="group-title">Address</h4>
            <div class="grid-3">
              <div class="form-group">
                <label for="bldg_no">Home Number *</label>
                <input
                  type="text"
                  id="bldg_no"
                  name="bldg_no"
                  value="<?= htmlspecialchars($current_user_data['bldg_no']) ?>"
                  required
                  inputmode="numeric"
                  maxlength="10"
                  pattern="\d{1,10}"
                  oninput="this.value=this.value.replace(/\D/g,'')"
                >
                <div class="error-msg" data-for="bldg_no"></div>
              </div>
              <div class="form-group">
                <label for="street">Street *</label>
                <input type="text" id="street" name="street"
                       value="<?= htmlspecialchars($current_user_data['street']) ?>"
                       required maxlength="100">
                <div class="error-msg" data-for="street"></div>
              </div>

              <!-- Cascading selects powered by cbz.js -->
              <div class="form-group">
                <label for="province">Province *</label>
                <select id="province" name="region" required
                        data-old="<?= htmlspecialchars($current_user_data['region']) ?>">
                  <option value="">Select Province</option>
                </select>
                <div class="error-msg" data-for="region"></div>
              </div>
              <div class="form-group">
                <label for="city">City *</label>
                <select id="city" name="city" required
                        data-old="<?= htmlspecialchars($current_user_data['city']) ?>">
                  <option value="">Select City</option>
                </select>
                <div class="error-msg" data-for="city"></div>
              </div>
              <div class="form-group">
                <label for="barangay">Barangay *</label>
                <select id="barangay" name="barangay" required
                        data-old="<?= htmlspecialchars($current_user_data['barangay']) ?>">
                  <option value="">Select Barangay</option>
                </select>
                <div class="error-msg" data-for="barangay"></div>
              </div>

              <div class="form-group">
                <label for="zipCode">Zip Code *</label>
                <input type="text" id="zipCode" name="zip_code"
                       value="<?= htmlspecialchars($current_user_data['zip_code']) ?>"
                       required pattern="\d{4}" maxlength="4" inputmode="numeric" readonly>
                <div class="error-msg" data-for="zip_code"></div>
              </div>
            </div>

            <h4 class="group-title">Change Password (optional)</h4>
            <div class="grid-3">
              <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password">
                <div class="error-msg" data-for="current_password"></div>
              </div>
              <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password"
                       placeholder="8–12 chars, 1 upper, 1 lower, 1 digit, 1 symbol"
                       minlength="8" maxlength="12"
                       pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^\w\s]).{8,12}">
                <div class="error-msg" data-for="new_password"></div>
              </div>
              <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="8" maxlength="12">
                <div class="error-msg" data-for="confirm_password"></div>
              </div>
            </div>

            <div class="settings-actions">
              <button type="submit" id="saveBtn" class="btn btn-primary" disabled aria-disabled="true">Save Changes</button>
              <button type="button" class="btn btn-ghost" data-target="sec-profile">Cancel</button>
            </div>

            <div id="messageBox" class="notice hidden" role="alert"></div>
          </form>
        </div>
      </section>
    </main>
  </div>

  <!-- Cancel Modal -->
  <div id="cancelModal" class="modal-overlay" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="cmTitle">
      <div class="modal-head">
        <div class="modal-title-wrap">
          <span class="modal-title-icon"><i class="fa-solid fa-calendar-xmark"></i></span>
          <h3 id="cmTitle" class="modal-title">
            Cancel Appointment <span class="modal-id">#<span id="cmId"></span></span>
          </h3>
        </div>
        <button type="button" class="modal-close" id="cmClose" aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form id="cancelForm" class="modal-form" novalidate>
        <input type="hidden" name="action" value="cancel_appointment">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_profile'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <input type="hidden" name="appointment_id" id="cmInputId">

        <div class="form-field">
          <label for="cancel_reason">Reason for cancellation <span class="req">*</span></label>
          <textarea id="cancel_reason" name="cancel_reason" rows="5" minlength="5" maxlength="300"
                    placeholder="Tell us why you need to cancel..." required></textarea>
          <div class="field-meta">
            <small class="help">Min 5, max 300 characters.</small>
            <small id="crCount" class="count">0/300</small>
          </div>
        </div>

        <div id="cancelMsg" class="notice hidden" role="alert"></div>

        <div class="modal-foot">
          <button type="submit" class="btn btn-danger btn-lg" id="cmSubmit" disabled>Confirm cancel</button>
          <button type="button" class="btn btn-ghost btn-lg" id="cmClose2">Keep appointment</button>
        </div>
      </form>
    </div>
  </div>

  <!-- IMPORTANT: cbz.js populates Province/City/Barangay and sets data-zip on barangay <option> -->
  <script src="cbz.js"></script>

  <script>
    // ---------- Sidebar navigation ----------
    const navButtons = document.querySelectorAll('.up-nav-item');
    const sections   = document.querySelectorAll('.up-section');
    function showSection(id){
      sections.forEach(s => s.classList.toggle('is-visible', s.id === id));
      navButtons.forEach(b => b.classList.toggle('is-active', b.dataset.target === id));
    }
    navButtons.forEach(btn => btn.addEventListener('click', () => showSection(btn.dataset.target)));
    document.querySelectorAll('[data-target]').forEach(el => {
      if(!el.classList.contains('up-nav-item')){
        el.addEventListener('click', () => showSection(el.getAttribute('data-target')));
      }
    });

    // ---------- Names: auto-capitalize each word & block digits ----------
    function toTitleName(raw) {
      // keep letters, spaces, dots, hyphens; drop digits/others
      const cleaned = raw.replace(/[^A-Za-z.\-\s]/g, '').replace(/\s+/g, ' ').trimStart();
      // Title-case word by word: "jayson clyde" -> "Jayson Clyde"
      return cleaned.replace(/\b([a-z])([a-z.]*)/gi, (m, a, b) => a.toUpperCase() + b.toLowerCase());
    }
    ['first_name','last_name'].forEach(id=>{
      const el = document.getElementById(id);
      if(!el) return;
      el.addEventListener('input', () => {
        const caret = el.selectionStart;
        const v = toTitleName(el.value);
        el.value = v;
        // keep cursor roughly where it was
        try { el.setSelectionRange(caret, caret); } catch(e){}
      });
      // Extra safety: prevent digits on keypress
      el.addEventListener('keypress', (e)=> {
        if (/\d/.test(e.key)) e.preventDefault();
      });
    });

    // ---------- Numbers-only guard ----------
    (function bindNumericGuards(){
      const ids = ['home_office_no','cellphone_no','bldg_no','zipCode'];
      ids.forEach(id=>{
        const el = document.getElementById(id);
        if (!el) return;
        const maxLen = (id === 'bldg_no') ? 10 : (id === 'zipCode' ? 4 : 11);
        el.addEventListener('input', ()=> {
          el.value = el.value.replace(/\D/g,'').slice(0, maxLen);
        });
      });
    })();

    // ---------- Restore location selects after cbz.js ----------
    function setSelectValue(selectEl, value) {
      if (!selectEl || !value) return false;
      const opt = Array.from(selectEl.options).find(o => o.value == value);
      if (opt) { selectEl.value = value; selectEl.dispatchEvent(new Event('change', { bubbles: true })); return true; }
      return false;
    }

    // ZIP updater that mimics registration behavior:
    // read data-zip from the selected barangay option and set #zipCode.
    function updateZipFromBarangay() {
      const brgy = document.getElementById('barangay');
      const zipEl = document.getElementById('zipCode');
      if (!brgy || !zipEl) return;
      const opt = brgy.selectedOptions && brgy.selectedOptions[0];
      const z = opt ? (opt.dataset.zip || opt.getAttribute('data-zip')) : '';
      if (z) { zipEl.value = String(z).replace(/\D/g,'').slice(0,4); }
    }

    // Re-bind ZIP update whenever barangay changes (and also when city changes, since cbz.js repopulates barangays)
    document.addEventListener('change', (e)=>{
      if (e.target && (e.target.id === 'barangay' || e.target.id === 'city')) {
        // small delay lets cbz.js finish repopulating <option>s with data-zip
        setTimeout(updateZipFromBarangay, 0);
      }
    });

    // After cbz.js hydrates, restore old selections then force one ZIP sync
    (function hydrateAndRestore(maxTries = 80, intervalMs = 50) {
      const province  = document.getElementById('province');
      const city      = document.getElementById('city');
      const barangay  = document.getElementById('barangay');

      const wantedRegion   = province?.dataset.old   || '';
      const wantedCity     = city?.dataset.old       || '';
      const wantedBarangay = barangay?.dataset.old   || '';

      if (!province || !city || !barangay) return;

      let tries = 0;
      const timer = setInterval(() => {
        tries++;
        const okR = wantedRegion   ? setSelectValue(province, wantedRegion)   : true;
        const okC = wantedCity     ? setSelectValue(city,     wantedCity)     : true;
        const okB = wantedBarangay ? setSelectValue(barangay, wantedBarangay) : true;
        if (okR && okC && okB) {
          clearInterval(timer);
          // ensure ZIP aligns to the restored barangay
          setTimeout(updateZipFromBarangay, 0);
        } else if (tries >= maxTries) {
          clearInterval(timer);
          setTimeout(updateZipFromBarangay, 0);
        }
      }, intervalMs);
    })();

    // ---------- Edit form: enable/disable Save ----------
    const saveBt = document.getElementById('saveBtn');
    const profileEditForm = document.getElementById('profileEditForm');
    const messageBox = document.getElementById('messageBox');

    function resetAlerts(){
      messageBox.className = 'notice hidden';
      messageBox.textContent = '';
      document.querySelectorAll('.is-invalid').forEach(el=>el.classList.remove('is-invalid'));
      document.querySelectorAll('.error-msg').forEach(el=>{el.textContent='';el.classList.remove('show');});
    }

    const PROFILE_FIELDS = [
      'first_name','middle_initial','last_name',
      'home_office_no','cellphone_no',
      'bldg_no','street','region','city','barangay','zip_code'
    ];

    function snapshotForm(formEl){
      const fd = new FormData(formEl);
      fd.delete('action'); fd.delete('csrf_token');
      fd.delete('current_password'); fd.delete('new_password'); fd.delete('confirm_password');
      const snap = {};
      for (const [k,v] of fd.entries()){
        if (PROFILE_FIELDS.includes(k)) snap[k] = (v ?? '').trim();
      }
      return snap;
    }

    function passwordTouched(){
      const cp = (document.getElementById('current_password')?.value || '').trim();
      const np = (document.getElementById('new_password')?.value || '').trim();
      const cf = (document.getElementById('confirm_password')?.value || '').trim();
      return !!(cp || np || cf);
    }

    function hasAnyChange(formEl, baseSnap){
      if (!baseSnap) return false;
      const now = snapshotForm(formEl);
      return PROFILE_FIELDS.some(k => (now[k] ?? '') !== (baseSnap[k] ?? ''));
    }

    function enableSave(){
      saveBt.disabled = false;
      saveBt.removeAttribute('disabled');
      saveBt.setAttribute('aria-disabled', 'false');
    }
    function disableSave(){
      saveBt.disabled = true;
      saveBt.setAttribute('disabled', 'disabled');
      saveBt.setAttribute('aria-disabled', 'true');
    }

    let initialSnapshot = null;
    let snapshotReady = false;

    function updateSaveState(){
      if (passwordTouched()) { enableSave(); return; }
      if (!snapshotReady) { disableSave(); return; }
      const anyChanged = hasAnyChange(profileEditForm, initialSnapshot);
      const valid = profileEditForm.checkValidity();
      (anyChanged && valid) ? enableSave() : disableSave();
    }

    // Take initial snapshot once selects & zip are stable
    (function stabilizeInitialSnapshot(){
      const province = document.getElementById('province');
      const city     = document.getElementById('city');
      const barangay = document.getElementById('barangay');
      const zipEl    = document.getElementById('zipCode');

      let last = { r:'', c:'', b:'', z:'' };
      let stableTicks = 0;
      let tries = 0;
      const MAX_TRIES = 200;   // ~10s @ 50ms
      const NEED_STABLE = 6;   // 300ms stable

      const timer = setInterval(()=>{
        tries++;
        const r = province?.value || '';
        const c = city?.value || '';
        const b = barangay?.value || '';
        const z = zipEl?.value || '';

        const same = (r===last.r && c===last.c && b===last.b && z===last.z);
        last = { r,c,b,z };
        stableTicks = (r && c && b && z && same) ? (stableTicks + 1) : 0;

        const readyByStability = stableTicks >= NEED_STABLE;
        const readyByTimeout   = tries >= MAX_TRIES;

        if (readyByStability || readyByTimeout){
          clearInterval(timer);
          initialSnapshot = snapshotForm(profileEditForm);
          snapshotReady = true;
          updateSaveState();
        }
      }, 50);

      // Final nudge to ensure zip gets computed at least once
      setTimeout(updateZipFromBarangay, 600);
      setTimeout(() => {
        if (!snapshotReady) {
          initialSnapshot = snapshotForm(profileEditForm);
          snapshotReady = true;
          updateSaveState();
        }
      }, 1500);
    })();

    // Re-check Save state on any input/change
    ['input','change'].forEach(evt => {
      profileEditForm.addEventListener(evt, updateSaveState, { passive:true });
    });
    ['current_password','new_password','confirm_password'].forEach(id=>{
      const el = document.getElementById(id);
      if (el) el.addEventListener('input', updateSaveState, { passive:true });
    });

    // Submit handler
    profileEditForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      resetAlerts();

      const formData = new FormData(profileEditForm);
      formData.set('action','update_profile');

      try {
        const response = await fetch('<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>', { method:'POST', body: formData });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const result = await response.json();

        messageBox.classList.remove('hidden'); messageBox.classList.add('border');
        if (result.success) {
          messageBox.classList.add('success'); messageBox.textContent = result.message || 'Saved!';
          setTimeout(()=>window.location.reload(), 800);
        } else {
          messageBox.classList.add('error'); messageBox.textContent = result.message || 'Please check your inputs.';
          if (result.errors) {
            Object.entries(result.errors).forEach(([field, msgs])=>{
              const input = document.querySelector(`[name="${field}"]`);
              const err   = document.querySelector(`.error-msg[data-for="${field}"]`);
              if (input) input.classList.add('is-invalid');
              if (err) { err.textContent = Array.isArray(msgs) ? msgs.join(' ') : String(msgs); err.classList.add('show'); }
            });
          }
        }
      } catch (err) {
        messageBox.classList.add('error','border');
        messageBox.textContent = 'An error occurred: ' + err.message;
        console.error(err);
      }
    });

    // ---------- Cancel modal ----------
    const modal     = document.getElementById('cancelModal');
    const cmId      = document.getElementById('cmId');
    const cmInputId = document.getElementById('cmInputId');
    const cmClose   = document.getElementById('cmClose');
    const cmClose2  = document.getElementById('cmClose2');
    const cancelForm= document.getElementById('cancelForm');
    const cancelMsg = document.getElementById('cancelMsg');

    const reasonEl  = document.getElementById('cancel_reason');
    const submitBtn = document.getElementById('cmSubmit');
    const countEl   = document.getElementById('crCount');

    function updateCounter(){
      if (reasonEl.value.length > 300) {
        reasonEl.value = reasonEl.value.slice(0, 300);
      }
      const len = reasonEl.value.trim().length;
      countEl.textContent = `${len}/300`;
      submitBtn.disabled = (len < 5);
    }
    reasonEl.addEventListener('input', updateCounter, { passive:true });

    function openCancel(apptId){
      cmId.textContent  = apptId;
      cmInputId.value   = apptId;
      reasonEl.value    = '';
      updateCounter();
      cancelMsg.className = 'notice hidden';

      modal.classList.add('show');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      setTimeout(()=>reasonEl.focus(), 50);
    }

    function closeCancel(){
      modal.classList.remove('show');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
    }

    cmClose.addEventListener('click',  closeCancel);
    cmClose2.addEventListener('click', closeCancel);
    modal.addEventListener('click', (e)=>{ if (e.target === modal) closeCancel(); });
    document.addEventListener('keydown', (e)=>{ if (e.key === 'Escape' && modal.classList.contains('show')) closeCancel(); });

    document.querySelectorAll('.btn-cancel').forEach(btn=>{
      btn.addEventListener('click', ()=> openCancel(btn.dataset.appt));
    });
  </script>

  <?php include 'footer.php'; ?>
</body>
</html>
