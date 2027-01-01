/**
 * Theme-Editor
 *
 * Jedes Feld liegt in einem Element mit [data-field]. `data-saved` ist der gespeicherte Wert, `data-base` der Wert ohne
 * eigene Einstellung. Übertragen werden nur Felder, deren Wert davon abweicht.
 */
(function () {
    'use strict';

    const FLASH_KEY = 'theme-editor-flash';
    const PREVIEW_KEY = 'theme-editor-preview';

    function hexToRgb(value) {
        let hex = String(value || '').trim().replace(/^#/, '');
        if (hex.length === 3) {
            hex = hex.replace(/./g, '$&$&');
        }
        return /^[0-9a-f]{6}([0-9a-f]{2})?$/i.test(hex) ? [0, 2, 4].map((i) => parseInt(hex.slice(i, i + 2), 16)) : null;
    }

    function contrastRatio(first, second) {
        const luminance = (value) => {
            const rgb = hexToRgb(value);
            if (!rgb) {
                return null;
            }
            const [r, g, b] = rgb.map((channel) => {
                const c = channel / 255;
                return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
            });
            return 0.2126 * r + 0.7152 * g + 0.0722 * b;
        };
        const a = luminance(first);
        const b = luminance(second);
        return a === null || b === null ? null : (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
    }

    function parseRows(value, columnCount) {
        return String(value || '').split(/\r?\n/).filter((line) => line.trim() !== '').map((line) => {
            const cells = line.split('|').map((cell) => cell.trim());
            const row = cells.slice(0, columnCount);
            if (cells.length > columnCount) {
                row[columnCount - 1] = cells.slice(columnCount - 1).join('|');
            }
            while (row.length < columnCount) {
                row.push('');
            }
            return row;
        });
    }

    function serializeRows(rows) {
        return rows.filter((row) => row[0].trim() !== '').map((row) => {
            const cells = row.map((cell, index) => (index < row.length - 1 ? cell.replace(/\|/g, '/') : cell).trim());
            while (cells.length > 1 && cells[cells.length - 1] === '') {
                cells.pop();
            }
            return cells.join('|');
        }).join('\n');
    }

    function init() {
        const byId = (id) => document.getElementById(id);
        const form = byId('customizer-form');
        const dialog = byId('te-customizer-confirm');
        const drawer = byId('px-drawer');
        const configElement = byId('te-customizer-config');
        let config = {};
        try {
            config = JSON.parse(configElement ? configElement.textContent : '{}');
        } catch (error) {
            config = {};
        }
        const editorState = { token: config.csrfToken || '', busy: false, previewToken: '', previewTimer: 0, section: '', menu: '', scroll: 0 };
        const fields = new Map();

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
        const iconButton = (text, label, className) => {
            const button = el('button', className || 'btn btn-sm btn-ghost-secondary', text);
            button.type = 'button';
            button.setAttribute('aria-label', label);
            return button;
        };

        // ── Felder ───────────────────────────────────────────────────────────
        function getValue(field) {
            const value = field.type === 'checkbox' ? (field.input.checked ? '1' : '0') : field.input.value;
            return field.type === 'color' ? value.trim().toLowerCase() : value;
        }

        const isDirty = (field) => field.reset ? (field.origin === 'custom') : getValue(field) !== field.saved;
        const dirtyFields = () => Array.from(fields.values()).filter(isDirty);

        function setValue(field, value) {
            if (field.type === 'checkbox') {
                field.input.checked = value === '1';
            } else {
                if (field.type === 'post_picker' || field.type === 'select') {
                    if (!Array.from(field.input.options).some((option) => option.value === value)) {
                        value = '';
                    }
                }
                field.input.value = value;
            }
            field.sync.forEach((sync) => sync());
        }

        function refreshField(field) {
            const dirty = isDirty(field);
            const custom = !field.reset && (field.origin === 'custom' || dirty) && getValue(field) !== field.base;
            field.element.classList.toggle('is-dirty', dirty);
            field.element.classList.toggle('is-custom', custom);
            if (field.resetButton) {
                let label = '';
                if (dirty) {
                    label = 'Verwerfen';
                } else if (field.origin === 'custom') {
                    label = config.translation && !field.ownDefault ? config.baseLocaleName + ' übernehmen' : 'Auf Vorgabe';
                }
                field.resetButton.hidden = label === '';
                field.resetButton.textContent = label;
                field.resetButton.setAttribute('aria-label', label + ': ' + field.label);
            }
        }

        function setError(field, message) {
            field.element.classList.toggle('has-error', message !== '');
            if (field.error) {
                field.error.textContent = message;
            }
            if (message) {
                field.input.setAttribute('aria-invalid', 'true');
            } else {
                field.input.removeAttribute('aria-invalid');
            }
        }

        function refreshSummary() {
            const dirty = dirtyFields();
            const perSection = {};
            const perMenu = {};
            dirty.forEach((field) => {
                perSection[field.section] = (perSection[field.section] || 0) + 1;
                perMenu[field.menu] = (perMenu[field.menu] || 0) + 1;
            });
            document.querySelectorAll('[data-section-picker] option').forEach((option) => {
                const count = perSection[option.value] || 0;
                option.textContent = option.dataset.title + (count ? ' (' + count + ' ungespeichert)' : '');
            });
            document.querySelectorAll('[data-section-link], [data-menu-link]').forEach((link) => {
                const count = (link.dataset.menuLink ? perMenu[link.dataset.menuLink] : perSection[link.dataset.sectionLink]) || 0;
                const badge = link.querySelector('[data-count]');
                badge.hidden = count === 0;
                badge.textContent = count ? String(count) : '';
                badge.title = count ? count + ' ungespeichert' : '';
            });
            const status = byId('te-editor-status');
            if (status) {
                status.textContent = dirty.length === 0 ? 'Alles gespeichert' : (dirty.length === 1 ? '1 Änderung noch nicht gespeichert' : dirty.length + ' Änderungen noch nicht gespeichert');
                status.classList.toggle('is-dirty', dirty.length > 0);
            }
            const discard = byId('te-discard');
            if (discard) {
                discard.disabled = dirty.length === 0;
            }
        }

        function fieldChanged(field, keepReset) {
            if (!keepReset) {
                field.reset = false;
            }
            setError(field, '');
            refreshField(field);
            fields.forEach((other) => other.contrast && other.contrast());
            refreshRelevance();
            refreshSummary();
            schedulePreview(field);
        }

        // Felder mit `when` (theme.json) nur zeigen, wenn die genannten Auswahlfelder einen passenden Wert haben.
        function refreshRelevance() {
            fields.forEach((field) => {
                if (field.when) {
                    const category = field.id.split('.')[0];
                    field.element.classList.toggle('is-irrelevant', !Object.entries(field.when).every(([key, values]) => {
                        const other = fields.get(category + '.' + key);
                        return !other || values.includes(getValue(other));
                    }));
                }
            });
        }

        function initField(element) {
            const input = element.querySelector('[data-input]');
            const section = element.closest('[data-section]');
            const label = element.querySelector('.te-editor__label');
            const field = {
                id: element.dataset.field,
                element,
                input,
                type: element.dataset.type,
                saved: element.dataset.saved,
                // `data-base` fehlt, wenn die Vorgabe dem gespeicherten Wert gleicht.
                base: element.dataset.base ?? element.dataset.saved,
                ownDefault: 'ownDefault' in element.dataset,
                origin: element.dataset.origin,
                label: label ? label.textContent : input.getAttribute('aria-label'),
                section: section.dataset.section,
                menu: section.dataset.menu,
                error: element.querySelector('[data-error]'),
                resetButton: element.querySelector('[data-field-reset]'),
                reset: false,
                sync: [],
                contrast: null,
                when: element.dataset.when ? JSON.parse(element.dataset.when) : null
            };
            fields.set(field.id, field);
            input.addEventListener('input', () => {
                field.sync.forEach((sync) => sync());
                fieldChanged(field);
            });
            input.addEventListener('change', () => fieldChanged(field));
            field.resetButton.addEventListener('click', () => {
                if (isDirty(field)) {
                    setValue(field, field.saved);
                    fieldChanged(field);
                } else {
                    setValue(field, field.base);
                    field.reset = true;
                    fieldChanged(field, true);
                }
                (input.hidden || input.type === 'hidden' ? field.resetButton : input).focus();
            });

            if (field.type === 'color') {
                initColor(field);
            }
            if (element.querySelector('[data-range]')) {
                const range = element.querySelector('[data-range]');
                field.sync.push(() => { range.value = input.value; });
                range.addEventListener('input', () => {
                    input.value = range.value;
                    fieldChanged(field);
                });
            }
            if (input.hasAttribute('data-post-picker')) {
                const current = input.value;
                while (input.options.length > 1) {
                    input.remove(1);
                }
                (config.posts || []).forEach((post) => input.add(new Option(post.title, String(post.id))));
                if (current && !Array.from(input.options).some((option) => option.value === current)) {
                    input.add(new Option('Gelöschter Beitrag #' + current, current));
                }
                input.value = current;
            }
            if (input.hasAttribute('data-group-toggle')) {
                const body = element.closest('[data-group]').querySelector('[data-group-body]');
                if (body) {
                    field.sync.push(() => { body.hidden = !input.checked; });
                    input.addEventListener('change', () => { body.hidden = !input.checked; });
                }
            }
            if (element.querySelector('[data-order]')) {
                initOrder(field);
            }
            if (input.hasAttribute('data-rows')) {
                initRows(field);
            }
            if (element.querySelector('[data-media-thumb]')) {
                const thumb = element.querySelector('[data-media-thumb]');
                const show = () => {
                    const value = input.value.trim();
                    const safe = /^(https?:\/\/|\/(?!\/))/i.test(value);
                    thumb.hidden = !safe;
                    if (safe) {
                        thumb.src = value;
                    } else {
                        thumb.removeAttribute('src');
                    }
                };
                thumb.addEventListener('error', () => { thumb.hidden = true; });
                field.sync.push(show);
                show();
            }
            if (['typography.font_heading', 'typography.font_body', 'typography.font_mono'].includes(field.id)) {
                initFontSample(field);
            }
            refreshField(field);
        }

        function initColor(field) {
            const picker = field.element.querySelector('[data-color-picker]');
            const badge = field.element.querySelector('[data-contrast-against]');
            field.sync.push(() => {
                const rgb = hexToRgb(field.input.value);
                if (rgb) {
                    picker.value = '#' + rgb.map((channel) => channel.toString(16).padStart(2, '0')).join('');
                }
            });
            picker.addEventListener('input', () => {
                field.input.value = picker.value;
                fieldChanged(field);
            });
            if (badge) {
                field.contrast = () => {
                    const background = fields.get(badge.dataset.contrastAgainst);
                    const ratio = background ? contrastRatio(getValue(field), getValue(background)) : null;
                    if (ratio === null) {
                        badge.textContent = '';
                        return;
                    }
                    const ok = ratio >= 4.5;
                    badge.textContent = ratio.toFixed(1).replace('.', ',') + ':1' + (ok ? '' : ' zu schwach');
                    badge.classList.toggle('is-low', !ok);
                    badge.title = 'Kontrast zu „' + background.label + '“. Gut lesbar ab 4,5:1.';
                };
            }
        }

        function initOrder(field) {
            const lists = Array.from(field.element.querySelectorAll('[data-order]'));
            const dividers = (field.element.querySelector('[data-order-dividers]')?.dataset.orderDividers || '').split(' ').filter(Boolean);
            const allowedLists = (item) => (item.dataset.orderZones || '0').split(' ').map((index) => lists[Number(index)]);
            const items = () => lists.flatMap((list) => Array.from(list.children));
            let dragged = null;
            const refresh = () => lists.forEach((list) => Array.from(list.children).forEach((item, index, all) => {
                item.querySelector('[data-order-move="-1"]').disabled = index === 0;
                item.querySelector('[data-order-move="1"]').disabled = index === all.length - 1;
            }));
            const commit = () => {
                refresh();
                field.input.value = lists.flatMap((list, index) => [
                    ...(index > 0 ? [dividers[index - 1]] : []),
                    ...Array.from(list.children).map((item) => item.dataset.orderItem),
                ]).join('\n');
                fieldChanged(field);
            };
            // Ausgeschaltete Boxen kennzeichnen; ihr Schalter steht an anderer Stelle.
            field.contrast = () => items().forEach((item) => {
                const toggle = fields.get(item.dataset.orderSwitch);
                item.classList.toggle('is-off', Boolean(toggle) && getValue(toggle) !== '1');
            });
            field.sync.push(() => {
                let list = 0;
                field.input.value.split('\n').forEach((key) => {
                    if (dividers.includes(key)) {
                        list = dividers.indexOf(key) + 1;
                        return;
                    }
                    const item = items().find((candidate) => candidate.dataset.orderItem === key);
                    if (item) {
                        lists[list].append(item);
                    }
                });
                refresh();
            });
            field.element.addEventListener('click', (event) => {
                const button = event.target.closest('[data-order-move], [data-order-swap]');
                if (!button) {
                    return;
                }
                const item = button.closest('[data-order-item]');
                if (button.hasAttribute('data-order-swap')) {
                    const allowed = allowedLists(item);
                    allowed[(allowed.indexOf(item.parentElement) + 1) % allowed.length].append(item);
                } else if (button.dataset.orderMove === '-1' && item.previousElementSibling) {
                    item.previousElementSibling.before(item);
                } else if (button.dataset.orderMove === '1' && item.nextElementSibling) {
                    item.nextElementSibling.after(item);
                }
                commit();
                (button.disabled ? item.querySelector('[data-order-move]:not(:disabled)') || item.querySelector('[data-order-swap]') || button : button).focus();
            });
            field.element.addEventListener('dragstart', (event) => {
                dragged = event.target.closest('[data-order-item]');
                if (!dragged) {
                    return;
                }
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', '');
                dragged.classList.add('is-dragged');
            });
            field.element.addEventListener('dragover', (event) => {
                const zone = event.target.closest('.te-editor__zone');
                if (!dragged || !zone) {
                    return;
                }
                const list = zone.querySelector('[data-order]');
                if (list !== dragged.parentElement && !allowedLists(dragged).includes(list)) {
                    return;
                }
                event.preventDefault();
                const target = event.target.closest('[data-order-item]');
                if (!target) {
                    if (list !== dragged.parentElement) {
                        list.append(dragged);
                    }
                } else if (target !== dragged) {
                    const box = target.getBoundingClientRect();
                    target[event.clientY > box.top + box.height / 2 ? 'after' : 'before'](dragged);
                }
            });
            field.element.addEventListener('dragend', () => {
                if (dragged) {
                    dragged.classList.remove('is-dragged');
                    dragged = null;
                    commit();
                }
            });
            refresh();
        }

        // Zeilen-Editor für Listen mit Spalten. Das Textfeld bleibt der gespeicherte Wert.
        function initRows(field) {
            const columns = JSON.parse(field.input.dataset.rows);
            const wrapper = el('div', 'te-editor__rows');
            const list = el('div', 'te-editor__rows-list');
            const add = el('button', 'btn btn-sm', 'Zeile hinzufügen');
            let rows = [];
            add.type = 'button';
            wrapper.append(list, add);
            field.input.after(wrapper);
            field.input.hidden = true;

            const commit = () => {
                field.input.value = serializeRows(rows);
                fieldChanged(field);
            };
            const move = (index, target) => {
                rows.splice(target, 0, ...rows.splice(index, 1));
                return target;
            };
            const actions = {
                up: (index) => move(index, index - 1),
                down: (index) => move(index, index + 1),
                remove(index) {
                    rows.splice(index, 1);
                    return Math.min(index, rows.length - 1);
                }
            };

            function render(focusIndex, focusAction) {
                list.replaceChildren();
                rows.forEach((row, index) => {
                    const line = el('div', 'te-editor__row');
                    row.forEach((cell, column) => {
                        const input = el('input', 'form-control form-control-sm');
                        input.type = 'text';
                        input.value = cell;
                        input.placeholder = columns[column];
                        input.setAttribute('aria-label', columns[column] + ', Zeile ' + (index + 1));
                        input.addEventListener('input', () => {
                            row[column] = input.value;
                            commit();
                        });
                        line.append(input);
                    });
                    const name = row[0] || 'Zeile ' + (index + 1);
                    const buttons = el('span', 'te-editor__row-actions');
                    [['up', '↑', 'nach oben', index > 0], ['down', '↓', 'nach unten', index < rows.length - 1], ['remove', '✕', 'entfernen', true]].forEach(([action, text, label, enabled]) => {
                        const button = iconButton(text, name + ' ' + label);
                        button.disabled = !enabled;
                        button.dataset.rowAction = action;
                        button.addEventListener('click', () => {
                            const target = actions[action](index);
                            commit();
                            render(target, action);
                        });
                        buttons.append(button);
                    });
                    line.append(buttons);
                    list.append(line);
                });
                if (focusIndex !== undefined) {
                    const line = list.children[focusIndex];
                    const button = line && line.querySelector('[data-row-action="' + focusAction + '"]:not(:disabled)');
                    (button || (line && line.querySelector('input')) || add).focus();
                }
            }

            add.addEventListener('click', () => {
                rows.push(columns.map(() => ''));
                render(rows.length - 1);
            });
            field.sync.push(() => {
                rows = parseRows(field.input.value, columns.length);
                render();
            });
            rows = parseRows(field.input.value, columns.length);
            render();
        }

        // Schriftprobe nur mit lokal gespeicherten Schriften: Der Editor stellt keine Verbindung zu Google her.
        function initFontSample(field) {
            const sample = el('p', 'te-editor__font-sample');
            field.element.querySelector('.te-editor__control').append(sample);
            const update = () => {
                const slug = field.input.value;
                const url = (config.fonts || {})[slug];
                const isSystem = (config.systemFonts || []).includes(slug);
                if (url && !document.querySelector('link[data-font="' + slug + '"]')) {
                    const link = el('link');
                    link.rel = 'stylesheet';
                    link.href = url;
                    link.dataset.font = slug;
                    document.head.append(link);
                }
                sample.classList.toggle('is-missing', !url && !isSystem);
                sample.textContent = url || isSystem ? 'Franz jagt im Taxi quer durch Bayern, 1234567890' : 'Diese Schrift ist nicht lokal gespeichert. Lade sie unter Administration › Schriften herunter.';
                const name = field.input.selectedOptions[0] ? field.input.selectedOptions[0].textContent.replace(/\s*[(–].*$/, '').trim() : '';
                sample.style.fontFamily = url ? '"' + name + '"' : 'inherit';
            };
            field.sync.push(update);
            field.input.addEventListener('change', update);
            update();
        }

        // ── Bereiche, Suche, Filter ──────────────────────────────────────────
        const sections = Array.from(document.querySelectorAll('[data-section]'));
        const search = byId('te-search');
        const filters = Array.from(document.querySelectorAll('[data-filter]'));

        function applyView() {
            const query = search ? search.value.trim().toLowerCase() : '';
            const active = filters.filter((button) => button.getAttribute('aria-pressed') === 'true').map((button) => button.dataset.filter);
            const filtering = query !== '' || active.length > 0;
            let hits = 0;

            const matches = (element, context) => {
                const field = fields.get(element.dataset.field);
                return (query === '' || element.dataset.search.includes(query) || context.includes(query))
                    && (!active.includes('changed') || field.origin === 'custom' || isDirty(field))
                    && (!active.includes('translatable') || element.hasAttribute('data-translatable'));
            };

            form.classList.toggle('is-searching', filtering);
            sections.forEach((section) => {
                let sectionHits = 0;
                const title = section.querySelector('[data-section-title]').textContent.toLowerCase();
                section.querySelectorAll('[data-group]').forEach((group) => {
                    const context = title + ' ' + group.querySelector('h3').textContent.toLowerCase();
                    const toggle = group.querySelector('.te-editor__toggle');
                    const body = group.querySelector('[data-group-body]');
                    let groupHits = 0;
                    group.querySelectorAll('.te-editor__field').forEach((element) => {
                        const visible = !filtering || matches(element, context);
                        element.hidden = !visible;
                        groupHits += visible ? 1 : 0;
                    });
                    if (filtering && toggle && matches(toggle, context)) {
                        groupHits += 1;
                    }
                    group.hidden = filtering && groupHits === 0;
                    if (body) {
                        // Treffer in ausgeschalteten Gruppen bleiben sichtbar, sonst wirkt die Suche leer.
                        body.hidden = !filtering && Boolean(toggle) && !toggle.querySelector('[data-input]').checked;
                    }
                    sectionHits += groupHits;
                });
                section.querySelectorAll('[data-static]').forEach((element) => { element.hidden = filtering; });
                section.hidden = filtering ? sectionHits === 0 : section.dataset.section !== editorState.section;
                hits += sectionHits;
            });
            const empty = byId('te-editor-empty');
            if (empty) {
                empty.hidden = !filtering || hits > 0;
                empty.textContent = query !== '' ? 'Keine Einstellung zu „' + search.value.trim() + '“ gefunden.' : 'Hier ist noch nichts angepasst.';
            }
            document.querySelectorAll('[data-switcher]').forEach((switcher) => {
                switcher.hidden = filtering || switcher.dataset.switcher !== editorState.menu;
            });
            document.querySelectorAll('[data-section-link], [data-menu-link]').forEach((link) => {
                if (!filtering && (link.dataset.menuLink ? link.dataset.menuLink === editorState.menu : link.dataset.sectionLink === editorState.section)) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        function openSection(id, focus) {
            const section = sections.find((candidate) => candidate.dataset.section === id);
            if (!section) {
                return;
            }
            editorState.section = id;
            editorState.menu = section.dataset.menu;
            if (search) {
                search.value = '';
            }
            filters.forEach((button) => button.setAttribute('aria-pressed', 'false'));
            applyView();
            const select = byId('te-section-select');
            if (select) {
                select.value = editorState.menu;
            }
            document.querySelectorAll('[data-section-picker]').forEach((picker) => {
                if (Array.from(picker.options).some((option) => option.value === id)) {
                    picker.value = id;
                }
            });
            const url = new URL(window.location.href);
            url.searchParams.delete('tab');
            url.searchParams.set('section', id);
            url.searchParams.set('editor_lang', config.locale || 'de');
            window.history.replaceState(null, '', url);
            document.querySelectorAll('[data-locale-link]').forEach((link) => {
                const target = new URL(link.href);
                target.searchParams.set('section', id);
                link.href = target.href;
            });
            if (focus) {
                window.scrollTo({ top: 0 });
                section.querySelector('h2').focus({ preventScroll: true });
            }
            const page = byId('px-page');
            if (page && section.dataset.preview && page.value !== section.dataset.preview && Array.from(page.options).some((option) => option.value === section.dataset.preview)) {
                page.value = section.dataset.preview;
                editorState.scroll = 0;
                loadPreview();
            }
        }

        // ── Dialog ───────────────────────────────────────────────────────────
        const dialogOpen = () => Boolean(dialog && dialog.open);
        let resolveDialog = null;

        function closeDialog(result) {
            if (dialogOpen()) {
                dialog.close();
            }
            const resolve = resolveDialog;
            resolveDialog = null;
            if (resolve) {
                resolve(result);
            }
        }

        function confirmDialog({ title, message, accept, danger, list, ack }) {
            byId('te-confirm-title').textContent = title;
            byId('te-customizer-confirm-message').textContent = message;
            const listElement = byId('te-confirm-list');
            listElement.hidden = !list || list.length === 0;
            listElement.replaceChildren(...(list || []).map((entry) => el('li', '', entry)));
            const acceptButton = dialog.querySelector('[data-confirm-accept]');
            acceptButton.textContent = accept;
            acceptButton.classList.toggle('btn-danger', Boolean(danger));
            acceptButton.classList.toggle('btn-primary', !danger);
            const ackElement = byId('te-confirm-ack');
            const checkbox = ackElement.querySelector('input');
            ackElement.hidden = !ack;
            checkbox.checked = false;
            acceptButton.disabled = Boolean(ack);
            checkbox.onchange = () => { acceptButton.disabled = !checkbox.checked; };
            dialog.showModal();
            return new Promise((resolve) => { resolveDialog = resolve; });
        }

        if (dialog) {
            dialog.addEventListener('close', () => closeDialog(false));
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog || (event.target.closest && event.target.closest('[data-confirm-cancel]'))) {
                    closeDialog(false);
                } else if (event.target.closest && event.target.closest('[data-confirm-accept]')) {
                    closeDialog(true);
                }
            });
        }

        // ── Server ───────────────────────────────────────────────────────────
        function showMessage(text, isError) {
            const box = byId('te-editor-message');
            if (!box) {
                return;
            }
            box.hidden = text === '';
            box.textContent = text;
            box.classList.toggle('is-error', Boolean(isError));
        }

        async function send(action, data) {
            const body = data || new FormData();
            body.set('action', action);
            body.set('ajax', '1');
            body.set('csrf_token', editorState.token);
            const response = await fetch(form.getAttribute('action'), { method: 'POST', body, credentials: 'same-origin', headers: { Accept: 'application/json' } });
            if (response.redirected || !(response.headers.get('Content-Type') || '').includes('application/json')) {
                throw new Error('Die Sitzung ist abgelaufen oder der Server hat unerwartet geantwortet. Bitte lade die Seite neu; ungespeicherte Änderungen gehen dabei verloren.');
            }
            const result = await response.json();
            editorState.token = result.csrfToken || editorState.token;
            const tokenInput = form.querySelector('[name="csrf_token"]');
            if (tokenInput) {
                tokenInput.value = editorState.token;
            }
            if (result.history) {
                renderHistory(result.history);
            }
            return result;
        }

        /** Sendet eine Aktion; verlangt der Server eine Bestätigung für eigenen Code, wird sie eingeholt und erneut gesendet. */
        async function sendWithAck(action, buildData) {
            let result = await send(action, buildData());
            if (result.needsAck) {
                const accepted = await confirmDialog({ title: 'Eigenen Code übernehmen?', message: result.message, accept: 'Code übernehmen', ack: true });
                if (!accepted) {
                    return { ok: false, message: '' };
                }
                const data = buildData();
                data.set('advanced_code_acknowledged', '1');
                result = await send(action, data);
            }
            return result;
        }

        function changedData() {
            const data = new FormData();
            dirtyFields().forEach((field) => {
                if (field.reset) {
                    data.append('reset[]', field.id);
                } else {
                    const [category, key] = field.id.split('.');
                    data.append('fields[' + category + '][' + key + ']', getValue(field));
                }
            });
            return data;
        }

        async function guarded(task) {
            if (editorState.busy) {
                return;
            }
            editorState.busy = true;
            const saveButton = byId('te-save');
            if (saveButton) {
                saveButton.disabled = true;
            }
            try {
                await task();
            } catch (error) {
                showMessage(error instanceof TypeError ? 'Keine Verbindung zum Server. Die Änderungen sind noch nicht gespeichert.' : error.message, true);
            } finally {
                editorState.busy = false;
                if (saveButton) {
                    saveButton.disabled = false;
                }
            }
        }

        function save() {
            return guarded(async () => {
                const sent = new Map(dirtyFields().map((field) => [field, { reset: field.reset, value: getValue(field) }]));
                if (sent.size === 0) {
                    showMessage('');
                    return;
                }
                const result = await sendWithAck('save', changedData);
                fields.forEach((field) => setError(field, ''));
                if (!result.ok) {
                    showMessage(result.message, true);
                    const errors = Object.entries(result.errors || {});
                    errors.forEach(([id, message]) => fields.has(id) && setError(fields.get(id), message));
                    if (errors.length > 0 && fields.has(errors[0][0])) {
                        const field = fields.get(errors[0][0]);
                        openSection(field.section, false);
                        field.input.focus();
                    }
                    return;
                }
                sent.forEach((state, field) => {
                    field.saved = state.reset ? field.base : state.value;
                    field.origin = field.saved === field.base ? 'default' : 'custom';
                    // Während des Speicherns weiter bearbeitete Felder bleiben als geändert markiert.
                    if (state.reset && getValue(field) === field.base) {
                        field.reset = false;
                    }
                    refreshField(field);
                });
                refreshSummary();
                showMessage(result.message, false);
                schedulePreview();
            });
        }

        function reloadWith(message) {
            window.sessionStorage.setItem(FLASH_KEY, message);
            fields.clear();
            window.location.reload();
        }

        async function discardConfirmed(title, accept) {
            const count = dirtyFields().length;
            return count === 0 || confirmDialog({
                title,
                message: count === 1 ? 'Eine Änderung ist noch nicht gespeichert und geht verloren.' : count + ' Änderungen sind noch nicht gespeichert und gehen verloren.',
                accept,
                danger: true
            });
        }

        function renderHistory(entries) {
            const list = byId('te-history');
            if (!list) {
                return;
            }
            if (!entries || entries.length === 0) {
                list.replaceChildren(el('li', 'te-editor__history-empty', 'Noch keine Speicherung im Verlauf.'));
                return;
            }
            list.replaceChildren(...entries.map((entry) => {
                const item = el('li');
                const text = el('div');
                text.append(el('strong', '', entry.label), el('span', '', entry.at + (entry.by ? ' von ' + entry.by : '')));
                text.append(el('small', '', entry.fields.join(' · ') + (entry.more ? ' und ' + entry.more + ' weitere' : '')));
                const button = el('button', 'btn btn-sm', 'Rückgängig');
                button.type = 'button';
                button.setAttribute('aria-label', 'Rückgängig: ' + entry.label + ', ' + entry.at);
                button.addEventListener('click', () => guarded(async () => {
                    const accepted = await confirmDialog({
                        title: 'Stand davor wiederherstellen?',
                        message: 'Diese Speicherung vom ' + entry.at + ' und alle neueren werden zurückgenommen. Der Schritt steht danach selbst im Verlauf.' + (dirtyFields().length ? ' Noch nicht gespeicherte Änderungen gehen verloren.' : ''),
                        accept: 'Wiederherstellen'
                    });
                    if (!accepted) {
                        return;
                    }
                    const result = await sendWithAck('restore', () => {
                        const data = new FormData();
                        data.set('history_id', entry.id);
                        return data;
                    });
                    if (result.ok) {
                        reloadWith(result.message);
                    } else {
                        showMessage(result.message, true);
                    }
                }));
                item.append(text, button);
                return item;
            }));
        }

        const tools = {
            export: () => guarded(async () => {
                const result = await send('export');
                if (!result.ok) {
                    showMessage(result.message, true);
                    return;
                }
                const link = el('a');
                link.href = URL.createObjectURL(new Blob([JSON.stringify(result.export, null, 2)], { type: 'application/json' }));
                link.download = (config.theme || 'theme') + '-einstellungen-' + new Date().toISOString().slice(0, 10) + '.json';
                link.click();
                window.setTimeout(() => URL.revokeObjectURL(link.href), 10000);
            }),
            reset: () => guarded(async () => {
                const accepted = await confirmDialog({
                    title: 'Alle Einstellungen zurücksetzen?',
                    message: 'Farben, Texte und alle übrigen Anpassungen stehen danach in beiden Sprachen wieder auf der Vorgabe des Themes.',
                    accept: 'Zurücksetzen',
                    danger: true
                });
                if (!accepted) {
                    return;
                }
                const result = await send('reset_all');
                if (result.ok) {
                    reloadWith(result.message);
                } else {
                    showMessage(result.message, true);
                }
            })
        };

        function importFile(file) {
            return guarded(async () => {
                const build = (dryRun) => {
                    const data = new FormData();
                    data.set('import_file', file, 'import.json');
                    if (dryRun) {
                        data.set('dry_run', '1');
                    }
                    return data;
                };
                const check = await send('import', build(true));
                if (!check.ok || check.changes.length === 0) {
                    showMessage(check.message, !check.ok);
                    return;
                }
                const accepted = await confirmDialog({
                    title: check.changes.length === 1 ? '1 Einstellung importieren?' : check.changes.length + ' Einstellungen importieren?',
                    message: 'Diese Werte werden überschrieben. Alles andere bleibt, wie es ist.' + (check.skipped ? ' ' + check.skipped + ' unbekannte Angaben werden übergangen.' : ''),
                    list: check.changes,
                    accept: 'Importieren'
                });
                if (!accepted) {
                    return;
                }
                const result = await sendWithAck('import', () => build(false));
                if (result.ok) {
                    reloadWith(result.message);
                } else {
                    showMessage(result.message, true);
                }
            });
        }

        // ── Vorschau ─────────────────────────────────────────────────────────
        const iframe = byId('px-iframe');
        const viewport = byId('px-viewport');
        let device = 1280;

        const previewVisible = () => Boolean(drawer && !drawer.hidden);

        function previewUrl(url) {
            const target = new URL(url, window.location.href);
            if (editorState.previewToken) {
                target.searchParams.set('theme_preview', editorState.previewToken);
            }
            return target.href;
        }

        function scalePreview() {
            if (!previewVisible() || !iframe) {
                return;
            }
            const scale = Math.min(1, viewport.clientWidth / device);
            iframe.style.width = device + 'px';
            iframe.style.height = Math.round(viewport.clientHeight / scale) + 'px';
            iframe.style.transform = 'scale(' + scale + ')';
            iframe.style.marginLeft = Math.max(0, (viewport.clientWidth - device * scale) / 2) + 'px';
        }

        function previewDocument() {
            try {
                const doc = iframe.contentDocument;
                return doc && doc.body && iframe.contentWindow.location.href !== 'about:blank' ? doc : null;
            } catch (error) {
                return null;
            }
        }

        function loadPreview(url) {
            if (!previewVisible() || !editorState.previewToken) {
                return;
            }
            const page = (config.pages || {})[byId('px-page').value];
            const target = previewUrl(url || page.url);
            byId('px-open').href = target;
            viewport.classList.add('is-loading');
            if (iframe.getAttribute('src') === target && previewDocument()) {
                iframe.contentWindow.location.reload();
            } else {
                iframe.setAttribute('src', target);
            }
        }

        async function updatePreview() {
            if (!previewVisible()) {
                return;
            }
            if (editorState.busy) {
                schedulePreview();
                return;
            }
            try {
                const result = await send('preview', changedData());
                editorState.previewToken = result.token || editorState.previewToken;
                fields.forEach((field) => {
                    if (isDirty(field)) {
                        setError(field, (result.errors || {})[field.id] || '');
                    }
                });
                const doc = previewDocument();
                if (doc) {
                    editorState.scroll = iframe.contentWindow.scrollY;
                }
                loadPreview(doc ? iframe.contentWindow.location.href : '');
            } catch (error) {
                showMessage(error instanceof TypeError ? 'Die Vorschau erreicht den Server nicht.' : error.message, true);
            }
        }

        function schedulePreview(field) {
            if (!previewVisible()) {
                return;
            }
            if (field && field.type === 'color') {
                const doc = previewDocument();
                if (doc && hexToRgb(getValue(field))) {
                    const name = (config.colorVars || {})[field.id];
                    if (name) {
                        doc.documentElement.style.setProperty(name, getValue(field));
                    }
                }
            }
            window.clearTimeout(editorState.previewTimer);
            editorState.previewTimer = window.setTimeout(updatePreview, 600);
        }

        function togglePreview(open) {
            if (!drawer) {
                return;
            }
            drawer.hidden = !open;
            const toggle = byId('te-preview-toggle');
            if (toggle) {
                toggle.setAttribute('aria-expanded', String(open));
            }
            const editor = byId('te-editor');
            if (editor) {
                editor.classList.toggle('has-preview', open);
            }
            try {
                window.localStorage.setItem(PREVIEW_KEY, open ? '1' : '0');
            } catch (error) {
                // Ohne Speicher startet die Vorschau beim nächsten Mal geschlossen.
            }
            if (open) {
                scalePreview();
                updatePreview();
            }
        }

        if (iframe) {
            iframe.addEventListener('load', () => {
                viewport.classList.remove('is-loading');
                const doc = previewDocument();
                const note = byId('px-note');
                if (!iframe.getAttribute('src')) {
                    return;
                }
                note.hidden = Boolean(doc);
                note.textContent = doc ? '' : 'Diese Seite lässt sich hier nicht anzeigen. Öffne sie im neuen Tab, dein Entwurf gilt dort ebenfalls.';
                if (!doc) {
                    return;
                }
                iframe.contentWindow.scrollTo(0, editorState.scroll);
                doc.addEventListener('click', (event) => {
                    const link = event.target.closest ? event.target.closest('a[href]') : null;
                    if (!link || event.defaultPrevented || link.getAttribute('href').startsWith('#')) {
                        return;
                    }
                    const target = new URL(link.href, doc.baseURI);
                    event.preventDefault();
                    if (target.origin === window.location.origin && !target.pathname.startsWith('/admin')) {
                        editorState.scroll = 0;
                        loadPreview(target.href);
                    }
                });
                doc.addEventListener('submit', (event) => event.preventDefault(), true);
            });
            if (window.ResizeObserver) {
                new ResizeObserver(scalePreview).observe(viewport);
            }
        }

        // ── Ereignisse ───────────────────────────────────────────────────────
        document.querySelectorAll('[data-section-fields]').forEach((fieldset) => { fieldset.disabled = false; });
        document.querySelectorAll('[data-field]').forEach(initField);
        fields.forEach((field) => field.contrast && field.contrast());
        refreshRelevance();

        document.querySelectorAll('[data-mirror]').forEach((mirror) => {
            const field = fields.get(mirror.dataset.mirror);
            if (!field) {
                return;
            }
            const sync = () => { mirror.checked = field.input.checked; };
            field.sync.push(sync);
            field.input.addEventListener('change', sync);
            mirror.addEventListener('change', () => {
                setValue(field, mirror.checked ? '1' : '0');
                fieldChanged(field);
            });
        });

        const presetFields = new Set(Object.values(config.presets || {}).flatMap((preset) => Object.keys(preset.colors || {})));
        document.querySelectorAll('[data-preset]').forEach((button) => {
            const colors = ((config.presets || {})[button.dataset.preset] || {}).colors || {};
            const isDefault = Object.keys(colors).length === 0;
            const valueOf = (id) => {
                const field = fields.get(id);
                return isDefault && field ? field.base : colors[id];
            };
            button.querySelectorAll('i').forEach((swatch, index) => {
                swatch.style.backgroundColor = valueOf((config.swatches || [])[index]) || '';
            });
            button.addEventListener('click', () => {
                fields.forEach((field) => {
                    if (isDefault && presetFields.has(field.id)) {
                        setValue(field, field.base);
                        field.reset = field.origin === 'custom';
                    } else if (colors[field.id]) {
                        setValue(field, colors[field.id]);
                        field.reset = false;
                    } else {
                        return;
                    }
                    fieldChanged(field, true);
                });
            });
        });

        document.addEventListener('click', (event) => {
            const target = event.target.closest ? event.target : null;
            if (!target || event.ctrlKey || event.metaKey || event.shiftKey) {
                return;
            }
            const link = target.closest('[data-section-link], [data-section-jump]');
            if (link) {
                event.preventDefault();
                openSection(link.dataset.sectionLink || link.dataset.sectionJump, true);
                return;
            }
            const filter = target.closest('[data-filter]');
            if (filter) {
                filter.setAttribute('aria-pressed', String(filter.getAttribute('aria-pressed') !== 'true'));
                applyView();
                return;
            }
            const tool = target.closest('[data-tool]');
            if (tool) {
                tools[tool.dataset.tool]();
                return;
            }
            const deviceButton = target.closest('[data-device]');
            if (deviceButton) {
                device = Number(deviceButton.dataset.device);
                document.querySelectorAll('[data-device]').forEach((button) => button.setAttribute('aria-pressed', String(button === deviceButton)));
                scalePreview();
                return;
            }
            if (target.closest('#te-preview-toggle')) {
                togglePreview(!previewVisible());
            } else if (target.closest('#px-close')) {
                togglePreview(false);
                byId('te-preview-toggle').focus();
            } else if (target.closest('#te-discard')) {
                discardConfirmed('Änderungen verwerfen?', 'Verwerfen').then((accepted) => {
                    if (accepted) {
                        dirtyFields().forEach((field) => {
                            setValue(field, field.saved);
                            fieldChanged(field);
                        });
                        showMessage('');
                    }
                });
            }
        });

        document.addEventListener('keydown', (event) => {
            // Strg/Cmd+S auch bei aktiver Feststelltaste ("S"); Umschalt/Alt-Kombinationen bleiben dem Browser.
            if ((event.ctrlKey || event.metaKey) && !event.altKey && !event.shiftKey && String(event.key || '').toLowerCase() === 's') {
                event.preventDefault();
                if (form && !dialogOpen()) {
                    form.requestSubmit();
                }
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || event.defaultPrevented) {
                return;
            }
            if (dialogOpen()) {
                // Erst der Dialog, dann die Vorschau dahinter.
                event.preventDefault();
                closeDialog(false);
            } else if (search && search.value !== '' && event.target === search) {
                search.value = '';
                applyView();
            } else if (previewVisible() && !document.querySelector('.modal.show')) {
                togglePreview(false);
            }
        });

        if (search) {
            search.addEventListener('input', applyView);
        }
        const sectionSelect = byId('te-section-select');
        if (sectionSelect) {
            sectionSelect.addEventListener('change', () => openSection(sectionSelect.selectedOptions[0].dataset.sectionTarget, false));
        }
        document.querySelectorAll('[data-section-picker]').forEach((picker) => {
            picker.addEventListener('change', () => openSection(picker.value, false));
        });
        const pageSelect = byId('px-page');
        if (pageSelect) {
            pageSelect.addEventListener('change', () => {
                editorState.scroll = 0;
                loadPreview();
            });
        }
        const importInput = byId('te-import-file');
        if (importInput) {
            importInput.addEventListener('change', () => {
                const file = importInput.files[0];
                importInput.value = '';
                if (file) {
                    importFile(file);
                }
            });
        }
        const mediaModal = byId('settingsMediaPickerModal');
        if (mediaModal) {
            // Die Mediathek des Cores setzt den Wert, ohne ein Ereignis auszulösen.
            mediaModal.addEventListener('hidden.bs.modal', () => fields.forEach((field) => {
                if (field.element.querySelector('[data-media-thumb]')) {
                    field.sync.forEach((sync) => sync());
                    fieldChanged(field, field.reset);
                }
            }));
        }
        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                save();
            });
        }
        window.addEventListener('beforeunload', (event) => {
            if (dirtyFields().length > 0) {
                event.preventDefault();
                event.returnValue = '';
            }
        });

        renderHistory(config.history);
        const current = sections.find((section) => !section.hidden);
        if (current) {
            openSection(current.dataset.section, false);
        }
        refreshSummary();
        try {
            const flash = window.sessionStorage.getItem(FLASH_KEY);
            if (flash) {
                window.sessionStorage.removeItem(FLASH_KEY);
                showMessage(flash, false);
            }
            if (window.localStorage.getItem(PREVIEW_KEY) === '1' && window.matchMedia('(min-width: 1500px)').matches) {
                togglePreview(true);
            }
        } catch (error) {
            // Ohne Speicherzugriff fehlen nur Hinweis und gemerkte Vorschau.
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
}());
