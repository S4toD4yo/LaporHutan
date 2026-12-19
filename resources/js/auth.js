// Frontend preview. Only a demo navigation flag can persist in the tab.
if (document.body.classList.contains('auth')) {
    setupControls();
    setupForms();
    setupHome();
    setupCopy();
}

function setupControls() {
    document.querySelectorAll('[data-open]').forEach(button => {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.open);
            if (dialog.id === 'recovery') {
                const email = dialog.querySelector('input');
                email.value = document.querySelector('#email').value;
                setError(email, '');
            }
            dialog.showModal();
        });
    });

    document.querySelectorAll('[data-close]').forEach(button => {
        button.addEventListener('click', () => button.closest('dialog').close());
    });

    document.querySelectorAll('.reveal').forEach(button => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        const label = input.labels[0].textContent.toLowerCase();
        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', (show ? 'Sembunyikan ' : 'Tampilkan ') + label);
        });
    });
}

function setError(input, message) {
    input.setAttribute('aria-invalid', String(!!message));
    document.getElementById(input.id + '-error').textContent = message;
}

function errorFor(input) {
    const value = input.value.trim();
    if (!value) return 'Isi ' + input.labels[0].textContent.toLowerCase() + ' terlebih dahulu.';
    if (input.type === 'email' && (input.validity.typeMismatch || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(value))) {
        return 'Masukkan email yang valid, misalnya nama@contoh.id.';
    }
    if (input.type === 'tel' && !/^(?:0|\+?62)8[1-9]\d{7,10}$/.test(value.replace(/[\s()-]/g, ''))) {
        return 'Masukkan nomor HP Indonesia, misalnya 0812 3456 7890.';
    }
    if (input.minLength > 0 && input.value.length < input.minLength) {
        return 'Gunakan minimal ' + input.minLength + ' karakter.';
    }
    return '';
}

function setupForms() {
    document.querySelectorAll('.auth form').forEach(form => {
        const fields = [...form.querySelectorAll('input[required]')];
        fields.forEach(field => field.addEventListener('input', () => setError(field, '')));
        form.addEventListener('submit', event => {
            event.preventDefault();
            for (const field of fields) setError(field, errorFor(field));
            const invalid = form.querySelector('[aria-invalid="true"]');
            if (invalid) {
                invalid.focus();
                return;
            }

            form.reset();
            if (form.elements.password?.type === 'text') form.querySelector('.reveal').click();

            switch (form.id) {
                case 'login':
                    try { sessionStorage.setItem('laporhutan.demo', '1'); } catch { /* Storage may be disabled. */ }
                    window.location.assign(form.dataset.next);
                    break;
                case 'register':
                    document.querySelector('#registered').showModal();
                    break;
                case 'recover':
                    document.querySelector('#recovery').close();
                    document.querySelector('#recovered').showModal();
                    break;
            }
        });
    });
}

function setupHome() {
    const leave = document.querySelector('#leave');
    if (!leave) return;

    function updateNavigation() {
        let active = false;
        try { active = sessionStorage.getItem('laporhutan.demo') === '1'; } catch { /* Show guest actions. */ }
        document.querySelector('#guest-actions').hidden = active;
        leave.hidden = !active;
    }
    updateNavigation();
    window.addEventListener('pageshow', updateNavigation);
    leave.addEventListener('click', () => {
        try { sessionStorage.removeItem('laporhutan.demo'); } catch { /* No state to clear. */ }
    });
}

function setupCopy() {
    const button = document.querySelector('#copy');
    if (!button) return;
    const number = document.querySelector('#number');
    const result = document.querySelector('.copy-result');
    let timeout;
    button.addEventListener('click', async () => {
        clearTimeout(timeout);
        try {
            await navigator.clipboard.writeText(number.textContent);
            result.textContent = 'Nomor laporan disalin.';
        } catch {
            const selection = window.getSelection();
            selection.selectAllChildren(number);
            result.textContent = 'Nomor dipilih. Tekan Ctrl+C atau ⌘C untuk menyalin.';
        }
        timeout = setTimeout(() => { result.textContent = ''; }, 4000);
    });
}
