// FILE: apptrial.js
// Always-clickable Confirm; validation happens on click; attorney is optional (backend auto-assign)
document.addEventListener('DOMContentLoaded', () => {
  const monthYear = document.getElementById('month-year');
  const daysContainer = document.getElementById('days');
  const prevBtn = document.getElementById('prev');
  const nextBtn = document.getElementById('next');

  const selectedDateEl = document.getElementById('selected-date');
  const slotBtns = Array.from(document.querySelectorAll('.slot'));
  const amNote = document.getElementById('am-available-slots');
  const pmNote = document.getElementById('pm-available-slots');

  // 🔧 More-forgiving selector for the attorney dropdown
  const attorneySelect =
    document.querySelector('#attorney, select[name="attorney_id"], select[data-role="attorney"]');

  const attorneyWrap =
    document.getElementById('attorney-container') ||
    (attorneySelect ? attorneySelect.closest('.field') : null);

  const fallbackAttorney = (document.getElementById('fallback-attorney')?.value || '').trim();

  const desc       = document.getElementById('desc');
  const agree      = document.getElementById('agree');
  const matterSel  = document.getElementById('matter');
  const repSel     = document.getElementById('rep');

  const confirmBtn = document.getElementById('confirm');
  const toast      = document.getElementById('toast');

  // ✅ If came from lawyer profile, pre-select and hide dropdown
  if (fallbackAttorney) {
    if (attorneySelect) attorneySelect.value = fallbackAttorney;
    if (attorneyWrap) attorneyWrap.style.display = 'none';
  }

  // ✅ Make Confirm always clickable (avoid CSS that blocks [disabled])
  try {
    confirmBtn.removeAttribute('disabled');
    confirmBtn.setAttribute('aria-disabled', 'true'); // we’ll toggle this instead of disabled
    confirmBtn.style.pointerEvents = 'auto';
  } catch (_) {}

  const CLOSED = (window.BUSINESS_CLOSED || {weekdays:[], holidays:[]});
  const closedWeekdays = new Set(CLOSED.weekdays || []);
  const closedHolidays = new Set((CLOSED.holidays || []).map(String));

  function fmtYmd(d){
    const y = d.getFullYear();
    const m = String(d.getMonth()+1).padStart(2,'0');
    const day = String(d.getDate()).padStart(2,'0');
    return `${y}-${m}-${day}`;
  }
  function isClosedDate(d){
    return closedWeekdays.has(d.getDay()) || closedHolidays.has(fmtYmd(d));
  }

  let current = new Date();
  let chosenDate = null;
  let chosenTime = '';

  function showToast(msg){
    toast.textContent = msg;
    toast.classList.add('show');
    setTimeout(()=>toast.classList.remove('show'), 1800);
  }

  function nonWsLen(str){
    return (String(str).match(/[^\s]/g) || []).length;
  }

  // 🔄 Visual state only (no disabling)
  function setConfirmState(){
    const ready = !!(chosenDate && chosenTime && agree.checked && nonWsLen(desc.value) >= 20);
    confirmBtn.classList.toggle('enabled', ready);
    confirmBtn.setAttribute('aria-disabled', String(!ready));
    confirmBtn.dataset.ready = ready ? '1' : '0';
  }

  function buildCell(content, classes=[]){
    const d = document.createElement('div');
    d.textContent = content;
    d.className = ['day-cell', ...classes].join(' ');
    return d;
  }

  function render(date){
    const y = date.getFullYear();
    const m = date.getMonth();
    const first = new Date(y, m, 1);
    const last  = new Date(y, m+1, 0);
    const today = new Date(); today.setHours(0,0,0,0);

    monthYear.textContent = `${date.toLocaleString('default',{month:'long'})} ${y}`;
    daysContainer.innerHTML = '';

    // pads before day 1
    for (let i=0; i<first.getDay(); i++) daysContainer.appendChild(buildCell(''));

    for (let d=1; d<=last.getDate(); d++){
      const cellDate = new Date(y, m, d);
      const full = fmtYmd(cellDate);
      const cell = buildCell(d);

      const past = cellDate < today;
      const closed = isClosedDate(cellDate);

      if (past) {
        cell.classList.add('past');
      } else if (closed) {
        cell.classList.add('closed');
      } else {
        cell.addEventListener('click', () => handlePickDate(full, cell));
      }
      daysContainer.appendChild(cell);
    }
  }

  // 🔁 Single function to fetch + render AM/PM availability
  function refreshAvailability(fullDate){
    if (!fullDate) return;

    // reset slots while loading
    chosenTime = '';
    slotBtns.forEach(b => { b.classList.remove('active'); b.disabled = true; });
    amNote.textContent = '…';
    pmNote.textContent = '…';
    setConfirmState();

    const params = new URLSearchParams({ date: fullDate });
    const attId  = (attorneySelect?.value || fallbackAttorney || '').trim();
    if (attId) params.set('attorney_id', attId);

    fetch(`check_availability.php?${params.toString()}`)
      .then(r => r.json())
      .then(data => {
        const now = new Date();
        const sel = new Date(`${fullDate}T00:00:00`);
        const isToday = now.toDateString() === sel.toDateString();
        const hr = now.getHours();

        const cap = Number(data.capacity || 3);
        const capAM = Math.max(0, cap - Number(data['AM'] || 0));
        const capPM = Math.max(0, cap - Number(data['PM'] || 0));
        amNote.textContent = `Available: ${capAM}`;
        pmNote.textContent = `Available: ${capPM}`;

        slotBtns.forEach(btn=>{
          const slot = btn.dataset.time;
          let available = false;
          if (slot === 'AM') available = capAM > 0 && (!isToday || hr < 10);
          if (slot === 'PM') available = capPM > 0 && (!isToday || hr < 17);
          btn.disabled = !available;
        });

        if ((capAM + capPM) === 0) showToast('No slots left for this date.');
      })
      .catch(()=> {
        amNote.textContent = pmNote.textContent = '—';
        showToast('Could not load availability.');
      });
  }

  function handlePickDate(fullDate, cellEl){
    const d = new Date(`${fullDate}T00:00:00`);
    if (isClosedDate(d)) return;

    chosenDate = fullDate;

    document.querySelectorAll('.day-cell').forEach(c=>c.classList.remove('selected'));
    cellEl.classList.add('selected');

    selectedDateEl.textContent = new Date(fullDate)
      .toLocaleDateString(undefined,{weekday:'long', month:'long', day:'numeric', year:'numeric'});

    // 🔁 Fetch availability for the selected date (includes attorney_id if set)
    refreshAvailability(fullDate);
  }

  // time slot click
  slotBtns.forEach(btn=>{
    btn.addEventListener('click', ()=>{
      if (btn.disabled) return;
      slotBtns.forEach(b=>b.classList.remove('active'));
      btn.classList.add('active');
      chosenTime = btn.dataset.time;
      setConfirmState();
    });
  });

  // confirm submit — validate on click (button is always clickable)
  let submitting = false;
  confirmBtn.addEventListener('click', () => {
    if (submitting) return;

    const problems = [];
    if (!chosenDate) problems.push('Select a date.');
    if (!chosenTime) problems.push('Pick AM or PM.');
    if (nonWsLen(desc.value) < 20) problems.push('Describe your concern (min 20 chars).');
    if (!agree.checked) problems.push('Agree to the Terms & Privacy.');

    if (problems.length) {
      showToast(problems[0]);
      setConfirmState();
      return;
    }

    const fd = new FormData();
    fd.append('date', chosenDate);
    fd.append('time_slot', chosenTime);
    // even if empty, backend will auto-assign
    fd.append('attorney_id', attorneySelect?.value || fallbackAttorney || '');
    fd.append('category',       matterSel?.value || '');
    fd.append('representation', repSel?.value || '');
    fd.append('concerns',       desc.value);

    submitting = true;
    const oldText = confirmBtn.textContent;
    confirmBtn.textContent = 'Submitting…';
    confirmBtn.setAttribute('aria-disabled','true');

    fetch('sendconfirmation.php', { method:'POST', body: fd })
      .then(r => r.text())
      .then(txt => {
        if (txt.trim() === 'success') {
          window.location.href = 'confirmpage.php';
        } else {
          showToast(txt || 'Submission error');
        }
      })
      .catch(() => showToast('Network error'))
      .finally(() => {
        submitting = false;
        confirmBtn.textContent = oldText;
        setConfirmState();
      });
  });

  // inputs affect enable-state (visual only)
  [desc, agree, attorneySelect, matterSel, repSel].forEach(el => {
    if (!el) return;
    el.addEventListener('input', setConfirmState);
    el.addEventListener('change', setConfirmState);
  });

  // 🔁 If attorney changes, re-check availability for the same chosen date
  attorneySelect?.addEventListener('change', () => {
    if (chosenDate) refreshAvailability(chosenDate);
  });

  // nav
  prevBtn.addEventListener('click', () => { current.setMonth(current.getMonth()-1); render(current); });
  nextBtn.addEventListener('click', () => { current.setMonth(current.getMonth()+1); render(current); });

  render(current);
  setConfirmState();
});
