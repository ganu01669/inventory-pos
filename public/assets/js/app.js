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
            const defaultLabel = document.documentElement.dataset.processingText || 'Processing...';
            const label = customLabel !== null ? customLabel : defaultLabel;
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

    // 7. Lightweight Searchable Select progressive enhancement
    const searchableInstances = [];

    const closeAllSearchable = (except = null) => {
        searchableInstances.forEach((instance) => {
            if (instance !== except) {
                instance.close();
            }
        });
    };

    document.querySelectorAll('select[data-searchable-select]').forEach((select) => {
        select.classList.add('d-none');

        const options = Array.from(select.options);
        const placeholderOption = options.find((opt) => opt.value === '');
        const placeholderText = placeholderOption ? placeholderOption.textContent.trim() : '— Select —';
        const searchPlaceholder = select.getAttribute('data-search-placeholder') || 'Type to search...';

        const wrapper = document.createElement('div');
        wrapper.className = 'searchable-select';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'searchable-select-trigger';
        if (select.classList.contains('is-invalid')) {
            trigger.classList.add('is-invalid');
        }
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const valueSpan = document.createElement('span');
        valueSpan.className = 'searchable-select-value text-truncate';

        const chevron = document.createElement('i');
        chevron.className = 'bi bi-chevron-down searchable-select-chevron';

        trigger.append(valueSpan, chevron);

        const menu = document.createElement('div');
        menu.className = 'searchable-select-menu';

        const searchWrap = document.createElement('div');
        searchWrap.className = 'searchable-select-search-wrap';

        const searchIcon = document.createElement('i');
        searchIcon.className = 'bi bi-search text-muted small';

        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.className = 'searchable-select-input';
        searchInput.placeholder = searchPlaceholder;
        searchInput.autocomplete = 'off';

        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'searchable-select-clear d-none';
        clearBtn.setAttribute('aria-label', 'Clear search');
        clearBtn.innerHTML = '<i class="bi bi-x-lg"></i>';

        searchWrap.append(searchIcon, searchInput, clearBtn);

        const list = document.createElement('div');
        list.className = 'searchable-select-list';
        list.setAttribute('role', 'listbox');

        menu.append(searchWrap, list);
        wrapper.append(trigger, menu);
        select.insertAdjacentElement('afterend', wrapper);

        let highlightedIndex = -1;
        let visibleButtons = [];

        const syncTriggerText = () => {
            const selectedOpt = select.selectedOptions[0];
            if (!selectedOpt || selectedOpt.value === '') {
                valueSpan.textContent = placeholderText;
                trigger.classList.add('is-placeholder');
                return;
            }

            trigger.classList.remove('is-placeholder');
            const label = selectedOpt.dataset.label || selectedOpt.textContent.trim();
            const prefix = selectedOpt.dataset.code ? `[${selectedOpt.dataset.code}] ` : '';
            const suffix = selectedOpt.dataset.meta ? ` (${selectedOpt.dataset.meta})` : '';
            valueSpan.textContent = `${prefix}${label}${suffix}`;
        };

        const setHighlight = (index) => {
            visibleButtons.forEach((btn, idx) => {
                btn.classList.toggle('is-highlighted', idx === index);
            });
            highlightedIndex = index;
            if (visibleButtons[index]) {
                visibleButtons[index].scrollIntoView({ block: 'nearest' });
            }
        };

        const selectValue = (newValue) => {
            select.value = newValue;
            select.classList.remove('is-invalid');
            trigger.classList.remove('is-invalid');
            syncTriggerText();
            instance.close();
            trigger.focus();
            select.dispatchEvent(new Event('change', { bubbles: true }));
        };

        const renderOptions = (query = '') => {
            const normalized = query.trim().toLowerCase();
            clearBtn.classList.toggle('d-none', normalized === '');
            list.innerHTML = '';
            visibleButtons = [];

            const selectableOptions = Array.from(select.options).filter((opt) => opt.value !== '');
            const matched = selectableOptions.filter((opt) => {
                if (normalized === '') return true;
                const haystack = `${opt.textContent} ${opt.dataset.label || ''} ${opt.dataset.code || ''} ${opt.dataset.meta || ''}`.toLowerCase();
                return haystack.includes(normalized);
            });

            if (matched.length === 0) {
                const emptyText = select.getAttribute('data-empty-text')
                    || document.documentElement.dataset.emptySearchText
                    || 'No matching results found';
                const empty = document.createElement('div');
                empty.className = 'searchable-select-empty';
                empty.innerHTML = '<i class="bi bi-search d-block mb-1 opacity-50"></i>';
                empty.appendChild(document.createTextNode(emptyText));
                list.appendChild(empty);
                highlightedIndex = -1;
                return;
            }

            let selectedVisibleIdx = -1;

            matched.forEach((opt, idx) => {
                const itemBtn = document.createElement('button');
                itemBtn.type = 'button';
                itemBtn.className = 'searchable-select-item';
                itemBtn.setAttribute('role', 'option');
                itemBtn.dataset.value = opt.value;

                const isSelected = select.value === opt.value;
                if (isSelected) {
                    itemBtn.classList.add('is-selected');
                    selectedVisibleIdx = idx;
                }

                const left = document.createElement('div');
                left.className = 'd-flex align-items-center gap-2 overflow-hidden';

                if (opt.dataset.code) {
                    const codeEl = document.createElement('code');
                    codeEl.className = 'searchable-select-code';
                    codeEl.textContent = opt.dataset.code;
                    left.appendChild(codeEl);
                }

                const textEl = document.createElement('span');
                textEl.className = 'text-truncate';
                textEl.textContent = opt.dataset.label || opt.textContent.trim();
                left.appendChild(textEl);

                const right = document.createElement('div');
                right.className = 'd-flex align-items-center gap-2 flex-shrink-0';

                if (opt.dataset.meta) {
                    const metaBadge = document.createElement('span');
                    metaBadge.className = 'badge bg-light text-secondary border fw-normal';
                    metaBadge.textContent = opt.dataset.meta;
                    right.appendChild(metaBadge);
                }

                if (isSelected) {
                    const checkIcon = document.createElement('i');
                    checkIcon.className = 'bi bi-check2 text-primary';
                    right.appendChild(checkIcon);
                }

                itemBtn.append(left, right);
                itemBtn.addEventListener('click', () => selectValue(opt.value));
                list.appendChild(itemBtn);
                visibleButtons.push(itemBtn);
            });

            setHighlight(selectedVisibleIdx >= 0 ? selectedVisibleIdx : 0);
        };

        const instance = {
            open() {
                closeAllSearchable(instance);
                wrapper.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                searchInput.value = '';
                renderOptions('');
                requestAnimationFrame(() => searchInput.focus());
            },
            close() {
                wrapper.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
            },
        };

        searchableInstances.push(instance);
        syncTriggerText();

        trigger.addEventListener('click', () => {
            if (wrapper.classList.contains('is-open')) {
                instance.close();
            } else {
                instance.open();
            }
        });

        searchInput.addEventListener('input', () => {
            renderOptions(searchInput.value);
        });

        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            renderOptions('');
            searchInput.focus();
        });

        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                if (visibleButtons.length > 0) {
                    setHighlight((highlightedIndex + 1) % visibleButtons.length);
                }
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                if (visibleButtons.length > 0) {
                    setHighlight((highlightedIndex - 1 + visibleButtons.length) % visibleButtons.length);
                }
            } else if (event.key === 'Enter') {
                event.preventDefault();
                if (visibleButtons[highlightedIndex]) {
                    selectValue(visibleButtons[highlightedIndex].dataset.value);
                }
            } else if (event.key === 'Escape') {
                event.preventDefault();
                instance.close();
                trigger.focus();
            }
        });

        if (select.id) {
            const labelEl = document.querySelector(`label[for="${select.id}"]`);
            labelEl?.addEventListener('click', (event) => {
                event.preventDefault();
                instance.open();
            });
        }
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.searchable-select')) {
            closeAllSearchable();
        }
    });
});
