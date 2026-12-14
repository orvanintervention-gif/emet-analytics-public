(() => {
    const emailField = document.querySelector('[data-admin-desktop-focus]');

    if (emailField && window.matchMedia('(min-width: 761px) and (hover: hover) and (pointer: fine)').matches
        && document.activeElement === document.body) {
        emailField.focus();
    }

    const busyForms = new Map();

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!form.matches('form[data-admin-action]') || event.defaultPrevented) {
            return;
        }

        if (busyForms.has(form)) {
            event.preventDefault();
            return;
        }

        const button = event.submitter ?? form.querySelector('button[type="submit"]');

        busyForms.set(form, button);
        form.setAttribute('aria-busy', 'true');

        if (button) {
            button.disabled = true;
        }
    });

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        for (const [form, button] of busyForms) {
            form.removeAttribute('aria-busy');

            if (button) {
                button.disabled = false;
            }
        }

        busyForms.clear();
    });
})();
