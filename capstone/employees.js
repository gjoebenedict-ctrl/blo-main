// ===== Employees table logic (DB-backed via window.EMP_DATA) =====
const EMP_PAGE_SIZE = 10;

// Use data emitted by PHP: each record now contains many fields
const EMP_DATA = Array.isArray(window.EMP_DATA) ? window.EMP_DATA : [];

const els = {
  search: document.getElementById('emp-searchInput'),
  sortBy: document.getElementById('emp-sortBy'),
  tbody:  document.getElementById('emp-tbody'),
  pager:  document.getElementById('emp-pager'),
};

let currentPage = 1;
let filtered = [...EMP_DATA];

const safeStr = v => String(v ?? '');
const dateVal = iso => {
  const t = Date.parse(iso);
  return Number.isFinite(t) ? t : 0;
};
const lastName = full => {
  const s = safeStr(full).trim();
  if (!s) return '';
  const parts = s.split(/\s+/);
  return (parts[parts.length - 1] || '').toLowerCase();
};

function apply() {
  const q = safeStr(els.search?.value).trim().toLowerCase();

  filtered = EMP_DATA.filter(e => {
    if (!q) return true;
    return (
      safeStr(e.name).toLowerCase().includes(q)     ||
      safeStr(e.fullname).toLowerCase().includes(q) ||
      safeStr(e.position).toLowerCase().includes(q) ||
      safeStr(e.email).toLowerCase().includes(q)    ||
      safeStr(e.cell).toLowerCase().includes(q)     ||
      safeStr(e.doh).toLowerCase().includes(q)
    );
  });

  const mode = els.sortBy?.value || 'lname-asc';
  filtered.sort((a,b)=>{
    if (mode === 'doh-desc' || mode === 'doh-asc') {
      const da = dateVal(a.doh), db = dateVal(b.doh);
      return mode === 'doh-asc' ? (da - db) : (db - da);
    } else if (mode === 'lname-asc' || mode === 'lname-desc') {
      const la = lastName(a.fullname || a.name), lb = lastName(b.fullname || b.name);
      const cmp = la.localeCompare(lb) || safeStr(a.name).localeCompare(safeStr(b.name));
      return mode === 'lname-asc' ? cmp : -cmp;
    }
    return 0;
  });

  currentPage = 1;
  render();
}

function render() {
  const total = filtered.length;
  const pages = Math.max(1, Math.ceil(total / EMP_PAGE_SIZE));
  if (currentPage > pages) currentPage = pages;

  const start = (currentPage - 1) * EMP_PAGE_SIZE;
  const rows = filtered.slice(start, start + EMP_PAGE_SIZE);

  if (rows.length === 0) {
    els.tbody.innerHTML = `
      <tr><td colspan="6" style="text-align:center; padding:18px; color:#6c7986;">No employees found.</td></tr>`;
  } else {
    // Render light HTML; keep only minimal data-* and use ID to find full record
    els.tbody.innerHTML = rows.map(r => `
      <tr>
        <td>
          <a class="emp-link"
             href="#"
             data-id="${safeStr(r.id)}">
            ${safeStr(r.name)}
          </a>
        </td>
        <td>${safeStr(r.position)}</td>
        <td>${safeStr(r.email)}</td>
        <td>${safeStr(r.cell)}</td>
        <td>${safeStr(r.doh)}</td>
        <td>
          <button class="btn-delete-emp" data-emp-id="${safeStr(r.id)}" data-emp-name="${safeStr(r.name)}" type="button">Delete</button>
        </td>
      </tr>
    `).join('');
  }

  // Link → open modal with full record by ID
  document.querySelectorAll('.emp-link').forEach(a=>{
    a.onclick = (e)=>{
      e.preventDefault();
      const id = a.dataset.id;
      const rec = EMP_DATA.find(x => String(x.id) === String(id));
      if (!rec || !window.EMP_Modal || typeof window.EMP_Modal.open !== 'function') return;

      // Build payload with all known fields (fall back where sensible)
      const payload = {
        id: rec.id,
        avatar: rec.avatar,

        fullname: rec.fullname || rec.name,
        name: rec.name,
        position: rec.position,

        address: rec.address,
        dob: rec.dob,
        pob: rec.pob,
        gender: rec.gender,
        civil: rec.civil,

        empId: rec.id,
        hire: rec.hire || rec.doh,
        expertise: rec.expertise,

        emailPersonal: rec.emailPersonal,
        cellPersonal: rec.cellPersonal || rec.cell,
        emailOffice: rec.emailOffice || rec.email,
        officeNumber: rec.officeNumber,
        mailing: rec.mailing,

        tin: rec.tin,
        sss: rec.sss,
        philhealth: rec.philhealth,
        ibp: rec.ibp,

        college: rec.college,
        collegeYear: rec.collegeYear,
        lawschool: rec.lawschool,
        lawYear: rec.lawYear,
        barDate: rec.barDate,

        ecName: rec.ecName,
        ecRelation: rec.ecRelation,
        ecNumber: rec.ecNumber,
      };

      window.EMP_Modal.open(payload);
    };
  });

  // Attach delete handlers to newly rendered buttons
  attachDeleteHandlers();

  // Pagination
  const btn = (label, page, disabled=false, active=false) =>
    `<button ${disabled?'disabled':''} data-page="${page}" class="${active?'is-active':''}">${label}</button>`;

  let html = '';
  html += btn('« Prev', Math.max(1, currentPage-1), currentPage===1);
  for (let p=1; p<=pages; p++) html += btn(String(p), p, false, p===currentPage);
  html += btn('Next »', Math.min(pages, currentPage+1), currentPage===pages);
  els.pager.innerHTML = html;

  els.pager.querySelectorAll('button[data-page]').forEach(b=>{
    b.onclick = ()=>{
      const p = parseInt(b.dataset.page, 10);
      if (!Number.isNaN(p) && p !== currentPage){ currentPage = p; render(); }
    };
  });
}

els.search?.addEventListener('input', apply);
els.sortBy?.addEventListener('change', apply);

// Attach delete handlers to initial server-rendered buttons (before JS re-renders)
function attachDeleteHandlers() {
  document.querySelectorAll('.btn-delete-emp').forEach(btn => {
    // Skip if already has handler
    if (btn.dataset.handlerAttached === 'true') return;
    btn.dataset.handlerAttached = 'true';
    
    btn.onclick = async function(e) {
      e.stopPropagation();
      const empId = btn.getAttribute('data-emp-id');
      const empName = btn.getAttribute('data-emp-name') || 'this employee';
      
      if (!empId) return;

      if (!confirm('Are you sure you want to delete ' + empName + '? This action cannot be undone.')) {
        return;
      }

      btn.disabled = true;
      btn.textContent = 'Deleting...';

      try {
        const response = await fetch('delete_employee.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ employee_id: empId })
        });

        const data = await response.json();

        if (data.success) {
          const index = EMP_DATA.findIndex(x => String(x.id) === String(empId));
          if (index !== -1) {
            EMP_DATA.splice(index, 1);
          }
          apply();
          if (els.status) {
            els.status.textContent = 'Employee "' + (data.employee_name || empName) + '" deleted successfully.';
            els.status.style.color = '#10b981';
            setTimeout(function() {
              els.status.textContent = '';
            }, 3000);
          }
        } else {
          alert(data.message || 'Failed to delete employee');
          btn.disabled = false;
          btn.textContent = 'Delete';
        }
      } catch (error) {
        console.error('Delete error:', error);
        alert('An error occurred while deleting the employee. Please try again.');
        btn.disabled = false;
        btn.textContent = 'Delete';
      }
    };
  });
}

// Attach handlers to initial buttons
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function() {
    attachDeleteHandlers();
    apply();
  });
} else {
  attachDeleteHandlers();
  apply();
}
