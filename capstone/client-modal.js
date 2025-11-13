// ===== CMX Client Modal — Invoice-style UI (Shadow DOM, no fetch) =====
(function (global) {
  const CMX = {};
  let shadowRoot = null;
  let rootEl = null;         // #cmx-modal inside the shadow
  let currentData = null;
  let pdfEndpoint = 'generate_client_pdf.php';
  let _initialized = false;  // prevent double init

  // ---------- Markup (meta shows Client + Date; table excludes both) ----------
  const MODAL_HTML = `
<div id="cmx-modal" class="cmx-modal" aria-hidden="true">
  <div class="cmx-modal__backdrop" data-close-backdrop></div>

  <div class="cmx-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="cmx-title">
    <!-- Brand bar -->
    <div class="amodal__brandbar">
      <h3 class="amodal__brandtext" id="cmx-title">Banico Law Office</h3>
    </div>

    <!-- Close (X) -->
    <button class="cmx-modal__close" type="button" title="Close" aria-label="Close" data-close>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>

    <!-- Meta blocks -->
    <section class="ameta">
      <div class="ameta__block">
        <div class="ameta__label">Client</div>
        <div class="ameta__value" id="cmx-name" data-f="name">—</div>
      </div>

      <div class="ameta__block ameta__block--right">
        <div class="ameta__label">Date Registered</div>
        <div class="ameta__value" id="cmx-date" data-f="date">—</div>
      </div>
    </section>

    <!-- Details table (name + date removed on purpose) -->
    <section class="atable">
      <table class="atable__tbl" aria-label="Client Details">
        <thead>
          <tr><th>Detail</th><th>Value</th></tr>
        </thead>
        <tbody>
          <tr><td>Client Address</td><td data-f="address">—</td></tr>
          <tr><td>Home/Office Number</td><td data-f="home">—</td></tr>
          <tr><td>Cellphone Number</td><td data-f="cell">—</td></tr>
          <tr><td>Email Address</td><td data-f="email">—</td></tr>
        </tbody>
      </table>
    </section>

    <!-- Note -->
    <section class="anote">
      <p>
        Thank you for choosing the Banico Law Office. For updates or corrections to this client record,
        please contact <a href="mailto:admin@banicolawoffice.example">admin@banicolawoffice.example</a>.
      </p>
    </section>

    <!-- Footer actions -->
    <footer class="cmx-modal__footer cmx-no-print">
      <button id="cmx-print" class="cmx-btn cmx-btn--ghost" type="button">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 9V4h10v5M6 14h12m-2 6H8v-6H8v0Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        Print
      </button>
      <button id="cmx-pdf" class="cmx-btn cmx-btn--primary" type="button">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-4h8a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        Download PDF
      </button>
    </footer>
  </div>
</div>`;

  // ---------- Styles (with brand bar spacing + fast close) ----------
  const MODAL_CSS = `
:host, :host * { box-sizing: border-box; }

/* Tokens */
.cmx-modal{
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
}

/* Backdrop */
.cmx-modal__backdrop{ position:absolute; inset:0; background:rgba(3,3,3,.58); backdrop-filter: blur(2px); }

/* Shell */
.cmx-modal{ position:fixed; inset:0; display:none; z-index: 9999; font:14px/1.6 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }
.cmx-modal.is-open{ display:block; }
.cmx-modal__dialog{
  position:relative; margin:48px auto; max-width:900px;
  background: linear-gradient(180deg, var(--surface-soft) 0%, #fff 24%, #fff 100%);
  color:var(--m-ink); border:1px solid var(--line); border-radius:var(--radius);
  box-shadow: var(--shadow-lg); overflow:hidden; transform: translateY(8px) scale(.985); opacity:0;
  transition: transform .22s ease, opacity .22s ease;
}
.cmx-modal.is-open .cmx-modal__dialog{ transform:none; opacity:1; }

/* Brand bar */
.amodal__brandbar{
  background: var(--m-navy); color:#fff;
  padding:14px 22px;
  padding-right: 80px;  /* reserve space for the close button */
  border-bottom:1px solid #0f2b45;
}
.amodal__brandtext{ margin:0; font:800 18px/1.2 ui-sans-serif, system-ui; letter-spacing:.2px; color:#fff; }

/* Close button */
.cmx-modal__close{
  position:absolute; top:8px; right:10px;
  width:40px; height:40px;
  display:grid; place-items:center; background:#fff; border:1px solid var(--m-sand);
  border-radius:12px; color:var(--m-navy); cursor:pointer;
  transition:transform .12s ease, box-shadow .12s ease; z-index:3;
}
.cmx-modal__close:hover{ transform:translateY(-1px); box-shadow:0 6px 14px rgba(0,0,0,.12); }
.cmx-modal__close svg{ width:18px; height:18px; }

/* Meta blocks */
.ameta{ display:grid; grid-template-columns:1fr 1fr; gap:18px; padding:16px 18px 10px; }
.ameta__block{ border:1px solid var(--line); border-radius:10px; padding:12px 14px; background:#FDFCFB; box-shadow: inset 0 1px 0 rgba(255,255,255,.6), 0 10px 20px rgba(0,0,0,.04); }
.ameta__block--right{ background:#F7F4F0; }
.ameta__label{ font:700 12px/1.2 ui-sans-serif; color:#545a61; text-transform:uppercase; letter-spacing:.4px; margin-bottom:4px; }
.ameta__value{ font:800 16px/1.3 ui-sans-serif; color:var(--m-ink); margin-bottom:6px; }

/* Details table */
.atable{ margin:6px 18px 0; border:1px solid var(--line); border-radius:10px; overflow:hidden; background:#fff; }
.atable__tbl{ width:100%; border-collapse:collapse; }
.atable__tbl thead th{
  background: var(--m-navy); color:#fff; text-align:left; font:700 13px/1.2 ui-sans-serif; padding:10px 12px; border-right:1px solid #0f2b45;
}
.atable__tbl thead th:last-child{ border-right:0; }
.atable__tbl tbody td{
  font:500 14px/1.5 ui-sans-serif; color:var(--m-ink); border:1px solid var(--line); padding:10px 12px;
}
.atable__tbl tbody tr:nth-child(odd) td{ background:#F9F6F2; }

/* Note */
.anote{ margin:12px 20px 0; padding:12px 14px; border:1px solid var(--line); border-radius:10px; background: var(--m-cream); color:#0f172a; font:13px/1.5 ui-sans-serif; }

/* Footer */
.cmx-modal__footer{
  display:flex; gap:10px; justify-content:flex-end; padding:14px 18px 16px;
  background: linear-gradient(180deg, #fff, color-mix(in srgb, var(--m-cream) 60%, #fff));
  border-bottom-left-radius: var(--radius); border-bottom-right-radius: var(--radius);
}
.cmx-btn{ display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border-radius:12px; border:1px solid var(--line); background:#ffffff; color:var(--m-ink); cursor:pointer; transition: transform .12s ease, box-shadow .12s ease, background-color .12s ease; font:500 14px/1 ui-sans-serif; box-shadow: 0 3px 14px rgba(0,0,0,.08); }
.cmx-btn:hover{ transform: translateY(-1px); box-shadow: 0 12px 24px rgba(0,0,0,.12); }
.cmx-btn svg{ width:18px; height:18px; }
.cmx-btn--primary{ background: var(--m-navy); border-color: var(--m-navy); color:#fff; }
.cmx-btn--primary:hover{ background: color-mix(in srgb, var(--m-navy) 92%, #ffffff); }
.cmx-btn--ghost{ background:#fff; border-color: var(--line); color: var(--m-navy); }

/* Responsive */
@media (max-width: 620px){
  .cmx-modal__dialog{ max-width: calc(100% - 20px); }
  .ameta{ grid-template-columns:1fr; }
}

/* Print (iframe content handled separately) */
@media print{
  *{ -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}

/* Keep X above everything */
.cmx-modal__close{ z-index: 3; }
`;

  // ---------- Print-iframe CSS (A4) ----------
  const PRINT_CSS = `
*{ box-sizing:border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
@page{ size:A4; margin:16mm 14mm; }
body{ margin:0; font:14px/1.6 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; color:#030303; background:#fff; }
.cmx-print{ border:1px solid #D4C9BE; border-radius:10px; overflow:hidden; }
.cmx-print__header{ display:flex; align-items:center; justify-content:space-between; gap:12px;
  padding:16px 18px; border-bottom:1px solid #D4C9BE;
  background:linear-gradient(180deg, color-mix(in srgb, #123458 10%, #F1EFEC) 0%, #F1EFEC 100%); }
.cmx-print__title{ margin:0; font-size:18px; font-weight:800; }
.cmx-brandchip{ font-size:12px; font-weight:700; color:#123458;
  border:1px solid #D4C9BE; background:#FFFFFF; padding:6px 10px; border-radius:999px; }
.cmx-print__body{ padding:16px 18px 0; }
.cmx-row{ display:flex; border-bottom:1px dashed #EADFD2; padding:8px 0; }
.cmx-row:last-child{ border-bottom:none; }
.cmx-row .label{ width:200px; min-width:200px; max-width:200px; color:#3f4750; font-weight:700; padding-right:12px; }
.cmx-row .label::after{ content:": "; color:#7a8086; }
.cmx-row .value{ flex:1 1 auto; font-weight:700; word-break:break-word; }
`;

  // ---------- Utils ----------
  function $ (sel, ctx) { return (ctx || shadowRoot).querySelector(sel); }
  function $$ (sel, ctx) { return Array.from((ctx || shadowRoot).querySelectorAll(sel)); }
  function escapeHTML(str){
    return String(str)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
      .replace(/'/g,'&#39;');
  }
  function normAddress(v){
    return String(v ?? '')
      .replace(/\s+/g, ' ')
      .replace(/(?:,)?\s*\b\d{4,5}\b$/, '')
      .trim()
      .replace(/,\s*,/g, ', ')
      .replace(/,\s*$/, '');
  }
  function setAllDataF(field, value){
    $$(`[data-f="${field}"]`).forEach(node => { node.textContent = value ?? ''; });
  }
  function setById(id, value){
    const el = $(`#${id}`);
    if (el) el.textContent = value ?? '';
  }
  function syncAllFields(data){
    const addr = normAddress(data.address);
    setAllDataF('address', addr);
    setAllDataF('home',    data.home);
    setAllDataF('cell',    data.cell);
    setAllDataF('email',   data.email);

    setById('cmx-name',    data.name);
    setById('cmx-date',    data.date);
  }
  function buildPrintHTML(data){
    const addr = normAddress(data.address);
    return `<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Client Details</title>
<style>${PRINT_CSS}</style></head>
<body>
  <article class="cmx-print">
    <header class="cmx-print__header">
      <h1 class="cmx-print__title">Client Details</h1>
      <div class="cmx-brandchip">Banico Law Office</div>
    </header>
    <section class="cmx-print__body">
      <div class="cmx-row"><div class="label">Client Name</div><div class="value">${escapeHTML(data.name||'')}</div></div>
      <div class="cmx-row"><div class="label">Client Address</div><div class="value">${escapeHTML(addr||'')}</div></div>
      <div class="cmx-row"><div class="label">Home/Office Number</div><div class="value">${escapeHTML(data.home||'')}</div></div>
      <div class="cmx-row"><div class="label">Cellphone Number</div><div class="value">${escapeHTML(data.cell||'')}</div></div>
      <div class="cmx-row"><div class="label">Email Address</div><div class="value">${escapeHTML(data.email||'')}</div></div>
      <div class="cmx-row"><div class="label">Date Registered</div><div class="value">${escapeHTML(data.date||'')}</div></div>
    </section>
  </article>
</body></html>`;
  }

  // Print via hidden iframe (single fire)
  function printViaIframe(htmlString){
    const iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    iframe.setAttribute('aria-hidden', 'true');
    document.body.appendChild(iframe);

    let fired = false;
    const done = () => {
      if (fired) return;
      fired = true;
      try {
        const win = iframe.contentWindow;
        win.focus();
        win.print();
      } finally {
        setTimeout(() => iframe.remove(), 500);
      }
    };

    iframe.onload = done;
    const win = iframe.contentWindow;
    const doc = win.document;
    doc.open(); doc.write(htmlString); doc.close();

    const poll = setInterval(() => {
      if (fired) { clearInterval(poll); return; }
      if (win.document && win.document.readyState === 'complete') {
        clearInterval(poll);
        done();
      }
    }, 60);

    setTimeout(done, 3000);
  }

  // ---------- Wiring ----------
  function wireEvents() {
    const backdrop = $('.cmx-modal__backdrop');

    rootEl.addEventListener('click', (e) => {
      const closeBtn = e.target && e.target.closest ? e.target.closest('[data-close]') : null;
      if (closeBtn) { e.preventDefault(); close(); return; }
      if (e.target === backdrop) { close(); }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && rootEl.classList.contains('is-open')) close();
    });

    const printBtn = $('#cmx-print');
    if (printBtn) {
      printBtn.onclick = () => {
        if (!currentData) return;
        const html = buildPrintHTML(currentData);
        printViaIframe(html);
      };
    }

    const pdfBtn = $('#cmx-pdf');
    if (pdfBtn) {
      pdfBtn.onclick = () => {
        if (!currentData) return;
        const form = document.createElement('form');
        form.method = 'POST'; form.action = pdfEndpoint; form.target = '_blank';
        Object.entries(currentData).forEach(([k,v]) => {
          const input = document.createElement('input');
          input.type = 'hidden'; input.name = k; input.value = v ?? '';
          form.appendChild(input);
        });
        document.body.appendChild(form); form.submit(); form.remove();
      };
    }
  }

  // ---------- Public API ----------
  CMX.init = function init(opts = {}) {
    if (_initialized) return; // prevent duplicates
    _initialized = true;

    const hostSelector = opts.hostSelector || '#cmx-modal-host';
    const host = document.querySelector(hostSelector);
    if (!host) { console.error('[CMX] host not found:', hostSelector); return; }
    pdfEndpoint = opts.pdfEndpoint || pdfEndpoint;

    // Create Shadow Root & inject HTML+CSS
    shadowRoot = host.attachShadow({ mode: 'open' });
    shadowRoot.innerHTML = `<style>${MODAL_CSS}</style>${MODAL_HTML}`;

    rootEl = (shadowRoot || document).querySelector('#cmx-modal');
    wireEvents();
  };

  CMX.open = function open(data) {
    if (!rootEl) { console.error('[CMX] modal not initialized yet.'); return; }
    currentData = data || {};
    syncAllFields(currentData);
    rootEl.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    const closeBtn = (shadowRoot || document).querySelector('.cmx-modal__close');
    if (closeBtn) closeBtn.focus();
  };

  function close() {
    if (!rootEl) return;
    rootEl.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  CMX.close = close;
  global.CMX_ClientModal = CMX;
})(window);
