document.addEventListener('DOMContentLoaded', () => {
    initSidebarToggle();
    initPasswordToggle();
    initLoginValidation();
});

function initSidebarToggle() {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-open-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');

    if (!sidebar || !backdrop) {
        return;
    }

    const openSidebar = () => {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };

    const closeSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    openBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    backdrop.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
}

function initPasswordToggle() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-password-btn');

    if (!passwordInput || !toggleBtn) {
        return;
    }

    toggleBtn.addEventListener('click', () => {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        toggleBtn.textContent = isHidden ? 'Tutup' : 'Lihat';
    });
}

function initLoginValidation() {
    const form = document.getElementById('login-form');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const usernameError = document.getElementById('username-client-error');
    const passwordError = document.getElementById('password-client-error');

    if (!form || !usernameInput || !passwordInput || !usernameError || !passwordError) {
        return;
    }

    const showFieldError = (input, errorEl, message) => {
        if (message) {
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
            input.classList.add('border-rose-400');
            input.classList.remove('border-slate-300');
        } else {
            errorEl.textContent = '';
            errorEl.classList.add('hidden');
            input.classList.remove('border-rose-400');
            input.classList.add('border-slate-300');
        }
    };

    const validateFields = () => {
        let valid = true;
        const usernameVal = usernameInput.value.trim();
        const passwordVal = passwordInput.value;

        if (usernameVal.length === 0) {
            showFieldError(usernameInput, usernameError, 'Username wajib diisi.');
            valid = false;
        } else if (usernameVal.length < 3) {
            showFieldError(usernameInput, usernameError, 'Username minimal 3 karakter.');
            valid = false;
        } else {
            showFieldError(usernameInput, usernameError, '');
        }

        if (passwordVal.length === 0) {
            showFieldError(passwordInput, passwordError, 'Kata sandi wajib diisi.');
            valid = false;
        } else if (passwordVal.length < 6) {
            showFieldError(passwordInput, passwordError, 'Kata sandi minimal 6 karakter.');
            valid = false;
        } else {
            showFieldError(passwordInput, passwordError, '');
        }

        return valid;
    };

    usernameInput.addEventListener('input', () => {
        if (!usernameError.classList.contains('hidden')) {
            validateFields();
        }
    });

    passwordInput.addEventListener('input', () => {
        if (!passwordError.classList.contains('hidden')) {
            validateFields();
        }
    });

    form.addEventListener('submit', (event) => {
        if (!validateFields()) {
            event.preventDefault();
        }
    });
}
