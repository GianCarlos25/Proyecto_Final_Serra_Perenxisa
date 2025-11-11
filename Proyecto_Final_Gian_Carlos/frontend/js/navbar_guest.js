(function () {
  const ready = (fn) =>
    (document.readyState !== 'loading')
      ? fn()
      : document.addEventListener('DOMContentLoaded', fn);

  ready(() => {
    // ===== Sheet / menú móvil =====
    const sheet   = document.getElementById('ge-sheet');
    const openBtn = document.getElementById('ge-open');   // <-- ID correcto
    const closeBg = document.getElementById('ge-close');  // <-- ID correcto
    const closeX  = document.getElementById('ge-closeX'); // <-- ID correcto

    const setOpen = (v) => {
      if (!sheet) return;
      sheet.dataset.open = v ? 'true' : 'false';
      sheet.setAttribute('aria-hidden', v ? 'false' : 'true');
      openBtn?.setAttribute('aria-expanded', v ? 'true' : 'false');
      document.body.classList.toggle('lock', !!v);
    };
    const toggle = () => setOpen(!(sheet?.dataset.open === 'true'));

    openBtn?.addEventListener('click', (e) => { e.preventDefault(); toggle(); });
    closeBg?.addEventListener('click', () => setOpen(false));
    closeX?.addEventListener('click', () => setOpen(false));
    window.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });

    // ===== Buscar (desktop) =====
    const form = document.getElementById('ge-navSearchForm');
    const cat  = document.getElementById('ge-navCat');
    const q    = document.getElementById('ge-navQ');
    form?.addEventListener('submit', (e) => {
      e.preventDefault();
      const params = new URLSearchParams({
        q: (q?.value || '').trim(),
        cat: cat?.value || 'Todo',
      });
      window.location.href = `/frontend/php/search.php?${params.toString()}`;
    });

    // ===== Buscar (móvil) =====
    const catM       = document.getElementById('ge-navCatM');
    const qM         = document.getElementById('ge-navQM');
    const searchBtnM = document.getElementById('ge-navSearchBtnM');
    searchBtnM?.addEventListener('click', () => {
      const params = new URLSearchParams({
        q: (qM?.value || '').trim(),
        cat: catM?.value || 'Todo',
      });
      setOpen(false);
      window.location.href = `/frontend/php/search.php?${params.toString()}`;
    });

    // ===== Publicar → login con redirect =====
    function wirePost(btn) {
      if (!btn) return;
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const login = btn.dataset.login || '/frontend/php/login.php';
        const next  = encodeURIComponent('/frontend/php/post_new.php');
        window.location.href = `${login}?next=${next}`;
      });
    }
    wirePost(document.getElementById('ge-postBtn'));
    wirePost(document.getElementById('ge-postBtnM'));

    // ===== Cambiar ubicación (demo) =====
    document.getElementById('ge-changeLocation')
      ?.addEventListener('click', (e) => {
        e.preventDefault();
        alert('Demo: aquí abres el selector de ubicación.');
      });
  });
})();
