/* =============== Utilities =============== */
function autosize(el){ el.style.height='auto'; el.style.height = el.scrollHeight + 'px'; }
function wireAutosize(selector){
  document.querySelectorAll(selector).forEach((ta)=>{
    autosize(ta);
    ta.addEventListener('input', ()=>autosize(ta));
  });
}

document.addEventListener('DOMContentLoaded', () => {
  // autosize textareas
  wireAutosize('#wsua-form textarea, #pa-form textarea, #news-form textarea');

  /* =============== WSUA =============== */
  (function(){
    const form   = document.getElementById('wsua-form');
    if(!form) return;
    const clear  = document.getElementById('wsua-clear');
    const insert = document.getElementById('wsua-insert');

    const title = form.querySelector('[name="content_title"]');
    const desc  = form.querySelector('[name="content_description"]');
    const sub   = form.querySelector('[name="content_subdesc"], [name="content_subdec"]'); // either spelling

    insert?.addEventListener('click', (e)=>{
      if (title && !title.value.trim()) { e.preventDefault(); title.focus(); return; }
      // allow normal POST submit
    });

    clear?.addEventListener('click', (e)=>{
      e.preventDefault();
      if (title) title.value = '';
      if (desc)  { desc.value = ''; autosize(desc); }
      if (sub)   { sub.value  = ''; autosize(sub); }
      title?.focus();
    });
  })();

  /* =============== PRACTICE AREAS (with image preview) =============== */
  (function(){
    const form    = document.getElementById('pa-form');
    if(!form) return;

    const choose  = document.getElementById('pa-choose');   // <label> button (also clicks file)
    let   fileInp = document.getElementById('pa-file');      // <input type="file" name="practice_image">
    const preview = document.getElementById('pa-preview');
    const insert  = document.getElementById('pa-insert');
    const clear   = document.getElementById('pa-clear');

    const title = form.querySelector('[name="practice_title"]');
    const desc  = form.querySelector('[name="practice_description"]');
    const alt   = form.querySelector('[name="practice_alt_text"]');

    function setPreview(src){
      if(!preview) return;
      preview.innerHTML = src
        ? `<img src="${src}" alt="Preview" style="width:100%;height:100%;object-fit:cover;display:block;">`
        : `<span><i class="fa-regular fa-image"></i>&nbsp;Preview</span>`;
    }

    function bindFile(){
      if(!fileInp) return;
      fileInp.addEventListener('change', (e)=>{
        const f = e.target.files?.[0];
        if(!f){ setPreview(null); return; }
        if(!/^image\//i.test(f.type)){
          alert('Please choose an image file.');
          e.target.value = '';
          setPreview(null);
          return;
        }
        const reader = new FileReader();
        reader.onload = ()=> setPreview(reader.result);
        reader.readAsDataURL(f);
      });
    }

    // label acts like a button (safeguard if it's a <button> in future)
    choose?.addEventListener('click', (e)=>{ /* label already triggers input; keep as noop */ });

    bindFile();

    insert?.addEventListener('click', (e)=>{
      if (title && !title.value.trim()) { e.preventDefault(); title.focus(); return; }
      // allow normal form submit (multipart)
    });

    clear?.addEventListener('click', (e)=>{
      e.preventDefault();
      if (title) title.value = '';
      if (desc)  { desc.value  = ''; autosize(desc); }
      if (alt)   alt.value   = '';
      if (fileInp) fileInp.value = '';
      setPreview(null);
      title?.focus();
    });
  })();

  /* =============== NEWS & UPDATES =============== */
  (function(){
    const form   = document.getElementById('news-form');
    if(!form) return;
    const insert = document.getElementById('news-insert');
    const clear  = document.getElementById('news-clear');

    const title = form.querySelector('[name="news_title"]');
    const desc  = form.querySelector('[name="news_description"]');

    insert?.addEventListener('click', (e)=>{
      if (title && !title.value.trim()) { e.preventDefault(); title.focus(); return; }
      // normal POST; PHP sets date = NOW()
    });

    clear?.addEventListener('click', (e)=>{
      e.preventDefault();
      if (title) title.value = '';
      if (desc)  { desc.value  = ''; autosize(desc); }
      title?.focus();
    });
  })();

  /* =============== Confirm delete =============== */
  document.querySelectorAll('a[href*="delete_wsua"], a[href*="delete_practice"], a[href*="delete_news"]').forEach(a=>{
    a.addEventListener('click', (e)=>{
      if(!confirm('Delete this item?')) e.preventDefault();
    });
  });
});
