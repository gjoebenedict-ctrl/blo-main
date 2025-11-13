// ===== Clients table logic (DB-backed via window.CLIENT_DATA) =====
const CLI_PAGE_SIZE = 10;

const CLIENT_DATA = Array.isArray(window.CLIENT_DATA) ? window.CLIENT_DATA : [];

const cels = {
  search: document.getElementById('cli-searchInput'),
  sortBy: document.getElementById('cli-sortBy'),
  tbody:  document.getElementById('cli-tbody'),
  pager:  document.getElementById('cli-pager'),
  status: document.getElementById('cli-status'),
};

let cliCurrentPage = 1;
let cliFiltered = [...CLIENT_DATA];

const cSafe = v => String(v ?? '').trim().toLowerCase();
const cmp = (a,b) => a.localeCompare(b);

/* last name already provided as r.lname; keep helper for safety */
const lastName = (r) => cSafe(r.lname || '');

function applyClients() {
  const q = cSafe(cels.search?.value);

  cliFiltered = CLIENT_DATA.filter(r => {
    if (!q) return true;
    return (
      cSafe(r.name).includes(q) ||
      cSafe(r.addr).includes(q) ||
      cSafe(r.email).includes(q) ||
      cSafe(r.home).includes(q) ||
      cSafe(r.cell).includes(q)
    );
  });

  const mode = cels.sortBy?.value || 'lname-asc';
  cliFiltered.sort((a,b)=>{
    if (mode === 'lname-asc' || mode === 'lname-desc') {
      const la = lastName(a), lb = lastName(b);
      const byL = la.localeCompare(lb) || cSafe(a.name).localeCompare(cSafe(b.name));
      return mode === 'lname-asc' ? byL : -byL;
    } else if (mode === 'email-asc' || mode === 'email-desc') {
      const byE = cSafe(a.email).localeCompare(cSafe(b.email)) || cSafe(a.name).localeCompare(cSafe(b.name));
      return mode === 'email-asc' ? byE : -byE;
    }
    return 0;
  });

  cliCurrentPage = 1;
  renderClients();
}

function renderClients() {
  const total = cliFiltered.length;
  const pages = Math.max(1, Math.ceil(total / CLI_PAGE_SIZE));
  if (cliCurrentPage > pages) cliCurrentPage = pages;

  const start = (cliCurrentPage - 1) * CLI_PAGE_SIZE;
  const rows = cliFiltered.slice(start, start + CLI_PAGE_SIZE);

  if (rows.length === 0) {
    cels.tbody.innerHTML = `
      <tr><td colspan="5" style="text-align:center; padding:18px; color:#6c7986;">No clients found.</td></tr>`;
  } else {
    cels.tbody.innerHTML = rows.map(r => `
      <tr>
        <td class="cli-td-name">${escapeHTML(r.name)}</td>
        <td>${escapeHTML(r.addr)}</td>
        <td>${escapeHTML(r.email)}</td>
        <td>${escapeHTML(r.home)}</td>
        <td>${escapeHTML(r.cell)}</td>
      </tr>
    `).join('');
  }

  // status
  const from = total ? start + 1 : 0;
  const to = Math.min(start + rows.length, total);
  if (cels.status) {
    cels.status.textContent = `Showing ${from}-${to} of ${total}`;
  }

  // Pagination buttons
  const btn = (label, page, disabled=false, active=false) =>
    `<button ${disabled?'disabled':''} data-page="${page}" class="${active?'is-active':''}">${label}</button>`;

  let html = '';
  html += btn('« Prev', Math.max(1, cliCurrentPage-1), cliCurrentPage===1);
  for (let p=1; p<=pages; p++) html += btn(String(p), p, false, p===cliCurrentPage);
  html += btn('Next »', Math.min(pages, cliCurrentPage+1), cliCurrentPage===pages);
  cels.pager.innerHTML = html;

  cels.pager.querySelectorAll('button[data-page]').forEach(b=>{
    b.onclick = ()=>{
      const p = parseInt(b.dataset.page, 10);
      if (!Number.isNaN(p) && p !== cliCurrentPage){ cliCurrentPage = p; renderClients(); }
    };
  });
}

// tiny HTML escaper to keep rows safe
function escapeHTML(s){
  return String(s ?? '')
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'",'&#39;');
}

cels.search?.addEventListener('input', applyClients);
cels.sortBy?.addEventListener('change', applyClients);

// enable clicking on header labels to switch sort quickly
document.getElementById('cli-th-name')?.addEventListener('click', ()=>{
  const cur = cels.sortBy.value;
  cels.sortBy.value = cur === 'lname-asc' ? 'lname-desc' : 'lname-asc';
  applyClients();
});
document.getElementById('cli-th-email')?.addEventListener('click', ()=>{
  const cur = cels.sortBy.value;
  cels.sortBy.value = cur === 'email-asc' ? 'email-desc' : 'email-asc';
  applyClients();
});

applyClients();
