export function initAuth() {
    // Password visibility toggle buttons
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');
            eyeOpen?.classList.toggle('hidden', isHidden);
            eyeClosed?.classList.toggle('hidden', !isHidden);
        });
    });

    // Inline NIB (13 digits numeric) validation
    const nibInput = document.getElementById('nib');
    const nibError = document.getElementById('nib-client-error');
    if (nibInput && nibError) {
        const validateNib = () => {
            const cleaned = nibInput.value.replace(/\D/g, '').slice(0, 13);
            if (nibInput.value !== cleaned) {
                nibInput.value = cleaned;
            }
            const hasPartial = cleaned.length > 0 && cleaned.length < 13;
            nibError.classList.toggle('hidden', !hasPartial);
            nibError.textContent = hasPartial ? `NIB harus terdiri dari 13 digit angka (${cleaned.length}/13).` : '';
            nibInput.setCustomValidity(hasPartial ? 'NIB harus terdiri dari 13 digit angka.' : '');
        };

        nibInput.addEventListener('input', validateNib);
        nibInput.addEventListener('blur', validateNib);
    }

    // Inline password confirmation matching
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const confirmError = document.getElementById('password-match-error');
    if (passwordInput && confirmInput && confirmError) {
        const validateMatch = () => {
            if (!confirmInput.value) {
                confirmError.classList.add('hidden');
                confirmError.textContent = '';
                confirmInput.setCustomValidity('');
                return;
            }
            const mismatch = passwordInput.value !== confirmInput.value;
            confirmError.classList.toggle('hidden', !mismatch);
            confirmError.textContent = mismatch ? 'Konfirmasi kata sandi tidak cocok.' : '';
            confirmInput.setCustomValidity(mismatch ? 'Konfirmasi kata sandi tidak cocok.' : '');
        };

        passwordInput.addEventListener('input', validateMatch);
        confirmInput.addEventListener('input', validateMatch);
    }
}
