(function () {
    'use strict';

    const base = document.querySelector('meta[name="base-url"]').content;
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    
    function toast(message, type) {
        const area = document.getElementById('toastArea');
        const el = document.createElement('div');
        el.className = 'toast align-items-center text-bg-' + (type || 'danger') + ' border-0';
        el.setAttribute('role', 'alert');
        el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>';
        el.querySelector('.toast-body').textContent = message;
        area.appendChild(el);
        new bootstrap.Toast(el, { delay: 4500 }).show();
        el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    }

    window.FocusFlow = { base: base, csrf: csrf, url: function (p) { return base + p; }, toast: toast };

    
    function labelFor(el, form) {
        if (el.dataset.label) { return el.dataset.label; }
        const label = el.id ? form.querySelector('label[for="' + el.id + '"]') : null;
        return label ? label.childNodes[0].textContent.trim() : 'This field';
    }

    function checkField(el, form) {
        const label = labelFor(el, form);
        const v = el.value;

        if (el.required && v.trim() === '') { return label + " can't be empty."; }
        if (v === '') { return ''; }

        if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
            return 'Enter a valid email address.';
        }
        if (el.type === 'url') {
            try {
                const u = new URL(v);
                if (u.protocol !== 'http:' && u.protocol !== 'https:') { throw new Error('protocol'); }
            } catch (err) {
                return label + ' must be a web link starting with http:// or https://.';
            }
        }
        if (el.minLength > 0 && v.length < el.minLength) {
            return label + ' must be at least ' + el.minLength + ' characters.';
        }
        if (el.hasAttribute('data-needs-letter-number') && (!/[A-Za-z]/.test(v) || !/\d/.test(v))) {
            return label + ' must include a letter and a number.';
        }
        if (el.type === 'number') {
            const n = Number(v);
            if (Number.isNaN(n)) { return label + ' must be a number.'; }
            if (el.min !== '' && n < Number(el.min)) { return label + ' must be at least ' + el.min + '.'; }
            if (el.max !== '' && n > Number(el.max)) { return label + ' must be at most ' + el.max + '.'; }
        }
        if (el.dataset.match) {
            const other = form.querySelector(el.dataset.match);
            if (other && other.value !== v) { return el.dataset.matchMessage || 'The values do not match.'; }
        }
        if (el.dataset.after) {
            const other = form.querySelector(el.dataset.after);
            if (other && other.value) {
                const allowEqual = el.hasAttribute('data-after-allow-equal');
                if (allowEqual ? v < other.value : v <= other.value) {
                    return el.dataset.afterMessage || 'This must come after the earlier value.';
                }
            }
        }
        return '';
    }

    function showError(el, message) {
        let fb = el.parentElement.querySelector('.invalid-feedback');
        if (!fb) {
            fb = document.createElement('div');
            fb.className = 'invalid-feedback';
            el.insertAdjacentElement('afterend', fb);
        }
        fb.textContent = message;
        el.classList.toggle('is-invalid', message !== '');
        if (message) { el.setAttribute('aria-invalid', 'true'); } else { el.removeAttribute('aria-invalid'); }
    }

    function fields(form) {
        return Array.prototype.filter.call(form.querySelectorAll('input, select, textarea'), function (el) {
            return el.type !== 'hidden' && el.type !== 'submit' && !el.disabled;
        });
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let first = null;
            fields(form).forEach(function (el) {
                const message = checkField(el, form);
                showError(el, message);
                if (message && !first) { first = el; }
            });
            if (first) {
                e.preventDefault();
                first.focus();
                return;
            }
            
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.dataset.originalHtml = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Please wait';
                btn.disabled = true;
            }
        });

        
        function recheck(e) {
            const el = e.target;
            if (el.classList && el.classList.contains('is-invalid')) {
                showError(el, checkField(el, form));
            }
            if (el.dataset && el.id) {   
                form.querySelectorAll('[data-match="#' + el.id + '"], [data-after="#' + el.id + '"]').forEach(function (dep) {
                    if (dep.classList.contains('is-invalid')) { showError(dep, checkField(dep, form)); }
                });
            }
        }
        form.addEventListener('input', recheck);
        form.addEventListener('change', recheck);
    });

    
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('button[data-original-html]').forEach(function (btn) {
            btn.innerHTML = btn.dataset.originalHtml;
            btn.disabled = false;
        });
    });

    
    const confirmEl = document.getElementById('confirmModal');
    if (confirmEl) {
        const confirmModal = new bootstrap.Modal(confirmEl);
        let pendingForm = null;

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                pendingForm = form;
                document.getElementById('confirmBody').textContent = form.dataset.confirm;
                confirmModal.show();
            });
        });
        document.getElementById('confirmOk').addEventListener('click', function () {
            if (pendingForm) {
                const form = pendingForm;
                pendingForm = null;
                confirmModal.hide();
                form.submit();   
            }
        });
    }

    
    function applyTaskState(row, data) {
        if (!row) { return; }
        row.classList.toggle('is-done', data.completed);

        const badge = row.querySelector('.js-status');
        if (badge) {
            if (data.completed) {
                badge.className = 'badge js-status badge-status-done';
                badge.textContent = 'Done';
            } else if (data.overdue) {
                badge.className = 'badge js-status badge-status-overdue';
                badge.textContent = 'Overdue';
            } else {
                badge.className = 'badge js-status badge-status-pending';
                badge.textContent = 'Pending';
            }
        }

        const btn = row.querySelector('.btn-check-task');
        const icon = btn.querySelector('i');
        icon.className = 'bi ' + (data.completed ? 'bi-check-circle-fill' : 'bi-circle');
        const title = row.querySelector('.task-title').textContent.trim();
        btn.setAttribute('aria-label', (data.completed ? 'Mark as not done: ' : 'Mark as done: ') + title);
    }

    document.addEventListener('submit', async function (e) {
        const form = e.target.closest('form.js-toggle');
        if (!form) { return; }
        e.preventDefault();
        if (form.dataset.busy === '1') { return; }
        form.dataset.busy = '1';

        const btn = form.querySelector('button');
        const icon = btn.querySelector('i');
        const previousIcon = icon.className;
        btn.disabled = true;
        icon.className = 'spinner-border spinner-border-sm';   

        try {
            const res = await fetch(window.FocusFlow.url('/api/tasks/' + form.dataset.taskId + '/toggle'), {
                method: 'POST',
                headers: { 'X-CSRF-Token': csrf, 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (res.status === 401) {
                window.location.href = window.FocusFlow.url('/login');
                return;
            }
            let data = null;
            try { data = await res.json(); } catch (err) {  }
            if (!res.ok || !data || !data.ok) {
                throw new Error((data && data.error) || 'Request failed');
            }
            applyTaskState(form.closest('tr'), data);
            toast(data.completed ? 'Marked as done.' : 'Marked as not done.', 'success');
        } catch (err) {
            icon.className = previousIcon;
            toast("Couldn't update the task. Check your connection and try again.", 'danger');
        } finally {
            btn.disabled = false;
            form.dataset.busy = '0';
        }
    });

    
    const completeEl = document.getElementById('completeModal');
    if (completeEl) {
        const completeModal = new bootstrap.Modal(completeEl);
        const form = document.getElementById('completeForm');
        const input = document.getElementById('actual_minutes');

        document.querySelectorAll('.js-complete').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = window.FocusFlow.url('/sessions/' + btn.dataset.id + '/complete');
                document.getElementById('completeTopic').textContent = btn.dataset.topic;
                input.value = btn.dataset.minutes;
                showError(input, '');
                completeModal.show();
            });
        });
        completeEl.addEventListener('shown.bs.modal', function () { input.focus(); input.select(); });
    }
})();


(function () {
    const root = document.documentElement;
    const updateThemeControls = () => {
        const dark = root.getAttribute('data-theme') === 'dark';
        document.querySelectorAll('[data-theme-icon]').forEach(icon => {
            icon.className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
        });
        document.querySelectorAll('[data-theme-toggle]').forEach(button => {
            button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
            button.setAttribute('title', dark ? 'Switch to light mode' : 'Switch to dark mode');
        });
    };
    document.querySelectorAll('[data-theme-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            root.setAttribute('data-bs-theme', next);
            root.style.colorScheme = next;
            localStorage.setItem('focusflow-theme', next);
            updateThemeControls();
        });
    });
    updateThemeControls();
})();
