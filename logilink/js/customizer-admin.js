/**
 * Theme-Customizer (Admin) – Farbfelder synchronisieren, Bildvorschau, Rückfrage beim Zurücksetzen.
 * CSP-/Trusted-Types-konform: keine Inline-Handler, keine HTML-Sinks.
 */
(function () {
    'use strict';

    var root = document.querySelector('[data-theme-customizer]');
    if (!root) {
        return;
    }

    // Farbwähler ↔ Hex-Textfeld
    Array.prototype.slice.call(root.querySelectorAll('[data-customizer-color-text]')).forEach(function (text) {
        var picker = document.getElementById(text.getAttribute('data-customizer-color-text') || '');
        if (!picker) {
            return;
        }
        picker.addEventListener('input', function () {
            text.value = picker.value;
        });
        text.addEventListener('input', function () {
            var value = text.value.trim();
            if (/^#[0-9a-fA-F]{6}$/.test(value)) {
                picker.value = value.toLowerCase();
            }
        });
    });

    // Bildfelder: Vorschau für URL-Eingabe und Dateiauswahl
    function showMessage(preview, message) {
        var text = document.createElement('span');
        text.textContent = message;
        preview.replaceChildren(text);
    }

    // Nur http(s)-Adressen, auch relativ zur Website. Andere Schemata ergeben eine leere Zeichenkette.
    function safeImageUrl(value) {
        if (!/^(https?:\/\/|\/)/i.test(value)) {
            return '';
        }
        try {
            var url = new URL(value, window.location.origin);
            if (url.protocol !== 'https:' && url.protocol !== 'http:') {
                return '';
            }
            // encodeURI verdoppelt vorhandene %-Folgen, deshalb wird %25 zurückgesetzt.
            return encodeURI(url.href).replace(/%25/g, '%');
        } catch (error) {
            return '';
        }
    }

    function showUrl(preview, value) {
        var source = safeImageUrl(value);
        if (!source) {
            showMessage(preview, 'Noch kein Bild gewählt');
            return;
        }
        var image = document.createElement('img');
        image.alt = 'Vorschau';
        image.addEventListener('error', function () {
            showMessage(preview, 'Bild konnte nicht geladen werden');
        }, { once: true });
        image.src = source;
        preview.replaceChildren(image);
    }

    // Dateien werden gezeichnet statt über eine Adresse eingebunden.
    function showFile(preview, file) {
        if (typeof window.createImageBitmap !== 'function') {
            showMessage(preview, 'Bild ausgewählt');
            return;
        }
        window.createImageBitmap(file).then(function (bitmap) {
            var canvas = document.createElement('canvas');
            canvas.width = bitmap.width;
            canvas.height = bitmap.height;
            canvas.setAttribute('role', 'img');
            canvas.setAttribute('aria-label', 'Vorschau');
            canvas.getContext('2d').drawImage(bitmap, 0, 0);
            bitmap.close();
            preview.replaceChildren(canvas);
        }).catch(function () {
            showMessage(preview, 'Bild konnte nicht geladen werden');
        });
    }

    Array.prototype.slice.call(root.querySelectorAll('[data-customizer-image]')).forEach(function (container) {
        var url = container.querySelector('[data-customizer-image-url]');
        var file = container.querySelector('[data-customizer-image-file]');
        var preview = container.querySelector('[data-customizer-image-preview]');
        if (!preview) {
            return;
        }

        if (url) {
            url.addEventListener('change', function () {
                showUrl(preview, url.value.trim());
            });
        }
        if (file) {
            file.addEventListener('change', function () {
                if (file.files && file.files[0]) {
                    showFile(preview, file.files[0]);
                }
            });
        }
    });

    // Rückfrage vor dem Zurücksetzen eines Bereichs
    Array.prototype.slice.call(root.querySelectorAll('[data-customizer-reset]')).forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!window.confirm('Alle Einstellungen dieses Bereichs auf die Standardwerte zurücksetzen?')) {
                event.preventDefault();
            }
        });
    });

    // Strg/Cmd + S speichert den aktuellen Bereich
    var form = document.getElementById('customizer-form');
    document.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && (event.key === 's' || event.key === 'S') && form) {
            event.preventDefault();
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }
    });
}());
