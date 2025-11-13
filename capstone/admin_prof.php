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

try {
    // Get employee details
    $sql  = "SELECT * FROM employees WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) { throw new Exception("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        die("Employee not found with ID: " . htmlspecialchars((string)$employee_id));
    }
    $employee = $result->fetch_assoc();

    // Get all appointments for this lawyer (preferred_lawyer_id), newest first — NO LIMIT
    $appointment_sql = "
        SELECT 
            a.appointment_id,
            a.appointment_date,
            a.time_slot AS timeslot,
            a.status,
            CONCAT(c.first_name, ' ', c.middle_initial, '. ', c.last_name) AS client_name
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        WHERE a.preferred_lawyer_id = ?
        ORDER BY a.appointment_date DESC
    ";
    $appointment_stmt = $conn->prepare($appointment_sql);
    if (!$appointment_stmt) { throw new Exception("Prepare failed for appointments: " . $conn->error); }
    $appointment_stmt->bind_param("i", $employee_id);
    $appointment_stmt->execute();
    $appointment_result = $appointment_stmt->get_result();

} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profile Page</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="sidebarextra.css">
  <link rel="stylesheet" href="eprof2.css">
  <link rel="stylesheet" href="pagination.css">

  <script type="text/javascript" src="app.js" defer></script>

  <script>
  /* ---------- Pagination: 10 rows per page ---------- */
  function paginateTable(tableId, rowsPerPage = 10) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const tbody = table.tBodies[0];
    if (!tbody) return;

    const rows = Array.from(tbody.rows);
    const numRows  = rows.length;
    const numPages = Math.ceil(numRows / rowsPerPage);
    let currentPage = 1;

    function displayRows(page) {
      const start = (page - 1) * rowsPerPage;
      const end   = start + rowsPerPage;
      rows.forEach((tr, i) => {
        tr.style.display = (i >= start && i < end) ? '' : 'none';
      });
    }

    function highlight(pager) {
      pager.querySelectorAll('button[data-page]').forEach(b => {
        b.classList.toggle('active', Number(b.dataset.page) === currentPage);
      });
    }

    function renderPagination() {
      // remove existing pager (if any)
      const existing = table.parentNode.querySelector('.pagination');
      if (existing) existing.remove();

      if (numPages <= 1) {
        displayRows(1);
        return; // only one page, no controls
      }

      const pager = document.createElement('div');
      pager.className = 'pagination';

      const prev = document.createElement('button');
      prev.textContent = 'Previous';
      prev.addEventListener('click', () => {
        if (currentPage > 1) {
          currentPage--;
          displayRows(currentPage);
          highlight(pager);
        }
      });
      pager.appendChild(prev);

      for (let i = 1; i <= numPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.dataset.page = i;
        btn.addEventListener('click', () => {
          currentPage = i;
          displayRows(currentPage);
          highlight(pager);
        });
        pager.appendChild(btn);
      }

      const next = document.createElement('button');
      next.textContent = 'Next';
      next.addEventListener('click', () => {
        if (currentPage < numPages) {
          currentPage++;
          displayRows(currentPage);
          highlight(pager);
        }
      });
      pager.appendChild(next);

      table.parentNode.insertBefore(pager, table.nextSibling);
      displayRows(currentPage);
      highlight(pager);
    }

    renderPagination();
  }
  </script>
</head>

<body onload="paginateTable('appointmentTable', 10);">
  <?php include 'sidebar_admin.php'; ?>

  <main class="main-content">
    <div class="employee-profile">
      <div class="profile-header">
        <div class="profile-image-container">
          <img
            src="<?php echo !empty($employee['profile_picture']) ? htmlspecialchars($employee['profile_picture']) : 'default-profile.png'; ?>"
            alt="Employee Profile Picture"
            class="profile-image"
          >
        </div>

        <div class="profile-info">
          <h1 class="employee-name"><?php echo htmlspecialchars($employee['full_name']); ?></h1>
          <p class="employee-position"><?php echo htmlspecialchars($employee['position']); ?></p>
        </div>

        <button onclick="openEditModal()" class="edit-profile-btn">Edit Profile</button>
      </div>
    </div>

    <div class="profile-section">
      <h3 class="section-title">Personal Information</h3>
      <div class="info-grid">
        <div class="info-item"><span class="info-label">Address:</span><span class="info-value"><?php echo htmlspecialchars($employee['address']); ?></span></div>
        <div class="info-item"><span class="info-label">Date of Birth:</span><span class="info-value"><?php echo htmlspecialchars($employee['date_of_birth']); ?></span></div>
        <div class="info-item"><span class="info-label">Place of Birth:</span><span class="info-value"><?php echo htmlspecialchars($employee['place_of_birth']); ?></span></div>
        <div class="info-item"><span class="info-label">Gender:</span><span class="info-value"><?php echo htmlspecialchars($employee['gender']); ?></span></div>
        <div class="info-item"><span class="info-label">Civil Status:</span><span class="info-value"><?php echo htmlspecialchars($employee['civil_status']); ?></span></div>
        <div class="info-item"><span class="info-label">TIN Number:</span><span class="info-value"><?php echo htmlspecialchars($employee['tin']); ?></span></div>
        <div class="info-item"><span class="info-label">SSS Number:</span><span class="info-value"><?php echo htmlspecialchars($employee['social_security_number']); ?></span></div>
        <div class="info-item"><span class="info-label">PhilHealth Number:</span><span class="info-value"><?php echo htmlspecialchars($employee['philhealth_number']); ?></span></div>
      </div>
    </div>

    <div class="profile-section">
      <h3 class="section-title">Educational Background</h3>
      <div class="info-grid">
        <div class="info-item"><span class="info-label">College:</span><span class="info-value"><?php echo htmlspecialchars($employee['college_university']); ?></span></div>
        <div class="info-item"><span class="info-label">Year:</span><span class="info-value"><?php echo htmlspecialchars($employee['year_graduated_college']); ?></span></div>
        <div class="info-item"><span class="info-label">Law School:</span><span class="info-value"><?php echo htmlspecialchars($employee['law_school']); ?></span></div>
        <div class="info-item"><span class="info-label">Year:</span><span class="info-value"><?php echo htmlspecialchars($employee['year_graduated_law']); ?></span></div>
        <div class="info-item"><span class="info-label">IBP Number:</span><span class="info-value"><?php echo htmlspecialchars($employee['ibp_number']); ?></span></div>
        <div class="info-item"><span class="info-label">Bar Admission Date:</span><span class="info-value"><?php echo htmlspecialchars($employee['bar_admission_date']); ?></span></div>
      </div>
    </div>

    <div class="profile-section">
      <h3 class="section-title">Employment Information</h3>
      <div class="info-grid">
        <div class="info-item"><span class="info-label">Employee ID:</span><span class="info-value"><?php echo htmlspecialchars($employee['employee_id']); ?></span></div>
        <div class="info-item"><span class="info-label">Date of Hire:</span><span class="info-value"><?php echo htmlspecialchars($employee['date_of_hire']); ?></span></div>
        <div class="info-item"><span class="info-label">Position:</span><span class="info-value"><?php echo htmlspecialchars($employee['position']); ?></span></div>
        <div class="info-item"><span class="info-label">Area of Expertise:</span><span class="info-value"><?php echo htmlspecialchars($employee['area_of_expertise']); ?></span></div>
        <div class="info-item"><span class="info-label">Work Contact Number:</span><span class="info-value"><?php echo htmlspecialchars($employee['workcontactnumber']); ?></span></div>
        <div class="info-item"><span class="info-label">Work E-mail Address:</span><span class="info-value"><?php echo htmlspecialchars($employee['workemail']); ?></span></div>
        <div class="info-item"><span class="info-label">Mailing Address:</span><span class="info-value"><?php echo htmlspecialchars($employee['mailing_address']); ?></span></div>
      </div>
    </div>

    <div class="profile-section">
      <h3 class="section-title">Appointment Information (Max 10 Listings)</h3>
      <div class="appointment-table-container">
        <table id="appointmentTable">
          <thead>
            <tr>
              <th>Date</th>
              <th>Client Name</th>
              <th>Timeslot</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($appointment_result->num_rows > 0): ?>
            <?php while($row = $appointment_result->fetch_assoc()): ?>
              <?php
                $status = strtolower($row["status"]);
                $statusClass = 'upcoming';
                if (strpos($status, 'complete') !== false)      $statusClass = 'completed';
                elseif (strpos($status, 'cancel') !== false)    $statusClass = 'cancelled';
                elseif (strpos($status, 'pending') !== false)   $statusClass = 'pending';
                elseif (strpos($status, 'confirm') !== false)   $statusClass = 'confirmed';
                elseif (strpos($status, 'reschedule') !== false)$statusClass = 'rescheduled';
              ?>
              <tr>
                <td><?php echo htmlspecialchars($row["appointment_date"]); ?></td>
                <td><?php echo htmlspecialchars($row["client_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["timeslot"]); ?></td>
                <td>
                  <div class="status-container">
                    <span class="status <?php echo $statusClass; ?>">
                      <?php echo htmlspecialchars($row["status"]); ?>
                    </span>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="4">No appointments found for this employee.</td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

   <!-- <center><button style="width:200px;height:40px;">Remove Employee</button></center>-->

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="modal">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Edit Profile</h2>
          <span class="close" onclick="closeEditModal()">&times;</span>
        </div>
        <form action="admin_employee_update.php" method="POST" class="edit-form" enctype="multipart/form-data">
          <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars((string)$employee_id); ?>">

          <div class="form-section">
            <h3>Basic Information</h3>
            <div class="form-grid">
              <div class="form-group"><label>Full Name:</label><input type="text" name="full_name" value="<?php echo htmlspecialchars($employee['full_name']); ?>"></div>
              <div class="form-group"><label>Profile Picture:</label><input type="file" name="profile_picture"><small>(Leave blank to keep current picture)</small></div>
              <div class="form-group"><label>Position:</label><input type="text" name="position" value="<?php echo htmlspecialchars($employee['position']); ?>"></div>
              <div class="form-group"><label>Role:</label><input type="text" name="role" value="<?php echo htmlspecialchars($employee['role'] ?? ''); ?>"></div>
            </div>
          </div>

          <div class="form-section">
            <h3>Personal Information</h3>
            <div class="form-grid">
              <div class="form-group"><label>Address:</label><input type="text" name="address" value="<?php echo htmlspecialchars($employee['address']); ?>"></div>
              <div class="form-group"><label>Date of Birth:</label><input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($employee['date_of_birth']); ?>"></div>
              <div class="form-group"><label>Place of Birth:</label><input type="text" name="place_of_birth" value="<?php echo htmlspecialchars($employee['place_of_birth']); ?>"></div>
              <div class="form-group">
                <label>Gender:</label>
                <select name="gender">
                  <option value="Male"   <?php echo ($employee['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                  <option value="Female" <?php echo ($employee['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                  <option value="Other"  <?php echo ($employee['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label>Civil Status:</label>
                <select name="civil_status">
                  <option value="Single"   <?php echo ($employee['civil_status'] === 'Single') ? 'selected' : ''; ?>>Single</option>
                  <option value="Married"  <?php echo ($employee['civil_status'] === 'Married') ? 'selected' : ''; ?>>Married</option>
                  <option value="Divorced" <?php echo ($employee['civil_status'] === 'Divorced') ? 'selected' : ''; ?>>Divorced</option>
                  <option value="Widowed"  <?php echo ($employee['civil_status'] === 'Widowed') ? 'selected' : ''; ?>>Widowed</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-section">
            <h3>Employment Details</h3>
            <div class="form-grid">
              <div class="form-group"><label>Date of Hire:</label><input type="date" name="date_of_hire" value="<?php echo htmlspecialchars($employee['date_of_hire']); ?>"></div>
              <div class="form-group"><label>Area of Expertise:</label><input type="text" name="area_of_expertise" value="<?php echo htmlspecialchars($employee['area_of_expertise']); ?>"></div>
            </div>
          </div>

          <div class="form-section">
            <h3>Contact Information</h3>
            <div class="form-grid">
              <div class="form-group"><label>Work Contact Number:</label><input type="text" name="workcontactnumber" value="<?php echo htmlspecialchars($employee['workcontactnumber']); ?>"></div>
              <div class="form-group"><label>Work Email:</label><input type="email" name="workemail" value="<?php echo htmlspecialchars($employee['workemail']); ?>"></div>
              <div class="form-group"><label>Personal Contact Number:</label><input type="text" name="personalcontactnumber" value="<?php echo htmlspecialchars($employee['personalcontactnumber'] ?? ''); ?>"></div>
              <div class="form-group"><label>Personal Email:</label><input type="email" name="personalemail" value="<?php echo htmlspecialchars($employee['personalemail'] ?? ''); ?>"></div>
              <div class="form-group"><label>Mailing Address:</label><input type="text" name="mailing_address" value="<?php echo htmlspecialchars($employee['mailing_address']); ?>"></div>
            </div>
          </div>

          <div class="form-section">
            <h3>Government & Educational Information</h3>
            <div class="form-grid">
              <div class="form-group"><label>TIN Number:</label><input type="text" name="tin" value="<?php echo htmlspecialchars($employee['tin']); ?>"></div>
              <div class="form-group"><label>SSS Number:</label><input type="text" name="social_security_number" value="<?php echo htmlspecialchars($employee['social_security_number']); ?>"></div>
              <div class="form-group"><label>PhilHealth Number:</label><input type="text" name="philhealth_number" value="<?php echo htmlspecialchars($employee['philhealth_number']); ?>"></div>
              <div class="form-group"><label>IBP Number:</label><input type="text" name="ibp_number" value="<?php echo htmlspecialchars($employee['ibp_number']); ?>"></div>
              <div class="form-group"><label>Bar Admission Date:</label><input type="date" name="bar_admission_date" value="<?php echo htmlspecialchars($employee['bar_admission_date']); ?>"></div>
              <div class="form-group"><label>College/University:</label><input type="text" name="college_university" value="<?php echo htmlspecialchars($employee['college_university']); ?>"></div>
              <div class="form-group"><label>Year Graduated (College):</label><input type="text" name="year_graduated_college" value="<?php echo htmlspecialchars($employee['year_graduated_college']); ?>"></div>
              <div class="form-group"><label>Law School:</label><input type="text" name="law_school" value="<?php echo htmlspecialchars($employee['law_school']); ?>"></div>
              <div class="form-group"><label>Year Graduated (Law):</label><input type="text" name="year_graduated_law" value="<?php echo htmlspecialchars($employee['year_graduated_law']); ?>"></div>
            </div>
          </div>

          <div class="form-section">
            <h3>About</h3>
            <div class="form-group">
              <textarea name="about" rows="4" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($employee['about'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="form-section">
            <h3>Emergency Contact</h3>
            <div class="form-grid">
              <div class="form-group"><label>Name:</label><input type="text" name="emergency_contact_name" value="<?php echo htmlspecialchars($employee['emergency_contact_name'] ?? ''); ?>"></div>
              <div class="form-group"><label>Relationship:</label><input type="text" name="emergency_contact_relationship" value="<?php echo htmlspecialchars($employee['emergency_contact_relationship'] ?? ''); ?>"></div>
              <div class="form-group"><label>Contact Number:</label><input type="text" name="emergency_contact_number" value="<?php echo htmlspecialchars($employee['emergency_contact_number'] ?? ''); ?>"></div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn-save">Save Changes</button>
            <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <style>
    /* Status styling */
    .status-container { display:inline-block; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:500; }
    .status { color:#fff; padding:2px 6px; border-radius:3px; text-transform:capitalize; }
    .status.upcoming{ background-color:#3498db; }
    .status.completed{ background-color:#2ecc71; }
    .status.cancelled{ background-color:#e74c3c; }
    .status.pending{ background-color:#f39c12; }
    .status.confirmed{ background-color:#27ae60; }
    .status.rescheduled{ background-color:#9b59b6; }

    /* Profile Header basics */
    .profile-header{ display:flex; align-items:center; gap:24px; padding:30px 20px; }
    .profile-image-container{ display:flex; justify-content:center; align-items:center; }
    .profile-info{ display:flex; flex-direction:column; align-items:flex-start; gap:4px; }
    .profile-image{ width:150px; height:150px; border-radius:50%; object-fit:cover; border:4px solid #3498db; box-shadow:0 4px 8px rgba(0,0,0,.1); }
    .employee-name{ margin:10px 0 5px 0; font-size:28px; color:#fff; font-weight:700; }
    .employee-position{ margin:0 0 15px 0; font-size:16px; color:#7f8c8d; font-weight:500; }
    .edit-profile-btn{ margin-left:auto; padding:12px 30px; background:#3498db; color:#fff; border:none; border-radius:25px; font-weight:600; font-size:16px; cursor:pointer; transition:all .3s ease; box-shadow:0 2px 5px rgba(0,0,0,.1); white-space:nowrap; }
    .edit-profile-btn:hover{ background:#2980b9; transform:translateY(-2px); box-shadow:0 4px 8px rgba(0,0,0,.15); }
    @media (max-width:768px){ .profile-header{ flex-direction:column; text-align:center; } .profile-info{ align-items:center; } .edit-profile-btn{ margin-left:0; margin-top:10px; } }

    /* Modal essentials (scoped) */
    .modal{ display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,.5); }
    .modal-content{ background:#fff; margin:2% auto; padding:0; border-radius:8px; width:90%; max-width:900px; max-height:90vh; overflow-y:auto; box-shadow:0 4px 20px rgba(0,0,0,.2); }
    .modal-header{ background:#3498db; color:#fff; padding:20px 30px; border-radius:8px 8px 0 0; display:flex; justify-content:space-between; align-items:center; }
    .modal-header h2{ margin:0; font-size:24px; }
    .close{ color:#fff; font-size:32px; font-weight:bold; cursor:pointer; transition:color .3s; }
    .close:hover{ color:#ecf0f1; }
    .edit-form{ padding:30px; }
    .form-section{ margin-bottom:30px; }
    .form-section h3{ color:#2c3e50; margin-bottom:15px; padding-bottom:10px; border-bottom:2px solid #3498db; font-size:18px; }
    .form-grid{ display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px; }
    .form-group{ display:flex; flex-direction:column; }
    .form-group label{ font-weight:600; color:#34495e; margin-bottom:5px; font-size:14px; }
    .form-group input, .form-group select, .form-group textarea{ padding:10px; border:1px solid #ddd; border-radius:4px; font-size:14px; transition:border-color .3s; }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus{ outline:none; border-color:#3498db; }
    .form-group textarea{ resize:vertical; min-height:100px; width:100%; }
    .form-group small{ color:#7f8c8d; font-size:12px; margin-top:5px; }
    .modal-footer{ display:flex; justify-content:flex-end; gap:15px; padding-top:20px; border-top:1px solid #ecf0f1; }
    .btn-save, .btn-cancel{ padding:12px 30px; border:none; border-radius:5px; font-size:16px; font-weight:600; cursor:pointer; transition:background-color .3s; }
    .btn-save{ background:#27ae60; color:#fff; } .btn-save:hover{ background:#229954; }
    .btn-cancel{ background:#95a5a6; color:#fff; } .btn-cancel:hover{ background:#7f8c8d; }
  </style>

  <script>
    function openEditModal(){ document.getElementById('editProfileModal').style.display='block'; document.body.style.overflow='hidden'; }
    function closeEditModal(){ document.getElementById('editProfileModal').style.display='none'; document.body.style.overflow='auto'; }
    window.onclick = function(e){ const m=document.getElementById('editProfileModal'); if(e.target===m) closeEditModal(); }
  </script>
</body>
</html>
