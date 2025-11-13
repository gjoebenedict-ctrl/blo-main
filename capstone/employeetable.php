<?php
include 'employee_list_controller.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session only if not already active
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include "connection.php";

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

$employee_id = (int)($_SESSION['employee_id'] ?? 0);

/* --- tiny CSRF for destructive POSTs on this page --- */
if (empty($_SESSION['csrf_emp_table'])) {
    $_SESSION['csrf_emp_table'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_emp_table'];

/* ---------- helpers ---------- */
function emp_lastname_from_fullname(string $full): string {
    $full = trim($full);
    if ($full === '') return '';
    $parts = preg_split('/\s+/', $full);
    return strtolower($parts[count($parts)-1] ?? '');
}
function emp_safe($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/* Heuristic: avoid emitting binary garbage for profile_picture into data-* */
function printable_or_empty($v){
    if (!isset($v) || $v === '') return '';
    $s = (string)$v;
    // if contains many non-printable characters, return empty
    return preg_match('/[^\x20-\x7E]/', $s) ? '' : $s;
}

try {
    // 1) verify logged-in employee exists
    $sql = "SELECT * FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        die("Employee not found with ID: " . emp_safe($employee_id));
    }
    $employee = $result->fetch_assoc();
    $stmt->close();

    // 2) appointments sample (kept)
    $appointment_sql = "SELECT 
            a.appointment_id,
            a.appointment_date,
            a.time_slot AS timeslot, 
            a.status,
            CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        WHERE a.employee_id = ? 
        ORDER BY a.appointment_date ASC 
        LIMIT 10";
    $appointment_stmt = $conn->prepare($appointment_sql);
    if (!$appointment_stmt) { throw new Exception("Prepare failed for appointments: " . $conn->error); }
    $bind_result = $appointment_stmt->bind_param("i", $employee_id);
    if (!$bind_result) { throw new Exception("Bind param failed: " . $appointment_stmt->error); }
    $execute_result = $appointment_stmt->execute();
    if (!$execute_result) { throw new Exception("Execute failed: " . $appointment_stmt->error); }
    $appointment_result = $appointment_stmt->get_result();
    $appointment_stmt->close();

    // 3) EMPLOYEE LIST for the table (EXPANDED FIELDS)
    $emp_sql = "
      SELECT
        employee_id,
        full_name,
        position,
        workemail,
        personalcontactnumber,
        date_of_hire,

        -- extra fields for the modal
        address,
        date_of_birth,
        place_of_birth,
        gender,
        civil_status,
        area_of_expertise,
        personalemail,
        workcontactnumber,
        mailing_address,
        tin,
        social_security_number,
        philhealth_number,
        ibp_number,
        college_university,
        year_graduated_college,
        law_school,
        year_graduated_law,
        bar_admission_date,
        emergency_contact_name,
        emergency_contact_relationship,
        emergency_contact_number,
        profile_picture
      FROM employees
      ORDER BY employee_id ASC
    ";
    $emp_res = $conn->query($emp_sql);
    if (!$emp_res) { throw new Exception("Employees query failed: " . $conn->error); }
    $rows = $emp_res->fetch_all(MYSQLI_ASSOC);

    // build: server-rendered rows (fallback) + JS payload
    $EMP_DATA = [];
    ob_start();
    foreach ($rows as $r) {
        $id    = (int)($r['employee_id'] ?? 0);
        $name  = (string)($r['full_name'] ?? '');
        $pos   = (string)($r['position'] ?? '');
        $email = (string)($r['workemail'] ?? '');
        $cell  = (string)($r['personalcontactnumber'] ?? '');
        $doh   = (string)($r['date_of_hire'] ?? '');      // YYYY-MM-DD (expected)

        // extras
        $address    = (string)($r['address'] ?? '');
        $dob        = (string)($r['date_of_birth'] ?? '');
        $pob        = (string)($r['place_of_birth'] ?? '');
        $gender     = (string)($r['gender'] ?? '');
        $civil      = (string)($r['civil_status'] ?? '');
        $expertise  = (string)($r['area_of_expertise'] ?? '');
        $emailPers  = (string)($r['personalemail'] ?? '');
        $officeNo   = (string)($r['workcontactnumber'] ?? '');
        $mailing    = (string)($r['mailing_address'] ?? '');
        $tin        = (string)($r['tin'] ?? '');
        $sss        = (string)($r['social_security_number'] ?? '');
        $philhealth = (string)($r['philhealth_number'] ?? '');
        $ibp        = (string)($r['ibp_number'] ?? '');
        $college    = (string)($r['college_university'] ?? '');
        $collegeYr  = (string)($r['year_graduated_college'] ?? '');
        $lawschool  = (string)($r['law_school'] ?? '');
        $lawYear    = (string)($r['year_graduated_law'] ?? ''); // note: DB typo preserved
        $barDate    = (string)($r['bar_admission_date'] ?? '');
        $ecName     = (string)($r['emergency_contact_name'] ?? '');
        $ecRel      = (string)($r['emergency_contact_relationship'] ?? '');
        $ecNum      = (string)($r['emergency_contact_number'] ?? '');
        $avatar     = printable_or_empty($r['profile_picture'] ?? '');

        // server-rendered row (now with action column)
        echo '<tr>';
        echo '  <td><a class="emp-link" href="#"'
           . ' data-id="'.emp_safe($id).'"'
           . ' data-name="'.emp_safe($name).'"'
           . ' data-position="'.emp_safe($pos).'"'
           . ' data-email="'.emp_safe($email).'"'
           . ' data-cell="'.emp_safe($cell).'"'
           . ' data-doh="'.emp_safe($doh).'"'

           // extras for modal fallback
           . ' data-fullname="'.emp_safe($name).'"'
           . ' data-address="'.emp_safe($address).'"'
           . ' data-dob="'.emp_safe($dob).'"'
           . ' data-pob="'.emp_safe($pob).'"'
           . ' data-gender="'.emp_safe($gender).'"'
           . ' data-civil="'.emp_safe($civil).'"'
           . ' data-hire="'.emp_safe($doh).'"'
           . ' data-expertise="'.emp_safe($expertise).'"'
           . ' data-emailPersonal="'.emp_safe($emailPers).'"'
           . ' data-cellPersonal="'.emp_safe($cell).'"'
           . ' data-emailOffice="'.emp_safe($email).'"'
           . ' data-officeNumber="'.emp_safe($officeNo).'"'
           . ' data-mailing="'.emp_safe($mailing).'"'
           . ' data-tin="'.emp_safe($tin).'"'
           . ' data-sss="'.emp_safe($sss).'"'
           . ' data-philhealth="'.emp_safe($philhealth).'"'
           . ' data-ibp="'.emp_safe($ibp).'"'
           . ' data-college="'.emp_safe($college).'"'
           . ' data-collegeYear="'.emp_safe($collegeYr).'"'
           . ' data-lawschool="'.emp_safe($lawschool).'"'
           . ' data-lawYear="'.emp_safe($lawYear).'"'
           . ' data-barDate="'.emp_safe($barDate).'"'
           . ' data-ecName="'.emp_safe($ecName).'"'
           . ' data-ecRelation="'.emp_safe($ecRel).'"'
           . ' data-ecNumber="'.emp_safe($ecNum).'"'
           . ' data-avatar="'.emp_safe($avatar).'"'
           . '>'.emp_safe($name).'</a></td>';
        echo '  <td>'.emp_safe($pos).'</td>';
        echo '  <td>'.emp_safe($email).'</td>';
        echo '  <td>'.emp_safe($cell).'</td>';
        echo '  <td>'.emp_safe($doh).'</td>';
        // action button (server fallback)
        echo '  <td>';
        echo '    <form class="emp-remove-form" method="POST" action="employee_list_controller.php" onsubmit="return confirm(\'Remove '.emp_safe($name).'?\');">';
        echo '      <input type="hidden" name="action" value="delete">';
        echo '      <input type="hidden" name="employee_id" value="'.emp_safe($id).'">';
        echo '      <input type="hidden" name="csrf" value="'.emp_safe($csrf).'">';
        echo '      <button type="submit" class="emp-btn-remove" title="Remove this employee">Remove</button>';
        echo '    </form>';
        echo '  </td>';
        echo '</tr>';

        // payload for JS
        $EMP_DATA[] = [
            // existing (used by table & sorting)
            'id'           => $id,
            'name'         => $name,
            'position'     => $pos,
            'email'        => $email,
            'cell'         => $cell,
            'doh'          => $doh,

            // extra (used by the modal + PDF)
            'fullname'     => $name,
            'address'      => $address,
            'dob'          => $dob,
            'pob'          => $pob,
            'gender'       => $gender,
            'civil'        => $civil,
            'hire'         => $doh,
            'expertise'    => $expertise,
            'emailPersonal'=> $emailPers,
            'cellPersonal' => $cell,
            'emailOffice'  => $email,
            'officeNumber' => $officeNo,
            'mailing'      => $mailing,
            'tin'          => $tin,
            'sss'          => $sss,
            'philhealth'   => $philhealth,
            'ibp'          => $ibp,
            'college'      => $college,
            'collegeYear'  => $collegeYr,
            'lawschool'    => $lawschool,
            'lawYear'      => $lawYear,
            'barDate'      => $barDate,
            'ecName'       => $ecName,
            'ecRelation'   => $ecRel,
            'ecNumber'     => $ecNum,
            'avatar'       => $avatar,
        ];
    }
    $server_rows_html = ob_get_clean();

} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Employees</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="employees.css">
  <style>
    /* optional: pager/status quick styling if not present in your CSS */
    .emp-status{ display:inline-block; padding:6px 10px; color:#6c7986; }
    .emp-pager button{ margin:0 3px; padding:8px 12px; border-radius:10px; cursor:pointer; }
    .emp-pager button.is-active{ background:#0e3a5c; color:#fff; }
    .emp-ellipsis{ padding:0 6px; color:#94a3b8; }
  </style>
</head>
<body>
  <?php include 'sidebar_admin.php'?>

  <div class="emp-wrapper">
    <!-- Controls -->
    <div class="emp-controls" role="region" aria-label="Employees controls">
      <div class="emp-search">
        <svg class="emp-ico" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M21 21l-3.7-3.7M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <input id="emp-searchInput" type="search" placeholder="Search employees…" />
      </div>

      <label class="emp-sort">
        <svg class="emp-ico" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M8 7h8M6 12h12M10 17h4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <select id="emp-sortBy" aria-label="Sort by">
          <option value="lname-asc" selected>Last name (A → Z)</option>
          <option value="lname-desc">Last name (Z → A)</option>
          <option value="doh-desc">Date of Hire (Newest)</option>
          <option value="doh-asc">Date of Hire (Oldest)</option>
        </select>
      </label>
    </div>

    <!-- Table -->
    <div class="emp-tableWrap">
      <table id="emp-table" class="emp-table" aria-label="Employees">
        <thead>
          <tr>
            <th id="emp-th-name" style="cursor:pointer" title="Click to sort by last name">Employee Name</th>
            <th>Position</th>
            <th>E-mail Address</th>
            <th>Cellphone Number</th>
            <th id="emp-th-doh" style="cursor:pointer" title="Click to sort by date of hire">Date of Hire</th>
            <th>Remove</th>
          </tr>
        </thead>
        <tbody id="emp-tbody">
          <?php
            if (!empty($server_rows_html)) {
              echo $server_rows_html;
            } else {
              echo '<tr><td colspan="6" style="text-align:center; padding:18px; color:#6c7986;">No employees found.</td></tr>';
            }
          ?>
        </tbody>
      </table>
    </div>

    <div id="emp-status" class="emp-status" aria-live="polite"></div>
    <!-- Pagination -->
    <nav class="emp-pager" id="emp-pager" aria-label="Pagination"></nav>
  </div>

  <!-- Shadow DOM host -->
  <div id="emp-modal-host"></div>

  <!-- Emit data for JS -->
  <script>
    window.EMP_DATA = <?php
      echo json_encode(
        $EMP_DATA,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
      );
    ?>;
    window.EMP_CSRF = <?php echo json_encode($csrf, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
  </script>

  <!-- Modal (shadow-dom, embedded assets, reliable print & FPDF) -->
  <script src="employee-modal.js" defer></script>
  <!-- Table behavior -->
  <script src="employees.js" defer></script>

  <script>
    // Initialize the employee modal once DOM is ready
    document.addEventListener('DOMContentLoaded', function () {
      if (window.EMP_Modal && typeof window.EMP_Modal.init === 'function') {
        window.EMP_Modal.init({
          hostSelector: '#emp-modal-host',
          pdfEndpoint: 'generate_employee_pdf.php'
        });
      }
    });
  </script>
</body>
</html>
