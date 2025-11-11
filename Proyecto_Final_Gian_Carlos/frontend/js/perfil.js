// frontend/js/perfil.js

(function () {
    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

    // Seguir / Dejar de seguir (demo)
    const btnSeguir = $("#ru-btn-seguir");
    if (btnSeguir) {
        btnSeguir.addEventListener("click", () => {
            const following = btnSeguir.getAttribute("data-following") === "1";
            if (following) {
                btnSeguir.textContent = "Seguir";
                btnSeguir.setAttribute("data-following", "0");
                btnSeguir.classList.remove("is-following");
            } else {
                btnSeguir.textContent = "Siguiendo";
                btnSeguir.setAttribute("data-following", "1");
                btnSeguir.classList.add("is-following");
            }
        });
    }

    // Abrir/Cerrar modal editar perfil
    const modal = $("#ru-modal");
    const openBtn = $("#ru-btn-editar");
    const closeBtn = $("#ru-close");
    if (openBtn && modal) openBtn.addEventListener("click", () => modal.showModal());
    if (closeBtn && modal) closeBtn.addEventListener("click", () => modal.close());

    // Guardar (solo front, actualiza el DOM)
    const form = $("#ru-edit-form");
    if (form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault(); // demo
            const nombre = $("#ru-nombre").value.trim();
            const alias = $("#ru-alias").value.trim();
            const ubi = $("#ru-ubi").value.trim();

            if (!/^@[A-Za-z0-9_.]{2,30}$/.test(alias)) {
                alert("Alias inválido. Debe empezar por @ y tener 2-30 caracteres.");
                return;
            }
            $(".ru-id .ru-h1").textContent = nombre || "Usuario";
            $$(".ru-alias").forEach(n => n.textContent = `${alias || "@usuario"} · ` + $(".ru-alias").textContent.split("·").slice(1).join("·"));
            $(".ru-place").lastChild.textContent = " " + (ubi || "—");
            modal.close();
        });
    }

    // Cambiar foto de perfil (preview)
    const inputPhoto = $("#ru-photo-input");
    const btnPhoto = $("#ru-edit-photo");
    if (btnPhoto && inputPhoto) {
        btnPhoto.addEventListener("click", () => inputPhoto.click());
        inputPhoto.addEventListener("change", (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const url = URL.createObjectURL(file);
            $(".ru-avatar img").src = url;
        });
    }

    // Switches demo
    const togUbic = $("#ru-tog-ubic");
    if (togUbic) {
        togUbic.addEventListener("change", () => {
            document.body.classList.toggle("hide-location", togUbic.checked);
        });
    }
})();
