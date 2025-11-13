<?php
  // Guard $employee
  if (!isset($employee) || !is_array($employee)) { $employee = []; }

  // Current script for active highlighting
  $CURRENT = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

  // Helper: return 'active' if current page matches any target
  function is_active(array $targets, string $current): string {
    return in_array($current, $targets, true) ? 'active' : '';
  }

  // Admin name & photo
  $employeeFull  = $employee['full_name'] ?? ($_SESSION['employee_name'] ?? 'Administrator');
  $employeePhoto = $employee['profile_picture'] ?? '';

  // Initials fallback
  $parts = preg_split('/\s+/', trim($employeeFull));
  $initials = '';
  if ($parts && count($parts) > 0) {
    $initials .= strtoupper(substr($parts[0], 0, 1));
    if (isset($parts[1])) { $initials .= strtoupper(substr($parts[1], 0, 1)); }
  }
  if ($initials === '') { $initials = 'AD'; }

  // Open Employees submenu if on one of its pages
  $employeesOpen = in_array($CURRENT, ['employeetable.php', 'emploregister.php'], true);
?>

<nav id="sidebar" aria-label="Admin Sidebar">
  <ul>
    <!-- Toggle button -->
    <li>
      <button onclick="toggleSidebar()" id="toggle-btn" aria-label="Toggle sidebar">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"/>
        </svg>
      </button>
    </li>

    <!-- Profile -->
    <li>
      <a href="admin_prof.php" aria-label="<?php echo htmlspecialchars($employeeFull); ?>">
        <?php if (!empty($employeePhoto)): ?>
          <img
            src="<?php echo htmlspecialchars($employeePhoto); ?>"
            alt="Profile picture"
            width="28" height="28"
            style="border-radius:999px; object-fit:cover"
            onerror="this.onerror=null;this.src='default-profile.png';">
        <?php else: ?>
          <div class="sidebar-initials-avatar"><?php echo $initials; ?></div>
        <?php endif; ?>
        <span><?php echo htmlspecialchars($employeeFull); ?></span>
      </a>
    </li>

    <!-- Dashboard -->
    <li class="<?php echo is_active(['admin_dashboard.php'], $CURRENT); ?>">
      <a href="admin_dashboard.php" aria-label="Dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Z"/>
        </svg>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Clients -->
    <li class="<?php echo is_active(['admin_client_table.php'], $CURRENT); ?>">
      <a href="admin_client_table.php" aria-label="Clients">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-240v-32q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15 64 15 126 46.5T782.5-334q17.5 28.5 17.5 62.5v32q0 33-23.5 56.5T720-160H240q-33 0-56.5-23.5T160-240Z"/>
        </svg>
        <span>Clients</span>
      </a>
    </li>

    <!-- Appointments -->
    <li class="<?php echo is_active(['admin_applist.php'], $CURRENT); ?>">
      <a href="admin_applist.php" aria-label="Appointments">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-40q0-17 11.5-28.5T280-880q17 0 28.5 11.5T320-840v40h320v-40q0-17 11.5-28.5T680-880q17 0 28.5 11.5T720-840v40h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Z"/>
        </svg>
        <span>Appointments</span>
      </a>
    </li>

    <!-- Employees Dropdown -->
    <button onclick="toggleSubMenu(this)" class="dropdown-btn <?php echo $employeesOpen ? 'rotate' : ''; ?>" aria-label="Employees">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 640 512" fill="currentColor" aria-hidden="true">
        <path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/>
      </svg>
      <span>Employees</span>
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 -960 960 960" fill="currentColor" aria-hidden="true">
        <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
      </svg>
    </button>
    <ul class="sub-menu <?php echo $employeesOpen ? 'show' : ''; ?>">
      <div>
        <li class="<?php echo is_active(['employeetable.php'], $CURRENT); ?>">
          <a href="employeetable.php" aria-label="Employee List">Employee List</a>
        </li>
        <li class="<?php echo is_active(['emploregister.php'], $CURRENT); ?>">
          <a href="emploregister.php" aria-label="Add New Employee">Add New Employee</a>
        </li>
      </div>
    </ul>

    <!-- Queues -->
    <li class="<?php echo is_active(['admin_queue.php'], $CURRENT); ?>">
      <a href="admin_queue.php" aria-label="Queues">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
          <path d="M96 64h320c17.7 0 32 14.3 32 32s-14.3 32-32 32H96c-17.7 0-32-14.3-32-32s14.3-32 32-32zm0 128h320c17.7 0 32 14.3 32 32s-14.3 32-32 32H96c-17.7 0-32-14.3-32-32s14.3-32 32-32zm0 128h320c17.7 0 32 14.3 32 32s-14.3 32-32 32H96c-17.7 0-32-14.3-32-32z"/>
        </svg>
        <span>Queues</span>
      </a>
    </li>

    <!-- Homepage Content -->
    <li class="<?php echo is_active(['admin_notice.php'], $CURRENT); ?>">
      <a href="admin_notice.php" aria-label="Homepage Update">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12 4L5 11H10V20H14V11H19L12 4Z"/>
        </svg>
        <span>Homepage Update</span>
      </a>
    </li>

    <!-- Footer pinned to bottom -->
    <li class="sidebar-footer">
      <button class="logout-btn" aria-label="Logout" onclick="window.location.href='logout.php'">
        <!-- logout icon -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="20" height="20" aria-hidden="true">
          <path d="M480-120q-75 0-127.5-52.5T300-300v-80h80v80q0 42 29 71t71 29h240q42 0 71-29t29-71v-360q0-42-29-71t-71-29H480q-42 0-71 29t-29 71v80h-80v-80q0-75 52.5-127.5T480-840h240q75 0 127.5 52.5T900-660v360q0 75-52.5 127.5T720-120H480Zm-60-300v-120H120v-80h300v-120l180 180-180 180Z"/>
        </svg>
        <span>Logout</span>
      </button>
      <p>© Banico Law Office</p>
    </li>
  </ul>
</nav>

<script>
  function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('close');
  }

  function toggleSubMenu(btn){
    const sub = btn.nextElementSibling;
    if (!sub) return;
    sub.classList.toggle('show');
    btn.classList.toggle('rotate');
  }
</script>
