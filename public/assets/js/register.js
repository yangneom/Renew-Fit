// Quick checks in the browser. The server validates everything again.
(function () {
    const form = document.getElementById('register-form');
    if (!form) return;

    const rules = {
        phone: (value) => /^(\+639|09)\d{9}$/.test(value.replace(/[\s-]/g, ''))
            ? '' : 'Enter a mobile number such as 0917 123 4567.',
        email: (value, input) => input.validity.valid ? '' : 'Enter a valid email address.',
        password: (value) => value.length >= 8 && /[A-Za-z]/.test(value) && /\d/.test(value)
            ? '' : 'Use at least 8 characters with a letter and a number.',
        password_confirm: (value) => value === form.elements.password.value
            ? '' : 'The passwords do not match.',
    };

    function check(input) {
        let message = '';
        if (!input.value.trim()) {
            message = 'This field is required.';
        } else if (rules[input.name]) {
            message = rules[input.name](input.value, input);
        }
        const slot = form.querySelector(`[data-error-for="${input.name}"]`);
        if (slot) slot.textContent = message;
        input.setAttribute('aria-invalid', message ? 'true' : 'false');
        return !message;
    }

    const inputs = [...form.querySelectorAll('input:not([type=hidden]), select')];
    inputs.forEach((input) => input.addEventListener('blur', () => check(input)));

    form.addEventListener('submit', (event) => {
        const invalid = inputs.filter((input) => !check(input));
        if (invalid.length) {
            event.preventDefault();
            invalid[0].focus();
        }
    });
})();
