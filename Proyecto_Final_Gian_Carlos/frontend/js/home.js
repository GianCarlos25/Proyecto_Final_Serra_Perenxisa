// Scroll por botones en el strip de categorías
(() => {
  const scroller = document.querySelector('[data-scroller]');
  const btnPrev = document.querySelector('[data-strip-prev]');
  const btnNext = document.querySelector('[data-strip-next]');
  if (!scroller) return;

  const step = () => Math.min(320, scroller.clientWidth * 0.8);
  btnPrev?.addEventListener('click', () => scroller.scrollBy({ left: -step(), behavior: 'smooth' }));
  btnNext?.addEventListener('click', () => scroller.scrollBy({ left: step(), behavior: 'smooth' }));

  // Drag to scroll (desktop)
  let isDown = false, startX = 0, startLeft = 0;
  scroller.addEventListener('pointerdown', e => { isDown = true; startX = e.clientX; startLeft = scroller.scrollLeft; scroller.setPointerCapture(e.pointerId); });
  scroller.addEventListener('pointermove', e => { if (!isDown) return; scroller.scrollLeft = startLeft - (e.clientX - startX); });
  const end = () => { isDown = false; };
  scroller.addEventListener('pointerup', end); scroller.addEventListener('pointercancel', end); scroller.addEventListener('pointerleave', end);

  // Lazy hover lift on cards/tiles solo con teclado para accesibilidad
  const liftables = document.querySelectorAll('.card, .tile');
  liftables.forEach(el => {
    el.addEventListener('focusin', () => el.classList.add('focus'));
    el.addEventListener('focusout', () => el.classList.remove('focus'));
  });
})();

document.querySelectorAll('.chip__img[data-icon]').forEach(el => {
  const url = el.getAttribute('data-icon');
  // importante: url(...) con comillas
  el.style.setProperty('--icon', `url("${url}")`);
});
