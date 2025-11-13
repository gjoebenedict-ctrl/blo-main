<?php
// client-table.php — keep sidebar.php universal; just provide $employee before including it
session_start();
include "connection.php";

if (!isset($_SESSION['employee_id'])) {
  header("Location: login.php");
  exit;
}

/* ---------- Fetch logged-in employee for the sidebar (name + photo) ---------- */
$employee = ['full_name' => 'Employee', 'profile_picture' => ''];
$eid = (int)$_SESSION['employee_id'];

if ($stmt = $conn->prepare("SELECT full_name, profile_picture FROM employees WHERE employee_id = ? LIMIT 1")) {
  $stmt->bind_param("i", $eid);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res && ($row = $res->fetch_assoc())) {
    $employee = $row;

    // Convert BLOB/binary to data URI; leave URLs/paths/data URIs as-is
    $pic = (string)($employee['profile_picture'] ?? '');
    $isAlreadyRef = preg_match('~^(?:https?://|/|data:image/)~i', $pic);
    $looksBinary  = ($pic !== '') && preg_match('/[^\x09\x0A\x0D\x20-\x7E]/', $pic);
    if ($pic !== '' && !$isAlreadyRef && $looksBinary) {
      $employee['profile_picture'] = 'data:image/jpeg;base64,' . base64_encode($pic);
    }
  }
  $stmt->close();
}

/* ---------- Format helpers ---------- */
function fmt_name(array $r): string {
  $mi = trim((string)($r['middle_initial'] ?? ''));
  $miPart = $mi !== '' ? ' ' . strtoupper(substr($mi, 0, 1)) . '.' : '';
  return trim((string)($r['last_name'] ?? '')) . ', ' . trim((string)($r['first_name'] ?? '')) . $miPart;
}

/* Address WITH ZIP (for table display) */
function fmt_addr_table(array $r): string {
  $line1 = trim(((string)($r['bldg_no'] ?? '')) . ' ' . ((string)($r['street'] ?? '')));
  $region = trim((string)($r['region'] ?? ''));
  $zip    = trim((string)($r['zip_code'] ?? ''));
  $regionZip = trim($region . ($zip !== '' ? ' ' . $zip : ''));

  $parts = array_values(array_filter([
    $line1,
    trim((string)($r['barangay'] ?? '')),
    trim((string)($r['city'] ?? '')),
    $regionZip,
  ], fn($v) => $v !== '' && $v !== null));

  // tidy
  $addr = implode(', ', $parts);
  $addr = preg_replace('/\s+/', ' ', $addr);
  $addr = preg_replace('/,\s*,/', ', ', $addr);
  return trim($addr, " ,");
}

/* Address WITHOUT ZIP (for modal) */
function fmt_addr_modal(array $r): string {
  $line1 = trim(((string)($r['bldg_no'] ?? '')) . ' ' . ((string)($r['street'] ?? '')));

  $parts = array_values(array_filter([
    $line1,
    trim((string)($r['barangay'] ?? '')),
    trim((string)($r['city'] ?? '')),
    trim((string)($r['region'] ?? '')), // keep region only
  ], fn($v) => $v !== '' && $v !== null));

  $addr = implode(', ', $parts);
  $addr = preg_replace('/\s+/', ' ', $addr);
  // safety: strip any trailing 4–5 digit zip if ever present
  $addr = preg_replace('/(?:,)?\s*\b\d{4,5}\b$/', '', $addr);
  $addr = preg_replace('/,\s*,/', ', ', $addr);
  return trim($addr, " ,");
}

/* ---------- Get clients ---------- */
try {
  $res = $conn->query("SELECT * FROM clients ORDER BY client_id ASC");
  if (!$res) throw new Exception("Query failed: " . $conn->error);
  $rows = $res->fetch_all(MYSQLI_ASSOC);

  // Build payload for JS + render rows server-side
  $clients_js = [];
  ob_start();
  foreach ($rows as $r) {
    $id          = (int)$r['client_id'];
    $name        = fmt_name($r);
    $addr_table  = fmt_addr_table($r);   // shows ZIP
    $addr_modal  = fmt_addr_modal($r);   // no ZIP
    $home        = (string)($r['home_office_no'] ?? '');
    $cell        = (string)($r['cellphone_no'] ?? '');
    $email       = (string)($r['email'] ?? '');
    $date        = substr((string)($r['created_at'] ?? ''), 0, 10);

    echo '<tr>';
    // IMPORTANT: table cell shows address with ZIP, but data-* (modal) uses address without ZIP
    echo '  <td><a class="cmx-link" href="#" data-id="' . htmlspecialchars((string)$id) . '" data-name="' . htmlspecialchars($name) . '" data-address="' . htmlspecialchars($addr_modal) . '" data-home="' . htmlspecialchars($home) . '" data-cell="' . htmlspecialchars($cell) . '" data-email="' . htmlspecialchars($email) . '" data-date="' . htmlspecialchars($date) . '">' . htmlspecialchars($name) . '</a></td>';
    echo '  <td>' . htmlspecialchars($addr_table) . '</td>';
    echo '  <td>' . htmlspecialchars($home) . '</td>';
    echo '  <td>' . htmlspecialchars($cell) . '</td>';
    echo '  <td>' . htmlspecialchars($email) . '</td>';
    echo '  <td>' . htmlspecialchars($date) . '</td>';
    echo '</tr>';

    $clients_js[] = [
      'id'      => $id,
      'name'    => $name,
      'address' => $addr_modal, // modal-friendly address (no ZIP)
      'home'    => $home,
      'cell'    => $cell,
      'email'   => $email,
      'date'    => $date,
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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Clients</title>

  <!-- Styles -->
  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="clients-table.css">
</head>
<body>
  <?php include 'sidebar_admin.php'; ?>

  <div class="cmx-wrapper">
    <!-- Controls -->
    <div class="cmx-controls" role="region" aria-label="Client table controls">
      <div class="cmx-search">
        <svg class="cmx-ico" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M21 21l-3.7-3.7M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <input id="cmx-searchInput" type="search" placeholder="Search clients…" />
      </div>

      <label class="cmx-sort">
        <svg class="cmx-ico" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M8 7h8M6 12h12M10 17h4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <select id="cmx-sortBy" aria-label="Sort by">
          <option value="lname-asc" selected>Last name (A → Z)</option>
          <option value="lname-desc">Last name (Z → A)</option>
          <option value="date-desc">Date registered (Newest)</option>
          <option value="date-asc">Date registered (Oldest)</option>
        </select>
      </label>
    </div>

    <!-- Table -->
    <div class="cmx-tableWrap">
      <table id="cmx-table" class="cmx-table" aria-label="Clients">
        <thead>
          <tr>
            <th id="th-name" style="cursor:pointer" title="Click to sort by last name">Client Name</th>
            <th>Client Address</th>
            <th>Home/Office Number</th>
            <th>Cellphone Number</th>
            <th>Email Address</th>
            <th id="th-date" style="cursor:pointer" title="Click to sort by date">Date Registered</th>
          </tr>
        </thead>
        <tbody id="cmx-tbody">
          <?php
            if ($server_rows_html !== '') {
              echo $server_rows_html;
            } else {
              echo '<tr><td colspan="6" style="text-align:center; padding:18px; color:#6c7986;">No clients found.</td></tr>';
            }
          ?>
        </tbody>
      </table>
    </div>

    <div id="cmx-status" class="cmx-status" aria-live="polite" style="margin:8px 0; font:12px/1.4 system-ui; color:#6c7986;"></div>
    <nav class="cmx-pager" id="cmx-pager" aria-label="Pagination"></nav>
  </div>

  <!-- Shadow DOM host for modal (no CSS conflicts) -->
  <div id="cmx-modal-host"></div>

  <!-- Data for JS -->
  <script>
    window.CMX_CLIENTS = <?php
      echo json_encode(
        $clients_js,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
      );
    ?>;
  </script>

  <!-- Modal (keep) -->
  <script src="client-modal.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      if (window.CMX_ClientModal && typeof window.CMX_ClientModal.init === 'function') {
        window.CMX_ClientModal.init({
          hostSelector: '#cmx-modal-host',
          pdfEndpoint: 'generate_client_pdf.php'
        });
      }
    });
  </script>

  <!-- INLINE JS: search + sort + pagination (unchanged) -->
  <script>
  document.addEventListener('DOMContentLoaded', function(){
    const CMX_PAGE_SIZE = 10;
    const CMX_CLIENTS = Array.isArray(window.CMX_CLIENTS) ? window.CMX_CLIENTS : [];

    const els = {
      search: document.getElementById('cmx-searchInput'),
      sortBy: document.getElementById('cmx-sortBy'),
      tbody:  document.getElementById('cmx-tbody'),
      pager:  document.getElementById('cmx-pager'),
      status: document.getElementById('cmx-status'),
      thName: document.getElementById('th-name'),
      thDate: document.getElementById('th-date'),
    };

    let page = 1;
    let filtered = [...CMX_CLIENTS];
    let sortMode = els.sortBy ? els.sortBy.value : 'lname-asc';

    function lastName(fullname){
      const s = String(fullname || '');
      const i = s.indexOf(',');
      const last = i >= 0 ? s.slice(0, i) : s.trim().split(/\s+/).pop();
      return (last || '').toLowerCase();
    }
    function dateVal(iso){ const t = Date.parse(iso); return Number.isFinite(t) ? t : 0; }

    function doSort(){
      const m = sortMode;
      filtered.sort((a,b)=>{
        if (m === 'lname-asc' || m === 'lname-desc'){
          const la = lastName(a.name), lb = lastName(b.name);
          if (la < lb) return m === 'lname-asc' ? -1 : 1;
          if (la > lb) return m === 'lname-asc' ?  1 : -1;
          return 0;
        } else if (m === 'date-desc' || m === 'date-asc'){
          const da = dateVal(a.date), db = dateVal(b.date);
          if (da < db) return m === 'date-asc' ? -1 : 1;
          if (da > db) return m === 'date-asc' ?  1 : -1;
          return 0;
        }
        return 0;
      });
    }

    function pagerButtons(pages){
      const btn = (label, p, dis=false, act=false) =>
        `<button ${dis?'disabled':''} data-page="${p}" class="${act?'is-active':''}">${label}</button>`;
      let html = '';
      const prev = Math.max(1, page - 1);
      const next = Math.min(pages, page + 1);
      html += btn('« Prev', prev, page===1);

      if (pages <= 7){
        for (let p=1; p<=pages; p++) html += btn(String(p), p, false, p===page);
      } else {
        const add = p => html += btn(String(p), p, false, p===page);
        const dots = () => html += `<span class="cmx-ellipsis">…</span>`;
        add(1);
        if (page > 4) dots();
        const start = Math.max(2, page - 1);
        const end   = Math.min(pages - 1, page + 1);
        for (let p=start; p<=end; p++) add(p);
        if (page < pages - 3) dots();
        add(pages);
      }
      html += btn('Next »', next, page===pages);
      return html;
    }

    function setStatus(total, from, to){
      if (!els.status) return;
      els.status.textContent = total ? `Showing ${from}–${to} of ${total}` : `No results`;
    }

    function render(){
      const total = filtered.length;
      const pages = Math.max(1, Math.ceil(total / CMX_PAGE_SIZE));
      if (page > pages) page = pages;

      const start = (page - 1) * CMX_PAGE_SIZE;
      const end   = Math.min(start + CMX_PAGE_SIZE, total);
      const rows  = filtered.slice(start, end);

      if (rows.length === 0){
        els.tbody.innerHTML = `
          <tr><td colspan="6" style="text-align:center; padding:18px; color:#6c7986;">No clients found.</td></tr>`;
        els.pager.innerHTML = pagerButtons(1);
        setStatus(0, 0, 0);
      } else {
        els.tbody.innerHTML = rows.map(r => `
          <tr>
            <td>
              <a class="cmx-link"
                 href="#"
                 data-id="${r.id}"
                 data-name="${r.name}"
                 data-address="${r.address}"
                 data-home="${r.home}"
                 data-cell="${r.cell}"
                 data-email="${r.email}"
                 data-date="${r.date}">
                ${r.name}
              </a>
            </td>
            <td>${r.address_table || r.address || ''}</td>
            <td>${r.home || ''}</td>
            <td>${r.cell || ''}</td>
            <td>${r.email || ''}</td>
            <td>${r.date || ''}</td>
          </tr>
        `).join('');

        els.pager.innerHTML = pagerButtons(pages);
        setStatus(total, start+1, end);
      }

      // pager events
      els.pager.querySelectorAll('button[data-page]').forEach(b=>{
        b.addEventListener('click', ()=>{
          const p = parseInt(b.dataset.page, 10);
          if (!Number.isNaN(p) && p !== page){
            page = p; render();
          }
        });
      });

      // wire modal openers
      document.querySelectorAll('.cmx-link').forEach(a => {
        a.addEventListener('click', (e) => {
          e.preventDefault();
          if (!window.CMX_ClientModal) return;
          const d = a.dataset;
          window.CMX_ClientModal.open({
            id: d.id, name: d.name, address: d.address, home: d.home,
            cell: d.cell, email: d.email, date: d.date
          });
        });
      });
    }

    function apply(){
      const q = (els.search?.value || '').trim().toLowerCase();
      filtered = CMX_CLIENTS.filter(c => {
        if (!q) return true;
        return (
          (c.name || '').toLowerCase().includes(q)   ||
          (c.address || '').toLowerCase().includes(q)||
          (c.home || '').toLowerCase().includes(q)   ||
          (c.cell || '').toLowerCase().includes(q)   ||
          (c.email || '').toLowerCase().includes(q)  ||
          (c.date || '').toLowerCase().includes(q)
        );
      });
      doSort();
      page = 1;
      render();
    }

    // events
    els.search?.addEventListener('input', apply);
    els.sortBy?.addEventListener('change', () => { sortMode = els.sortBy.value; doSort(); page = 1; render(); });
    els.thName?.addEventListener('click', () => { sortMode = (sortMode === 'lname-asc') ? 'lname-desc' : 'lname-asc'; if (els.sortBy) els.sortBy.value = sortMode; doSort(); page = 1; render(); });
    els.thDate?.addEventListener('click', () => { sortMode = (sortMode === 'date-desc') ? 'date-asc' : 'date-desc'; if (els.sortBy) els.sortBy.value = sortMode; doSort(); page = 1; render(); });

    // init
    apply();
  });
  </script>
</body>
</html>
