// Appointment Modal with fetch + inline fallback (works with file://)
const AppointmentModal = (() => {
  const TEMPLATE_URL = 'appointment-modal.html';

  // Inline fallback template (now includes a small footer with a Print button)
  const FALLBACK_TEMPLATE = `
<div class="appt-modal" id="appointmentModal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="appt-modal-title">
  <div class="appt-modal__backdrop" data-close></div>
  <div class="appt-modal__dialog" role="document">
    <header class="appt-modal__header">
      <div class="appt-modal__title">
        <span class="appt-modal__icon"><i class="fa-regular fa-calendar"></i></span>
        <div>
          <h4 id="appt-modal-title">Appointment Details</h4>
          <div class="appt-modal__sub" id="appt-modal-sub">—</div>
        </div>
      </div>
      <div class="appt-modal__header-right">
        <span id="appt-modal-status" class="status-pill">Status</span>
        <button class="appt-modal__close" aria-label="Close" data-close>
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    </header>

    <div class="appt-modal__meta">
      <div class="meta-chip"><i class="fa-regular fa-calendar"></i><span id="meta-date">—</span></div>
      <div class="meta-chip"><i class="fa-regular fa-clock"></i><span id="meta-time">—</span></div>
      <div class="meta-chip"><i class="fa-solid fa-scale-balanced"></i><span id="meta-lawyer">—</span></div>
    </div>

    <div class="appt-modal__body">
      <section class="detail-block">
        <h5 class="block-title"><i class="fa-regular fa-user"></i> Client</h5>
        <div class="kv-grid">
          <div><span class="kv-label">Name</span><span class="kv-value" id="client-name">—</span></div>
          <div><span class="kv-label">Address</span><span class="kv-value" id="client-address">—</span></div>
          <div><span class="kv-label">Email</span><span class="kv-value"><a href="#" id="client-email">—</a></span></div>
          <div><span class="kv-label">Mobile</span><span class="kv-value"><a href="#" id="client-phone">—</a></span></div>
        </div>
      </section>

      <section class="detail-block">
        <h5 class="block-title"><i class="fa-solid fa-scale-balanced"></i> Handling Lawyer</h5>
        <div class="kv-grid">
          <div><span class="kv-label">Name</span><span class="kv-value" id="lawyer-name">—</span></div>
          <div><span class="kv-label">Email</span><span class="kv-value"><a href="#" id="lawyer-email">—</a></span></div>
          <div><span class="kv-label">Mobile</span><span class="kv-value"><a href="#" id="lawyer-phone">—</a></span></div>
        </div>
      </section>

      <section class="detail-block">
        <h5 class="block-title"><i class="fa-regular fa-clock"></i> Appointment</h5>
        <div class="kv-grid">
          <div><span class="kv-label">Date</span><span class="kv-value" id="appt-date">—</span></div>
          <div><span class="kv-label">Time</span><span class="kv-value" id="appt-time">—</span></div>
          <div class="kv-span-2">
            <span class="kv-label">Details</span>
            <span class="kv-value" id="appt-notes">—</span>
          </div>
        </div>
      </section>
    </div>

    <div class="appt-modal__footer">
      <button id="apptSavePdfBtn" class="btn"><i class="fa-solid fa-file-pdf"></i> Save as PDF</button>
      <button id="apptPrintBtn" class="btn btn-ghost"><i class="fa-solid fa-print"></i> Print</button>
    </div>
  </div>
</div>`.trim();

  let $root = null;
  let lastTrigger = null;
  const qs = (sel) => $root.querySelector(sel);

  function formatDate(iso){
    const d = iso ? new Date(iso) : null;
    return d && !isNaN(d) ? d.toLocaleDateString(undefined, { year:'numeric', month:'long', day:'numeric' }) : (iso || '—');
  }
  function setHref(el, val, scheme){
    if(!el) return;
    if(!val || val === '—'){ el.textContent='—'; el.removeAttribute('href'); return; }
    el.textContent = val;
    el.href = scheme ? `${scheme}:${val.replace(/\s+/g,'')}` : '#';
  }
  function setStatus(text){
    const pill = qs('#appt-modal-status');
    pill.textContent = text || '—';
    pill.className = 'status-pill';
    if(!text) return;
    const k = text.toLowerCase();
    if(k.includes('pending')) pill.classList.add('is-pending');
    else if(k.includes('cancel')) pill.classList.add('is-cancelled');
    else pill.classList.add('is-completed');
  }

  function wireBaseHandlers(){
    $root.addEventListener('click', (e)=>{
      if (e.target.hasAttribute('data-close') || e.target.closest('[data-close]') || e.target === qs('.appt-modal__backdrop')) {
        close();
      }
    });
    document.addEventListener('keydown', (e)=>{
      if ($root.classList.contains('is-open') && e.key === 'Escape') close();
    });
  }

  function wirePrintButton(){
    // Support both IDs (template uses #btn-print; fallback uses #apptPrintBtn)
    const printBtn = qs('#btn-print') || qs('#apptPrintBtn');
    if(!printBtn) return;
    printBtn.addEventListener('click', () => {
      document.body.setAttribute('data-print', 'appointment');
      window.print();
    });
  }

  function wirePdfButton(){
    // Support template (#btn-save-pdf) and fallback (#apptSavePdfBtn)
    const pdfBtn = qs('#btn-save-pdf') || qs('#apptSavePdfBtn');
    if(!pdfBtn) return;
    pdfBtn.addEventListener('click', () => {
      const apptId = $root?.dataset?.apptId;
      if (apptId) {
        // Route that should output an FPDF download for this appointment
        window.location.href = `generate_appointment_pdf.php?id=${encodeURIComponent(apptId)}`;
      } else {
        // Fallback: user can use browser Save as PDF
        document.body.setAttribute('data-print', 'appointment');
        window.print();
      }
    });
  }

  function ensurePrintFooter(){
    // If external template (appointment-modal.html) doesn't have a footer, create one
    if(!$root) return;
    if(!$root.querySelector('.appt-modal__footer')){
      const footer = document.createElement('div');
      footer.className = 'appt-modal__footer';
      footer.innerHTML = `
        <button id="apptSavePdfBtn" class="btn"><i class="fa-solid fa-file-pdf"></i> Save as PDF</button>
        <button id="apptPrintBtn" class="btn btn-ghost"><i class="fa-solid fa-print"></i> Print</button>
      `;
      $root.querySelector('.appt-modal__dialog')?.appendChild(footer);
    }
  }

  function open(data = {}){
    if(!$root) return;

    // header/meta
    qs('#appt-modal-sub').textContent = `${data.client || ''}${data.ampm ? ' • ' + data.ampm : ''}`.trim() || '—';
    setStatus(data.status);
    qs('#meta-date').textContent = formatDate(data.date);
    qs('#meta-time').textContent = data.ampm || '—';
    qs('#meta-lawyer').textContent = data.lawyer || '—';

    // client
    qs('#client-name').textContent = data.client || '—';
    qs('#client-address').textContent = data.clientAddress || '—';
    setHref(qs('#client-email'), data.clientEmail, 'mailto');
    setHref(qs('#client-phone'), data.clientPhone, 'tel');

    // lawyer
    qs('#lawyer-name').textContent = data.lawyer || '—';
    setHref(qs('#lawyer-email'), data.lawyerEmail, 'mailto');
    setHref(qs('#lawyer-phone'), data.lawyerPhone, 'tel');

    // appt
    qs('#appt-date').textContent = formatDate(data.date);
    qs('#appt-time').textContent = data.ampm || '—';
    qs('#appt-notes').textContent = data.notes || '—';

    // keep the current appointment id (if provided) for PDF route
    if (data.id) $root.dataset.apptId = String(data.id);

    // open
    $root.classList.add('is-open');
    $root.setAttribute('aria-hidden','false');
    document.documentElement.style.overflow = 'hidden';
    qs('.appt-modal__close')?.focus();
  }

  function close(){
    if(!$root) return;
    $root.classList.remove('is-open');
    $root.setAttribute('aria-hidden','true');
    document.documentElement.style.overflow = '';
    if(lastTrigger) lastTrigger.focus();
  }

  function inject(html){
    const wrap = document.createElement('div');
    wrap.innerHTML = html.trim();
    $root = wrap.firstElementChild;
    document.body.appendChild($root);
    wireBaseHandlers();
    ensurePrintFooter();
    wirePrintButton();
    wirePdfButton();
  }

  async function init(){
    if($root) return;
    try {
      const res = await fetch(TEMPLATE_URL, { cache:'no-cache' });
      if(!res.ok) throw new Error(`HTTP ${res.status}`);
      const html = await res.text();
      inject(html);
    } catch (err) {
      console.warn('[AppointmentModal] fetch failed, using inline template:', err);
      inject(FALLBACK_TEMPLATE);
    }
  }

  function attach(selector = '.btn-view'){
    document.querySelectorAll(selector).forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        lastTrigger = e.currentTarget;
        const d = e.currentTarget.dataset;
        open({
          id: d.id,
          status:d.status,
          client:d.client, clientAddress:d.clientAddress,
          clientEmail:d.clientEmail, clientPhone:d.clientPhone,
          lawyer:d.lawyer, lawyerEmail:d.lawyerEmail, lawyerPhone:d.lawyerPhone,
          date:d.date, ampm:d.ampm, notes:d.notes
        });
      });
    });
  }

  // Clean up print flag after printing (works for both snapshot and appointment flows)
  window.addEventListener('afterprint', () => {
    document.body.removeAttribute('data-print');
  });

  return { init, attach, open, close };
})();
