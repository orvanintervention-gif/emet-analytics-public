/* Simulateur de budget de la page /tarifs (lot 2, 29/11).
   Tout se calcule dans le navigateur : rien n'est envoyé, rien n'est enregistré.
   Les prix sont ceux de la grille validée (fichier 15) ; le prix ferme reste celui du devis écrit. */
(function () {
    'use strict';

    var root = document.querySelector('[data-budget-simulator]');
    if (!root) {
        return;
    }

    var form = root.querySelector('form');
    var out = {
        tier: root.querySelector('[data-budget-tier]'),
        amount: root.querySelector('[data-budget-amount]'),
        detail: root.querySelector('[data-budget-detail]'),
        demo: root.querySelector('[data-budget-demo]')
    };
    var founder = parseInt(root.getAttribute('data-founder-price'), 10) || 2190;
    var demos = {
        outil: root.getAttribute('data-demo-outil'),
        fondateur: root.getAttribute('data-demo-fondateur'),
        pro: root.getAttribute('data-demo-pro'),
        plateforme: root.getAttribute('data-demo-plateforme')
    };
    var MODULE = { fonction: 490, integration: 390, paiement: 1290, portail: 790, pwa: 590 };
    var PRO = 4290;
    var PLATEFORME = 7490;

    function euros(n) {
        return n.toLocaleString('fr-FR').replace(/\s/g, ' ') + ' €';
    }

    function read() {
        var data = new FormData(form);
        return {
            functions: parseInt(data.get('functions'), 10) || 1,
            connectors: parseInt(data.get('connectors'), 10) || 0,
            portal: data.get('portal') !== null,
            payment: data.get('payment') !== null,
            pricing: data.get('pricing') !== null,
            pwa: data.get('pwa') !== null
        };
    }

    function compute(c) {
        var extras = [];
        var total;

        if (c.functions > 8) {
            if (c.pricing || c.payment) {
                return { tier: 'Plateforme étendue', amount: 'de 14 490 à 23 490 €', detail: 'À titre indicatif, pour une plateforme de la taille d’ORVAN : un devis par étapes après le cadrage.', demo: demos.plateforme };
            }
            return { tier: 'Sur devis', amount: 'cadrage à 799 €', detail: 'Au-delà de 8 fonctions, on commence par un cadrage d’architecture : les rôles, les parcours, les risques, puis un devis par lot.', demo: demos.pro };
        }

        if (c.pricing && (c.payment || c.functions >= 5)) {
            total = PLATEFORME;
            if (c.pwa) { total += MODULE.pwa; extras.push('application installable'); }
            if (c.connectors > 2) { total += MODULE.integration; extras.push('au moins une intégration de plus'); }
            return { tier: 'Plateforme', amount: 'à partir de ' + euros(total), detail: 'Le prix calculé selon vos règles, le paiement standard, le suivi du client, un espace pro et l’administration' + (extras.length ? ', avec ' + extras.join(', ') : '') + '.', demo: demos.plateforme };
        }

        if (c.functions === 8) {
            total = PRO;
            if (c.payment) { total += MODULE.paiement; extras.push('le paiement intégré'); }
            if (c.pwa) { total += MODULE.pwa; extras.push('l’application installable'); }
            if (c.connectors > 2) { total += MODULE.integration; extras.push('au moins une intégration de plus'); }
            return { tier: 'Application Pro', amount: 'à partir de ' + euros(total), detail: '6 à 8 fonctions, un espace client et 2 connecteurs' + (extras.length ? ', avec ' + extras.join(', ') : '') + '.', demo: demos.pro };
        }

        if (c.functions === 1 && !c.portal && !c.payment && !c.pwa && c.connectors <= 1) {
            // Un prix calculé seul, sur une seule tâche, reste un outil ciblé (la démonstration « demande avec prix »).
            return { tier: 'Outil ciblé', amount: 'de 399 à 790 €', detail: 'Une automatisation ou un mini-parcours testable, selon sa taille.', demo: demos.outil };
        }

        total = founder;
        var spread = 0;
        if (c.functions === 5) { total += MODULE.fonction; spread = MODULE.fonction; extras.push('1 ou 2 fonctions en plus'); }
        if (c.portal) { total += MODULE.portail; extras.push('un portail client'); }
        if (c.payment) { total += MODULE.paiement; extras.push('le paiement intégré'); }
        if (c.pwa) { total += MODULE.pwa; extras.push('l’application installable'); }
        if (c.connectors > 1) { total += (c.connectors - 1) * MODULE.integration; extras.push(c.connectors > 2 ? 'au moins 2 intégrations de plus' : 'une intégration de plus'); }

        var result = {
            tier: 'Édition Fondateur' + (extras.length ? ' et modules' : ''),
            amount: c.connectors > 2 ? 'à partir de ' + euros(total) : (spread ? 'de ' + euros(total) + ' à ' + euros(total + spread) : euros(total)),
            detail: '3 fonctions métier, l’IA, la connexion API nécessaire et la passation IA' + (extras.length ? ', avec ' + extras.join(', ') : '') + '.',
            demo: demos.fondateur
        };
        if (total + spread > PRO) {
            result.detail += ' À ce niveau, l’Application Pro (à partir de 4 290 €) peut être plus intéressante : nous comparons les deux au cadrage.';
        }
        return result;
    }

    function render() {
        var r = compute(read());
        out.tier.textContent = r.tier;
        out.amount.textContent = r.amount;
        out.detail.textContent = r.detail;
        if (r.demo) {
            out.demo.setAttribute('href', r.demo);
        }
    }

    form.addEventListener('change', render);
    form.addEventListener('submit', function (event) { event.preventDefault(); render(); });
    render();
}());
