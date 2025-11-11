(function () {
    const $ = (id) => document.getElementById(id);

    const form = $('rj-form');
    if (!form) return;

    const first = $('rj-first');
    const last = $('rj-last');
    const phone = $('rj-phone');
    const email = $('rj-email');
    const pwd = $('rj-password');

    const msgFirst = $('rj-first-msg');
    const msgLast = $('rj-last-msg');
    const msgPhone = $('rj-phone-msg');
    const msgEmail = $('rj-email-msg');
    const msgPwd = $('rj-password-msg');

    const wrapFirst = first.closest('.rj-input');
    const wrapLast = last.closest('.rj-input');
    const wrapPhone = phone.closest('.rj-input');
    const wrapEmail = email.closest('.rj-input');
    const wrapPwd = pwd.closest('.rj-input');

    const submit = $('rj-submit');
    const toggle = $('rj-toggle');

    // UX: no mostrar errores hasta blur/submit
    let touched = { first: false, last: false, phone: false, email: false, pwd: false };

    // helpers
    const trim = (el) => { const v = el.value.trim(); if (v !== el.value) el.value = v; return el.value; };
    const hasForbidden = (s) => /[<>"'`;&(){}]/.test(s);
    const hasSpace = (s) => /\s/.test(s);

    // reglas
    const nameRegex = /^[A-Za-zÀ-ÿ\u00f1\u00d1' -]{2,60}$/;
    const phoneRegex = /^\+?[0-9 ()\-]{7,20}$/;
    const emailRegex = /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/;
    const pwdRegex = /^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{}|:,.?/~]{6,72}$/;

    function setState(wrap, msgEl, { ok, msg }, show) {
        delete wrap.dataset.invalid;
        delete wrap.dataset.valid;
        msgEl.textContent = '';
        msgEl.removeAttribute('data-state');
        if (!show) return;
        if (!ok) { wrap.dataset.invalid = 'true'; msgEl.textContent = msg; }
        else { wrap.dataset.valid = 'true'; msgEl.setAttribute('data-state', 'ok'); }
    }

    function checkFirst() {
        const v = trim(first);
        if (!v) return { ok: false, msg: 'Introduce tu nombre.' };
        if (!nameRegex.test(v)) return { ok: false, msg: 'Solo letras, espacios, guiones o apóstrofes (2–60).' };
        return { ok: true, msg: '' };
    }
    function checkLast() {
        const v = trim(last);
        if (!v) return { ok: false, msg: 'Introduce tus apellidos.' };
        if (!nameRegex.test(v)) return { ok: false, msg: 'Solo letras, espacios, guiones o apóstrofes (2–60).' };
        return { ok: true, msg: '' };
    }
    function checkPhone() {
        const v = trim(phone);
        if (!v) return { ok: false, msg: 'Introduce tu teléfono.' };
        if (hasForbidden(v)) return { ok: false, msg: 'Caracteres no permitidos.' };
        if (!phoneRegex.test(v)) return { ok: false, msg: 'Formato de teléfono no válido.' };
        return { ok: true, msg: '' };
    }
    function checkEmail() {
        const v = trim(email);
        if (!v) return { ok: false, msg: 'Introduce tu correo.' };
        if (v.length > 254) return { ok: false, msg: 'El correo supera 254 caracteres.' };
        if (hasSpace(v)) return { ok: false, msg: 'El correo no puede llevar espacios.' };
        if (hasForbidden(v)) return { ok: false, msg: 'Caracteres no permitidos.' };
        if (!emailRegex.test(v)) return { ok: false, msg: 'Formato de correo no válido.' };
        return { ok: true, msg: '' };
    }
    function checkPwd() {
        const v = trim(pwd);
        if (!v) return { ok: false, msg: 'Introduce tu contraseña.' };
        if (hasSpace(v)) return { ok: false, msg: 'La contraseña no puede tener espacios.' };
        if (hasForbidden(v)) return { ok: false, msg: 'Caracteres no permitidos.' };
        if (!pwdRegex.test(v)) return { ok: false, msg: 'Usa 6–72 caracteres seguros.' };
        return { ok: true, msg: '' };
    }

    function validateAll({ showF, showL, showP, showE, showW } = {}) {
        const f = checkFirst(), l = checkLast(), p = checkPhone(), e = checkEmail(), w = checkPwd();
        setState(wrapFirst, msgFirst, f, !!showF);
        setState(wrapLast, msgLast, l, !!showL);
        setState(wrapPhone, msgPhone, p, !!showP);
        setState(wrapEmail, msgEmail, e, !!showE);
        setState(wrapPwd, msgPwd, w, !!showW);
        submit.disabled = !(f.ok && l.ok && p.ok && e.ok && w.ok);
        return !submit.disabled;
    }

    // input: solo habilita botón; errores cuando ya se “tocó”
    first.addEventListener('input', () => validateAll({ showF: touched.first }));
    last.addEventListener('input', () => validateAll({ showL: touched.last }));
    phone.addEventListener('input', () => validateAll({ showP: touched.phone }));
    email.addEventListener('input', () => validateAll({ showE: touched.email }));
    pwd.addEventListener('input', () => validateAll({ showW: touched.pwd }));

    // blur: muestra errores
    first.addEventListener('blur', () => { touched.first = true; validateAll({ showF: true }); });
    last.addEventListener('blur', () => { touched.last = true; validateAll({ showL: true }); });
    phone.addEventListener('blur', () => { touched.phone = true; validateAll({ showP: true }); });
    email.addEventListener('blur', () => { touched.email = true; validateAll({ showE: true }); });
    pwd.addEventListener('blur', () => { touched.pwd = true; validateAll({ showW: true }); });

    // toggle contraseña
    toggle?.addEventListener('click', () => {
        const isPwd = pwd.type === 'password';
        pwd.type = isPwd ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(isPwd));
        pwd.focus();
    });

    // submit: solo valida (la llamada a backend la añades luego)
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        touched = { first: true, last: true, phone: true, email: true, pwd: true };
        const ok = validateAll({ showF: true, showL: true, showP: true, showE: true, showW: true });
        if (!ok) return;
        // Ejemplo para conectar más adelante:
        // fetch('/auth/register', { method:'POST', headers:{'Content-Type':'application/json'},
        //   body: JSON.stringify({ first:first.value, last:last.value, phone:phone.value, email:email.value, password:pwd.value }) });
    });

    submit.disabled = true;
})();
