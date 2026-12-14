/* Sprint, application 1 : le devis à options, avec la marge visible.
   Données fictives ; rien n'est envoyé ni enregistré. Les montants sont calculés en centimes. */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="devis-options-marge"]');
    if (!app) {
        return;
    }
    const data = JSON.parse(app.querySelector('[data-sprint-data]').textContent);
    const $ = (selector) => app.querySelector(selector);
    const lines = data.lines.map((line) => ({ ...line }));
    const chosen = new Set();
    const money = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
    const euros = (cents) => money.format(cents / 100);
    const cents = (value) => Math.round(Math.max(0, Number(String(value).replace(',', '.')) || 0) * 100);
    const clamp = (value, min, max) => Math.min(max, Math.max(min, Math.round(Number(value) || 0)));

    function input(type, value, label, onChange, attrs) {
        const field = document.createElement('input');
        field.type = type;
        field.value = String(value);
        field.setAttribute('aria-label', label);
        Object.entries(attrs || {}).forEach(([key, val]) => field.setAttribute(key, val));
        field.addEventListener('input', () => { onChange(field.value); render(); });
        return field;
    }

    function buildLines() {
        const body = $('[data-lines]');
        lines.forEach((line) => {
            const row = document.createElement('tr');
            const name = document.createElement('th');
            name.scope = 'row';
            name.textContent = line.label;
            const qty = document.createElement('td');
            qty.append(input('number', line.quantity, 'Quantité : ' + line.label, (v) => { line.quantity = clamp(v, 0, 99); }, { min: '0', max: '99', step: '1', inputmode: 'numeric' }));
            const price = document.createElement('td');
            price.append(input('number', line.price, 'Prix unitaire : ' + line.label, (v) => { line.price = cents(v) / 100; }, { min: '0', step: '1', inputmode: 'decimal' }));
            const cost = document.createElement('td');
            cost.setAttribute('data-internal-only', '');
            cost.append(input('number', line.cost, 'Coût unitaire : ' + line.label, (v) => { line.cost = cents(v) / 100; }, { min: '0', step: '1', inputmode: 'decimal' }));
            row.append(name, qty, price, cost);
            body.append(row);
        });
    }

    function buildOptions() {
        const box = $('[data-options]');
        data.options.forEach((option) => {
            const label = document.createElement('label');
            label.className = 'sprint-check';
            const box2 = document.createElement('input');
            box2.type = 'checkbox';
            box2.addEventListener('change', () => { if (box2.checked) { chosen.add(option.key); } else { chosen.delete(option.key); } render(); });
            const text = document.createElement('span');
            text.textContent = option.label + ' (+ ' + euros(option.price * 100) + ')';
            const cost = document.createElement('small');
            cost.setAttribute('data-internal-only', '');
            cost.textContent = ' coût ' + euros(option.cost * 100);
            label.append(box2, text, cost);
            box.append(label);
        });
    }

    function render() {
        const discountField = $('[name="discount"]');
        const targetField = $('[name="target"]');
        const discount = clamp(discountField.value, 0, 50);
        const target = clamp(targetField.value, 5, 80);
        if (discountField.value !== '' && Number(discountField.value) !== discount) { discountField.value = String(discount); }
        if (targetField.value !== '' && Number(targetField.value) !== target) { targetField.value = String(target); }
        let price = 0;
        let cost = 0;
        lines.forEach((line) => { price += Math.round(line.price * 100) * line.quantity; cost += Math.round(line.cost * 100) * line.quantity; });
        data.options.filter((o) => chosen.has(o.key)).forEach((o) => { price += o.price * 100; cost += o.cost * 100; });
        const net = Math.round(price * (100 - discount) / 100);
        const margin = net - cost;
        const rate = net > 0 ? margin / net * 100 : 0;
        const minimum = Math.ceil(cost * 100 / (100 - target));

        $('[data-client-total]').textContent = euros(net);
        $('[data-client-detail]').textContent = (chosen.size ? chosen.size + ' option' + (chosen.size > 1 ? 's' : '') + ' choisie' + (chosen.size > 1 ? 's' : '') : 'Sans option') + (discount ? ', remise de ' + discount + ' % comprise' : '') + '.';
        $('[data-margin]').textContent = euros(margin) + ' · ' + (Math.floor(rate * 10) / 10).toLocaleString('fr-FR', { maximumFractionDigits: 1 }) + ' %';
        $('[data-cost]').textContent = euros(cost);
        $('[data-minimum]').textContent = euros(minimum);
        const gauge = $('[data-gauge]');
        gauge.style.width = Math.max(0, Math.min(100, rate)) + '%';
        $('[data-gauge-target]').style.left = target + '%';
        const verdict = $('[data-verdict]');
        const ok = margin * 100 >= target * net;
        app.classList.toggle('sprint-is-low', !ok);
        if (margin < 0) {
            verdict.textContent = 'Vous perdez de l’argent sur ce devis : il manque ' + euros(minimum - net) + ' pour tenir votre marge visée.';
        } else if (!ok) {
            verdict.textContent = 'Sous votre marge visée de ' + target + ' % : il manque ' + euros(minimum - net) + '. Réduisez la remise ou relevez un prix.';
        } else {
            verdict.textContent = 'Votre marge visée de ' + target + ' % est tenue.';
        }
    }

    app.querySelectorAll('[data-view]').forEach((button) => {
        button.addEventListener('click', () => {
            const client = button.getAttribute('data-view') === 'client';
            app.classList.toggle('sprint-client-view', client);
            app.querySelectorAll('[data-view]').forEach((b) => {
                const active = b === button;
                b.setAttribute('aria-pressed', String(active));
                b.classList.toggle('button-gold', active);
                b.classList.toggle('button-outline', !active);
            });
        });
    });
    app.querySelectorAll('[name="discount"], [name="target"]').forEach((field) => field.addEventListener('input', render));

    buildLines();
    buildOptions();
    render();
}());
