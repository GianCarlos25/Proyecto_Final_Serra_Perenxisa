// Thumbs -> imagen principal
document.querySelectorAll('.thumb').forEach(btn => {
    btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-src');
        document.getElementById('imgMain').src = src;
        document.querySelectorAll('.thumb').forEach(t => t.classList.remove('is-active'));
        btn.classList.add('is-active');
    });
});

// Guardar (demo visual)
const btnFav = document.getElementById('btnFav');
if (btnFav) {
    btnFav.addEventListener('click', () => {
        const pressed = btnFav.getAttribute('aria-pressed') === 'true';
        btnFav.setAttribute('aria-pressed', String(!pressed));
        btnFav.textContent = (!pressed ? '❤ Guardado' : '❤ Guardar');
    });
}

// Compartir (usa Web Share si existe)
const btnShare = document.getElementById('btnShare');
if (btnShare && navigator.share) {
    btnShare.addEventListener('click', () => {
        navigator.share({
            title: document.querySelector('.title')?.textContent || 'Producto REUSEIT',
            url: window.location.href
        }).catch(() => { });
    });
}