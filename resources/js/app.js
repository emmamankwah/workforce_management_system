import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initNavToggle();
    initDashboardToggle();
    initOtpBoxes();
    initFlashBanners();
    initLiveFilter();
    initTabFilters();
    initLeaveCalculator();
    initModals();
});

function initDashboardToggle() {
    const toggle = document.querySelector('.dashboard-toggle');
    const nav = document.querySelector('#dashboard-nav');
    const backdrop = document.querySelector('#dashboard-backdrop');

    if (!toggle || !nav) {
        return;
    }

    const setOpen = (open) => {
        nav.classList.toggle('is-open', open);
        if (backdrop) {
            backdrop.classList.toggle('is-visible', open);
        }
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    };

    toggle.addEventListener('click', () => {
        setOpen(!nav.classList.contains('is-open'));
    });

    nav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    if (backdrop) {
        backdrop.addEventListener('click', () => setOpen(false));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
}

function initNavToggle() {
    const toggle = document.querySelector('.nav-toggle');
    const menu = document.querySelector('#nav-menu');

    if (!toggle || !menu) {
        return;
    }

    const setOpen = (open) => {
        menu.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    };

    toggle.addEventListener('click', () => {
        setOpen(!menu.classList.contains('is-open'));
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 840) {
            setOpen(false);
        }
    });
}

function initOtpBoxes() {
    const form = document.querySelector('.otp-form');
    const hidden = document.querySelector('#otp');
    const boxes = Array.from(document.querySelectorAll('.otp-box'));

    if (!form || !hidden || boxes.length === 0) {
        return;
    }

    const syncHidden = () => {
        hidden.value = boxes.map((box) => box.value.replace(/\D/g, '')).join('');
    };

    // Prefill boxes if validation returned an old OTP value.
    if (hidden.value.length === boxes.length) {
        hidden.value.split('').forEach((digit, index) => {
            if (boxes[index]) {
                boxes[index].value = digit;
            }
        });
    }

    boxes.forEach((box, index) => {
        box.addEventListener('input', () => {
            box.value = box.value.replace(/\D/g, '').slice(0, 1);
            syncHidden();

            if (box.value && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }
        });

        box.addEventListener('keydown', (event) => {
            if (event.key === 'Backspace' && !box.value && index > 0) {
                boxes[index - 1].focus();
            }
        });

        box.addEventListener('paste', (event) => {
            event.preventDefault();
            const pasted = (event.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, boxes.length);

            pasted.split('').forEach((digit, offset) => {
                if (boxes[offset]) {
                    boxes[offset].value = digit;
                }
            });

            syncHidden();
            const focusIndex = Math.min(pasted.length, boxes.length - 1);
            boxes[focusIndex].focus();
        });
    });

    form.addEventListener('submit', syncHidden);
}


function initFlashBanners() {
    document.querySelectorAll('.flash-close').forEach((btn) => {
        btn.addEventListener('click', () => {
            const banner = btn.closest('.flash-banner');
            if (banner) {
                banner.remove();
            }
        });
    });
}

function initLiveFilter() {
    document.querySelectorAll('[data-live-filter]').forEach((form) => {
        const tableId = form.getAttribute('data-live-filter');
        const table = document.getElementById(tableId);
        if (!table) {
            return;
        }

        const rows = Array.from(table.querySelectorAll('[data-filter-row]'));
        const searchInput = form.querySelector('[data-filter-search]');
        const selects = Array.from(form.querySelectorAll('[data-filter-key]'));
        const resetBtn = form.querySelector('[data-filter-reset]');
        const countEl = document.querySelector('[data-filter-count]');
        const emptyEl = document.querySelector('[data-filter-empty]');

        const apply = () => {
            const query = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const haystack = row.dataset.search || '';
                let matches = !query || haystack.includes(query);

                if (matches) {
                    for (const select of selects) {
                        const key = select.getAttribute('data-filter-key');
                        const val = select.value;
                        if (val && (row.dataset[key] || '') !== val) {
                            matches = false;
                            break;
                        }
                    }
                }

                row.classList.toggle('is-hidden', !matches);
                if (matches) {
                    visible += 1;
                }
            });

            if (countEl) {
                countEl.textContent = String(visible);
            }
            if (emptyEl) {
                emptyEl.classList.toggle('is-hidden', visible > 0 || rows.length === 0);
            }
        };

        if (searchInput) {
            searchInput.addEventListener('input', apply);
        }
        selects.forEach((sel) => sel.addEventListener('change', apply));

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (searchInput) {
                    searchInput.value = '';
                }
                selects.forEach((sel) => {
                    sel.value = '';
                });
                apply();
            });
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            apply();
        });

        apply();
    });
}

function initTabFilters() {
    document.querySelectorAll('[data-tab-filter]').forEach((tabBar) => {
        const targetId = tabBar.getAttribute('data-tab-filter');
        const container = document.getElementById(targetId);
        if (!container) {
            return;
        }

        const buttons = Array.from(tabBar.querySelectorAll('[data-tab-value]'));
        const items = Array.from(container.querySelectorAll('[data-tab-item]'));

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const value = btn.getAttribute('data-tab-value');
                buttons.forEach((b) => b.classList.toggle('is-active', b === btn));

                items.forEach((item) => {
                    const status = item.getAttribute('data-tab-item');
                    const show = value === 'all' || status === value;
                    item.classList.toggle('is-hidden', !show);
                });
            });
        });
    });
}

function initLeaveCalculator() {
    document.querySelectorAll('[data-leave-calculator]').forEach((form) => {
        const startInput = form.querySelector('[data-leave-start]');
        const endInput = form.querySelector('[data-leave-end]');
        const typeSelect = form.querySelector('[data-leave-type]');
        const daysInput = form.querySelector('[data-leave-days-input]');
        const daysDisplay = form.querySelector('[data-leave-days-display]');
        const balanceNote = form.querySelector('[data-leave-balance-note]');
        const summaryBox = form.querySelector('[data-leave-summary]');

        if (!startInput || !endInput || !daysDisplay) {
            return;
        }

        const countWorkingDays = (startStr, endStr) => {
            const start = new Date(`${startStr}T00:00:00`);
            const end = new Date(`${endStr}T00:00:00`);
            if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) {
                return -1;
            }

            let count = 0;
            const cursor = new Date(start);
            while (cursor <= end) {
                const day = cursor.getDay();
                if (day !== 0 && day !== 6) {
                    count += 1;
                }
                cursor.setDate(cursor.getDate() + 1);
            }
            return count;
        };

        const update = () => {
            const startVal = startInput.value;
            const endVal = endInput.value;

            if (!startVal || !endVal) {
                daysDisplay.textContent = 'Select start & end dates';
                if (balanceNote) {
                    balanceNote.textContent = 'Weekends are excluded automatically.';
                }
                if (daysInput) {
                    daysInput.value = '0';
                }
                if (summaryBox) {
                    summaryBox.classList.remove('is-warning');
                }
                return;
            }

            const days = countWorkingDays(startVal, endVal);
            if (days < 0) {
                daysDisplay.textContent = 'End date must be on or after start date';
                if (balanceNote) {
                    balanceNote.textContent = 'Adjust the date range to continue.';
                }
                if (daysInput) {
                    daysInput.value = '0';
                }
                if (summaryBox) {
                    summaryBox.classList.add('is-warning');
                }
                return;
            }

            if (daysInput) {
                daysInput.value = String(days);
            }
            daysDisplay.textContent = `${days} working ${days === 1 ? 'day' : 'days'}`;

            const selectedOpt = typeSelect?.options[typeSelect.selectedIndex];
            const remaining = selectedOpt ? Number(selectedOpt.dataset.remaining || 0) : null;

            if (balanceNote && remaining !== null) {
                if (days > remaining) {
                    balanceNote.textContent = `Exceeds available balance (${remaining} days left).`;
                    summaryBox?.classList.add('is-warning');
                } else {
                    const after = remaining - days;
                    balanceNote.textContent = `${after} ${after === 1 ? 'day' : 'days'} will remain after approval.`;
                    summaryBox?.classList.remove('is-warning');
                }
            }
        };

        startInput.addEventListener('change', () => {
            if (startInput.value && (!endInput.value || endInput.value < startInput.value)) {
                endInput.value = startInput.value;
            }
            update();
        });
        endInput.addEventListener('change', update);
        if (typeSelect) {
            typeSelect.addEventListener('change', update);
        }

        update();
    });
}

function initModals() {
    const closeAll = () => {
        document.querySelectorAll('.modal-overlay:not([hidden])').forEach((modal) => {
            modal.hidden = true;
        });
    };

    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-modal-open');
            const modal = document.getElementById(modalId);
            if (!modal) {
                return;
            }

            // Optional prefill for unit edit modal
            if (modalId === 'unit-modal') {
                const title = modal.querySelector('#unit-modal-title');
                const nameInput = modal.querySelector('#unit_name');
                const codeInput = modal.querySelector('#unit_code');
                const headSelect = modal.querySelector('#unit_head');
                const descInput = modal.querySelector('#unit_desc');

                const editName = trigger.getAttribute('data-unit-edit-name');
                if (editName) {
                    if (title) title.textContent = `Edit ${editName}`;
                    if (nameInput) nameInput.value = editName;
                    if (codeInput) codeInput.value = trigger.getAttribute('data-unit-edit-code') || '';
                    if (headSelect) headSelect.value = trigger.getAttribute('data-unit-edit-head') || '';
                    if (descInput) descInput.value = trigger.getAttribute('data-unit-edit-desc') || '';
                } else {
                    if (title) title.textContent = 'Create unit';
                    if (nameInput) nameInput.value = '';
                    if (codeInput) codeInput.value = '';
                    if (headSelect) headSelect.value = '';
                    if (descInput) descInput.value = '';
                }
            }

            // Optional prefill for position edit modal
            if (modalId === 'position-modal') {
                const title = modal.querySelector('#position-modal-title');
                const titleInput = modal.querySelector('#pos_title');
                const codeInput = modal.querySelector('#pos_code');
                const unitSelect = modal.querySelector('#pos_unit');
                const catSelect = modal.querySelector('#pos_category');

                const editTitle = trigger.getAttribute('data-pos-edit-title');
                if (editTitle) {
                    if (title) title.textContent = `Edit ${editTitle}`;
                    if (titleInput) titleInput.value = editTitle;
                    if (codeInput) codeInput.value = trigger.getAttribute('data-pos-edit-code') || '';
                    if (unitSelect) unitSelect.value = trigger.getAttribute('data-pos-edit-unit') || '';
                    if (catSelect) catSelect.value = trigger.getAttribute('data-pos-edit-category') || '';
                } else {
                    if (title) title.textContent = 'Add job position';
                    if (titleInput) titleInput.value = '';
                    if (codeInput) codeInput.value = '';
                }
            }

            modal.hidden = false;
            const firstInput = modal.querySelector('input, select, textarea');
            if (firstInput) {
                firstInput.focus();
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', closeAll);
    });

    document.querySelectorAll('.modal-overlay').forEach((overlay) => {
        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closeAll();
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAll();
        }
    });
}
