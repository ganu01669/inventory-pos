document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile sidebar toggle
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleButtons = document.querySelectorAll('[data-toggle-sidebar]');

    const setSidebarOpen = (isOpen) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('show', isOpen);
        backdrop.classList.toggle('show', isOpen);
    };

    toggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            setSidebarOpen(!sidebar?.classList.contains('show'));
        });
    });

    backdrop?.addEventListener('click', () => setSidebarOpen(false));

    // 2. Lightweight tactile button ripple
    document.addEventListener('pointerdown', (event) => {
        const btn = event.target.closest('.btn');
        if (!btn || btn.disabled) return;

        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ripple = document.createElement('span');
        ripple.className = 'btn-ripple';
        ripple.style.width = `${size}px`;
        ripple.style.height = `${size}px`;
        ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
        ripple.style.top = `${event.clientY - rect.top - size / 2}px`;

        btn.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
    });

    // 3. Password show/hide toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });

    // 4. Reusable confirmation modal for destructive actions (must run before submit spinner)
    const confirmModalEl = document.getElementById('confirmActionModal');
    if (confirmModalEl && typeof bootstrap !== 'undefined') {
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        const messageEl = document.getElementById('confirmModalMessage');
        const titleEl = document.getElementById('confirmModalTitle');
        const proceedBtn = document.getElementById('confirmModalProceed');
        let targetForm = null;

        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.confirmed === 'true') return;
                event.preventDefault();

                targetForm = form;
                if (titleEl) {
                    titleEl.textContent = form.getAttribute('data-confirm-title') || 'Confirm Action';
                }
                if (messageEl) {
                    messageEl.textContent = form.getAttribute('data-confirm');
                }
                confirmModal.show();
            });
        });

        proceedBtn?.addEventListener('click', () => {
            if (!targetForm) return;
            targetForm.dataset.confirmed = 'true';
            confirmModal.hide();
            targetForm.requestSubmit();
        });
    }

    // 5. Prevent double submit & show smooth spinner state
    document.querySelectorAll('form:not([data-no-loading])').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) return;
            const submitBtn = form.querySelector('[type="submit"]');
            if (!submitBtn || submitBtn.disabled) return;

            submitBtn.disabled = true;
            const customLabel = submitBtn.getAttribute('data-loading-text') ?? form.getAttribute('data-loading-text');
            const label = customLabel !== null ? customLabel : 'Processing...';
            submitBtn.innerHTML = label
                ? `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${label}`
                : `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
        });
    });

    // 6. Auto-dismiss flash alerts softly
    document.querySelectorAll('[data-auto-dismiss]').forEach((alertEl) => {
        if (typeof bootstrap === 'undefined') return;
        let timer = setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(alertEl).close();
        }, 4500);

        alertEl.addEventListener('mouseenter', () => clearTimeout(timer));
        alertEl.addEventListener('mouseleave', () => {
            timer = setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alertEl).close();
            }, 2500);
        });
    });
});
