/*
 * Page de rendez-vous : quand la visio et le téléphone ont des horaires différents,
 * seule la liste du mode choisi reste visible et envoyable.
 * Sans JavaScript, les deux listes restent affichées et le serveur vérifie le couple « mode + créneau ».
 */
(function () {
    'use strict';

    const form = document.querySelector('[data-emet-form="appointment"]');
    const groups = form ? Array.from(form.querySelectorAll('[data-appointment-channel]')) : [];
    if (groups.length === 0) {
        return;
    }

    const sync = () => {
        const checked = form.querySelector('input[name="appointment_type"]:checked');
        const channel = checked ? checked.value : 'remote';
        groups.forEach((group) => {
            const isActive = group.dataset.appointmentChannel === channel;
            group.hidden = !isActive;
            group.querySelectorAll('input[name="desired_at"]').forEach((input) => {
                input.disabled = !isActive;
                if (!isActive) {
                    input.checked = false;
                }
            });
        });
    };

    form.querySelectorAll('input[name="appointment_type"]').forEach((input) => input.addEventListener('change', sync));
    sync();
}());
