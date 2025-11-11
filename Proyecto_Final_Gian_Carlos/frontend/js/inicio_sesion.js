document.addEventListener('DOMContentLoaded', () => {
  const $ = (id) => document.getElementById(id);

  const form = $('ru-form');
  if (!form) return; // por si la vista no tiene el form

  // Si usas validación propia, considera añadir 'novalidate' al form en el HTML
  // <form id="ru-form" method="POST" action="/perfil.php" novalidate>

  const email = $('ru-email');
  const emailMsg = $('ru-email-msg');
  const emailWrap = email?.closest('.ru-input');

  const pwd = $('ru-password');
  const pwdMsg = $('ru-password-msg');
  const pwdWrap = pwd?.closest('.ru-input');

  const toggle = $('ru-toggle');
  const submitBtn = $('ru-submit');
  const btnGoogle = $('ru-google');

  let emailTouched = false;
  let pwdTouched = false;

  const hasForbidden = (str) => /[<>"'`;&(){}]/.test(str);
  const hasSpace = (str) => /\s/.test(str);

  const emailRegex = /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/;
  const pwdRegex = /^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{}|:,.?/~]{6,72}$/;

  function sanitizeTrim(el) {
    const val = el.value.trim();
    if (val !== el.value) el.value = val;
    return el.value;
  }

  function setFieldState(wrap, msgEl, { ok, msg }, showErrors) {
    if (!wrap || !msgEl) return;

    // reset
    delete wrap.dataset.invalid;
    delete wrap.dataset.valid;
    wrap.removeAttribute('aria-invalid');
    msgEl.textContent = '';
    msgEl.removeAttribute('data-state');

    if (showErrors) {
      if (!ok) {
        wrap.dataset.invalid = 'true';
        wrap.setAttribute('aria-invalid', 'true');
        msgEl.textContent = msg;
      } else {
        wrap.dataset.valid = 'true';
        msgEl.setAttribute('data-state', 'ok');
      }
    }
  }

  function checkEmail() {
    const val = sanitizeTrim(email);
    if (!val) return { ok: false, msg: 'Introduce tu correo.' };
    if (val.length > 254) return { ok: false, msg: 'El correo supera los 254 caracteres.' };
    if (hasSpace(val)) return { ok: false, msg: 'El correo no puede contener espacios.' };
    if (hasForbidden(val)) return { ok: false, msg: 'El correo contiene caracteres no permitidos.' };
    if (!emailRegex.test(val)) return { ok: false, msg: 'Formato de correo no válido.' };
    return { ok: true, msg: '' };
  }

  function checkPassword() {
    const val = sanitizeTrim(pwd);
    if (!val) return { ok: false, msg: 'Introduce tu contraseña.' };
    if (hasSpace(val)) return { ok: false, msg: 'La contraseña no puede tener espacios.' };
    // no usamos hasForbidden para no colisionar con pwdRegex
    if (!pwdRegex.test(val)) return { ok: false, msg: 'Usa 6–72 caracteres seguros.' };
    return { ok: true, msg: '' };
  }

  function validateAll({ showErrorsEmail = false, showErrorsPwd = false } = {}) {
    const e = checkEmail();
    const p = checkPassword();

    setFieldState(emailWrap, emailMsg, e, showErrorsEmail);
    setFieldState(pwdWrap, pwdMsg, p, showErrorsPwd);

    if (submitBtn) submitBtn.disabled = !(e.ok && p.ok);
    return e.ok && p.ok;
  }

  // Eventos
  email?.addEventListener('input', () => {
    validateAll({ showErrorsEmail: emailTouched, showErrorsPwd: pwdTouched });
  });
  email?.addEventListener('blur', () => {
    emailTouched = true;
    validateAll({ showErrorsEmail: true, showErrorsPwd: pwdTouched });
  });

  pwd?.addEventListener('input', () => {
    validateAll({ showErrorsEmail: emailTouched, showErrorsPwd: pwdTouched });
  });
  pwd?.addEventListener('blur', () => {
    pwdTouched = true;
    validateAll({ showErrorsEmail: emailTouched, showErrorsPwd: true });
  });

  // Toggle contraseña
  toggle?.addEventListener('click', () => {
    if (!pwd) return;
    const isPwd = pwd.type === 'password';
    pwd.type = isPwd ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(isPwd));
    pwd.focus();
  });

  // Submit: solo prevenimos si hay errores; si todo OK, dejamos envío nativo
  form.addEventListener('submit', (e) => {
    emailTouched = true;
    pwdTouched = true;

    const ok = validateAll({ showErrorsEmail: true, showErrorsPwd: true });
    if (!ok) {
      e.preventDefault();
      // foco en el primer campo con error
      if (emailWrap?.dataset.invalid === 'true') email?.focus();
      else if (pwdWrap?.dataset.invalid === 'true') pwd?.focus();
    }
    // si ok === true: no hacemos preventDefault => POST al action
  });

  // Google OAuth demo
  btnGoogle?.addEventListener('click', () => {
    // window.location.href = '/auth/google/redirect';
    alert('Demo: aquí rediriges a tu endpoint de Google OAuth.');
  });

  // Accesibilidad: asegurar aria-live en mensajes
  emailMsg?.setAttribute('aria-live', 'polite');
  pwdMsg?.setAttribute('aria-live', 'polite');

  // Estado inicial
  validateAll({ showErrorsEmail: false, showErrorsPwd: false });
});

