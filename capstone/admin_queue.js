/* =========================================================
   Admin Queue — Uses window.__QUEUE__ from PHP. On confirm,
   posts to update_appointment_status.php and then updates UI.
   ========================================================= */

const data = (Array.isArray(window.__QUEUE__) && window.__QUEUE__.length)
  ? window.__QUEUE__
  : []; // DB-backed; no mock

const amContainer = document.getElementById('am-groups');
const pmContainer = document.getElementById('pm-groups');

/* ---------- Status helpers ---------- */
function statusToPill(status) {
  // Text + class mapping that matches your CSS:
  // .status (default), .status.confirmed, .status.done, .status.cancel
  switch (status) {
    case 'Confirmed': return { text: 'CONFIRMED', cls: 'status confirmed' };
    case 'Completed': return { text: 'COMPLETED', cls: 'status done' };
    case 'Cancelled': return { text: 'CANCELLED', cls: 'status cancel' };
    case 'Pending':
    default:          return { text: 'PENDING',   cls: 'status' };
  }
}

function statusToCardClass(status) {
  // Card left-border accents: .card (default), .card.confirmed, .card.done, .card.cancel
  switch (status) {
    case 'Confirmed': return 'card confirmed';
    case 'Completed': return 'card done';
    case 'Cancelled': return 'card cancel';
    case 'Pending':
    default:          return 'card';
  }
}

function isActionable(status) {
  // Only Confirmed should be actionable per your requirement.
  return status === 'Confirmed';
}

/* ---------- Groups & Cards ---------- */
function createLawyerGroup(name, list){
  const wrap = document.createElement('div');
  wrap.className = 'lawyer-group';

  const head = document.createElement('div');
  head.className = 'lawyer-head';
  head.innerHTML = `
    <span class="lawyer-chip">
      <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2a5 5 0 00-5 5v1H5a3 3 0 00-3 3v6a5 5 0 005 5h10a5 5 0 005-5v-6a3 3 0 00-3-3h-2V7a5 5 0 00-5-5z"/>
      </svg>
      ${escapeHtml(name)}
    </span>
    <span class="lawyer-count">${list.length} client${list.length>1?'s':''}</span>
  `;
  wrap.appendChild(head);

  const grid = document.createElement('div');
  grid.className = 'cards';

  list.forEach(appt => grid.appendChild(createCard(appt, name)));
  wrap.appendChild(grid);
  return wrap;
}

function createCard(appt, lawyerName){
  const status = String(appt.status || '').trim() || 'Pending';
  const pill = statusToPill(status);
  const cardCls = statusToCardClass(status);

  const el = document.createElement('article');
  el.className = cardCls;
  el.dataset.id = appt.id;

  // Status pill
  const statusEl = document.createElement('span');
  statusEl.className = pill.cls;
  statusEl.textContent = pill.text;
  el.appendChild(statusEl);

  // Order: CLIENT -> CONTACT -> EMAIL -> HANDLING LAWYER
  el.innerHTML += `
    <div class="row"><div class="label">Client</div><div class="value"><a href="#">${escapeHtml(appt.name)}</a></div></div>
    <div class="row"><div class="label">Contact</div><div class="value">${escapeHtml(appt.phone || '—')}</div></div>
    <div class="row"><div class="label">Email</div><div class="value">${escapeHtml(appt.email || '—')}</div></div>
    <div class="row"><div class="label">Handling Lawyer</div><div class="value">${escapeHtml(lawyerName)}</div></div>

    <div class="note" id="note-${appt.id}"></div>
    <div class="actions">
      <button class="btn btn-complete" data-action="complete">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.2l-3.5-3.5L4 14.2l5 5 11-11-1.5-1.5z"/></svg>
        Complete
      </button>
      <button class="btn btn-cancel" data-action="cancel">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.3 5.71L12 12.01 5.7 5.7 4.29 7.11 10.6 13.4 4.3 19.7 5.71 21.11 12 14.82 18.29 21.11 19.7 19.7 13.41 13.41 19.7 7.12z"/></svg>
        Cancel
      </button>
    </div>
  `;

  const btnComplete = el.querySelector('[data-action="complete"]');
  const btnCancel = el.querySelector('[data-action="cancel"]');

  // Only allow actions for Confirmed
  if (!isActionable(status)) {
    btnComplete.setAttribute('disabled','');
    btnCancel.setAttribute('disabled','');
  } else {
    btnComplete.addEventListener('click', () => openModal('complete', appt, lawyerName));
    btnCancel.addEventListener('click', () => openModal('cancel', appt, lawyerName));
  }

  return el;
}

function render(){
  amContainer.innerHTML = '';
  pmContainer.innerHTML = '';

  data.forEach(group => {
    const am = (group.clients || []).filter(c => c.slot==='AM');
    const pm = (group.clients || []).filter(c => c.slot==='PM');
    amContainer.appendChild(createLawyerGroup(group.lawyer, am));
    pmContainer.appendChild(createLawyerGroup(group.lawyer, pm));
  });
}
render();

/* ==================== Modal Logic ==================== */
const modalEl = document.getElementById('decisionModal');
const modalMeta = document.getElementById('modal-meta');
const modalTitle = document.getElementById('modal-title');
const modalLabel = document.getElementById('modal-label');
const modalText = document.getElementById('modal-text');
const modalConfirm = document.getElementById('modal-confirm');
const modalBadge = document.getElementById('modal-badge');

let currentCtx = null;

function openModal(type, appt, lawyerName){
  currentCtx = { type, appt, lawyerName };

  const isComplete = type==='complete';
  modalTitle.textContent = isComplete ? 'Mark appointment as COMPLETED?' : 'Cancel this appointment?';
  // Keep a helpful order here too: Name — Contact • Email • Lawyer
  modalMeta.textContent = `${appt.name} — ${appt.phone} • ${appt.email} • ${lawyerName}`;
  modalLabel.textContent = isComplete ? 'Outcome / Notes (required):' : 'Reason for cancellation (required):';
  modalText.placeholder = isComplete ? 'e.g., Consultation completed, advised next steps...' : 'e.g., Client requested reschedule due to conflict...';
  modalText.value = '';

  modalBadge.innerHTML = (isComplete
    ? `<svg class="icon" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.2l-3.5-3.5L4 14.2l5 5 11-11-1.5-1.5z"/></svg> Complete`
    : `<svg class="icon" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 15h-2v-2h2zm0-4h-2V7h2z"/></svg> Cancel`
  );

  modalConfirm.textContent = isComplete ? 'Confirm Complete' : 'Confirm Cancel';

  modalEl.classList.add('show');
  modalEl.setAttribute('aria-hidden','false');
  modalText.focus();
}

function closeModal(){
  modalEl.classList.remove('show');
  modalEl.setAttribute('aria-hidden','true');
  currentCtx = null;
}

modalEl.addEventListener('click', (e)=>{
  if(e.target.matches('[data-close]')) closeModal();
});
window.addEventListener('keydown', (e)=>{
  if(e.key==='Escape' && modalEl.classList.contains('show')) closeModal();
});

/* === Commit to server === */
modalConfirm.addEventListener('click', async ()=>{
  if(!currentCtx) return;
  const txt = modalText.value.trim();
  if(!txt){
    modalText.focus();
    modalText.setCustomValidity('This field is required.');
    modalText.reportValidity();
    setTimeout(()=>modalText.setCustomValidity(''),1500);
    return;
  }

  const { type, appt } = currentCtx;

  const prev = modalConfirm.textContent;
  modalConfirm.textContent = 'Saving...';
  modalConfirm.setAttribute('disabled','');
  try{
    const res = await fetch('update_appointment_status.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        id: appt.id,
        action: type,      // "complete" | "cancel"
        notes: txt,
        csrf: window.__CSRF__
      })
    });
    const json = await res.json();
    if(!res.ok || !json.ok){
      throw new Error(json && json.error ? json.error : 'Request failed');
    }

    // Update UI only after server says OK
    const card = document.querySelector(`.card[data-id="${appt.id}"]`);
    const note = document.getElementById(`note-${appt.id}`);
    const status = card.querySelector('.status');
    const completeBtn = card.querySelector('[data-action="complete"]');
    const cancelBtn = card.querySelector('[data-action="cancel"]');

    if(type==='complete'){
      card.classList.remove('confirmed','cancel'); card.classList.add('done');
      status.classList.remove('confirmed','cancel'); status.classList.add('done');
      status.textContent = 'COMPLETED';
      note.textContent = `Outcome: ${txt}`;
    }else{
      card.classList.remove('confirmed','done'); card.classList.add('cancel');
      status.classList.remove('confirmed','done'); status.classList.add('cancel');
      status.textContent = 'CANCELLED';
      note.textContent = `Reason: ${txt}`;
    }
    completeBtn.setAttribute('disabled','');
    cancelBtn.setAttribute('disabled','');

    closeModal();
  }catch(err){
    alert('Unable to save: ' + err.message);
  }finally{
    modalConfirm.textContent = prev;
    modalConfirm.removeAttribute('disabled');
  }
});

/* ==================== Auto-refresh (every 15s) ==================== */
const REFRESH_MS = 15000;
setInterval(() => {
  const modalOpen = modalEl.classList.contains('show');
  if (!modalOpen) location.reload();
}, REFRESH_MS);

/* ==================== Utilities ==================== */
function escapeHtml(str){
  return String(str ?? '')
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'",'&#39;');
}
