<?php
  // Guard $employee
  if (!isset($employee) || !is_array($employee)) { $employee = []; }

  // Get current script for active highlight
  $CURRENT = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

  // Active helper
  function is_active(array $targets, string $current): string {
    return in_array($current, $targets, true) ? 'active' : '';
  }

  // Display name & photo
  $employeeFull  = $employee['full_name'] ?? ($_SESSION['employee_name'] ?? 'Employee');
  $employeePhoto = $employee['profile_picture'] ?? '';

  // ---- Name formatting helpers (avatar + short label) ----
  // Split into words (UTF-8 safe) and pick first + last
  $words = preg_split('/\s+/u', trim($employeeFull)) ?: [];
  $firstWord = $words[0] ?? '';
  $lastWord  = $words ? $words[count($words)-1] : '';

  // Extract initials (UTF-8 safe)
  if (function_exists('mb_substr')) {
    $firstInitial = $firstWord !== '' ? mb_substr($firstWord, 0, 1, 'UTF-8') : '';
    $lastInitial  = $lastWord  !== '' ? mb_substr($lastWord,  0, 1, 'UTF-8') : '';
  } else {
    $firstInitial = $firstWord !== '' ? substr($firstWord, 0, 1) : '';
    $lastInitial  = $lastWord  !== '' ? substr($lastWord,  0, 1) : '';
  }

  // Avatar initials: First + Last (e.g., "MA")
  $avatarInitials = strtoupper($firstInitial . $lastInitial);
  if ($avatarInitials === '') { $avatarInitials = 'JD'; } // fallback

  // Short display: "M. Andawi"
  if ($firstInitial !== '' && $lastWord !== '') {
    $displayShort = strtoupper($firstInitial) . '. ' . $lastWord;
  } elseif ($firstWord !== '') {
    // Single-word name fallback
    $displayShort = $firstWord;
  } else {
    $displayShort = 'Employee';
  }
?>

<nav id="sidebar" aria-label="Primary">
  <ul>
    <!-- Collapse / expand -->
    <li>
      <button onclick="toggleSidebar()" id="toggle-btn" aria-label="Toggle sidebar">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"/>
        </svg>
      </button>
    </li>

    <!-- User / profile -->
    <li>
      <a href="eprof2.php" aria-label="<?php echo htmlspecialchars($employeeFull); ?>">
        <?php if (!empty($employeePhoto)): ?>
          <img
            src="<?php echo htmlspecialchars($employeePhoto); ?>"
            alt="Profile picture"
            width="28" height="28"
            style="border-radius:999px; object-fit:cover"
            onerror="this.onerror=null;this.src='default-profile.png';">
        <?php else: ?>
          <div class="sidebar-initials-avatar"><?php echo htmlspecialchars($avatarInitials); ?></div>
        <?php endif; ?>
        <span><?php echo htmlspecialchars($displayShort); ?></span>
      </a>
    </li>

    <!-- Dashboard -->
    <li class="<?php echo is_active(['dashboard.php','index.php'], $CURRENT); ?>">
      <a href="dashboard.php" aria-label="Dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Z"/>
        </svg>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Clients -->
    <li class="<?php echo is_active(['client-table.php','clients.php'], $CURRENT); ?>">
      <a href="client-table.php" aria-label="Clients">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-240v-32q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15 64 15 126 46.5T782.5-334q17.5 28.5 17.5 62.5v32q0 33-23.5 56.5T720-160H240q-33 0-56.5-23.5T160-240Z"/>
        </svg>
        <span>Clients</span>
      </a>
    </li>

    <!-- Appointments -->
    <li class="<?php echo is_active(['apptlist.php','appointments.php'], $CURRENT); ?>">
      <a href="apptlist.php" aria-label="Appointments">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="22" height="22" aria-hidden="true">
          <path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-40q0-17 11.5-28.5T280-880q17 0 28.5 11.5T320-840v40h320v-40q0-17 11.5-28.5T680-880q17 0 28.5 11.5T720-840v40h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Z"/>
        </svg>
        <span>Appointments</span>
      </a>
    </li>

    <!-- Queue -->
    <li class="<?php echo is_active(['queuepage.php','queue.php'], $CURRENT); ?>">
      <a href="queuepage.php" aria-label="Queue">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="22" height="22" aria-hidden="true">
          <path d="M96 64h320c17.7 0 32 14.3 32 32s-14.3 32-32 32H96c-17.7 0-32-14.3-32-32s14.3-32 32-32zm0 128h320c17.7 0 32 14.3 32 32s-14.3 32-32 32H96c-17.7 0-32-14.3-32-32s14.3-32 32-32zm0 128h320c17.7 0 32 14.3 32 32s-14.3 32-32 32H96c-17.7 0-32-14.3-32-32z"/>
        </svg>
        <span>Queue</span>
      </a>
    </li>

    <!-- Footer pinned to bottom -->
    <li class="sidebar-footer">
      <button class="logout-btn" aria-label="Logout" onclick="window.location.href='logout.php'">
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
</script>
