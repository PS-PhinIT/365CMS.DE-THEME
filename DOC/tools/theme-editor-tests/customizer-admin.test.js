'use strict';

// Tastenkürzel im Customizer: Strg/Cmd+S speichert (auch mit Feststelltaste), Umschalt-/Alt-Kombinationen
// bleiben dem Browser; Escape schließt erst den Bestätigungsdialog und erst danach die Vorschau.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function element() {
    const attributes = new Map();
    const classes = new Set();
    return {
        attributes,
        style: {},
        dataset: {},
        hidden: false,
        value: '',
        textContent: '',
        submitCount: 0,
        classList: {
            contains: (name) => classes.has(name),
            add: (name) => classes.add(name),
            remove: (name) => classes.delete(name),
            toggle: (name, force) => {
                const next = force === undefined ? !classes.has(name) : Boolean(force);
                if (next) classes.add(name);
                else classes.delete(name);
                return next;
            },
        },
        setAttribute: (name, value) => attributes.set(name, String(value)),
        getAttribute: (name) => (attributes.has(name) ? attributes.get(name) : null),
        hasAttribute: (name) => attributes.has(name),
        removeAttribute: (name) => attributes.delete(name),
        addEventListener() {},
        querySelector: () => null,
        querySelectorAll: () => [],
        closest: () => null,
        contains: () => false,
        appendChild: (child) => child,
        append() {},
        remove() {},
        focus() {},
        requestSubmit() { this.submitCount++; },
    };
}

const form = element();
const confirmOverlay = element();
confirmOverlay.open = false;
confirmOverlay.close = () => { confirmOverlay.open = false; };
const confirmMessage = element();
const pxDrawer = element();
const elements = {
    'customizer-form': form,
    'te-customizer-confirm': confirmOverlay,
    'te-customizer-confirm-message': confirmMessage,
    'px-drawer': pxDrawer,
};
const keydownHandlers = [];

const context = {
    console,
    HTMLElement: class {},
    document: {
        readyState: 'complete',
        head: element(),
        body: element(),
        getElementById: (id) => elements[id] || null,
        querySelector: () => null,
        querySelectorAll: () => [],
        createElement: () => element(),
        createDocumentFragment: () => element(),
        addEventListener(name, handler) {
            if (name === 'keydown') keydownHandlers.push(handler);
        },
    },
    addEventListener() {},
};
context.window = context;

vm.createContext(context);
vm.runInContext(fs.readFileSync(path.join(__dirname, '..', '..', '..', process.argv[2] || 'kontor', 'js', 'customizer-admin.js'), 'utf8'), context);
assert.ok(keydownHandlers.length >= 2, 'Customizer must register its keyboard shortcuts on document');

function press(key, modifiers = {}) {
    const event = {
        key,
        ctrlKey: false,
        metaKey: false,
        altKey: false,
        shiftKey: false,
        target: null,
        defaultPrevented: false,
        preventDefault() { this.defaultPrevented = true; },
        ...modifiers,
    };
    keydownHandlers.forEach((handler) => handler(event));
    return event;
}

assert.equal(press('s', { ctrlKey: true }).defaultPrevented, true, 'Ctrl+S must be intercepted');
assert.equal(form.submitCount, 1, 'Ctrl+S must submit the customizer form');
press('S', { ctrlKey: true });
assert.equal(form.submitCount, 2, 'Ctrl+S with Caps Lock ("S" without Shift) must save as well');
press('s', { metaKey: true });
assert.equal(form.submitCount, 3, 'Cmd+S must save on macOS');
assert.equal(press('S', { ctrlKey: true, shiftKey: true }).defaultPrevented, false, 'Ctrl+Shift+S belongs to the browser');
assert.equal(press('s', { ctrlKey: true, altKey: true }).defaultPrevented, false, 'Ctrl+Alt+S (AltGr) belongs to the browser');
assert.equal(form.submitCount, 3, 'Shift/Alt combinations must not submit');
console.log('OK: Ctrl/Cmd+S saves (Caps Lock included), Shift/Alt combinations stay with the browser');

confirmOverlay.open = true;
pxDrawer.hidden = false;
press('Escape');
assert.equal(confirmOverlay.open, false, 'Escape must close the confirmation dialog');
assert.equal(pxDrawer.hidden, false, 'The same Escape must not close the preview behind the dialog');
press('Escape');
assert.equal(pxDrawer.hidden, true, 'A second Escape closes the preview');
console.log('OK: Escape closes the confirmation dialog first, then the preview');
