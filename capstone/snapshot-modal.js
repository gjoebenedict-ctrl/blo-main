// Activity Snapshot Modal with fetch + inline fallback
const SnapshotModal = (() => {
  const TEMPLATE_URL = 'snapshot-modal.html';

  const FALLBACK_TEMPLATE = `
<div class="snap-modal" id="snapshotModal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="snap-title">
  <div class="snap-modal__backdrop" data-close></div>
  <div class="snap-modal__dialog" role="document">
    <header class="snap-modal__header">
      <div class="snap-modal__title">
        <span class="snap-modal__icon"><i class="fa-solid fa-chart-column"></i></span>
        <div>
          <h4 id="snap-title">Activity Snapshot — Details</h4>
          <div class="snap-modal__sub">Deeper view of metrics, trends, and workload</div>
        </div>
      </div>
      <button class="snap-modal__close" aria-label="Close" data-close>
        <i class="fa-solid fa-xmark"></i>
      </button>
    </header>

    <div class="snap-modal__body">
      <section class="detail-card">
        <h5 class="section-title"><i class="fa-solid fa-gauge-high"></i> KPI overview</h5>
        <div class="kpi-grid">
          <div class="kpi-item ring" style="--pct:82">
            <div class="ring-gfx"><span class="ring-num">82%</span></div>
            <div class="ring-text"><div class="kpi-label strong">Completion rate</div><div class="kpi-sub">+5% vs last week</div></div>
          </div>
          <div class="kpi-item"><div class="kpi-value">6.5%</div><div class="kpi-label">No-show rate</div><div class="kpi-sub">High Tue/Fri afternoons</div></div>
          <div class="kpi-item ring" style="--pct:38">
            <div class="ring-gfx"><span class="ring-num">38%</span></div>
            <div class="ring-text"><div class="kpi-label strong">Same/next-day capacity</div><div class="kpi-sub">11 open of 29 slots</div></div>
          </div>
          <div class="kpi-item"><div class="kpi-value">3.2d</div><div class="kpi-label">Avg. lead time</div><div class="kpi-sub">booking → visit</div></div>
        </div>
      </section>

      <section class="detail-card">
        <h5 class="section-title"><i class="fa-solid fa-clock"></i> Time-of-day mix</h5>
        <div class="hbar"><span class="am" style="width:58%">AM 58%</span><span class="pm" style="width:42%">PM 42%</span></div>
        <table class="snap-table mt">
          <thead><tr><th>Window</th><th class="num">Share</th><th>Notes</th></tr></thead>
          <tbody>
            <tr><td>Morning (08:00–12:00)</td><td class="num">58%</td><td>Peak between 9–11 AM</td></tr>
            <tr><td>Afternoon (13:00–17:00)</td><td class="num">42%</td><td>Higher no-show risk Fri 2–4 PM</td></tr>
          </tbody>
        </table>
      </section>

      <section class="detail-card">
        <h5 class="section-title"><i class="fa-solid fa-clipboard-check"></i> Outcomes</h5>
        <div class="stacked multi" aria-label="Outcome distribution">
          <span class="ok" style="width:64%"></span>
          <span class="pend" style="width:24%"></span>
          <span class="cancel" style="width:12%"></span>
        </div>
        <ul class="legend">
          <li><span class="sw ok"></span> Completed 64%</li>
          <li><span class="sw pe"></span> Pending 24%</li>
          <li><span class="sw ca"></span> Cancelled 12%</li>
        </ul>
      </section>

      <section class="detail-card">
        <h5 class="section-title"><i class="fa-solid fa-chart-line"></i> Last 7 days — daily totals</h5>
        <div class="bar7">
          <div class="bar" data-d="Mon" style="--okv:43;--cancelv:7;"><div class="seg cancel">1</div><div class="seg ok">6</div></div>
          <div class="bar" data-d="Tue" style="--okv:57;--cancelv:14;"><div class="seg cancel">2</div><div class="seg ok">8</div></div>
          <div class="bar" data-d="Wed" style="--okv:36;--cancelv:7;"><div class="seg cancel">1</div><div class="seg ok">5</div></div>
          <div class="bar" data-d="Thu" style="--okv:71;--cancelv:21;"><div class="seg cancel">3</div><div class="seg ok">10</div></div>
          <div class="bar" data-d="Fri" style="--okv:57;--cancelv:14;"><div class="seg cancel">2</div><div class="seg ok">8</div></div>
          <div class="bar" data-d="Sat" style="--okv:50;--cancelv:7;"><div class="seg cancel">1</div><div class="seg ok">7</div></div>
          <div class="bar" data-d="Sun" style="--okv:86;--cancelv:14;"><div class="seg cancel">2</div><div class="seg ok">12</div></div>
        </div>
      </section>

      <section class="detail-card">
        <h5 class="section-title"><i class="fa-solid fa-scale-balanced"></i> Attorney workload</h5>
        <table class="snap-table">
          <colgroup><col style="width:42%"><col style="width:14%"><col style="width:22%"><col style="width:22%"></colgroup>
          <thead><tr><th>Attorney</th><th class="num">Appts</th><th class="num">Complete</th><th class="num">Cancelled</th></tr></thead>
          <tbody>
            <tr><td class="name">J. Doe</td><td class="num">18</td><td class="num">89%</td><td class="num">6%</td></tr>
            <tr><td class="name">M. Reyes</td><td class="num">15</td><td class="num">81%</td><td class="num">9%</td></tr>
            <tr><td class="name">C. Santos</td><td class="num">12</td><td class="num">76%</td><td class="num">14%</td></tr>
          </tbody>
        </table>
      </section>
    </div>
  </div>
</div>`.trim();

  let $root = null;
  let lastTrigger = null;
  const qs = (sel) => $root?.querySelector(sel);

  function wireBaseHandlers(){
    $root.addEventListener('click', (e)=>{
      if (e.target.hasAttribute('data-close') || e.target.closest('[data-close]') || e.target === qs('.snap-modal__backdrop')) {
        close();
      }
    });
    document.addEventListener('keydown', (e)=>{
      if ($root.classList.contains('is-open') && e.key === 'Escape') close();
    });
  }

  function inject(html){
    const wrap = document.createElement('div');
    wrap.innerHTML = html.trim();
    $root = wrap.firstElementChild;
    document.body.appendChild($root);
    wireBaseHandlers();
  }

  async function init(){
    if($root) return;
    try{
      const res = await fetch(TEMPLATE_URL, { cache:'no-cache' });
      if(!res.ok) throw new Error(`HTTP ${res.status}`);
      const html = await res.text();
      inject(html);
    }catch(err){
      console.warn('[SnapshotModal] fetch failed, using inline template:', err);
      inject(FALLBACK_TEMPLATE);
    }
  }

  function open(){
    if(!$root) return;
    $root.classList.add('is-open');
    $root.setAttribute('aria-hidden','false');
    document.documentElement.style.overflow = 'hidden';
    qs('.snap-modal__close')?.focus();
  }

  function close(){
    if(!$root) return;
    $root.classList.remove('is-open');
    $root.setAttribute('aria-hidden','true');
    document.documentElement.style.overflow = '';
    if(lastTrigger) lastTrigger.focus();
  }

  function attach(selector = '.btn-snapshot'){
    document.querySelectorAll(selector).forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        lastTrigger = e.currentTarget;
        open();
      });
    });
  }

  return { init, open, close, attach };
})();
