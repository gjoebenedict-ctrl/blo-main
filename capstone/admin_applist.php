<?php
// admin_applist.php — Admin view of ALL appointments (search/sort/paginate + cancel)
// Only Client Name is clickable; clicking opens a modal loaded from appt_modal.html

declare(strict_types=1);
session_start();
include "connection.php";

/* ---------- Require employee login ---------- */
if (!isset($_SESSION['employee_id'])) {
  header("Location: login.php");
  exit;
}
$employee_id = (int)$_SESSION['employee_id'];

/* ---------- CSRF for admin actions ---------- */
$isHttps = (
  (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
  (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);
if (empty($_SESSION['csrf_admin'])) {
  $_SESSION['csrf_admin'] = bin2hex(random_bytes(32));
}

/* ---------- Helpers ---------- */
function fmt_client_name(array $r): string {
  $mi = trim((string)($r['middle_initial'] ?? ''));
  $miPart = $mi !== '' ? ' ' . strtoupper(substr($mi, 0, 1)) . '.' : '';
  return trim((string)($r['last_name'] ?? '')) . ', ' . trim((string)($r['first_name'] ?? '')) . $miPart;
}
function str_between($s, $min, $max){ $len = mb_strlen($s ?? '', 'UTF-8'); return $len >= $min && $len <= $max; }

/* ---------- AJAX: cancel appointment (JSON) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel_appointment') {
  header('Content-Type: application/json');

  $csrf = $_POST['csrf_token'] ?? '';
  if (!$csrf || !hash_equals($_SESSION['csrf_admin'] ?? '', $csrf)) {
    echo json_encode(['success'=>false,'message'=>'Invalid or missing CSRF token.']);
    exit;
  }

  $appt_id = isset($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 0;
  $reason  = trim($_POST['cancel_reason'] ?? '');

  if ($appt_id <= 0) { echo json_encode(['success'=>false,'message'=>'Invalid appointment.']); exit; }
  if (!str_between($reason, 5, 300)) { echo json_encode(['success'=>false,'message'=>'Reason must be 5–300 characters.']); exit; }

  // Load status to ensure cancellable
  if (!($st = $conn->prepare("SELECT status FROM appointments WHERE appointment_id = ? LIMIT 1"))) {
    echo json_encode(['success'=>false,'message'=>'Server error: '.$conn->error]); exit;
  }
  $st->bind_param("i", $appt_id);
  $st->execute();
  $st->bind_result($cur_status);
  if (!$st->fetch()) { $st->close(); echo json_encode(['success'=>false,'message'=>'Appointment not found.']); exit; }
  $st->close();

  if (in_array(strtolower((string)$cur_status), ['completed','cancelled'], true)) {
    echo json_encode(['success'=>false,'message'=>'This appointment cannot be cancelled.']);
    exit;
  }

  // Perform cancel (mark secretary as the actor; adjust if needed)
  if (!($up = $conn->prepare("
      UPDATE appointments
         SET status = 'Cancelled',
             reason = ?,
             cancelled_by_role = 'secretary',
             cancelled_by_id   = ?,   -- current employee_id
             cancelled_at      = NOW()
       WHERE appointment_id = ?
  "))) {
    echo json_encode(['success'=>false,'message'=>'Server error: '.$conn->error]); exit;
  }
  $up->bind_param("sii", $reason, $employee_id, $appt_id);
  if (!$up->execute()) {
    echo json_encode(['success'=>false,'message'=>'Cancel failed: '.$up->error]); $up->close(); exit;
  }
  $up->close();

  echo json_encode(['success'=>true,'message'=>'Appointment has been cancelled.']);
  exit;
}

/* ---------- Fetch logged-in employee for the sidebar (name + photo) ---------- */
$employee = ['full_name' => 'Employee', 'profile_picture' => ''];
if ($stmt = $conn->prepare("SELECT full_name, profile_picture FROM employees WHERE employee_id = ? LIMIT 1")) {
  $stmt->bind_param("i", $employee_id);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res && ($row = $res->fetch_assoc())) {
    $employee = $row;
    $pic = (string)($employee['profile_picture'] ?? '');
    $isAlreadyRef = preg_match('~^(?:https?://|/|data:image/)~i', $pic);
    $looksBinary  = ($pic !== '') && preg_match('/[^\x09\x0A\x0D\x20-\x7E]/', $pic);
    if ($pic !== '' && !$isAlreadyRef && $looksBinary) {
      $employee['profile_picture'] = 'data:image/jpeg;base64,' . base64_encode($pic);
    }
  }
  $stmt->close();
}

/* ---------- Load ALL appointments (hide pending; newest first) ---------- */
try {
  $sql = "
    SELECT 
      a.appointment_id,
      a.appointment_date,
      a.time_slot,
      a.status,
      a.representation,
      a.concerns,
      a.outcome,
      a.reason,
      a.cancelled_by_role,
      a.cancelled_by_id,
      a.cancelled_at,
      a.created_at,

      c.client_id,
      c.first_name, c.middle_initial, c.last_name,
      c.email AS client_email,
      c.cellphone_no AS client_cell,

      l.employee_id   AS lawyer_id,
      l.full_name     AS lawyer_name,

      CASE
        WHEN a.cancelled_by_role = 'client' THEN
          CONCAT(c2.first_name, ' ',
                 COALESCE(CONCAT(NULLIF(c2.middle_initial,''), '. '), ''),
                 c2.last_name)
        WHEN a.cancelled_by_role IN ('lawyer','secretary') THEN emp2.full_name
        ELSE NULL
      END AS cancelled_by_name
    FROM appointments a
    LEFT JOIN clients c
      ON c.client_id = a.client_id
    LEFT JOIN employees l
      ON l.employee_id = COALESCE(a.attorney_id, a.preferred_lawyer_id, a.employee_id)
    LEFT JOIN clients c2
      ON a.cancelled_by_role = 'client' AND a.cancelled_by_id = c2.client_id
    LEFT JOIN employees emp2
      ON a.cancelled_by_role IN ('lawyer','secretary') AND a.cancelled_by_id = emp2.employee_id
    WHERE LOWER(a.status) IN ('confirmed','rescheduled','completed','cancelled','no-show','no show')
    ORDER BY a.appointment_date DESC, a.created_at DESC
  ";
  $res = $conn->query($sql);
  if (!$res) throw new Exception("Query failed: " . $conn->error);
  $rows = $res->fetch_all(MYSQLI_ASSOC);

  $appts_js = [];
  ob_start();
  foreach ($rows as $r) {
    $id       = (int)$r['appointment_id'];
    $date     = (string)$r['appointment_date'];
    $time     = (string)$r['time_slot'];
    $status   = trim((string)$r['status']);
    $created  = (string)$r['created_at'];
    $client   = fmt_client_name($r);
    $email    = (string)($r['client_email'] ?? '');
    $cell     = (string)($r['client_cell'] ?? '');
    $lawyer   = (string)($r['lawyer_name'] ?? '—');
    $rep      = (string)($r['representation'] ?? '');
    $concerns = (string)($r['concerns'] ?? '');
    $outcome  = trim((string)($r['outcome'] ?? ''));
    $reason   = trim((string)($r['reason'] ?? ''));
    $crole    = trim((string)($r['cancelled_by_role'] ?? ''));
    $cname    = trim((string)($r['cancelled_by_name'] ?? ''));
    $cat      = (string)($r['cancelled_at'] ?? '');

    // Reason/Outcome display rule
    $reasonOutcomeHtml = '—';
    if (strtolower($status) === 'cancelled' && $reason !== '') {
      $tip = '';
      if ($crole !== '') {
        $who  = ucfirst($crole);
        $nm   = $cname !== '' ? " ({$cname})" : '';
        $when = $cat ? (' on ' . date('M j, Y g:i a', strtotime($cat))) : '';
        $tip  = "Cancelled by: {$who}{$nm}{$when}";
      }
      $reasonSafe = htmlspecialchars($reason);
      if ($tip !== '') {
        $tipSafe = htmlspecialchars($tip, ENT_QUOTES);
        $reasonOutcomeHtml = $reasonSafe . ' <span class="info-tip" title="' . $tipSafe . '">i</span>';
      } else {
        $reasonOutcomeHtml = $reasonSafe;
      }
    } elseif (strtolower($status) === 'completed' && $outcome !== '') {
      $reasonOutcomeHtml = htmlspecialchars($outcome);
    }

    $cancellable = !in_array(strtolower($status), ['completed','cancelled'], true);

    echo '<tr>';
    echo '  <td>'.htmlspecialchars($date).'</td>';
    echo '  <td><a class="amx-link" href="#" data-appt ';
    echo 'data-id="'.htmlspecialchars((string)$id).'" ';
    echo 'data-date="'.htmlspecialchars($date).'" ';
    echo 'data-time="'.htmlspecialchars($time).'" ';
    echo 'data-status="'.htmlspecialchars($status).'" ';
    echo 'data-client="'.htmlspecialchars($client).'" ';
    echo 'data-email="'.htmlspecialchars($email).'" ';
    echo 'data-cell="'.htmlspecialchars($cell).'" ';
    echo 'data-lawyer="'.htmlspecialchars($lawyer).'" ';
    echo 'data-representation="'.htmlspecialchars($rep).'" ';
    echo 'data-concerns="'.htmlspecialchars($concerns).'" ';
    echo 'data-outcome="'.htmlspecialchars($outcome === '' ? 'n/a' : $outcome).'" ';
    echo 'data-created="'.htmlspecialchars($created).'"';
    echo '>'.htmlspecialchars($client).'</a></td>';
    echo '  <td>'.htmlspecialchars($email).'</td>';
    echo '  <td>'.htmlspecialchars($cell).'</td>';
    echo '  <td>'.htmlspecialchars($lawyer).'</td>';
    echo '  <td>'.htmlspecialchars($time).'</td>';

    // NEW: Reason/Outcome
    echo '  <td class="reason-cell">'.$reasonOutcomeHtml.'</td>';

    // Status
    echo '  <td>'.htmlspecialchars($status).'</td>';

    // NEW: Action
    echo '  <td class="actions-cell">';
    if ($cancellable) {
      echo '    <button class="btn btn-cancel" data-appt="'.(int)$id.'">Cancel</button>';
    } else {
      echo '    <span class="muted">—</span>';
    }
    echo '  </td>';

    echo '</tr>';

    // Push to JS
    $appts_js[] = [
      'id'=>$id,'date'=>$date,'time'=>$time,'status'=>$status,'client'=>$client,
      'email'=>$email,'cell'=>$cell,'lawyer'=>$lawyer,'representation'=>$rep,
      'concerns'=>$concerns,'outcome'=>$outcome,'created'=>$created,
      'reason'=>$reason,'cancelled_by_role'=>$crole,'cancelled_by_name'=>$cname,'cancelled_at'=>$cat,
    ];
  }
  $server_rows_html = ob_get_clean();
} catch (Exception $e) { die("Database error: " . $e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appointments</title>

  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="admin_app.css" />
  <link rel="stylesheet" href="appt_modal.css" />
  <style>
    /* Minimal helpers if not present in admin_app.css */
    .info-tip{display:inline-block;margin-left:.35rem;font-weight:600;cursor:help;border-radius:50%;width:1.05em;height:1.05em;line-height:1.05em;text-align:center;background:#eef2ff;color:#3730a3;font-size:.85em}
    .reason-cell{max-width:360px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .actions-cell .btn.btn-cancel{padding:.4rem .6rem}
    /* Modal basics for cancel */
    .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.4);display:none;align-items:center;justify-content:center;z-index:60}
    .modal-overlay.show{display:flex}
    .modal-card{background:#fff;border-radius:12px;max-width:520px;width:92%;box-shadow:0 10px 30px rgba(0,0,0,.25)}
    .modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #e5e7eb}
    .modal-title-wrap{display:flex;align-items:center;gap:10px}
    .modal-title{font:600 16px/1.2 system-ui;margin:0}
    .modal-title-icon{display:inline-flex;width:28px;height:28px;border-radius:50%;background:#fee2e2;color:#991b1b;align-items:center;justify-content:center}
    .modal-close{border:0;background:transparent;font-size:20px;cursor:pointer;padding:6px;border-radius:8px}
    .modal-form{padding:16px}
    .form-field label{display:block;margin:0 0 8px;font:600 13px/1.2 system-ui}
    .form-field textarea{width:100%;padding:10px;border:1px solid #d1d5db;border-radius:8px;font:14px/1.4 system-ui;resize:vertical}
    .field-meta{display:flex;align-items:center;justify-content:space-between;color:#6b7280;font:12px/1.2 system-ui;margin-top:6px}
    .modal-foot{display:flex;gap:10px;justify-content:flex-end;padding:16px;border-top:1px solid #e5e7eb}
    .btn{border:1px solid transparent;border-radius:10px;padding:.55rem .9rem;font:500 14px/1 system-ui;cursor:pointer}
    .btn-danger{background:#ef4444;color:#fff}
    .btn-ghost{background:#fff;border-color:#cbd5e1;color:#0f172a}
    .btn-lg{padding:.65rem 1rem}
    .notice{margin-top:10px;border:1px solid transparent;border-radius:10px;padding:10px;font:13px/1.3 system-ui}
    .notice.hidden{display:none}
    .notice.success{border-color:#86efac;background:#f0fdf4;color:#14532d}
    .notice.error{border-color:#fecaca;background:#fff1f2;color:#7f1d1d}
  </style>
</head>
<body>
  <?php include 'sidebar_admin.php'; ?>

  <div class="amx-wrapper">
    <div class="amx-controls" role="region" aria-label="Appointment table controls">
      <div class="amx-search">
        <svg class="amx-ico" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M21 21l-3.7-3.7M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <input id="amx-searchInput" type="search" placeholder="Search appointments…" />
      </div>

      <label class="amx-sort">
        <svg class="amx-ico" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M8 7h8M6 12h12M10 17h4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <select id="amx-sortBy" aria-label="Sort by">
          <option value="date-desc" selected>Appointment date (Newest)</option>
          <option value="date-asc">Appointment date (Oldest)</option>
          <option value="created-desc">Recently added</option>
          <option value="created-asc">Oldest added</option>
          <option value="client-asc">Client (A → Z)</option>
          <option value="client-desc">Client (Z → A)</option>
          <option value="status-asc">Status (A → Z)</option>
          <option value="status-desc">Status (Z → A)</option>
        </select>
      </label>
    </div>

    <div class="amx-tableWrap">
      <table id="amx-table" class="amx-table" aria-label="Appointments">
        <thead>
          <tr>
            <th id="th-date"   style="cursor:pointer" title="Click to sort by appointment date">Date</th>
            <th id="th-client" style="cursor:pointer" title="Click to sort by client">Client Name</th>
            <th>E-Mail Address</th>
            <th>Cellphone Number</th>
            <th>Handling Lawyer</th>
            <th>Time Slot</th>
            <th>Reason / Outcome</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="amx-tbody">
          <?php echo $server_rows_html !== '' ? $server_rows_html
            : '<tr><td colspan="9" style="text-align:center; padding:18px; color:#6c7986;">No appointments found.</td></tr>'; ?>
        </tbody>
      </table>
    </div>

    <div id="amx-status" class="amx-status" aria-live="polite" style="margin:8px 0; font:12px/1.4 system-ui; color:#6c7986;"></div>
    <nav class="amx-pager" id="amx-pager" aria-label="Pagination"></nav>
  </div>

  <!-- Modal host for view/print (appt_modal.html) -->
  <div id="amx-modal-host"></div>

  <!-- Admin Cancel Modal -->
  <div id="cancelModal" class="modal-overlay" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="cmTitle">
      <div class="modal-head">
        <div class="modal-title-wrap">
          <span class="modal-title-icon"><i class="fa-solid fa-calendar-xmark"></i></span>
          <h3 id="cmTitle" class="modal-title">
            Cancel Appointment <span class="modal-id">#<span id="cmId"></span></span>
          </h3>
        </div>
        <button type="button" class="modal-close" id="cmClose" aria-label="Close">×</button>
      </div>

      <form id="cancelForm" class="modal-form" novalidate>
        <input type="hidden" name="action" value="cancel_appointment">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <input type="hidden" name="appointment_id" id="cmInputId">

        <div class="form-field">
          <label for="cancel_reason">Reason for cancellation <span class="req">*</span></label>
          <textarea id="cancel_reason" name="cancel_reason" rows="5" minlength="5" maxlength="300"
                    placeholder="Why are you cancelling this appointment?" required></textarea>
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

  <script>
    window.AMX_APPTS = <?php
      echo json_encode($appts_js, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
    ?>;
  </script>

  <script>
  document.addEventListener('DOMContentLoaded', function(){
    const PAGE_SIZE = 10;
    const AMX = Array.isArray(window.AMX_APPTS) ? window.AMX_APPTS : [];

    const els = {
      search:  document.getElementById('amx-searchInput'),
      sortBy:  document.getElementById('amx-sortBy'),
      tbody:   document.getElementById('amx-tbody'),
      pager:   document.getElementById('amx-pager'),
      status:  document.getElementById('amx-status'),
      thDate:  document.getElementById('th-date'),
      thClient:document.getElementById('th-client'),
      host:    document.getElementById('amx-modal-host'),
      cancelModal: document.getElementById('cancelModal'),
      cmId:    document.getElementById('cmId'),
      cmInputId: document.getElementById('cmInputId'),
      cmClose: document.getElementById('cmClose'),
      cmClose2: document.getElementById('cmClose2'),
      cancelForm: document.getElementById('cancelForm'),
      cancelMsg:  document.getElementById('cancelMsg'),
      reasonEl:   document.getElementById('cancel_reason'),
      submitBtn:  document.getElementById('cmSubmit'),
      countEl:    document.getElementById('crCount'),
    };

    let modalLoaded = false;
    let modal, modalFields = {};
    let btnPrint;

    // Execute <script> tags inside injected HTML
    function executeScriptsFrom(container){
      const scripts = container.querySelectorAll('script');
      scripts.forEach(old => {
        const s = document.createElement('script');
        // copy attributes
        for (const attr of old.attributes) {
          s.setAttribute(attr.name, attr.value);
        }
        if (old.src) {
          s.src = old.src;
        } else {
          s.textContent = old.textContent;
        }
        // Append to body so it executes in document scope
        document.body.appendChild(s);
        // Remove the old tag to avoid duplication
        old.parentNode.removeChild(old);
      });
    }

    function wireModalButtons(){
      btnPrint = document.getElementById('btn-appt-print');

      const printOnlyModal = () => {
        if (!modal) return;
        if (!modal.open && typeof modal.showModal === 'function') modal.showModal();
        modal.focus();
        document.documentElement.classList.add('printing-modal');

        requestAnimationFrame(() => {
          const cleanup = () => {
            document.documentElement.classList.remove('printing-modal');
            window.removeEventListener('afterprint', cleanup);
          };
          window.addEventListener('afterprint', cleanup);
          window.print();
          setTimeout(cleanup, 1500);
        });
      };

      if (btnPrint) btnPrint.addEventListener('click', printOnlyModal);
      // NOTE: Do NOT bind #btn-appt-save here.
      // The modal's own script handles Save-as-PDF via POST to generate_appt_pdf.php.
    }

    function ensureModalLoaded(){
      if (modalLoaded) return Promise.resolve();
      return fetch('appt_modal.html', {cache: 'no-store'})
        .then(r => r.text())
        .then(html => {
          els.host.innerHTML = html;
          // run any <script> inside the injected HTML (important!)
          executeScriptsFrom(els.host);

          modal = document.getElementById('appt_modal');
          if (!modal) throw new Error('appt_modal not found after load.');

          modalFields = {};
          modal.querySelectorAll('[data-f]').forEach(el => {
            modalFields[el.getAttribute('data-f')] = el;
          });
          wireModalButtons();
          modalLoaded = true;
        })
        .catch(err => console.error('Failed to load appt_modal.html:', err));
    }

    const lname = s => {
      s = String(s || ''); const i = s.indexOf(',');
      const last = i >= 0 ? s.slice(0, i) : s.trim().split(/\s+/).pop();
      return (last || '').toLowerCase();
    };
    const parseDate = s => { const t = Date.parse(s); return Number.isFinite(t) ? t : 0; };

    let page = 1;
    let filtered = [...AMX];
    let sortMode = els.sortBy ? els.sortBy.value : 'date-desc';

    function doSort(){
      const m = sortMode;
      filtered.sort((a,b)=>{
        if (m === 'created-desc' || m === 'created-asc'){
          const da = parseDate(a.created), db = parseDate(b.created);
          if (da < db) return m === 'created-asc' ? -1 : 1;
          if (da > db) return m === 'created-asc' ?  1 : -1;
          return 0;
        }
        if (m === 'date-asc' || m === 'date-desc'){
          const da = parseDate(a.date), db = parseDate(b.date);
          if (da < db) return m === 'date-asc' ? -1 : 1;
          if (da > db) return m === 'date-asc' ?  1 : -1;
          return 0;
        }
        if (m === 'client-asc' || m === 'client-desc'){
          const la = lname(a.client), lb = lname(b.client);
          if (la < lb) return m === 'client-asc' ? -1 : 1;
          if (la > lb) return m === 'client-asc' ?  1 : -1;
          return 0;
        }
        if (m === 'status-asc' || m === 'status-desc'){
          const sa = String(a.status||'').toLowerCase();
          const sb = String(b.status||'').toLowerCase();
          if (sa < sb) return m === 'status-asc' ? -1 : 1;
          if (sa > sb) return m === 'status-asc' ?  1 : -1;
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
        add(1); if (page > 4) dots();
        const start = Math.max(2, page - 1);
        const end   = Math.min(pages - 1, page + 1);
        for (let p=start; p<=end; p++) add(p);
        if (page < pages - 3) dots(); add(pages);
      }
      html += btn('Next »', next, page===pages);
      return html;
    }

    function setStatus(total, from, to){
      if (!els.status) return;
      els.status.textContent = total ? `Showing ${from}–${to} of ${total}` : `No results`;
    }

    function wireModalLinks(root){
      root.querySelectorAll('a[data-appt]').forEach(a => {
        a.addEventListener('click', (e) => {
          e.preventDefault();
          const d = a.dataset;
          ensureModalLoaded().then(() => {
            // IMPORTANT: call the global function defined by appt_modal.html,
            // so it can populate currentData used by the Save button.
            if (typeof window.openApptModal === 'function') {
              window.openApptModal(d);
            } else {
              console.error('openApptModal is not available on window.');
            }
          });
        });
      });
    }

    // --- Cancel modal wiring ---
    function openCancel(apptId){
      els.cmId.textContent  = apptId;
      els.cmInputId.value   = apptId;
      els.reasonEl.value    = '';
      updateCounter();
      els.cancelMsg.className = 'notice hidden';
      els.cancelModal.classList.add('show');
      els.cancelModal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      setTimeout(()=>els.reasonEl.focus(), 50);
    }
    function closeCancel(){
      els.cancelModal.classList.remove('show');
      els.cancelModal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
    }
    els.cmClose.addEventListener('click', closeCancel);
    els.cmClose2.addEventListener('click', closeCancel);
    els.cancelModal.addEventListener('click', (e)=>{ if (e.target === els.cancelModal) closeCancel(); });
    document.addEventListener('keydown', (e)=>{ if (e.key === 'Escape' && els.cancelModal.classList.contains('show')) closeCancel(); });

    function wireCancelButtons(root){
      root.querySelectorAll('.btn-cancel').forEach(btn=>{
        btn.addEventListener('click', ()=> openCancel(btn.dataset.appt));
      });
    }

    function updateCounter(){
      if (els.reasonEl.value.length > 300) {
        els.reasonEl.value = els.reasonEl.value.slice(0, 300);
      }
      const len = els.reasonEl.value.trim().length;
      els.countEl.textContent = `${len}/300`;
      els.submitBtn.disabled = (len < 5);
    }
    els.reasonEl.addEventListener('input', updateCounter, { passive:true });

    els.cancelForm.addEventListener('submit', async (e)=>{
      e.preventDefault();
      els.cancelMsg.className = 'notice hidden';
      els.submitBtn.disabled = true;
      els.submitBtn.textContent = 'Cancelling...';
      try{
        const fd = new FormData(els.cancelForm);
        const resp = await fetch('<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>', { method:'POST', body: fd });
        if(!resp.ok) throw new Error(`HTTP ${resp.status}`);
        const data = await resp.json();

        els.cancelMsg.classList.remove('hidden');
        if (data.success){
          els.cancelMsg.classList.add('success');
          els.cancelMsg.textContent = data.message || 'Cancelled.';
          setTimeout(()=>location.reload(), 700);
        } else {
          els.cancelMsg.classList.add('error');
          els.cancelMsg.textContent = data.message || 'Unable to cancel.';
          els.submitBtn.textContent = 'Confirm cancel';
          updateCounter();
        }
      }catch(err){
        els.cancelMsg.classList.remove('hidden');
        els.cancelMsg.classList.add('error');
        els.cancelMsg.textContent = 'Error: ' + err.message;
        els.submitBtn.textContent = 'Confirm cancel';
        updateCounter();
      }
    });

    function render(){
      const total = filtered.length;
      const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));
      if (page > pages) page = pages;

      const start = (page - 1) * PAGE_SIZE;
      const end   = Math.min(start + PAGE_SIZE, total);
      const rows  = filtered.slice(start, end);

      if (rows.length === 0){
        els.tbody.innerHTML = `<tr><td colspan="9" style="text-align:center; padding:18px; color:#6c7986;">No appointments found.</td></tr>`;
        els.pager.innerHTML = pagerButtons(1);
        setStatus(0, 0, 0);
      } else {
        els.tbody.innerHTML = rows.map(r => {
          // Reason/Outcome render (client side)
          let reasonHtml = '—';
          const st = String(r.status||'').toLowerCase();
          const hasReason = (r.reason||'').trim().length > 0;
          const hasOutcome = (r.outcome||'').trim().length > 0;

          if (st === 'cancelled' && hasReason) {
            let tip = '';
            if ((r.cancelled_by_role||'').trim() !== '') {
              const who  = (r.cancelled_by_role||'').trim();
              const name = (r.cancelled_by_name||'').trim();
              const when = (r.cancelled_at||'').trim();
              const whenStr = when ? (()=>{ try { return new Date(when).toLocaleString(); } catch(_){ return when; } })() : '';
              tip = `Cancelled by: ${who.charAt(0).toUpperCase()+who.slice(1)}${name?` (${name})`:''}${whenStr?` on ${whenStr}`:''}`;
            }
            const safeReason = (r.reason||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
            reasonHtml = tip
              ? `${safeReason} <span class="info-tip" title="${tip.replace(/"/g,'&quot;')}">i</span>`
              : safeReason;
          } else if (st === 'completed' && hasOutcome) {
            reasonHtml = (r.outcome||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
          }

          const cancellable = !(st === 'completed' || st === 'cancelled');

          return `
            <tr>
              <td>${r.date || ''}</td>
              <td>
                <a class="amx-link" href="#" data-appt
                   data-id="${r.id}"
                   data-date="${r.date||''}"
                   data-time="${r.time||''}"
                   data-status="${r.status||''}"
                   data-client="${(r.client||'').replace(/"/g,'&quot;')}"
                   data-email="${(r.email||'').replace(/"/g,'&quot;')}"
                   data-cell="${(r.cell||'').replace(/"/g,'&quot;')}"
                   data-lawyer="${(r.lawyer||'').replace(/"/g,'&quot;')}"
                   data-representation="${(r.representation||'').replace(/"/g,'&quot;')}"
                   data-concerns="${(r.concerns||'').replace(/"/g,'&quot;')}"
                   data-outcome="${(r.outcome||'n/a').replace(/"/g,'&quot;')}"
                   data-created="${r.created||''}">
                  ${r.client || ''}
                </a>
              </td>
              <td>${r.email || ''}</td>
              <td>${r.cell || ''}</td>
              <td>${r.lawyer || '—'}</td>
              <td>${r.time || ''}</td>
              <td class="reason-cell">${reasonHtml}</td>
              <td>${r.status || ''}</td>
              <td class="actions-cell">
                ${cancellable ? `<button class="btn btn-cancel" data-appt="${r.id}">Cancel</button>` : `<span class="muted">—</span>`}
              </td>
            </tr>
          `;
        }).join('');

        const pages2 = Math.max(1, Math.ceil(total / PAGE_SIZE));
        els.pager.innerHTML = pagerButtons(pages2);
        setStatus(total, start+1, end);
        wireModalLinks(els.tbody);
        wireCancelButtons(els.tbody);
      }
    }

    function apply(){
      const q = (els.search?.value || '').trim().toLowerCase();
      filtered = AMX.filter(x => {
        if (!q) return true;
        return (
          (x.date || '').toLowerCase().includes(q)     ||
          (x.client || '').toLowerCase().includes(q)   ||
          (x.email || '').toLowerCase().includes(q)    ||
          (x.cell || '').toLowerCase().includes(q)     ||
          (x.lawyer || '').toLowerCase().includes(q)   ||
          (x.time || '').toLowerCase().includes(q)     ||
          (x.status || '').toLowerCase().includes(q)   ||
          (x.reason || '').toLowerCase().includes(q)   ||
          (x.outcome || '').toLowerCase().includes(q)
        );
      });
      doSort(); page = 1; render();
    }

    els.search?.addEventListener('input', apply);
    els.sortBy?.addEventListener('change', () => { sortMode = els.sortBy.value; doSort(); page = 1; render(); });
    els.thDate?.addEventListener('click', () => { sortMode = (sortMode === 'date-desc') ? 'date-asc' : 'date-desc'; if (els.sortBy) els.sortBy.value = sortMode; doSort(); page = 1; render(); });
    els.thClient?.addEventListener('click', () => { sortMode = (sortMode === 'client-asc') ? 'client-desc' : 'client-asc'; if (els.sortBy) els.sortBy.value = sortMode; doSort(); page = 1; render(); });

    // Handle pagination clicks (event delegation)
    els.pager.addEventListener('click', (e) => {
      const btn = e.target.closest('button[data-page]');
      if (!btn) return;
      const pages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
      let next = parseInt(btn.dataset.page, 10);
      if (!Number.isFinite(next)) return;
      next = Math.min(Math.max(1, next), pages);
      if (next === page) return;
      page = next;
      render();
    });

    apply(); // init
  });
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" defer></script>
</body>
</html>
