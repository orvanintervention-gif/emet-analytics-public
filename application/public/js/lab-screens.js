/*
 * ÉMET Lab : les écrans d'application de la galerie (fiche client, devis).
 * Le visiteur clique DANS l'écran et l'application réagit. Tout reste dans le navigateur : rien n'est envoyé.
 * Le texte est toujours inséré avec textContent (jamais en HTML).
 */
(function () {
    'use strict';

    const core = window.EmetLabCore;
    if (!core) {
        return;
    }

    const $ = (root, selector) => root.querySelector(selector);
    const $$ = (root, selector) => Array.from(root.querySelectorAll(selector));
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        if (text !== undefined) {
            node.textContent = text;
        }
        return node;
    };
    const euros = (amount) => core.formatEuros(amount);
    const readJson = (root) => {
        try {
            const script = $(root, 'script[data-lab-screen-data]');
            return script ? JSON.parse(script.textContent) : {};
        } catch (error) {
            return {};
        }
    };
    const reducedMotion = () => window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const restart = (node, className) => {
        node.classList.remove(className);
        void node.offsetWidth;
        node.classList.add(className);
    };

    /* Une notification discrète en bas de la fenêtre de l'application (réussite d'une action). */
    const toast = (screen, text) => {
        const win = $(screen, '.ls-window');
        if (!win) {
            return;
        }
        let box = $(win, '.ls-toast');
        if (!box) {
            box = el('div', 'ls-toast');
            box.setAttribute('role', 'status');
            win.append(box);
        }
        box.textContent = '✓ ' + text;
        restart(box, 'is-visible');
        clearTimeout(box.lsTimer);
        box.lsTimer = setTimeout(() => box.classList.remove('is-visible'), 2600);
    };

    /* Le guide, à côté de l'écran : une étape réussie est cochée, annoncée, et le parcours terminé est signalé. */
    const goalDone = (screen, index) => {
        const card = screen.closest('[data-lab-example]');
        const goal = card && $(card, '[data-lab-goal="' + index + '"]');
        if (!goal || goal.classList.contains('is-done')) {
            return;
        }
        goal.classList.add('is-done');
        toast(screen, goal.textContent.trim());
        const reset = $(card, '[data-lab-reset]');
        if (reset) {
            reset.hidden = false;
        }
        const goals = $$(card, '[data-lab-goal]');
        const done = $(card, '[data-lab-guide-done]');
        if (done && goals.every((item) => item.classList.contains('is-done'))) {
            done.hidden = false;
        }
    };

    /* Fait défiler un chiffre affiché depuis son ancienne valeur (300 ms), si le texte ne contient qu'un nombre. */
    const animateNumber = (node) => {
        const before = core.parseDisplayedNumber(node.dataset.lsShown);
        const after = core.parseDisplayedNumber(node.textContent);
        node.dataset.lsShown = node.textContent;
        if (!before || !after || before.value === after.value || reducedMotion()) {
            return;
        }
        const target = node.textContent;
        const start = performance.now();
        const step = (now) => {
            const t = Math.min(1, (now - start) / 300);
            const eased = 1 - Math.pow(1 - t, 3);
            if (node.dataset.lsShown !== target) {
                return; // une autre valeur est arrivée entre-temps
            }
            node.textContent = t < 1 ? core.formatDisplayedNumber(after, before.value + (after.value - before.value) * eased) : target;
            if (t < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    };

    /*
     * Signale ce qui vient de changer : un badge « pop », un chiffre qui défile, un éclat ; un champ refusé est
     * marqué en erreur (bordure, aria-invalid, léger tremblement) et reçoit le focus.
     */
    const flash = (node) => {
        if (!node) {
            return;
        }
        if (/^(INPUT|SELECT|TEXTAREA)$/.test(node.tagName)) {
            node.setAttribute('aria-invalid', 'true');
            restart(node, 'ls-invalid');
            node.focus({ preventScroll: true });
            clearTimeout(node.lsTimer);
            node.lsTimer = setTimeout(() => {
                node.classList.remove('ls-invalid');
                node.removeAttribute('aria-invalid');
            }, 1800);
            return;
        }
        if (node.classList.contains('ls-badge')) {
            restart(node, 'ls-pop');
            return;
        }
        animateNumber(node);
        restart(node, 'ls-flash');
    };

    /* Les lignes ajoutées glissent en place ; un bloc qui apparaît se déplie en fondu. */
    const watch = (screen) => {
        const counts = new WeakMap();
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && mutation.attributeName === 'hidden' && !mutation.target.hidden) {
                    restart(mutation.target, 'ls-reveal');
                }
                if (mutation.type === 'childList') {
                    const parent = mutation.target;
                    const before = counts.has(parent) ? counts.get(parent) : parent.children.length - mutation.addedNodes.length + mutation.removedNodes.length;
                    counts.set(parent, parent.children.length);
                    const added = Array.from(mutation.addedNodes).filter((node) => node.nodeType === 1);
                    if (!added.length || parent.children.length <= before) {
                        return; // un simple nouveau rendu, sans ligne de plus : rien ne bouge
                    }
                    const fresh = added.length === 1 ? added[0] : (parent.firstElementChild === added[0] && mutation.previousSibling === null && parent.lastElementChild !== added[added.length - 1] ? added[0] : added[added.length - 1]);
                    if (!fresh.classList.contains('ls-toast')) {
                        restart(fresh, 'ls-enter');
                    }
                }
            });
        });
        observer.observe(screen, { subtree: true, childList: true, attributes: true, attributeFilter: ['hidden'] });
        // Les chiffres de départ sont mémorisés pour pouvoir défiler au premier changement.
        $$(screen, 'strong, dd, td, span, p').forEach((node) => {
            if (!node.children.length && core.parseDisplayedNumber(node.textContent.trim())) {
                node.dataset.lsShown = node.textContent;
            }
        });
        return observer;
    };

    /* ---------- Fiche client ---------- */

    function initClient(screen) {
        const history = $(screen, '[data-fc-history]');
        const historyCount = $(screen, '[data-fc-history-count]');
        const tagsBox = $(screen, '[data-fc-tags]');
        const tagInput = $(screen, '[data-fc-tag-input]');
        let tags = $$(tagsBox, '.ls-tag').map((tag) => tag.textContent);

        const log = (title, detail) => {
            const item = el('li');
            item.append(el('strong', '', title), el('span', '', detail));
            history.prepend(item);
            historyCount.textContent = String(history.children.length);
            flash(historyCount);
        };

        const indicator = $(screen, '.ls-tab-indicator');
        const moveIndicator = (tab) => {
            if (indicator && tab) {
                indicator.style.width = tab.offsetWidth + 'px';
                indicator.style.transform = 'translateX(' + tab.offsetLeft + 'px)';
            }
        };
        requestAnimationFrame(() => moveIndicator($(screen, '[data-fc-tab].is-active')));
        window.addEventListener('resize', () => moveIndicator($(screen, '[data-fc-tab].is-active')));
        $$(screen, '[data-fc-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                moveIndicator(tab);
                $$(screen, '[data-fc-tab]').forEach((other) => {
                    const active = other === tab;
                    other.classList.toggle('is-active', active);
                    other.setAttribute('aria-selected', String(active));
                });
                $$(screen, '[data-fc-panel]').forEach((panel) => {
                    panel.hidden = panel.dataset.fcPanel !== tab.dataset.fcTab;
                });
                if (tab.dataset.fcTab === 'historique') {
                    goalDone(screen, 2);
                }
            });
        });

        const promote = $(screen, '[data-fc-promote]');
        promote.addEventListener('click', () => {
            const status = $(screen, '[data-fc-status]');
            status.textContent = 'Client actif';
            status.classList.add('is-positive');
            flash(status);
            promote.textContent = 'Client actif ✓';
            promote.disabled = true;
            $(screen, '.ls-avatar').classList.add('is-active');
            log('Statut mis à jour', 'Prospect → Client actif');
            goalDone(screen, 0);
        });

        const makeRemovable = (chip) => {
            const label = chip.textContent;
            const remove = el('button', 'ls-tag-remove', '×');
            remove.type = 'button';
            remove.setAttribute('aria-label', 'Retirer l’étiquette : ' + label);
            remove.addEventListener('click', () => {
                tags = tags.filter((tag) => tag !== label);
                chip.remove();
                log('Étiquette retirée', label);
            });
            chip.append(remove);
        };
        $$(tagsBox, '.ls-tag').forEach(makeRemovable);
        const addTag = () => {
            const result = core.addClientTag(tags, tagInput.value);
            if (!result.added) {
                flash(tagInput);
                return;
            }
            tags = result.tags;
            const chip = el('span', 'ls-tag', tags[tags.length - 1]);
            makeRemovable(chip);
            tagsBox.append(chip);
            flash(chip);
            tagInput.value = '';
            log('Étiquette ajoutée', tags[tags.length - 1]);
            goalDone(screen, 1);
        };
        $(screen, '[data-fc-tag-add]').addEventListener('click', addTag);
        tagInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addTag();
            }
        });

        $$(screen, '[data-fc-field]').forEach((field) => {
            let previous = field.value;
            field.addEventListener('change', () => {
                const value = field.value.trim();
                const valid = field.type === 'email' ? /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) : field.type === 'tel' ? value.replace(/\D/g, '').length >= 9 : true;
                if (value && !valid) {
                    flash(field);
                    return;
                }
                if (field.value.trim() !== previous.trim()) {
                    previous = field.value;
                    log(field.dataset.fcField + ' mis à jour', field.value.trim() || '(vide)');
                }
            });
        });
    }

    /* ---------- Devis ---------- */

    function initQuote(screen) {
        const data = readJson(screen);
        const catalogue = Array.isArray(data.catalogue) ? data.catalogue : [];
        let lines = (Array.isArray(data.lines) ? data.lines : []).map((line) => ({ ...line }));
        let discount = 0;
        let vatMode = 'franchise';
        let finalized = false;
        let lastTotal = null;

        const body = $(screen, '[data-qt-lines]');
        const status = $(screen, '[data-qt-status]');
        const finalize = $(screen, '[data-qt-finalize]');

        const reopen = () => {
            if (finalized) {
                finalized = false;
                status.textContent = 'Brouillon';
                status.classList.remove('is-positive');
                finalize.disabled = false;
                finalize.textContent = 'Marquer comme chiffré';
            }
        };

        function render() {
            const quote = core.computeQuote(lines, { discount_percent: discount, vat_mode: vatMode });
            body.replaceChildren();
            quote.lines.forEach((line, index) => {
                const row = el('tr');
                row.append(el('td', '', line.label));
                const qtyCell = el('td');
                const qty = el('input');
                qty.type = 'number';
                qty.min = '0';
                qty.max = '99';
                qty.step = '1';
                qty.value = String(line.quantity);
                qty.className = 'ls-qty';
                qty.setAttribute('aria-label', 'Quantité : ' + line.label);
                qty.addEventListener('change', () => {
                    lines[index].quantity = Math.max(0, Math.min(99, Math.round(Number(qty.value) || 0)));
                    reopen();
                    render();
                    goalDone(screen, 0);
                });
                const stepper = el('span', 'ls-stepper');
                [['−', -1], ['+', 1]].forEach(([sign, delta]) => {
                    const button = el('button', 'ls-step', sign);
                    button.type = 'button';
                    button.setAttribute('aria-label', (delta < 0 ? 'Retirer un : ' : 'Ajouter un : ') + line.label);
                    button.addEventListener('click', () => {
                        lines[index].quantity = Math.max(0, Math.min(99, Number(lines[index].quantity) + delta));
                        reopen();
                        render();
                        goalDone(screen, 0);
                    });
                    stepper.append(button);
                });
                stepper.insertBefore(qty, stepper.lastChild);
                qtyCell.append(stepper);
                row.append(qtyCell, el('td', '', euros(line.unit)), el('td', 'ls-num', euros(line.total)));
                const removeCell = el('td');
                const remove = el('button', 'ls-icon-button', '×');
                remove.type = 'button';
                remove.setAttribute('aria-label', 'Retirer : ' + line.label);
                remove.addEventListener('click', () => {
                    lines.splice(index, 1);
                    reopen();
                    render();
                });
                removeCell.append(remove);
                row.append(removeCell);
                body.append(row);
            });
            if (!quote.lines.length) {
                const empty = el('tr');
                const cell = el('td', 'ls-empty', 'Aucune ligne : ajoutez une prestation du catalogue.');
                cell.colSpan = 5;
                empty.append(cell);
                body.append(empty);
            }

            [['[data-qt-subtotal]', euros(quote.subtotal)], ['[data-qt-discount-amount]', quote.discount > 0 ? '− ' + euros(quote.discount) : euros(0)], ['[data-qt-vat-amount]', quote.vatRate ? euros(quote.vat) : 'Non applicable']].forEach(([selector, text]) => {
                const node = $(screen, selector);
                if (node.textContent !== text) {
                    node.textContent = text;
                    animateNumber(node);
                }
            });
            const total = $(screen, '[data-qt-total]');
            total.textContent = euros(quote.total) + (quote.vatRate ? ' TTC' : ' HT');
            if (lastTotal !== null && lastTotal !== quote.totalCents) {
                flash(total);
            }
            lastTotal = quote.totalCents;
            finalize.disabled = finalized || !quote.lines.length;
        }

        $(screen, '[data-qt-add]').addEventListener('click', () => {
            const item = catalogue[Number($(screen, '[data-qt-catalogue]').value)];
            if (!item) {
                return;
            }
            const existing = lines.find((line) => line.label === item.label);
            if (existing) {
                existing.quantity = Math.min(99, Number(existing.quantity) + 1);
            } else {
                lines.push({ label: item.label, quantity: 1, unit_price: item.unit_price });
            }
            reopen();
            render();
            goalDone(screen, 1);
        });

        const discountInput = $(screen, '[data-qt-discount]');
        discountInput.addEventListener('input', () => {
            discount = Math.max(0, Math.min(30, Math.round(Number(discountInput.value) || 0)));
            $(screen, '[data-qt-discount-out]').textContent = discount + ' %';
            reopen();
            render();
            goalDone(screen, 2);
        });

        $$(screen, '[data-qt-vat]').forEach((button) => {
            button.addEventListener('click', () => {
                vatMode = button.dataset.qtVat;
                $$(screen, '[data-qt-vat]').forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
                reopen();
                render();
                goalDone(screen, 2);
            });
        });

        finalize.addEventListener('click', () => {
            finalized = true;
            status.textContent = 'Brouillon chiffré';
            status.classList.add('is-positive');
            flash(status);
            finalize.textContent = 'Chiffré ✓';
            finalize.disabled = true;
            goalDone(screen, 3);
        });

        render();
    }

    /* ---------- Commande client : brouillon, puis confirmation qui réserve le stock ---------- */

    function initOrder(screen) {
        const data = readJson(screen);
        const articles = Array.isArray(data.articles) ? data.articles : [];
        const lines = [];
        let confirmed = false;
        const body = $(screen, '[data-co-lines]');
        const confirm = $(screen, '[data-co-confirm]');
        const message = $(screen, '[data-co-message]');
        const status = $(screen, '[data-co-status]');

        const reservedText = (index, reserved) => articles[index].stock + ' en stock · ' + (reserved || 0) + ' réservé' + ((reserved || 0) > 1 ? 's' : '');

        function render() {
            body.replaceChildren();
            let totalCents = 0;
            lines.forEach((line, index) => {
                const article = articles[line.article];
                const lineCents = Math.round(article.unit_price * 100) * line.quantity;
                totalCents += lineCents;
                const row = el('tr');
                row.append(el('td', '', article.label), el('td', '', String(line.quantity)), el('td', '', euros(article.unit_price)), el('td', 'ls-num', euros(lineCents / 100)));
                const removeCell = el('td');
                if (!confirmed) {
                    const remove = el('button', 'ls-icon-button', '×');
                    remove.type = 'button';
                    remove.setAttribute('aria-label', 'Retirer : ' + article.label);
                    remove.addEventListener('click', () => {
                        lines.splice(index, 1);
                        message.textContent = '';
                        message.classList.remove('is-warning');
                        render();
                    });
                    removeCell.append(remove);
                }
                row.append(removeCell);
                body.append(row);
            });
            if (!lines.length) {
                const empty = el('tr');
                const cell = el('td', 'ls-empty', 'Brouillon vide : ajoutez un article.');
                cell.colSpan = 5;
                empty.append(cell);
                body.append(empty);
            }
            const total = $(screen, '[data-co-total]');
            total.textContent = euros(totalCents / 100) + ' HT';
            flash(total);
            confirm.disabled = confirmed || !lines.length;
        }

        $(screen, '[data-co-add]').addEventListener('click', () => {
            if (confirmed) {
                return;
            }
            const article = Number($(screen, '[data-co-article]').value);
            const quantity = Math.max(1, Math.min(20, Math.round(Number($(screen, '[data-co-qty]').value) || 1)));
            const existing = lines.find((line) => line.article === article);
            if (existing) {
                existing.quantity = Math.min(20, existing.quantity + quantity);
            } else {
                lines.push({ article, quantity });
            }
            message.textContent = '';
            render();
            goalDone(screen, 0);
        });

        confirm.addEventListener('click', () => {
            const result = core.reserveOrder(articles, lines);
            if (!result.ok) {
                message.textContent = result.reason;
                message.classList.add('is-warning');
                $$(body, 'tr').forEach((row, index) => {
                    const line = lines[index];
                    const over = line && result.reason.includes('« ' + articles[line.article].label + ' »');
                    row.classList.toggle('ls-row-error', Boolean(over));
                });
                flash($(screen, '[data-co-qty]'));
                return;
            }
            confirmed = true;
            message.classList.remove('is-warning');
            message.textContent = 'Commande confirmée : le stock est réservé pour elle.';
            markSteps(screen, 'Confirmée');
            $(screen, '[data-co-next]').hidden = false;
            status.textContent = 'Confirmée';
            status.classList.add('is-positive');
            flash(status);
            confirm.textContent = 'Confirmée ✓';
            Object.keys(result.reserved).forEach((index) => {
                const cell = $(screen, '[data-co-stock-line="' + index + '"]');
                cell.textContent = reservedText(Number(index), result.reserved[index]);
                flash(cell);
                const gauge = $(screen, '[data-co-gauge="' + index + '"]');
                if (gauge) {
                    gauge.style.width = Math.round((result.reserved[index] / Math.max(1, articles[index].stock)) * 100) + '%';
                }
            });
            $$(screen, '[data-co-add-row] select, [data-co-add-row] input, [data-co-add-row] button').forEach((field) => { field.disabled = true; });
            render();
            goalDone(screen, 1);
        });

        render();
    }

    /* ---------- Facture brouillon : préparée depuis la commande, total repris ; rien n'est émis ---------- */

    function initInvoice(screen) {
        const prepare = $(screen, '[data-fa-prepare]');
        const draft = $(screen, '[data-fa-draft]');
        const takeTotal = $(screen, '[data-fa-total-button]');

        prepare.addEventListener('click', () => {
            draft.hidden = false;
            $(screen, '[data-fa-title]').textContent = 'Brouillon de facture';
            const status = $(screen, '[data-fa-status]');
            status.textContent = 'Brouillon interne';
            status.hidden = false;
            flash(status);
            prepare.textContent = 'Brouillon préparé ✓';
            prepare.disabled = true;
            goalDone(screen, 0);
        });

        takeTotal.addEventListener('click', () => {
            const total = $(screen, '[data-fa-total]');
            total.dataset.lsShown = '0 € HT';
            total.textContent = '75 € HT';
            flash(total);
            takeTotal.textContent = 'Total repris ✓';
            takeTotal.disabled = true;
            goalDone(screen, 1);
        });
    }

    /* ---------- Agenda de l'équipe : ajouter, ajouter un participant, confirmer ---------- */

    function initAgenda(screen) {
        const message = $(screen, '[data-ag-message]');
        const slotSelect = $(screen, '[data-ag-slot]');

        $(screen, '[data-ag-add]').addEventListener('click', () => {
            const option = slotSelect.options[slotSelect.selectedIndex];
            if (!option) {
                message.textContent = 'Tous les créneaux proposés sont déjà pris dans cet exemple.';
                return;
            }
            const [day, time] = option.value.split('|');
            const title = String($(screen, '[data-ag-title]').value || '').replace(/\s+/g, ' ').trim().slice(0, 60) || 'Rendez-vous';
            const column = $(screen, '[data-ag-day="' + day + '"]');
            const event = el('div', 'ls-event is-new');
            const badge = el('span', 'ls-badge', 'À confirmer');
            const who = el('span', '', 'Aucun participant');
            event.append(el('span', 'ls-event-time', time), el('strong', '', title), who, badge);

            const actions = el('div', 'ls-event-actions');
            const team = el('select');
            team.setAttribute('aria-label', 'Participant : ' + title);
            ['Équipe A', 'Équipe B'].forEach((name) => team.append(el('option', '', name)));
            const addPerson = el('button', 'ls-button', 'Ajouter');
            addPerson.type = 'button';
            const confirm = el('button', 'ls-button ls-button-gold', 'Confirmer');
            confirm.type = 'button';
            actions.append(team, addPerson, confirm);
            event.append(actions);

            const people = [];
            addPerson.addEventListener('click', () => {
                if (!people.includes(team.value)) {
                    people.push(team.value);
                    who.replaceChildren(...people.map((name) => {
                        const chip = el('span', 'ls-person', name);
                        chip.prepend(el('i', '', name.replace('Équipe ', '')));
                        return chip;
                    }));
                    flash(who);
                    goalDone(screen, 1);
                }
            });
            confirm.addEventListener('click', () => {
                badge.textContent = 'Confirmé';
                badge.classList.add('is-positive');
                flash(badge);
                actions.remove();
                event.classList.remove('is-new');
                event.classList.add('is-confirmed');
                message.textContent = 'Rendez-vous confirmé dans l’agenda de l’équipe.';
                goalDone(screen, 2);
            });

            column.append(event);
            flash(event);
            option.remove();
            message.textContent = 'Rendez-vous ajouté : ' + option.textContent + '.';
            goalDone(screen, 0);
        });
    }

    /* ---------- Stock : préparer un mouvement, le confirmer ; alerte sous le seuil ---------- */

    function initStock(screen) {
        const data = readJson(screen);
        let stock = Number(data.stock) || 0;
        const threshold = Number(data.threshold) || 0;
        let type = 'out';
        let pending = null;
        const box = $(screen, '[data-st-preview-box]');
        const text = $(screen, '[data-st-preview-text]');
        const commit = $(screen, '[data-st-commit]');

        function render() {
            const level = $(screen, '[data-st-level]');
            level.textContent = stock + ' unité' + (stock > 1 ? 's' : '');
            flash(level);
            $(screen, '[data-st-bar]').style.width = Math.min(100, Math.round((stock / 20) * 100)) + '%';
            const below = stock < threshold;
            $(screen, '[data-st-alert]').hidden = !below;
            const badge = $(screen, '[data-st-badge]');
            badge.textContent = below ? 'À réapprovisionner' : 'Stock suffisant';
            badge.classList.toggle('is-warning', below);
        }

        $$(screen, '[data-st-type]').forEach((button) => {
            button.addEventListener('click', () => {
                type = button.dataset.stType;
                $$(screen, '[data-st-type]').forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
                box.hidden = true;
                pending = null;
            });
        });

        $(screen, '[data-st-preview]').addEventListener('click', () => {
            const quantity = Number($(screen, '[data-st-qty]').value);
            const preview = core.previewStockMove(stock, threshold, type, quantity);
            box.hidden = false;
            if (!preview.ok) {
                pending = null;
                text.textContent = preview.reason;
                commit.hidden = true;
                return;
            }
            pending = { quantity: Math.round(quantity), after: preview.after };
            $(screen, '[data-st-before]').style.width = Math.min(100, Math.round((stock / 20) * 100)) + '%';
            const afterBar = $(screen, '[data-st-after]');
            afterBar.style.width = Math.min(100, Math.round((preview.after / 20) * 100)) + '%';
            afterBar.classList.toggle('is-low', preview.below);
            text.textContent = (type === 'out' ? 'Sortie' : 'Entrée') + ' de ' + pending.quantity + ' : ' + stock + ' → ' + preview.after + ' unités' + (preview.below ? ' (sous le seuil de ' + threshold + ')' : '') + '. Rien n’est encore enregistré.';
            commit.hidden = false;
            flash(text);
        });

        commit.addEventListener('click', () => {
            if (!pending) {
                return;
            }
            const before = stock;
            stock = pending.after;
            const item = el('li');
            item.className = type === 'out' ? 'is-out' : 'is-in';
            item.append(el('strong', '', (type === 'out' ? '↓ Sortie' : '↑ Entrée') + ' de ' + pending.quantity), el('span', '', before + ' → ' + stock + ' unités'));
            $(screen, '[data-st-history]').prepend(item);
            pending = null;
            box.hidden = true;
            render();
            if (type === 'out') {
                goalDone(screen, 0);
            }
            if (stock < threshold) {
                goalDone(screen, 1);
            }
            if (type === 'in') {
                goalDone(screen, 2);
            }
        });

        render();
    }

    /* Ajoute une ligne en tête d'un historique. */
    const logInto = (list, title, detail) => {
        const item = el('li');
        item.append(el('strong', '', title), el('span', '', detail));
        list.prepend(item);
        flash(item);
    };

    /* ---------- Service client : attribuer, résoudre, puis la note du client ---------- */

    function initService(screen) {
        let status = 'Nouvelle';
        const badge = $(screen, '[data-sc-status]');
        const history = $(screen, '[data-sc-history]');
        const resolve = $(screen, '[data-sc-resolve]');

        const setStatus = (next) => {
            status = next;
            badge.textContent = next;
            badge.classList.toggle('is-positive', next === 'Résolue');
            flash(badge);
            const order = ['Nouvelle', 'En cours', 'Résolue'];
            $$(screen, '[data-sc-step]').forEach((step) => {
                const index = order.indexOf(step.dataset.scStep);
                step.classList.toggle('is-done', index < order.indexOf(next));
                step.classList.toggle('is-current', step.dataset.scStep === next);
            });
        };

        $(screen, '[data-sc-assign]').addEventListener('click', () => {
            const next = core.serviceTicketNext(status, 'assign');
            if (!next) {
                return;
            }
            const person = $(screen, '[data-sc-person]').value;
            $(screen, '[data-sc-owner]').textContent = person;
            setStatus(next);
            resolve.disabled = false;
            logInto(history, 'Demande attribuée', person);
            goalDone(screen, 0);
        });

        resolve.addEventListener('click', () => {
            const next = core.serviceTicketNext(status, 'resolve');
            if (!next) {
                return;
            }
            setStatus(next);
            $$(screen, '[data-sc-assign-row] select, [data-sc-assign-row] button').forEach((field) => { field.disabled = true; });
            resolve.textContent = 'Résolue ✓';
            $(screen, '[data-sc-rating]').hidden = false;
            logInto(history, 'Demande résolue', 'réponse apportée au client');
            goalDone(screen, 1);
        });

        let noteItem = null;
        const stars = $$(screen, '[data-sc-note]');
        stars.forEach((button, position) => {
            button.addEventListener('click', () => {
                if (!core.serviceTicketNext(status, 'rate')) {
                    return;
                }
                stars.forEach((other) => other.setAttribute('aria-pressed', String(Number(other.dataset.scNote) <= Number(button.dataset.scNote))));
                if (noteItem) {
                    noteItem.lastChild.textContent = button.dataset.scNote + ' sur 5 (modifiée)';
                    flash(noteItem.lastChild);
                } else {
                    logInto(history, 'Note du client enregistrée', button.dataset.scNote + ' sur 5');
                    noteItem = history.firstElementChild;
                }
                goalDone(screen, 2);
            });
            button.addEventListener('keydown', (event) => {
                const next = event.key === 'ArrowRight' ? stars[position + 1] : event.key === 'ArrowLeft' ? stars[position - 1] : null;
                if (next) {
                    event.preventDefault();
                    next.focus();
                }
            });
        });
    }

    /* ---------- Projet et tâches : ajouter, terminer ; l'avancement suit ---------- */

    function initProject(screen) {
        const data = readJson(screen);
        const tasks = (Array.isArray(data.tasks) ? data.tasks : []).map((task) => ({ label: String(task.label), done: Boolean(task.done) }));
        const list = $(screen, '[data-pt-tasks]');
        const input = $(screen, '[data-pt-input]');

        function render() {
            list.replaceChildren();
            tasks.forEach((task, index) => {
                const item = el('li', task.done ? 'is-done' : '');
                const label = el('label');
                const box = el('input');
                box.type = 'checkbox';
                box.checked = task.done;
                box.addEventListener('change', () => {
                    task.done = box.checked;
                    render();
                    if (task.done) {
                        goalDone(screen, 1);
                    }
                });
                label.append(box, el('span', '', task.label));
                item.append(label);
                const moves = el('span', 'ls-moves');
                [['↑', -1, 'Monter : '], ['↓', 1, 'Descendre : ']].forEach(([sign, delta, text]) => {
                    const move = el('button', 'ls-icon-button', sign);
                    move.type = 'button';
                    move.setAttribute('aria-label', text + task.label);
                    move.disabled = index + delta < 0 || index + delta >= tasks.length;
                    move.addEventListener('click', () => {
                        const [moved] = tasks.splice(index, 1);
                        tasks.splice(index + delta, 0, moved);
                        render();
                        const again = $$(list, '.ls-moves button')[(index + delta) * 2 + (delta < 0 ? 0 : 1)];
                        if (again && !again.disabled) {
                            again.focus({ preventScroll: true });
                        }
                    });
                    moves.append(move);
                });
                item.append(moves);
                list.append(item);
                if (index === tasks.length - 1 && task.isNew) {
                    flash(item);
                    delete task.isNew;
                }
            });
            const progress = core.projectProgress(tasks);
            $(screen, '[data-pt-bar]').style.width = progress.percent + '%';
            const percent = $(screen, '[data-pt-percent]');
            if (percent.textContent !== progress.percent + ' %') {
                percent.textContent = progress.percent + ' %';
                animateNumber(percent);
            }
            $(screen, '[data-pt-progress]').textContent = progress.done + ' tâche' + (progress.done > 1 ? 's' : '') + ' terminée' + (progress.done > 1 ? 's' : '') + ' sur ' + progress.total;
            const status = $(screen, '[data-pt-status]');
            const label = progress.complete ? 'Terminé' : 'En cours';
            if (status.textContent !== label) {
                status.textContent = label;
                status.classList.toggle('is-positive', progress.complete);
                flash(status);
            }
            if (progress.complete) {
                goalDone(screen, 2);
            }
        }

        const add = () => {
            const label = String(input.value || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, 48);
            if (!label || tasks.length >= 8 || tasks.some((task) => task.label.toLowerCase() === label.toLowerCase())) {
                flash(input);
                return;
            }
            tasks.push({ label, done: false, isNew: true });
            input.value = '';
            render();
            goalDone(screen, 0);
        };
        $(screen, '[data-pt-add]').addEventListener('click', add);
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                add();
            }
        });

        render();
    }

    /* ---------- Demandes internes : poser, attribuer, répondre (close) ---------- */

    function initRequests(screen) {
        const list = $(screen, '[data-di-list]');
        const question = $(screen, '[data-di-question]');
        const counter = $(screen, '[data-di-open-count]');
        let open = 0;
        const updateCount = () => {
            counter.textContent = open + ' ouverte' + (open > 1 ? 's' : '');
            counter.classList.toggle('is-warning', open > 0);
            flash(counter);
        };

        $(screen, '[data-di-ask]').addEventListener('click', () => {
            const text = String(question.value || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, 80);
            if (!text) {
                flash(question);
                return;
            }
            const item = el('li', 'is-open');
            const who = el('span', '', 'Pas encore attribuée');
            const badge = el('span', 'ls-badge', 'Ouverte');
            item.append(el('strong', '', text), who, badge);

            const actions = el('div', 'ls-event-actions');
            const team = el('select');
            team.setAttribute('aria-label', 'Attribuer : ' + text);
            ['Équipe A', 'Équipe B'].forEach((name) => team.append(el('option', '', name)));
            team.value = 'Équipe B';
            const assign = el('button', 'ls-button', 'Attribuer');
            assign.type = 'button';
            actions.append(team, assign);
            item.append(actions);

            assign.addEventListener('click', () => {
                who.textContent = 'Attribuée à ' + team.value;
                flash(who);
                actions.replaceChildren();
                const answer = el('input');
                answer.type = 'text';
                answer.maxLength = 80;
                answer.value = 'Teinte exemple n° 2';
                answer.setAttribute('aria-label', 'Réponse : ' + text);
                answer.autocomplete = 'off';
                const save = el('button', 'ls-button ls-button-gold', 'Enregistrer la réponse');
                save.type = 'button';
                actions.append(answer, save);
                goalDone(screen, 1);

                save.addEventListener('click', () => {
                    const reply = String(answer.value || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, 80);
                    if (!reply) {
                        flash(answer);
                        return;
                    }
                    who.textContent = team.value;
                    item.append(el('p', 'ls-bubble', reply));
                    badge.textContent = 'Close';
                    badge.classList.add('is-positive');
                    flash(badge);
                    actions.remove();
                    item.classList.remove('is-open');
                    $(screen, '[data-di-closed]').prepend(item);
                    $(screen, '[data-di-empty]').hidden = $(screen, '[data-di-list]').children.length > 0;
                    open = Math.max(0, open - 1);
                    updateCount();
                    goalDone(screen, 2);
                });
            });

            list.prepend(item);
            flash(item);
            $(screen, '[data-di-empty]').hidden = true;
            open += 1;
            updateCount();
            question.value = '';
            goalDone(screen, 0);
        });
    }

    /* ---------- Tableau de bord : ajouter des indicateurs, puis consulter ---------- */

    function initDashboard(screen) {
        const data = readJson(screen);
        const indicators = Array.isArray(data.indicators) ? data.indicators : [];
        const cards = $(screen, '[data-db-cards]');
        const view = $(screen, '[data-db-view]');
        const status = $(screen, '[data-db-status]');
        const shown = [];
        let justAdded = null;
        // Une petite courbe d'EXEMPLE (5 points fixes par indicateur), présentée comme telle.
        const sparkline = (key) => {
            const points = { demandes: [3, 5, 4, 6, 7], devis: [5, 4, 4, 3, 3], 'rendez-vous': [2, 3, 5, 4, 5], stock: [3, 2, 2, 1, 1] }[key] || [1, 2, 3, 2, 3];
            const max = Math.max(...points);
            const ns = 'http://www.w3.org/2000/svg';
            const svg = document.createElementNS(ns, 'svg');
            svg.setAttribute('viewBox', '0 0 80 24');
            svg.setAttribute('class', 'ls-spark');
            svg.setAttribute('aria-hidden', 'true');
            const path = document.createElementNS(ns, 'polyline');
            path.setAttribute('points', points.map((value, index) => (index * 20) + ',' + (22 - (value / max) * 18).toFixed(1)).join(' '));
            svg.append(path);
            return svg;
        };

        function render() {
            cards.replaceChildren();
            if (!shown.length) {
                cards.append(el('p', 'ls-empty', 'Aucun indicateur : choisissez ceux que vous voulez suivre.'));
            }
            shown.forEach((key) => {
                const indicator = indicators.find((item) => item.key === key);
                const card = el('div', 'ls-kpi-card');
                const value = el('strong', 'ls-kpi-value', indicator.value);
                card.append(el('span', '', indicator.label), value, el('small', '', indicator.hint + ' · exemple'), sparkline(key));
                if (justAdded === key) {
                    value.dataset.lsShown = '0';
                    requestAnimationFrame(() => animateNumber(value));
                }
                if (!screen.classList.contains('is-viewing')) {
                    const remove = el('button', 'ls-icon-button', '×');
                    remove.type = 'button';
                    remove.setAttribute('aria-label', 'Retirer : ' + indicator.label);
                    remove.addEventListener('click', () => {
                        shown.splice(shown.indexOf(key), 1);
                        $(screen, '[data-db-add="' + key + '"]').disabled = false;
                        render();
                    });
                    card.append(remove);
                }
                cards.append(card);
            });
            view.disabled = !shown.length || screen.classList.contains('is-viewing');
        }

        $$(screen, '[data-db-add]').forEach((button) => {
            button.addEventListener('click', () => {
                const key = button.dataset.dbAdd;
                if (shown.includes(key)) {
                    return;
                }
                shown.push(key);
                button.disabled = true;
                justAdded = key;
                render();
                justAdded = null;
                flash(cards.lastElementChild);
                if (key === 'demandes') {
                    goalDone(screen, 0);
                }
                if (key === 'devis') {
                    goalDone(screen, 1);
                }
            });
        });

        const edit = $(screen, '[data-db-edit]');
        edit.addEventListener('click', () => {
            screen.classList.remove('is-viewing');
            $(screen, '[data-db-chooser]').hidden = false;
            edit.hidden = true;
            status.textContent = 'En préparation';
            status.classList.remove('is-positive');
            view.textContent = 'Consulter le tableau';
            render();
        });
        view.addEventListener('click', () => {
            screen.classList.add('is-viewing');
            edit.hidden = false;
            $(screen, '[data-db-chooser]').hidden = true;
            status.textContent = 'Consulté';
            status.classList.add('is-positive');
            flash(status);
            view.textContent = 'Consulté ✓';
            render();
            goalDone(screen, 2);
        });

        render();
    }

    /* Frise d'étapes : les étapes passées sont dorées, l'étape en cours est mise en avant. */
    const markSteps = (screen, current) => {
        const items = $$(screen, '[data-step]');
        const index = items.findIndex((item) => item.dataset.step === current);
        items.forEach((item, position) => {
            item.classList.toggle('is-done', position < index);
            item.classList.toggle('is-current', position === index);
        });
    };

    /* Change le texte d'un badge, avec un éclat. */
    const setBadge = (badge, text, positive) => {
        badge.textContent = text;
        badge.classList.toggle('is-positive', Boolean(positive));
        flash(badge);
    };

    /* ---------- Mission et incident : démarrer, signaler, confier ---------- */

    function initMission(screen) {
        let status = 'Planifiée';
        const badge = $(screen, '[data-mi-status]');
        const history = $(screen, '[data-mi-history]');
        const start = $(screen, '[data-mi-start]');

        start.addEventListener('click', () => {
            const next = core.missionNext(status, 'start');
            if (!next) {
                return;
            }
            status = next;
            setBadge(badge, status, false);
            start.textContent = 'Démarrée ✓';
            start.disabled = true;
            $(screen, '[data-mi-incident]').hidden = false;
            logInto(history, 'Mission démarrée', 'Équipe A sur place');
            markSteps(screen, status);
            goalDone(screen, 0);
        });

        $(screen, '[data-mi-report]').addEventListener('click', () => {
            const input = $(screen, '[data-mi-incident-text]');
            const text = String(input.value || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, 60);
            const next = core.missionNext(status, 'report');
            if (!next || !text) {
                flash(input);
                return;
            }
            status = next;
            setBadge(badge, status, false);
            badge.classList.add('is-warning');
            $(screen, '[data-mi-report-row]').hidden = true;
            $(screen, '[data-mi-assign-row]').hidden = false;
            logInto(history, 'Incident signalé', text);
            markSteps(screen, status);
            goalDone(screen, 1);
        });

        $(screen, '[data-mi-assign]').addEventListener('click', () => {
            const next = core.missionNext(status, 'assign');
            if (!next) {
                return;
            }
            const person = $(screen, '[data-mi-person]').value;
            status = next;
            badge.classList.remove('is-warning');
            setBadge(badge, status, true);
            $(screen, '[data-mi-assign-row]').hidden = true;
            logInto(history, 'Incident confié', 'pris en charge par ' + person);
            markSteps(screen, status);
            goalDone(screen, 2);
        });
    }

    /* ---------- Intervention sur site : contrôles, pièce et temps, référence de preuve ---------- */

    function initIntervention(screen) {
        const badge = $(screen, '[data-is-status]');
        const history = $(screen, '[data-is-history]');
        const message = $(screen, '[data-is-message]');
        const checks = $$(screen, '[data-is-check]');
        const fields = ['[data-is-checklist]', '[data-is-part]', '[data-is-minutes]', '[data-is-save-work]', '[data-is-proof]', '[data-is-finish]'].map((selector) => $(screen, selector));
        const start = $(screen, '[data-is-start]');
        let workSaved = false;

        $$(screen, '[data-is-min-step]').forEach((step) => {
            step.addEventListener('click', () => {
                const minutes = $(screen, '[data-is-minutes]');
                minutes.value = String(Math.max(5, Math.min(480, (Number(minutes.value) || 0) + Number(step.dataset.isMinStep))));
            });
        });
        start.addEventListener('click', () => {
            fields.forEach((field) => { field.disabled = false; });
            $$(screen, '[data-is-min-step]').forEach((step) => { step.disabled = false; });
            setBadge(badge, 'En cours', false);
            start.textContent = 'Démarrée ✓';
            start.disabled = true;
            logInto(history, 'Intervention démarrée', 'chez Client exemple');
        });

        checks.forEach((box) => {
            box.addEventListener('change', () => {
                const done = checks.filter((item) => item.checked).length;
                const counter = $(screen, '[data-is-count]');
                counter.textContent = done + ' / ' + checks.length;
                counter.classList.toggle('is-complete', done === checks.length);
                if (box.checked) {
                    logInto(history, 'Contrôle fait', box.parentElement.textContent.trim());
                }
                if (done === checks.length) {
                    goalDone(screen, 0);
                }
            });
        });

        $(screen, '[data-is-save-work]').addEventListener('click', () => {
            const minutes = Math.max(5, Math.min(480, Math.round(Number($(screen, '[data-is-minutes]').value) || 0)));
            const part = $(screen, '[data-is-part]').value;
            logInto(history, workSaved ? 'Pièce et temps corrigés' : 'Pièce et temps notés', part + ' · ' + minutes + ' min');
            workSaved = true;
            goalDone(screen, 1);
        });

        $(screen, '[data-is-finish]').addEventListener('click', () => {
            const proof = $(screen, '[data-is-proof]').value;
            const result = core.canFinishIntervention(checks.map((box) => box.checked), proof);
            if (!result.ok) {
                message.textContent = result.reason;
                message.classList.add('is-warning');
                flash(message);
                return;
            }
            message.classList.remove('is-warning');
            message.textContent = 'Intervention terminée. Référence de preuve : ' + core.cleanProofRef(proof) + '.';
            setBadge(badge, 'Terminée', true);
            fields.forEach((field) => { field.disabled = true; });
            $$(screen, '[data-is-min-step]').forEach((step) => { step.disabled = true; });
            logInto(history, 'Intervention terminée', 'référence de preuve ' + core.cleanProofRef(proof));
            goalDone(screen, 2);
        });
    }

    /* ---------- Maintenance : préparer le bon, choisir l'intervenant (dans le module), planifier ---------- */

    function initMaintenance(screen) {
        const badge = $(screen, '[data-mt-status]');
        const person = $(screen, '[data-mt-person]');
        const date = $(screen, '[data-mt-date]');
        const schedule = $(screen, '[data-mt-schedule]');
        const message = $(screen, '[data-mt-message]');
        const prepare = $(screen, '[data-mt-prepare]');

        prepare.addEventListener('click', () => {
            setBadge(badge, 'Préparé', false);
            prepare.textContent = 'Bon préparé ✓';
            prepare.disabled = true;
            [person, date, schedule].forEach((field) => { field.disabled = false; });
            $$(screen, '[data-mt-card], [data-mt-day]').forEach((button) => { button.disabled = false; });
            message.textContent = 'Choisissez l’intervenant, puis la date.';
            goalDone(screen, 0);
        });

        $$(screen, '[data-mt-card]').forEach((card) => {
            card.addEventListener('click', () => {
                $$(screen, '[data-mt-card]').forEach((other) => other.setAttribute('aria-pressed', String(other === card)));
                person.value = card.dataset.mtCard;
                person.dispatchEvent(new Event('change'));
            });
        });
        $$(screen, '[data-mt-day]').forEach((day) => {
            day.addEventListener('click', () => {
                $$(screen, '[data-mt-day]').forEach((other) => other.setAttribute('aria-pressed', String(other === day)));
                date.value = day.dataset.mtDay;
            });
        });
        person.addEventListener('change', () => {
            const who = $(screen, '[data-mt-who]');
            who.textContent = person.value || 'À choisir';
            flash(who);
            if (person.value) {
                goalDone(screen, 1);
            }
        });

        schedule.addEventListener('click', () => {
            if (!person.value) {
                message.textContent = 'Choisissez d’abord l’intervenant.';
                message.classList.add('is-warning');
                $$(screen, '[data-mt-card]').forEach((card) => {
                    restart(card, 'ls-invalid');
                    setTimeout(() => card.classList.remove('ls-invalid'), 1800);
                });
                $(screen, '[data-mt-card]').focus({ preventScroll: true });
                return;
            }
            message.classList.remove('is-warning');
            const when = $(screen, '[data-mt-when]');
            when.textContent = date.value;
            flash(when);
            setBadge(badge, 'Planifié', true);
            $(screen, '[data-mt-stamp]').classList.add('is-visible');
            [person, date, schedule].forEach((field) => { field.disabled = true; });
            $$(screen, '[data-mt-card], [data-mt-day]').forEach((button) => { button.disabled = true; });
            message.textContent = 'Intervention planifiée : ' + person.value + ', ' + date.value + '.';
            goalDone(screen, 2);
        });
    }

    /* ---------- Expédition : départ (le stock sort), puis livraison avec sa référence de preuve ---------- */

    function initShipping(screen) {
        const badge = $(screen, '[data-ex-status]');
        const dispatch = $(screen, '[data-ex-dispatch]');
        const message = $(screen, '[data-ex-message]');

        dispatch.addEventListener('click', () => {
            setBadge(badge, 'Expédiée', false);
            dispatch.textContent = 'Départ enregistré ✓';
            dispatch.disabled = true;
            const stock = $(screen, '[data-ex-stock]');
            stock.textContent = '9 unités';
            flash(stock);
            const reserved = $(screen, '[data-ex-reserved]');
            reserved.textContent = '0 unité (sorties)';
            flash(reserved);
            setBadge($(screen, '[data-ex-line]'), 'Expédié', false);
            markSteps(screen, 'Expédiée');
            $(screen, '[data-ex-proof-row]').hidden = false;
            message.textContent = 'Départ enregistré : 3 unités sorties du stock.';
            goalDone(screen, 0);
        });

        const proofInput = $(screen, '[data-ex-proof]');
        proofInput.addEventListener('input', () => {
            const valid = Boolean(core.cleanProofRef(proofInput.value));
            proofInput.classList.toggle('is-valid', valid);
            $(screen, '[data-ex-hint]').hidden = valid;
        });
        $(screen, '[data-ex-deliver]').addEventListener('click', () => {
            const input = $(screen, '[data-ex-proof]');
            const proof = core.cleanProofRef(input.value);
            if (!proof) {
                message.textContent = 'Indiquez une référence de preuve (3 à 40 caractères : lettres, chiffres, tirets).';
                message.classList.add('is-warning');
                flash(input);
                return;
            }
            goalDone(screen, 1);
            message.classList.remove('is-warning');
            setBadge(badge, 'Livrée, commande clôturée', true);
            setBadge($(screen, '[data-ex-line]'), 'Livré', true);
            $(screen, '[data-ex-proof-row]').hidden = true;
            $(screen, '[data-ex-hint]').hidden = true;
            markSteps(screen, 'Livrée');
            message.textContent = 'Livraison enregistrée avec la référence de preuve ' + proof + ' : la commande est clôturée.';
            goalDone(screen, 2);
        });
    }

    /* Remplace le texte « vide » d'une liste par le premier élément ajouté. */
    const appendItem = (list, text) => {
        $$(list, '.ls-muted-item').forEach((item) => item.remove());
        const item = el('li', '', text);
        list.append(item);
        flash(item);
        return item;
    };
    const cleanText = (value, max) => String(value || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, max);

    /* ---------- Catalogue : fiche, conditionnement, produit associé ---------- */

    function initCatalogue(screen) {
        const packagings = [];
        const relations = [];
        $(screen, '[data-cp-create]').addEventListener('click', () => {
            const input = $(screen, '[data-cp-name]');
            const name = cleanText(input.value, 40);
            if (!name) {
                flash(input);
                return;
            }
            $(screen, '[data-cp-title]').textContent = name;
            setBadge($(screen, '[data-cp-status]'), 'Fiche créée', true);
            $(screen, '[data-cp-create-row]').hidden = true;
            $(screen, '[data-cp-details]').hidden = false;
            goalDone(screen, 0);
        });
        $(screen, '[data-cp-add-packaging]').addEventListener('click', () => {
            const value = $(screen, '[data-cp-packaging]').value;
            if (!packagings.includes(value)) {
                packagings.push(value);
                const list = $(screen, '[data-cp-packagings]');
                const item = appendItem(list, value);
                const remove = el('button', 'ls-tag-remove', '×');
                remove.type = 'button';
                remove.setAttribute('aria-label', 'Retirer : ' + value);
                remove.addEventListener('click', () => {
                    packagings.splice(packagings.indexOf(value), 1);
                    item.remove();
                    if (!list.children.length) {
                        list.append(el('li', 'ls-muted-item', 'Aucun conditionnement.'));
                    }
                });
                item.append(remove);
            }
            goalDone(screen, 1);
        });
        $(screen, '[data-cp-add-relation]').addEventListener('click', () => {
            const value = $(screen, '[data-cp-relation]').value;
            if (!relations.includes(value)) {
                relations.push(value);
                appendItem($(screen, '[data-cp-relations]'), value);
            }
            goalDone(screen, 2);
        });
    }

    /* ---------- Fournisseurs : demande de prix PRÉPARÉE (jamais envoyée), offres, comparaison ---------- */

    function initSuppliers(screen) {
        const chosen = [];
        const prepare = $(screen, '[data-fo-prepare]');
        const message = $(screen, '[data-fo-message]');
        const status = $(screen, '[data-fo-status]');
        const compare = $(screen, '[data-fo-compare]');

        $$(screen, '[data-fo-supplier]').forEach((chip) => {
            chip.addEventListener('click', () => {
                chosen.push(chip.dataset.foSupplier);
                chip.disabled = true;
                chip.textContent = '✓ Fournisseur ' + chip.dataset.foSupplier;
                prepare.disabled = chosen.length < 2;
                if (chosen.length === 2) {
                    goalDone(screen, 0);
                }
            });
        });

        prepare.addEventListener('click', () => {
            setBadge(status, 'Demande de prix préparée', false);
            prepare.disabled = true;
            prepare.textContent = 'Demande de prix préparée ✓';
            message.textContent = 'Demande de prix préparée pour les fournisseurs A et B : elle n’est pas envoyée par cet écran.';
            $(screen, '[data-fo-offers]').hidden = false;
            $(screen, '[data-fo-actions]').hidden = false;
            goalDone(screen, 1);
        });

        $$(screen, '[data-fo-offer]').forEach((input) => {
            input.addEventListener('input', () => {
                const valid = Math.round(Number(input.value) || 0) > 0;
                input.classList.toggle('is-wrong', !valid);
                input.setAttribute('aria-invalid', String(!valid));
                compare.disabled = !valid || $$(screen, '[data-fo-offer]').some((other) => !(Math.round(Number(other.value) || 0) > 0));
            });
        });
        $(screen, '[data-fo-record]').addEventListener('click', () => {
            ['A', 'B'].forEach((key) => {
                const amount = Math.max(0, Math.round(Number($(screen, '[data-fo-offer="' + key + '"]').value) || 0));
                $(screen, '[data-fo-result="' + key + '"]').textContent = amount > 0 ? 'Offre enregistrée' : 'Montant à saisir';
            });
            compare.disabled = false;
            message.textContent = 'Offres reçues enregistrées.';
        });

        compare.addEventListener('click', () => {
            const offers = ['A', 'B'].map((key) => ({ key, amount: Number($(screen, '[data-fo-offer="' + key + '"]').value) }));
            const best = core.cheapestOffer(offers);
            if (!best) {
                message.textContent = 'Saisissez les deux offres avant de comparer.';
                return;
            }
            offers.forEach((offer) => {
                const cell = $(screen, '[data-fo-result="' + offer.key + '"]');
                cell.textContent = offer.key === best.key ? 'Moins chère' : '+ ' + euros(offer.amount - best.amount);
                $(screen, '[data-fo-row="' + offer.key + '"]').classList.toggle('is-best', offer.key === best.key);
            });
            const bars = $(screen, '[data-fo-bars]');
            bars.replaceChildren();
            const max = Math.max(...offers.map((offer) => offer.amount));
            offers.forEach((offer) => {
                const row = el('div', 'ls-bar-row' + (offer.key === best.key ? ' is-best' : ''));
                const track = el('span', 'ls-bar');
                const fill = el('i');
                track.append(fill);
                row.append(el('span', '', 'Fournisseur ' + offer.key), track, el('strong', '', euros(offer.amount)));
                bars.append(row);
                requestAnimationFrame(() => { fill.style.width = Math.round((offer.amount / max) * 100) + '%'; });
            });
            bars.hidden = false;
            setBadge(status, 'Comparée', true);
            message.textContent = 'Offre la moins chère : Fournisseur ' + best.key + ' (' + euros(best.amount) + ' HT).';
            goalDone(screen, 2);
        });
    }

    /* ---------- Commande fournisseur : créée depuis une offre (ligne reprise), validée, reçue ---------- */

    function initPurchase(screen) {
        const offers = readJson(screen);
        const status = $(screen, '[data-pf-status]');
        const message = $(screen, '[data-pf-message]');
        const approve = $(screen, '[data-pf-approve]');
        const receive = $(screen, '[data-pf-receive]');
        let chosen = null;

        $$(screen, '[data-pf-create]').forEach((button) => {
            button.addEventListener('click', () => {
                chosen = offers[button.dataset.pfCreate];
                if (!chosen) {
                    return;
                }
                const row = el('tr');
                const total = Math.round(chosen.qty * chosen.unit * 100) / 100;
                row.append(el('td', '', 'Article exemple · ' + chosen.supplier), el('td', '', String(chosen.qty)), el('td', '', euros(chosen.unit)), el('td', 'ls-num', euros(total)));
                $(screen, '[data-pf-line]').replaceChildren(row);
                $(screen, '[data-pf-title]').textContent = 'Commande à ' + chosen.supplier;
                $(screen, '[data-pf-offers]').hidden = true;
                $(screen, '[data-pf-order]').hidden = false;
                setBadge(status, 'Brouillon', false);
                markSteps(screen, 'Brouillon');
                message.textContent = 'Commande créée depuis l’offre de ' + chosen.supplier + ' : sa ligne est reprise.';
                goalDone(screen, 0);
            });
        });

        approve.addEventListener('click', () => {
            setBadge(status, 'Validée', false);
            markSteps(screen, 'Validée');
            approve.disabled = true;
            approve.textContent = 'Validée ✓';
            receive.disabled = false;
            message.textContent = 'Commande validée.';
            goalDone(screen, 1);
        });

        receive.addEventListener('click', () => {
            setBadge(status, 'Reçue', true);
            markSteps(screen, 'Reçue');
            receive.disabled = true;
            receive.textContent = 'Réception enregistrée ✓';
            message.textContent = 'Réception enregistrée : ' + chosen.qty + ' articles reçus.';
            goalDone(screen, 2);
        });
    }

    /* ---------- Équipe : fiche créée, puis rôle donné (aucune promesse sur les accès) ---------- */

    function initTeam(screen) {
        const list = $(screen, '[data-eq-list]');
        const message = $(screen, '[data-eq-message]');
        const count = () => {
            const badge = $(screen, '[data-eq-count]');
            badge.textContent = list.children.length + ' personnes';
            flash(badge);
        };

        $(screen, '[data-eq-add]').addEventListener('click', () => {
            const input = $(screen, '[data-eq-name]');
            const name = cleanText(input.value, 40);
            if (!name || list.children.length >= 8) {
                flash(input);
                return;
            }
            const item = el('li', 'is-new');
            const initials = name.split(' ').filter(Boolean).slice(0, 2).map((word) => word[0].toUpperCase()).join('');
            const avatar = el('span', 'ls-avatar-sm', initials);
            avatar.setAttribute('aria-hidden', 'true');
            const role = el('span', 'ls-role is-empty', 'Rôle à définir');
            item.append(avatar, el('strong', '', name), role, el('span', 'ls-badge is-positive', 'Fiche créée'));
            const actions = el('div', 'ls-event-actions ls-role-chips');
            actions.setAttribute('role', 'group');
            actions.setAttribute('aria-label', 'Rôle : ' + name);
            ['Intervenant', 'Responsable', 'Administratif'].forEach((label) => {
                const chip = el('button', 'ls-chip', label);
                chip.type = 'button';
                chip.setAttribute('aria-pressed', 'false');
                chip.addEventListener('click', () => {
                    $$(actions, '.ls-chip').forEach((other) => other.setAttribute('aria-pressed', String(other === chip)));
                    role.textContent = label;
                    role.classList.remove('is-empty');
                    flash(role);
                    message.textContent = 'Rôle « ' + label + ' » donné à ' + name + '.';
                    goalDone(screen, 1);
                });
                actions.append(chip);
            });
            item.append(actions);
            list.append(item);
            flash(item);
            input.value = '';
            message.textContent = 'Fiche créée pour ' + name + '.';
            count();
            goalDone(screen, 0);
        });
    }

    /* ---------- Congés : enregistrée pour validation, puis décision ; le solde ne bouge qu'à la validation ---------- */

    function initLeave(screen) {
        let balance = Number(readJson(screen).balance) || 0;
        let days = 0;
        const status = $(screen, '[data-cg-status]');
        const message = $(screen, '[data-cg-message]');
        const decision = $(screen, '[data-cg-decision]');

        $(screen, '[data-cg-request]').addEventListener('click', () => {
            days = Number($(screen, '[data-cg-days]').value);
            const result = core.leaveDecision(balance, days, 'request');
            if (!result.ok) {
                message.textContent = result.reason;
                message.classList.add('is-warning');
                flash(message);
                return;
            }
            message.classList.remove('is-warning');
            setBadge(status, result.status, false);
            const cells = $$(screen, '[data-cg-days-gauge] i');
            cells.forEach((cell, position) => cell.classList.toggle('is-requested', position >= balance - days && position < balance));
            $(screen, '[data-cg-decide="approve"]').title = 'Le solde passera à ' + (balance - days) + ' jours';
            $(screen, '[data-cg-decide="decline"]').title = 'Le solde restera à ' + balance + ' jours';
            $(screen, '[data-cg-request-row]').hidden = true;
            decision.hidden = false;
            message.textContent = 'Demande de ' + days + ' jour' + (days > 1 ? 's' : '') + ' enregistrée pour validation : le solde ne change pas encore.';
            goalDone(screen, 0);
        });

        $$(screen, '[data-cg-decide]').forEach((button) => {
            button.addEventListener('click', () => {
                const result = core.leaveDecision(balance, days, button.dataset.cgDecide);
                balance = result.balance;
                const label = $(screen, '[data-cg-balance]');
                label.textContent = balance + ' jour' + (balance > 1 ? 's' : '');
                flash(label);
                setBadge(status, result.status, result.status === 'Validée');
                $$(screen, '[data-cg-days-gauge] i').forEach((cell, position) => {
                    cell.classList.remove('is-requested');
                    cell.classList.toggle('is-used', position >= balance);
                });
                decision.hidden = true;
                message.textContent = result.status === 'Validée' ? 'Congé validé : le solde passe à ' + balance + ' jours.' : 'Demande refusée : le solde ne change pas.';
                if (result.status === 'Validée') {
                    goalDone(screen, 1);
                }
            });
        });
    }

    /* ---------- Fidélité : points et bon de réduction, deux opérations séparées ---------- */

    function initLoyalty(screen) {
        let points = 0;
        const message = $(screen, '[data-fi-message]');
        const history = $(screen, '[data-fi-history]');
        const show = () => {
            const label = $(screen, '[data-fi-points]');
            label.textContent = points + ' point' + (points > 1 ? 's' : '');
            flash(label);
            $(screen, '[data-fi-level]').style.width = Math.min(100, points) + '%';
        };
        let added = false;

        $(screen, '[data-fi-join]').addEventListener('click', (event) => {
            setBadge($(screen, '[data-fi-status]'), 'Membre', true);
            event.currentTarget.disabled = true;
            event.currentTarget.textContent = 'Inscrit ✓';
            $(screen, '[data-fi-panels]').hidden = false;
            logInto(history, 'Client inscrit', 'au programme de fidélité');
            goalDone(screen, 0);
        });

        const move = (delta, title) => {
            const result = core.loyaltyPoints(points, delta);
            if (!result.ok) {
                message.textContent = result.reason;
                message.classList.add('is-warning');
                flash(message);
                return;
            }
            message.classList.remove('is-warning');
            points = result.points;
            show();
            message.textContent = '';
            logInto(history, title, points + ' point' + (points > 1 ? 's' : '') + ' au total');
            if (delta > 0) {
                added = true;
            } else if (added) {
                goalDone(screen, 1);
            }
        };
        $(screen, '[data-fi-add]').addEventListener('click', () => move(50, '+ 50 points (achat)'));
        $(screen, '[data-fi-use]').addEventListener('click', () => move(-30, '30 points utilisés'));

        $(screen, '[data-fi-coupon-use]').addEventListener('click', (event) => {
            const coupon = $(screen, '[data-fi-coupon]');
            coupon.textContent = 'Bon exemple · utilisé';
            flash(coupon);
            $(screen, '[data-fi-coupon-card]').classList.add('is-used');
            event.currentTarget.disabled = true;
            message.classList.remove('is-warning');
            message.textContent = 'Bon de réduction utilisé : les points ne changent pas (' + points + ' point' + (points > 1 ? 's' : '') + ').';
            logInto(history, 'Bon de réduction utilisé', 'sans toucher aux points');
            goalDone(screen, 2);
        });
    }

    const screens = { 'catalogue-produits': initCatalogue, fournisseurs: initSuppliers, 'commande-fournisseur': initPurchase, equipe: initTeam, conges: initLeave, fidelite: initLoyalty, 'mission-incident': initMission, 'intervention-site': initIntervention, maintenance: initMaintenance, expedition: initShipping, 'fiche-client': initClient, devis: initQuote, 'commande-client': initOrder, facture: initInvoice, 'agenda-equipe': initAgenda, stock: initStock, 'service-client': initService, 'projet-taches': initProject, 'demandes-internes': initRequests, 'tableau-de-bord': initDashboard };
    /* Démarre un écran ; « Recommencer » le remet dans son état d'origine, sans recharger la page. */
    const boot = (screen, pristine) => {
        const init = screens[screen.dataset.labScreen];
        if (!init) {
            return;
        }
        screen.classList.add('is-ready');
        init(screen);
        watch(screen);
        const card = screen.closest('[data-lab-example]');
        const reset = card && $(card, '[data-lab-reset]');
        if (reset && !reset.lsBound) {
            reset.lsBound = true;
            reset.addEventListener('click', () => {
                const current = $(card, '[data-lab-screen]');
                const fresh = pristine.cloneNode(true);
                current.replaceWith(fresh);
                $$(card, '[data-lab-goal]').forEach((goal) => goal.classList.remove('is-done'));
                const done = $(card, '[data-lab-guide-done]');
                if (done) {
                    done.hidden = true;
                }
                reset.hidden = true;
                boot(fresh, pristine);
                const first = $(fresh, 'button:not([disabled]), input, select');
                if (first) {
                    first.focus({ preventScroll: true });
                }
            });
        }
    };
    $$(document, '[data-lab-screen]').forEach((screen) => boot(screen, screen.cloneNode(true)));
}());
