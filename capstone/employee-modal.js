// ===== Employee Modal (v2.2): Shadow DOM + Client-Modal Aesthetics =====
(function (global) {
  const API = {};
  let shadowRoot = null, rootEl = null, fields = {};
  let currentData = null, pdfEndpoint = 'generate_employee_pdf.php';
  let _initialized = false;

  // ---------- HTML (sections + avatar) ----------
  const HTML = `
<div id="empm-modal" class="empm" aria-hidden="true">
  <div class="empm__backdrop" data-close-backdrop></div>

  <div class="empm__dialog" role="dialog" aria-modal="true" aria-labelledby="empm-title">
    <!-- Close (X) -->
    <button class="empm__close" type="button" title="Close" aria-label="Close" data-close>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>

    <!-- Brand bar -->
    <header class="empm__header">
      <div class="empm__titleblock">
        <svg class="empm__icon" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm7 9v-1a6 6 0 0 0-12 0v1" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <h2 id="empm-title">Employee Profile</h2>
      </div>
      <div class="empm__brand">Banico Law Office</div>
    </header>

    <!-- Scrollable body -->
    <section class="empm__body">
      <div class="empm__avatarCard">
        <img id="empm-avatar" alt="Profile Picture" />
        <div>
          <div class="empm__nameMain" id="empm-fullname"></div>
          <div class="empm__position" id="empm-positionMain"></div>
        </div>
      </div>

      <div class="empm__section">
        <h3>Personal Information</h3>
        <div class="empm__grid">
          <div class="empm__field"><div class="label">Full name</div><div class="value" id="empm-name"></div></div>
          <div class="empm__field"><div class="label">Address</div><div class="value" id="empm-address"></div></div>
          <div class="empm__field"><div class="label">Date of Birth</div><div class="value" id="empm-dob"></div></div>
          <div class="empm__field"><div class="label">Place of Birth</div><div class="value" id="empm-pob"></div></div>
          <div class="empm__field"><div class="label">Gender</div><div class="value" id="empm-gender"></div></div>
          <div class="empm__field"><div class="label">Civil Status</div><div class="value" id="empm-civil"></div></div>
        </div>
      </div>

      <div class="empm__section">
        <h3>Employee Information</h3>
        <div class="empm__grid">
          <div class="empm__field"><div class="label">Employee ID</div><div class="value" id="empm-id"></div></div>
          <div class="empm__field"><div class="label">Date of Hire</div><div class="value" id="empm-hire"></div></div>
          <div class="empm__field"><div class="label">Position</div><div class="value" id="empm-position"></div></div>
          <div class="empm__field"><div class="label">Area of Expertise</div><div class="value" id="empm-expertise"></div></div>
        </div>
      </div>

      <div class="empm__section">
        <h3>Contact Information</h3>
        <div class="empm__grid">
          <div class="empm__field"><div class="label">Personal E-mail Address</div><div class="value" id="empm-emailPersonal"></div></div>
          <div class="empm__field"><div class="label">Personal Cellphone Number</div><div class="value" id="empm-cellPersonal"></div></div>
          <div class="empm__field"><div class="label">Office E-mail Address</div><div class="value" id="empm-emailOffice"></div></div>
          <div class="empm__field"><div class="label">Office Number</div><div class="value" id="empm-officeNumber"></div></div>
          <div class="empm__field"><div class="label">Mailing Address</div><div class="value" id="empm-mailing"></div></div>
        </div>
      </div>

      <div class="empm__section">
        <h3>Other Information</h3>
        <div class="empm__grid">
          <div class="empm__field"><div class="label">TIN Number</div><div class="value" id="empm-tin"></div></div>
          <div class="empm__field"><div class="label">SSS Number</div><div class="value" id="empm-sss"></div></div>
          <div class="empm__field"><div class="label">PhilHealth Number</div><div class="value" id="empm-philhealth"></div></div>
          <div class="empm__field"><div class="label">IBP Number</div><div class="value" id="empm-ibp"></div></div>
        </div>
      </div>

      <div class="empm__section">
        <h3>Education Credentials</h3>
        <div class="empm__grid">
          <div class="empm__field"><div class="label">College / University</div><div class="value" id="empm-college"></div></div>
          <div class="empm__field"><div class="label">Year Graduated (College)</div><div class="value" id="empm-collegeYear"></div></div>
          <div class="empm__field"><div class="label">Law School</div><div class="value" id="empm-lawschool"></div></div>
          <div class="empm__field"><div class="label">Year Graduated (Law)</div><div class="value" id="empm-lawYear"></div></div>
          <div class="empm__field"><div class="label">Bar Admission Date</div><div class="value" id="empm-barDate"></div></div>
        </div>
      </div>

      <div class="empm__section">
        <h3>Emergency Contact</h3>
        <div class="empm__grid">
          <div class="empm__field"><div class="label">Name</div><div class="value" id="empm-ecName"></div></div>
          <div class="empm__field"><div class="label">Relationship</div><div class="value" id="empm-ecRelation"></div></div>
          <div class="empm__field"><div class="label">Emergency Contact Number</div><div class="value" id="empm-ecNumber"></div></div>
        </div>
      </div>
    </section>

    <footer class="empm__footer">
      <button id="empm-print" class="btn" type="button">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 9V4h10v5M6 14h12m-2 6H8v-6H8v0Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        Print
      </button>
      <button id="empm-pdf" class="btn btn--primary" type="button">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-4h8a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        Download PDF
      </button>
    </footer>
  </div>
</div>`;

  // ---------- CSS (mirrors client-modal tokens & styling) ----------
  const CSS = `
:host, :host * { box-sizing:border-box; }

.empm{
  /* Tokens aligned with client-modal */
  --m-cream:#F1EFEC;
  --m-sand:#D4C9BE;
  --m-navy:#123458;
  --m-ink:#030303;
  --m-muted:#6b7280;

  --surface:#ffffff;
  --surface-soft: color-mix(in srgb, var(--m-cream) 60%, #fff);
  --line: color-mix(in srgb, var(--m-sand) 74%, #fff);

  --shadow-lg: 0 30px 90px rgba(0,0,0,.22), 0 14px 36px rgba(0,0,0,.12);
  --radius: 16px;

  position:fixed; inset:0; display:none; z-index:9999;
  font:14px/1.6 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
}
.empm.is-open{ display:block; }

.empm__backdrop{ position:absolute; inset:0; background:rgba(3,3,3,.58); backdrop-filter: blur(2px); }

.empm__dialog{
  position:relative; margin:48px auto; max-width:920px; width:min(920px,96vw);
  max-height:92vh; display:flex; flex-direction:column;
  background: linear-gradient(180deg, var(--surface-soft) 0%, #fff 24%, #fff 100%);
  color:var(--m-ink); border:1px solid var(--line); border-radius:var(--radius);
  box-shadow: var(--shadow-lg); overflow:hidden;
  transform: translateY(8px) scale(.985); opacity:0;
  transition: transform .22s ease, opacity .22s ease;
}
.empm.is-open .empm__dialog{ transform:none; opacity:1; }

/* Close button (client-modal style) */
.empm__close{
  position:absolute; top:8px; right:10px; width:40px; height:40px;
  display:grid; place-items:center; background:#fff; border:1px solid var(--m-sand);
  border-radius:12px; color:var(--m-navy); cursor:pointer;
  transition:transform .12s ease, box-shadow .12s ease; z-index:3;
}
.empm__close:hover{ transform:translateY(-1px); box-shadow:0 6px 14px rgba(0,0,0,.12); }
.empm__close svg{ width:18px; height:18px; }

/* Brand bar (navy, with reserved right padding for the ✕) */
.empm__header{
  display:flex; align-items:center; justify-content:space-between; gap:12px;
  padding:14px 22px; padding-right:84px; /* keep title clear of the close button */
  border-bottom:1px solid #0f2b45;
  background: var(--m-navy); color:#fff; flex:0 0 auto;
}
.empm__titleblock{ display:flex; align-items:center; gap:10px; }
.empm__icon{ width:22px; height:22px; color:#fff; }
.empm__header h2{ margin:0; font-size:18px; font-weight:800; color:#fff; }
.empm__brand{
  font-size:12px; font-weight:700; color:var(--m-navy);
  border:1px solid var(--m-sand); background:#fff; padding:6px 10px; border-radius:999px;
  max-width:50%; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-right:6px;
}

/* Scrollable body */
.empm__body{
  padding:22px 24px 10px; background:#fff;
  flex:1 1 auto; overflow:auto; -webkit-overflow-scrolling:touch;
}

/* Footer (client-modal gradient + buttons) */
.empm__footer{
  display:flex; gap:10px; justify-content:flex-end;
  padding:14px 18px 16px;
  background: linear-gradient(180deg, #fff, color-mix(in srgb, var(--m-cream) 60%, #fff));
  border-top:1px solid var(--line); flex:0 0 auto;
}
.btn{
  display:inline-flex; align-items:center; gap:8px; padding:10px 14px;
  border-radius:12px; border:1px solid var(--line); background:#ffffff; color:var(--m-ink);
  cursor:pointer; transition: transform .12s ease, box-shadow .12s ease, background-color .12s ease;
  font:500 14px/1 ui-sans-serif; box-shadow: 0 3px 14px rgba(0,0,0,.08);
}
.btn:hover{ transform: translateY(-1px); box-shadow: 0 12px 24px rgba(0,0,0,.12); }
.btn svg{ width:18px; height:18px; }
.btn.btn--primary{ background: var(--m-navy); border-color: var(--m-navy); color:#fff; }
.btn.btn--primary:hover{ background: color-mix(in srgb, var(--m-navy) 92%, #ffffff); }

/* Avatar card and fields (harmonized with client tables) */
.empm__avatarCard{
  display:flex; align-items:center; gap:16px; padding:12px; margin-bottom:8px;
  border:1px solid var(--line); border-radius:12px; background:#F7F4F0;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.6), 0 10px 20px rgba(0,0,0,.04);
}
.empm__avatarCard img{
  width:88px; height:88px; border-radius:12px; object-fit:cover; border:2px solid var(--m-sand); background:#fff;
}
.empm__nameMain{ font-weight:800; font-size:18px; color:var(--m-ink); }
.empm__position{ color:#5f646a; font-weight:700; margin-top:2px; }

.empm__section{ margin-top:18px; }
.empm__section h3{
  margin:0 0 10px; font-size:14px; text-transform:uppercase; letter-spacing:.6px;
  color:var(--m-navy); border-left:4px solid var(--m-navy); padding-left:10px;
}
.empm__grid{ display:block; }
.empm__field{
  display:flex; align-items:flex-start; padding:8px 0;
  border-bottom:1px dashed #EADFD2;
}
.empm__field:last-child{ border-bottom:none; }
.empm__field .label{
  width:260px; min-width:260px; max-width:260px; color:#545a61; font-weight:700; white-space:nowrap; padding-right:16px;
}
.empm__field .label::after{ content:": "; color:#7a8086; margin-left:4px; }
.empm__field .value{ flex:1; font-weight:800; color:var(--m-ink); word-break:break-word; }

@media (max-width:640px){
  .empm__field{ flex-direction:column; gap:6px; }
  .empm__field .label{ width:auto; min-width:0; max-width:none; white-space:normal; padding-right:0; }
  .empm__field .label::after{ content:""; }
}

/* Print friendliness */
@media print{
  *{ -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
`;

  // ---------- Print CSS (unchanged) ----------
  const PRINT_CSS = `
*{ box-sizing:border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
@page{ size:A4; margin:16mm 14mm; }
body{ margin:0; font:14px/1.6 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; color:#030303; background:#fff; }
.wrap{ border:1px solid #D4C9BE; border-radius:10px; overflow:hidden; }
.hd{ display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 18px; border-bottom:1px solid #D4C9BE; background:linear-gradient(180deg, color-mix(in srgb, #123458 10%, #F1EFEC) 0%, #F1EFEC 100%); }
.hd h1{ margin:0; font-size:18px; font-weight:800; }
.brand{ font-size:12px; font-weight:700; color:#123458; border:1px solid #D4C9BE; background:#fff; padding:6px 10px; border-radius:999px; }
.card{ display:flex; align-items:center; gap:14px; padding:14px 18px; border-bottom:1px solid #D4C9BE; background:#F1EFEC; }
.card img{ width:80px; height:80px; object-fit:cover; border-radius:12px; border:2px solid #D4C9BE; background:#fff; }
.card .nm{ font-weight:800; }
.sec{ padding:10px 18px 0; }
.sec h3{ margin:8px 0 6px; font-size:13px; text-transform:uppercase; letter-spacing:.6px; color:#123458; }
.row{ display:flex; border-bottom:1px dashed #EADFD2; padding:6px 0; }
.row:last-child{ border-bottom:none; }
.row .label{ width:220px; min-width:220px; max-width:220px; color:#3f4750; font-weight:700; padding-right:12px; }
.row .label::after{ content:": "; color:#7a8086; }
.row .value{ flex:1 1 auto; font-weight:700; word-break:break-word; }
`;

  // ---------- Utils ----------
  const $ = (sel, ctx) => (ctx || shadowRoot).querySelector(sel);
  const escapeHTML = s => String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  const valOrDash = s => (s && String(s).trim() !== '' ? escapeHTML(s) : '—');

  function buildPrintHTML(d){
    const row = (label, v) => `<div class="row"><div class="label">${label}</div><div class="value">${valOrDash(v)}</div></div>`;
    return `<!doctype html>
<html><head><meta charset="utf-8"><title>Employee Profile</title>
<style>${PRINT_CSS}</style></head>
<body>
<div class="wrap">
  <header class="hd">
    <h1>Employee Profile</h1>
    <div class="brand">Banico Law Office</div>
  </header>

  <div class="card">
    ${d.avatar ? `<img src="${escapeHTML(d.avatar)}" alt="Profile Picture">` : `<img src="" alt="Profile Picture" style="background:#fff">`}
    <div>
      <div class="nm">${valOrDash(d.fullname || d.name)}</div>
      <div>${valOrDash(d.position)}</div>
    </div>
  </div>

  <section class="sec">
    <h3>Personal Information</h3>
    ${row('Full name', d.fullname || d.name)}
    ${row('Address', d.address)}
    ${row('Date of Birth', d.dob)}
    ${row('Place of Birth', d.pob)}
    ${row('Gender', d.gender)}
    ${row('Civil Status', d.civil)}
  </section>

  <section class="sec">
    <h3>Employee Information</h3>
    ${row('Employee ID', d.empId)}
    ${row('Date of Hire', d.hire)}
    ${row('Position', d.position)}
    ${row('Area of Expertise', d.expertise)}
  </section>

  <section class="sec">
    <h3>Contact Information</h3>
    ${row('Personal E-mail Address', d.emailPersonal)}
    ${row('Personal Cellphone Number', d.cellPersonal)}
    ${row('Office E-mail Address', d.emailOffice)}
    ${row('Office Number', d.officeNumber)}
    ${row('Mailing Address', d.mailing)}
  </section>

  <section class="sec">
    <h3>Other Information</h3>
    ${row('TIN Number', d.tin)}
    ${row('SSS Number', d.sss)}
    ${row('PhilHealth Number', d.philhealth)}
    ${row('IBP Number', d.ibp)}
  </section>

  <section class="sec">
    <h3>Education Credentials</h3>
    ${row('College / University', d.college)}
    ${row('Year Graduated (College)', d.collegeYear)}
    ${row('Law School', d.lawschool)}
    ${row('Year Graduated (Law)', d.lawYear)}
    ${row('Bar Admission Date', d.barDate)}
  </section>

  <section class="sec">
    <h3>Emergency Contact</h3>
    ${row('Name', d.ecName)}
    ${row('Relationship', d.ecRelation)}
    ${row('Emergency Contact Number', d.ecNumber)}
  </section>
</div>
</body></html>`;
  }

  // Single-fire print via hidden iframe
  function printIframe(html){
    const iframe = document.createElement('iframe');
    iframe.style.position='fixed'; iframe.style.right='0'; iframe.style.bottom='0';
    iframe.style.width='0'; iframe.style.height='0'; iframe.style.border='0';
    iframe.setAttribute('aria-hidden','true');
    document.body.appendChild(iframe);

    let fired = false;
    const done = () => {
      if (fired) return; fired = true;
      try { const win = iframe.contentWindow; win.focus(); win.print(); }
      finally { setTimeout(()=>iframe.remove(), 500); }
    };

    iframe.onload = done;
    const win = iframe.contentWindow, doc = win.document;
    doc.open(); doc.write(html); doc.close();

    const poll = setInterval(()=>{
      if (fired) { clearInterval(poll); return; }
      if (win.document && win.document.readyState === 'complete') { clearInterval(poll); done(); }
    }, 60);
    setTimeout(done, 3000);
  }

  function wireEvents(){
    rootEl.addEventListener('click', (e)=>{
      const closeBtn = e.target && e.target.closest ? e.target.closest('[data-close]') : null;
      if (closeBtn) { e.preventDefault(); close(); return; }
      if (e.target === $('.empm__backdrop')) close();
    });
    document.addEventListener('keydown', (e)=>{
      if (e.key === 'Escape' && rootEl.classList.contains('is-open')) close();
    });

    const printBtn = $('#empm-print');
    if (printBtn) printBtn.onclick = ()=>{
      if (!currentData) return;
      printIframe(buildPrintHTML(currentData));
    };

    const pdfBtn = $('#empm-pdf');
    if (pdfBtn) pdfBtn.onclick = ()=>{
      if (!currentData) return;
      const form = document.createElement('form');
      form.method = 'POST'; form.action = pdfEndpoint; form.target = '_blank';
      Object.entries(currentData).forEach(([k,v])=>{
        const input = document.createElement('input');
        input.type='hidden'; input.name=k; input.value=v ?? '';
        form.appendChild(input);
      });
      document.body.appendChild(form); form.submit(); form.remove();
    };

    // Map UI fields
    fields = {
      avatar: $('#empm-avatar'),
      fullnameMain: $('#empm-fullname'),
      positionMain: $('#empm-positionMain'),

      name: $('#empm-name'),
      address: $('#empm-address'),
      dob: $('#empm-dob'),
      pob: $('#empm-pob'),
      gender: $('#empm-gender'),
      civil: $('#empm-civil'),

      empId: $('#empm-id'),
      hire: $('#empm-hire'),
      position: $('#empm-position'),
      expertise: $('#empm-expertise'),

      emailPersonal: $('#empm-emailPersonal'),
      cellPersonal: $('#empm-cellPersonal'),
      emailOffice: $('#empm-emailOffice'),
      officeNumber: $('#empm-officeNumber'),
      mailing: $('#empm-mailing'),

      tin: $('#empm-tin'),
      sss: $('#empm-sss'),
      philhealth: $('#empm-philhealth'),
      ibp: $('#empm-ibp'),

      college: $('#empm-college'),
      collegeYear: $('#empm-collegeYear'),
      lawschool: $('#empm-lawschool'),
      lawYear: $('#empm-lawYear'),
      barDate: $('#empm-barDate'),

      ecName: $('#empm-ecName'),
      ecRelation: $('#empm-ecRelation'),
      ecNumber: $('#empm-ecNumber'),
    };
  }

  API.init = function init(opts = {}){
    if (_initialized) return; _initialized = true;
    const host = document.querySelector(opts.hostSelector || '#emp-modal-host');
    if (!host) { console.error('[EMP_Modal] host not found'); return; }
    pdfEndpoint = opts.pdfEndpoint || pdfEndpoint;

    shadowRoot = host.attachShadow({ mode:'open' });
    shadowRoot.innerHTML = `<style>${CSS}</style>${HTML}`;

    rootEl = (shadowRoot || document).querySelector('#empm-modal');
    wireEvents();
  };

  API.open = function open(d){
    if (!rootEl) { console.error('[EMP_Modal] not initialized'); return; }
    currentData = { ...d }; // store all fields for print/pdf

    // Header card
    if (fields.avatar) {
      if (d.avatar) { fields.avatar.src = d.avatar; fields.avatar.alt = 'Profile Picture'; }
      else { fields.avatar.removeAttribute('src'); fields.avatar.alt = 'Profile Picture'; }
    }
    fields.fullnameMain.textContent = d.fullname || d.name || '';
    fields.positionMain.textContent = d.position || '';

    // Fill each mapped field
    const map = {
      name:'fullname||name', address:'address', dob:'dob', pob:'pob', gender:'gender', civil:'civil',
      empId:'empId', hire:'hire', position:'position', expertise:'expertise',
      emailPersonal:'emailPersonal', cellPersonal:'cellPersonal', emailOffice:'emailOffice',
      officeNumber:'officeNumber', mailing:'mailing',
      tin:'tin', sss:'sss', philhealth:'philhealth', ibp:'ibp',
      college:'college', collegeYear:'collegeYear', lawschool:'lawschool', lawYear:'lawYear', barDate:'barDate',
      ecName:'ecName', ecRelation:'ecRelation', ecNumber:'ecNumber',
    };

    Object.entries(map).forEach(([field, key])=>{
      const el = fields[field]; if (!el) return;
      let val = '';
      if (key.includes('||')) {
        const [a,b] = key.split('||');
        val = d[a] || d[b] || '';
      } else {
        val = d[key] || '';
      }
      el.textContent = val || '—';
    });

    rootEl.classList.add('is-open');
    document.body.style.overflow='hidden';
    const closeBtn = (shadowRoot || document).querySelector('.empm__close'); if (closeBtn) closeBtn.focus();
  };

  function close(){
    if (!rootEl) return;
    rootEl.classList.remove('is-open');
    document.body.style.overflow='';
  }

  API.close = close;
  global.EMP_Modal = API;
})(window);
