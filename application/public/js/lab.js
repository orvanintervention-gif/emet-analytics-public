/*
 * ÉMET Lab : interface des démonstrations.
 * Tout se passe dans le navigateur : aucune saisie n'est envoyée au serveur.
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
    const readData = (root) => {
        const script = $(root, 'script[data-lab-data]');
        try {
            return script ? JSON.parse(script.textContent) : {};
        } catch (error) {
            return {};
        }
    };
    const euros = core.formatEuros;
    /* Les démonstrations n'utilisent aucune balise <form> : le navigateur ne peut rien envoyer, même sans JavaScript. */
    const fieldOf = (root) => (name) => root.querySelector('[name="' + name + '"]');

    /* ---------- Démonstration 1 : la demande avec son prix ---------- */

    function initRequestDemo(app) {
        const data = readData(app);
        const form = $(app, '[data-request-form]');
        if (!form || !Array.isArray(data.services)) {
            return;
        }
        const field = fieldOf(form);
        const ticket = $(app, '[data-request-ticket]');
        const empty = $(app, '[data-request-empty]');
        const stepsList = $(app, '[data-ticket-steps]');
        const nextButton = $(app, '[data-ticket-next]');
        const kpiCount = $(app, '[data-request-kpi-count]');
        const kpiTotal = $(app, '[data-request-kpi-total]');
        const kpiStatus = $(app, '[data-request-kpi-status]');
        const journalList = $(app, '[data-request-journal]');
        const presetButtons = $$(form, '[data-request-preset]');
        let ticketCount = 0;
        let stepIndex = 0;
        let totalReceived = 0;

        const addJournal = (text) => {
            if (!journalList) {
                return;
            }
            journalList.prepend(el('li', '', text));
            while (journalList.children.length > 5) {
                journalList.lastElementChild.remove();
            }
        };

        const currentService = () => data.services.find((service) => service.id === field('service').value) || data.services[0];

        const readInput = () => ({
            quantity: field('quantity').value,
            distance_km: field('distance_km').value,
            urgent: field('urgent').checked,
        });

        const render = () => {
            const service = currentService();
            presetButtons.forEach((btn) => btn.setAttribute('aria-pressed', String(btn.getAttribute('data-request-preset') === service.id)));
            $(app, '[data-request-unit]').textContent = 'Nombre de ' + service.unit_label;
            field('quantity').max = service.max_quantity;
            const result = core.computeRequestPrice(service, readInput());
            const list = $(app, '[data-request-lines]');
            list.replaceChildren(...result.lines.map((line) => {
                const item = el('li');
                item.append(el('span', '', line.label), el('strong', '', euros(line.amount)));
                return item;
            }));
            $(app, '[data-request-total]').textContent = euros(result.total);
            return { service, result };
        };

        const renderSteps = () => {
            stepsList.replaceChildren(...core.REQUEST_STEPS.map((label, index) => {
                const item = el('li', index < stepIndex ? 'is-done' : (index === stepIndex ? 'is-current' : ''), label);
                if (index === stepIndex) {
                    item.setAttribute('aria-current', 'step');
                }
                return item;
            }));
            const currentLabel = core.REQUEST_STEPS[stepIndex];
            $(app, '[data-ticket-status]').textContent = currentLabel;
            if (kpiStatus) {
                kpiStatus.textContent = currentLabel;
            }
            nextButton.hidden = stepIndex === core.REQUEST_STEPS.length - 1;
        };

        presetButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                field('service').value = btn.getAttribute('data-request-preset');
                render();
            });
        });

        form.addEventListener('input', render);
        form.addEventListener('change', render);
        $(form, '[data-request-send]').addEventListener('click', () => {
            const { service, result } = render();
            ticketCount += 1;
            totalReceived += result.total;
            stepIndex = 0;
            const ref = 'DEM-' + String(1040 + ticketCount);
            $(app, '[data-ticket-ref]').textContent = 'Demande ' + ref;
            $(app, '[data-ticket-service]').textContent = service.label;
            $(app, '[data-ticket-quantity]').textContent = result.quantity + ' ' + service.unit_label;
            $(app, '[data-ticket-distance]').textContent = result.distance + ' km';
            $(app, '[data-ticket-urgency]').textContent = field('urgent').checked ? 'Sous 48 h' : 'Sans urgence';
            $(app, '[data-ticket-details]').textContent = field('details').value.trim() || 'Aucune';
            $(app, '[data-ticket-price]').textContent = euros(result.total);
            if (kpiCount) {
                kpiCount.textContent = String(ticketCount);
            }
            if (kpiTotal) {
                kpiTotal.textContent = euros(totalReceived);
            }
            ticket.hidden = false;
            empty.hidden = true;
            renderSteps();
            addJournal(ref + ' reçue · ' + service.label + ' (' + euros(result.total) + ' HT)');
            ticket.classList.remove('is-new');
            void ticket.offsetWidth;
            ticket.classList.add('is-new');
        });
        nextButton.addEventListener('click', () => {
            stepIndex = core.nextRequestStep(stepIndex);
            renderSteps();
            addJournal('Statut mis à jour → ' + core.REQUEST_STEPS[stepIndex]);
        });
        render();
    }

    /* ---------- Démonstration 2 : le devis ---------- */

    function initQuoteDemo(app) {
        const data = readData(app);
        const form = $(app, '[data-quote-form]');
        if (!form) {
            return;
        }
        const field = fieldOf(form);
        const linesBox = $(app, '[data-quote-lines]');
        let lines = (data.lines || []).map((line) => ({ ...line }));
        let accepted = false;

        const lineField = (label, name, value, attributes) => {
            const wrapper = el('label', 'lab-quote-field');
            wrapper.append(el('span', '', label));
            const input = document.createElement('input');
            input.name = name;
            input.value = value;
            Object.entries(attributes || {}).forEach(([key, attributeValue]) => input.setAttribute(key, attributeValue));
            wrapper.append(input);
            return wrapper;
        };

        const renderEditor = () => {
            linesBox.replaceChildren(...lines.map((line, index) => {
                const row = el('div', 'lab-quote-line');
                row.dataset.index = String(index);
                row.append(
                    lineField('Désignation', 'label', line.label, { maxlength: '80' }),
                    lineField('Qté', 'quantity', line.quantity, { type: 'number', min: '0', step: '0.5', inputmode: 'decimal' }),
                    lineField('Prix unitaire HT (€)', 'unit_price', line.unit_price, { type: 'number', min: '0', step: '0.01', inputmode: 'decimal' }),
                );
                const remove = el('button', 'lab-quote-remove', '×');
                remove.type = 'button';
                remove.setAttribute('aria-label', 'Supprimer la ligne « ' + (line.label || 'sans libellé') + ' »');
                remove.disabled = lines.length === 1;
                remove.addEventListener('click', () => {
                    lines.splice(index, 1);
                    renderEditor();
                    renderDocument();
                });
                row.append(remove);
                return row;
            }));
        };

        const renderDocument = () => {
            const quote = core.computeQuote(lines, {
                discount_percent: field('discount_percent').value,
                vat_mode: field('vat_mode').value,
            });
            $(app, '[data-quote-table]').replaceChildren(...quote.lines.map((line) => {
                const row = el('tr');
                row.append(el('td', '', line.label), el('td', '', String(line.quantity).replace('.', ',')), el('td', '', euros(line.unit)), el('td', '', euros(line.total)));
                return row;
            }));
            $(app, '[data-quote-subtotal]').textContent = euros(quote.subtotal);
            $(app, '[data-quote-discount-row]').hidden = quote.discount === 0;
            $(app, '[data-quote-discount]').textContent = '− ' + euros(quote.discount) + ' (' + quote.discountPercent + ' %)';
            $(app, '[data-quote-vat-label]').textContent = quote.vatRate === 0 ? 'TVA non applicable (franchise en base)' : 'TVA 20 %';
            $(app, '[data-quote-vat]').textContent = euros(quote.vat);
            $(app, '[data-quote-total]').textContent = euros(quote.total) + (quote.vatRate === 0 ? ' HT' : ' TTC');
            const steps = ['à la commande', 'à la version de test', 'à la livraison'];
            $(app, '[data-quote-installments]').replaceChildren(...quote.installments.map((part, index) => {
                const label = part.percent + ' % ' + (steps[index] || '') + ' : ' + euros(part.amount);
                return el('li', accepted && index === 0 ? 'is-due' : '', label);
            }));
            $(app, '[data-quote-status]').textContent = accepted
                ? 'Accepté · premier acompte de ' + euros(quote.installments[0].amount) + ' à facturer'
                : 'En attente de réponse';
            $(app, '[data-quote-status]').classList.toggle('is-accepted', accepted);
        };

        linesBox.addEventListener('input', (event) => {
            const row = event.target.closest('.lab-quote-line');
            if (!row) {
                return;
            }
            const line = lines[Number(row.dataset.index)];
            line[event.target.name] = event.target.value;
            accepted = false;
            renderDocument();
        });
        form.addEventListener('input', (event) => {
            if (!event.target.closest('.lab-quote-line')) {
                accepted = false;
                renderDocument();
            }
        });
        form.addEventListener('change', renderDocument);
        $(app, '[data-quote-add]').addEventListener('click', () => {
            lines.push({ label: 'Nouvelle prestation', quantity: 1, unit_price: 0 });
            renderEditor();
            renderDocument();
            const inputs = $$(linesBox, 'input[name="label"]');
            inputs[inputs.length - 1].select();
        });
        $$(form, '[data-quote-catalog]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.getAttribute('data-quote-catalog'));
                const item = Array.isArray(data.catalog) ? data.catalog[idx] : null;
                if (!item) {
                    return;
                }
                lines.push({ label: item.label, quantity: item.quantity || 1, unit_price: item.unit_price });
                accepted = false;
                renderEditor();
                renderDocument();
            });
        });
        $(app, '[data-quote-accept]').addEventListener('click', () => {
            accepted = true;
            renderDocument();
        });
        $(app, '[data-quote-print]').addEventListener('click', () => {
            document.body.classList.add('lab-printing-quote');
            window.print();
            setTimeout(() => document.body.classList.remove('lab-printing-quote'), 500);
        });
        renderEditor();
        renderDocument();
    }

    /* ---------- Démonstration 3 : le planning ---------- */

    function initPlanningDemo(app) {
        const initial = readData(app);
        const root = $(app, '[data-planning]');
        if (!root || !Array.isArray(initial.missions)) {
            return;
        }
        const clone = (value) => JSON.parse(JSON.stringify(value));
        let state = clone(initial);
        let selected = null;
        let skillFilter = 'all';
        const message = $(root, '[data-planning-message]');
        const skillButtons = $$(root, '[data-planning-skill]');
        const missionById = (id) => state.missions.find((mission) => mission.id === id);

        const say = (text, isError) => {
            message.textContent = text;
            message.classList.toggle('is-error', Boolean(isError));
        };

        const renderSummary = () => {
            const summary = core.planningSummary(state);
            const box = $(root, '[data-planning-summary]');
            const stat = (value, label) => {
                const item = el('div', 'lab-stat');
                item.append(el('strong', '', value), el('span', '', label));
                return item;
            };
            box.replaceChildren(
                stat(String(summary.assignedCount), 'missions planifiées'),
                stat(String(summary.waitingCount), 'en attente'),
                stat(summary.plannedHours + ' h', 'sur ' + summary.capacityHours + ' h disponibles'),
                stat(summary.occupancyPercent + ' %', 'd’occupation'),
            );
        };

        const renderWaiting = () => {
            const assigned = new Set(state.assignments.map((assignment) => assignment.mission));
            const waiting = state.missions.filter((mission) => !assigned.has(mission.id) && (skillFilter === 'all' || mission.skill === skillFilter));
            const list = $(root, '[data-planning-waiting]');
            if (waiting.length === 0) {
                list.replaceChildren(el('li', 'lab-hint', skillFilter === 'all' ? 'Toutes les missions sont planifiées.' : 'Aucune mission en attente pour cette compétence.'));
                return;
            }
            list.replaceChildren(...waiting.map((mission) => {
                const item = el('li');
                const button = el('button', 'lab-mission' + (selected === mission.id ? ' is-selected' : ''));
                button.type = 'button';
                button.setAttribute('aria-pressed', selected === mission.id ? 'true' : 'false');
                button.append(el('strong', '', mission.label), el('span', '', mission.hours + ' h · ' + mission.skill_label));
                button.addEventListener('click', () => {
                    selected = selected === mission.id ? null : mission.id;
                    say(selected ? 'Mission choisie : cliquez sur « Placer ici » dans la bonne case.' : '');
                    render();
                });
                item.append(button);
                return item;
            }));
        };

        const renderBoard = () => {
            const table = $(root, '.lab-planning-table');
            const headRow = el('tr');
            headRow.append(el('th', '', 'Équipe'));
            state.days.forEach((day) => {
                const cell = el('th', '', state.day_labels[day] || day);
                cell.scope = 'col';
                headRow.append(cell);
            });
            table.tHead.replaceChildren(headRow);

            $(root, '[data-planning-body]').replaceChildren(...state.teams.map((team) => {
                const row = el('tr');
                const teamCell = el('th');
                teamCell.scope = 'row';
                teamCell.append(el('strong', '', team.name), el('small', '', team.skills.join(', ').replace('espaces-verts', 'espaces verts').replace('depannage', 'dépannage')));
                row.append(teamCell);
                state.days.forEach((day) => {
                    const cell = el('td');
                    const load = core.dayLoad(state.assignments, state.missions, team.id, day);
                    state.assignments
                        .filter((assignment) => assignment.team === team.id && assignment.day === day)
                        .forEach((assignment) => {
                            const mission = missionById(assignment.mission);
                            const card = el('div', 'lab-slot-mission');
                            card.append(el('span', '', mission.label + ' (' + mission.hours + ' h)'));
                            const remove = el('button', 'lab-slot-remove', 'Retirer');
                            remove.type = 'button';
                            remove.setAttribute('aria-label', 'Retirer « ' + mission.label + ' » du planning');
                            remove.addEventListener('click', () => {
                                state = core.unassignMission(state, mission.id);
                                say('Mission retirée : elle revient dans la liste en attente.');
                                render();
                            });
                            card.append(remove);
                            cell.append(card);
                        });
                    const bar = el('span', 'lab-slot-bar' + (load >= team.capacity_hours ? ' is-full' : ''));
                    const fill = document.createElement('i');
                    fill.style.width = Math.min(100, Math.round((load / Math.max(1, team.capacity_hours)) * 100)) + '%';
                    bar.append(fill);
                    cell.append(bar);
                    cell.append(el('small', 'lab-slot-load' + (load >= team.capacity_hours ? ' is-full' : ''), load + ' / ' + team.capacity_hours + ' h'));
                    if (selected) {
                        const place = el('button', 'lab-slot-place', 'Placer ici');
                        place.type = 'button';
                        place.setAttribute('aria-label', 'Placer la mission chez ' + team.name + ', ' + (state.day_labels[day] || day));
                        place.addEventListener('click', () => {
                            const outcome = core.assignMission(state, selected, team.id, day);
                            if (!outcome.check.ok) {
                                say('Impossible : ' + outcome.check.reason, true);
                                return;
                            }
                            state = outcome.state;
                            say('Mission placée chez ' + team.name + ', ' + (state.day_labels[day] || day).toLowerCase() + '.');
                            selected = null;
                            render();
                        });
                        cell.append(place);
                    }
                    row.append(cell);
                });
                return row;
            }));
        };

        const render = () => {
            renderSummary();
            renderWaiting();
            renderBoard();
        };

        skillButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                skillFilter = btn.getAttribute('data-planning-skill') || 'all';
                skillButtons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
                renderWaiting();
            });
        });

        $(root, '[data-planning-reset]').addEventListener('click', () => {
            state = clone(initial);
            selected = null;
            skillFilter = 'all';
            skillButtons.forEach((b) => b.setAttribute('aria-pressed', String(b.getAttribute('data-planning-skill') === 'all')));
            say('Planning remis à zéro.');
            render();
        });
        render();
    }

    /* ---------- Calculateur ---------- */

    function initCalculator(root) {
        const form = $(root, '[data-calculator-form]');
        const hours = (value) => String(value).replace('.', ',') + ' h / mois';
        const render = () => {
            const values = {};
            $$(form, 'input').forEach((input) => {
                values[input.name] = input.value;
            });
            const result = core.computeAdminCost(values);
            $(root, '[data-calc-monthly-hours]').textContent = String(result.monthlyHours).replace('.', ',');
            $(root, '[data-calc-monthly-cost]').textContent = euros(result.monthlyCost);
            $(root, '[data-calc-yearly-cost]').textContent = euros(result.yearlyCost);
            $(root, '[data-calc-requests]').textContent = hours(result.breakdown.requestsHours);
            $(root, '[data-calc-quotes]').textContent = hours(result.breakdown.quotesHours);
            $(root, '[data-calc-planning]').textContent = hours(result.breakdown.planningHours);
        };
        form.addEventListener('input', render);
        render();
    }

    /* ---------- « À mes couleurs » ---------- */

    const BRAND_KEY = 'emet-lab-brand';
    const DEFAULT_COLOR = '#c99a4a';

    function initBranding(app) {
        const form = document.querySelector('[data-lab-brand-form]');
        if (!form) {
            return;
        }
        const field = fieldOf(form);
        const status = $(form, '[data-lab-brand-status]');
        const logoWrap = $(app, '[data-lab-brand-logo-wrap]');
        const logo = $(app, '[data-lab-brand-logo]');
        const initialLetter = $(app, '[data-lab-brand-initial]');
        const docLogo = $(app, '[data-lab-brand-logo-doc]');
        const appUrl = $(app, '[data-lab-app-url]');
        const presetButtons = $$(form, '[data-lab-brand-preset]');
        const defaultStatus = status.textContent;

        // Le formulaire « La recevoir à vos couleurs » reprend, à l'écran, le nom et la couleur essayés, tant que le
        // visiteur ne les a pas modifiés lui-même. Les champs de l'essai, eux, ne sont jamais envoyés.
        const previewName = document.querySelector('[data-lab-preview-sync="name"]');
        const previewColor = document.querySelector('[data-lab-preview-sync="color"]');
        [previewName, previewColor].forEach((input) => {
            if (input) {
                input.addEventListener('input', () => { input.dataset.touched = '1'; });
            }
        });
        const syncPreview = (brand) => {
            if (previewName && !previewName.dataset.touched && !previewName.defaultValue) {
                previewName.value = core.cleanBrandName(brand.name);
            }
            if (previewColor && !previewColor.dataset.touched && previewColor.defaultValue === DEFAULT_COLOR) {
                previewColor.value = core.normalizeHexColor(brand.color, DEFAULT_COLOR);
            }
        };

        const apply = (brand) => {
            syncPreview(brand);
            const color = core.normalizeHexColor(brand.color, DEFAULT_COLOR);
            const name = core.cleanBrandName(brand.name) || 'Entreprise exemple';
            app.style.setProperty('--lab-brand', color);
            app.style.setProperty('--lab-brand-text', core.readableTextColor(color));
            $$(document, '[data-lab-brand-name]').forEach((node) => {
                node.textContent = name;
            });
            initialLetter.textContent = name.charAt(0).toUpperCase();
            if (appUrl) {
                const slug = name.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'entreprise-exemple';
                appUrl.textContent = 'app.' + slug + '.exemple/' + (app.dataset.labDemo || '');
            }
            if (logoWrap) {
                logoWrap.classList.toggle('has-image', Boolean(brand.logo));
            }
            if (brand.logo) {
                logo.src = brand.logo;
                logo.hidden = false;
                initialLetter.hidden = true;
            } else {
                logo.removeAttribute('src');
                logo.hidden = true;
                initialLetter.hidden = false;
            }
            if (docLogo) {
                docLogo.replaceChildren();
                docLogo.classList.toggle('has-image', Boolean(brand.logo));
                if (brand.logo) {
                    const img = document.createElement('img');
                    img.src = brand.logo;
                    img.alt = '';
                    docLogo.append(img);
                } else {
                    docLogo.textContent = name.charAt(0).toUpperCase();
                }
            }
            presetButtons.forEach((btn) => btn.setAttribute('aria-pressed', String(core.normalizeHexColor(btn.getAttribute('data-lab-brand-preset'), '') === color)));
        };

        const brand = { name: '', color: DEFAULT_COLOR, logo: '' };
        try {
            const saved = JSON.parse(sessionStorage.getItem(BRAND_KEY) || 'null');
            if (saved && typeof saved === 'object') {
                brand.name = core.cleanBrandName(saved.name);
                brand.color = core.normalizeHexColor(saved.color, DEFAULT_COLOR);
            }
        } catch (error) {
            /* Stockage indisponible : on garde les valeurs par défaut. */
        }
        field('brand_name').value = brand.name;
        field('brand_color').value = brand.color;

        const save = () => {
            try {
                sessionStorage.setItem(BRAND_KEY, JSON.stringify({ name: brand.name, color: brand.color }));
            } catch (error) {
                /* Rien à faire : la personnalisation reste affichée. */
            }
        };

        presetButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                brand.color = core.normalizeHexColor(btn.getAttribute('data-lab-brand-preset'), DEFAULT_COLOR);
                field('brand_color').value = brand.color;
                apply(brand);
                save();
            });
        });

        form.addEventListener('input', (event) => {
            if (event.target.name === 'brand_name') {
                brand.name = core.cleanBrandName(event.target.value);
            }
            if (event.target.name === 'brand_color') {
                brand.color = core.normalizeHexColor(event.target.value, DEFAULT_COLOR);
            }
            apply(brand);
            save();
        });
        const logoInput = field('brand_logo');
        logoInput.addEventListener('change', () => {
            const file = logoInput.files[0];
            if (!file) {
                return;
            }
            if (!/^image\/(png|jpeg|svg\+xml|webp)$/.test(file.type) || file.size > 2 * 1024 * 1024) {
                status.textContent = 'Ce fichier ne convient pas : choisissez une image PNG, JPEG, SVG ou WebP de 2 Mo au plus.';
                logoInput.value = '';
                return;
            }
            const reader = new FileReader();
            reader.addEventListener('load', () => {
                brand.logo = String(reader.result);
                apply(brand);
                status.textContent = 'Logo affiché. Il reste dans votre navigateur et disparaît quand vous fermez la page.';
            });
            reader.readAsDataURL(file);
        });
        $(form, '[data-lab-brand-reset]').addEventListener('click', () => {
            field('brand_name').value = '';
            field('brand_color').value = DEFAULT_COLOR;
            logoInput.value = '';
            brand.name = '';
            brand.color = DEFAULT_COLOR;
            brand.logo = '';
            try {
                sessionStorage.removeItem(BRAND_KEY);
            } catch (error) {
                /* Rien à faire. */
            }
            status.textContent = defaultStatus;
            apply(brand);
        });
        apply(brand);
    }

    /* ---------- Démarrage ---------- */

    const app = document.querySelector('[data-lab-app]');
    if (app) {
        const demo = app.dataset.labDemo;
        if (demo === 'demande-avec-prix') {
            initRequestDemo(app);
        } else if (demo === 'devis') {
            initQuoteDemo(app);
        } else if (demo === 'planning') {
            initPlanningDemo(app);
        }
        initBranding(app);
    }

    const calculator = document.querySelector('[data-lab-calculator]');
    if (calculator) {
        initCalculator(calculator);
    }
}());
