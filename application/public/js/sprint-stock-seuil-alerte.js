/* Sprint, application 3 : le stock qui prépare votre bon de commande.
   Données fictives ; rien n'est envoyé ni enregistré. Tout est affiché en texte (textContent). */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="stock-seuil-alerte"]');
    if (!app) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const items = JSON.parse($('[data-sprint-data]').textContent).items.map((i) => ({ ...i }));
    const money = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    let validated = false;

    /* Quantité proposée : remonter au double du seuil, arrondi au conditionnement. */
    const suggested = (item) => {
        const missing = item.threshold * 2 - item.stock;
        return missing <= 0 ? 0 : Math.ceil(missing / item.pack) * item.pack;
    };
    const isLow = (item) => item.stock < item.threshold;

    /* Le tableau est redessiné à chaque clic : on remet le curseur sur le même bouton. */
    function button(label, aria, key, onClick, disabled) {
        const b = el('button', 'button button-outline button-small sprint-step', label);
        b.type = 'button';
        b.setAttribute('aria-label', aria);
        b.dataset.key = key;
        b.disabled = Boolean(disabled);
        b.addEventListener('click', () => {
            onClick();
            const again = app.querySelector('[data-key="' + key + '"]');
            if (again && !again.disabled) { again.focus(); } else if (again) { app.querySelector('[data-key="' + key.replace('moins', 'plus') + '"]').focus(); }
        });
        return b;
    }

    function renderItems() {
        const body = $('[data-items]');
        body.replaceChildren();
        items.forEach((item) => {
            const row = el('tr', isLow(item) ? 'is-low' : '');
            const name = el('th');
            name.scope = 'row';
            name.append(el('strong', '', item.label), el('small', '', item.unit + ' · ' + item.supplier));
            const stock = el('td', 'sprint-num');
            stock.append(el('span', '', String(item.stock)));
            if (isLow(item)) {
                stock.append(el('span', 'sprint-badge is-late', 'Sous le seuil'));
            }
            const threshold = el('td');
            const field = document.createElement('input');
            field.type = 'number';
            field.min = '0';
            field.max = '999';
            field.step = '1';
            field.inputMode = 'numeric';
            field.value = String(item.threshold);
            field.setAttribute('aria-label', 'Seuil d’alerte : ' + item.label);
            field.dataset.key = item.id + '-seuil';
            field.addEventListener('change', () => {
                item.threshold = Math.min(999, Math.max(0, Math.round(Number(field.value) || 0)));
                validated = false;
                render();
                app.querySelector('[data-key="' + item.id + '-seuil"]').focus();
            });
            threshold.append(field);
            const moves = el('td', 'sprint-moves');
            moves.append(
                button('− 1', 'Retirer 1 ' + item.unit + ' : ' + item.label, item.id + '-moins', () => { item.stock = Math.max(0, item.stock - 1); validated = false; render(); }, item.stock === 0),
                button('+ 1', 'Ajouter 1 ' + item.unit + ' : ' + item.label, item.id + '-plus', () => { item.stock = Math.min(999, item.stock + 1); validated = false; render(); })
            );
            row.append(name, stock, threshold, moves);
            body.append(row);
        });
    }

    function renderOrder() {
        const box = $('[data-order]');
        box.replaceChildren();
        const lines = items.filter(isLow).map((item) => ({ item, qty: suggested(item) })).filter((l) => l.qty > 0);
        let total = 0;
        if (!lines.length) {
            box.append(el('p', 'sprint-empty', 'Aucun article sous son seuil : rien à commander pour l’instant.'));
        }
        const bySupplier = {};
        lines.forEach((l) => { (bySupplier[l.item.supplier] = bySupplier[l.item.supplier] || []).push(l); });
        Object.keys(bySupplier).forEach((supplier) => {
            const group = el('section', 'sprint-order-group');
            group.append(el('h4', '', supplier));
            const list = el('ul');
            let subtotal = 0;
            bySupplier[supplier].forEach((l) => {
                const amount = Math.round(l.qty * l.item.price * 100);
                subtotal += amount;
                const li = el('li');
                li.append(el('span', '', l.qty + ' × ' + l.item.label + ' (' + l.item.unit + ')'), el('strong', '', money.format(amount / 100)));
                list.append(li);
            });
            total += subtotal;
            group.append(list, el('p', 'sprint-small', 'Sous-total : ' + money.format(subtotal / 100)));
            box.append(group);
        });
        $('[data-order-total]').textContent = lines.length ? 'Total : ' + money.format(total / 100) : '';
        const validate = $('[data-order-validate]');
        validate.disabled = !lines.length || validated;
        $('[data-order-status]').textContent = validated ? 'Bon de commande validé. Démonstration : rien n’est envoyé au fournisseur.' : '';
    }

    function render() {
        renderItems();
        renderOrder();
    }

    $('[data-order-validate]').addEventListener('click', () => {
        validated = true;
        renderOrder();
        $('[data-order-status]').focus();
    });

    render();
}());
