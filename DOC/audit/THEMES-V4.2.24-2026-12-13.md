# Public Themes: Abgleich mit 365CMS 4.2.24 (Prüfung 2026-12-13)

Geprüft wurden alle 13 Themes dieses Repositorys gegen den Core-Stand `PS-PhinIT/365CMS.DE` `main` vom 13.12.2026 (`Version::CURRENT` 4.2.24). Grundlage ist das Audit zu 4.2.0 in `v4.2.0/`. Dieser Lauf betrachtet nur die Änderungen des Cores seit 4.2.20.

## Was sich im Core geändert hat

| Version | Änderung | Wirkung auf Themes |
|---|---|---|
| 4.2.21 | Editor.js-Block „Zeitleiste“ (`timeline`), Stile in `assets/css/timeline.css` | Farben über `--cms-tl-*`, Rückfall auf `--color-*`, `--accent`, `--surface` und feste Werte. Keines der Themes setzt diese Namen, der Block erschien in Blau auf Weiß. |
| 4.2.22 | Rechtstexte werden in die zugeordnete Seite übernommen | Keine. Die Seiten rendert der Core, die Themes geben den Inhalt nur aus. |
| 4.2.23 | Editor.js-Block „Vorfallsanzeige“ (`incidents`), Stile in `assets/css/incidents.css` | Wie bei der Zeitleiste über `--cms-inc-*`. Die Schriftfarben der Schweregrade sind im Core dunkel für helle Flächen und auf dunklen Karten kaum lesbar. |
| 4.2.24 | Nur Dokumentation | Keine. |

Beide Blöcke laden ihre Stile über den Hook `head` und ihr Skript über `body_end`. Alle 13 Themes lösen beide Hooks aus. Kein Theme rendert Editor.js-Inhalte selbst oder filtert Blocktypen.

## Umsetzung

Die gemeinsamen Integrationsstile `css/cms-v4.css` (jetzt 1.2.0, in allen Themes byte-gleich) reichen die Token-Brücke `--tv4-*` an beide Blöcke weiter:

- Text, gedämpfter Text, Rahmen, Fläche, Fläche alternativ, Schrift auf Akzent und Radius aus `--tv4-*`.
- Akzent nur bei der Blockfarbe „Theme“ (`.cms-timeline--accent-theme`) aus `--tv4-primary` und `--tv4-link`. Eine im Block gewählte Farbe bleibt, ihre Schriftfarbe wird zu 60 % mit der Textfarbe des Themes gemischt.
- Schriftfarben der Schweregrade (kritisch, hoch, mittel, niedrig, Info, ok) zu 50 % aus Signalfarbe und Textfarbe des Themes. Im hellen Modus werden sie dunkler, im Dunkelmodus heller.
- Selektor mit `body` davor, damit die Brücke unabhängig von der Ladereihenfolge gilt (wie bei Formularen und Community).

## Ergebnis

| Theme | Version | Dunkelmodus | Kontrast Akzentschrift | Kontrast „kritisch“ | Kontrast „mittel“ |
|---|---|---|---|---|---|
| PTC | 4.1.0 → 4.1.1 | nein | 9,3:1 | 11,7:1 | 7,2:1 |
| academy365 | 4.1.1 → 4.1.2 | nein | 9,0:1 | 11,4:1 | 7,0:1 |
| buildbase | 4.1.1 → 4.1.2 | nein | 5,0:1 | 11,8:1 | 7,2:1 |
| business | 4.1.1 → 4.1.2 | nein | 5,6:1 | 11,5:1 | 6,9:1 |
| feder | 2.1.1 → 2.1.2 | ja | hell 8,2:1, dunkel 7,3:1 | hell 10,3:1, dunkel 5,9:1 | hell 6,2:1, dunkel 9,0:1 |
| kompass | 2.1.0 → 2.1.1 | nein | 8,4:1 | 11,4:1 | 6,8:1 |
| kontor | 2.1.0 → 2.1.1 | nein | 6,4:1 | 11,1:1 | 6,5:1 |
| logilink | 2.1.0 → 2.1.1 | nein | 7,8:1 | 12,3:1 | 7,5:1 |
| medcarepro | 2.1.0 → 2.1.1 | nein | 5,4:1 | 12,0:1 | 7,1:1 |
| newspaper (`cms-newspaper`) | 2.1.0 → 2.1.1 | nein | 5,9:1 | 13,0:1 | 8,0:1 |
| personalflow | 2.1.0 → 2.1.1 | nein | 7,1:1 | 11,8:1 | 7,2:1 |
| rundschau | 2.1.0 → 2.1.1 | nein | 8,4:1 | 12,1:1 | 7,3:1 |
| technexus | 2.1.0 → 2.1.1 | ja | hell 6,7:1, dunkel 8,1:1 | hell 12,3:1, dunkel 5,1:1 | hell 7,5:1, dunkel 7,9:1 |

Kontrast jeweils gegen die Kartenfläche, berechnet in Chromium aus den aufgelösten Werten (Theme-`style.css`, `css/cms-v4.css`, Core-`timeline.css` und `incidents.css`). Die Ergebnisse der ersten Runde (Mischung 60 % für Schweregrade) lagen im Dunkelmodus von technexus bei 4,3:1 für „kritisch“; deshalb 50 %.

Metadaten je Theme: Patch-Version, `tested_up_to` 4.2.24 in `theme.json`, `update.json` und `style.css`, `released` 2026-12-13, Eintrag in `CHANGELOG.md` und `update.json`. `requires_cms` bleibt 4.0.0, `requires_php` 8.4.1. Katalog `index.json` mit Stand 2026-12-13.

## Prüfungen

- Alle `theme.json`, `update.json` und `index.json` gültiges JSON, `php -l` für alle geänderten PHP-Dateien ohne Fehler.
- Jedes Theme definiert die neun genutzten Token (`--tv4-text`, `-muted`, `-border`, `-surface`, `-surface-alt`, `-on-primary`, `-radius`, `-primary`, `-link`).
- Sichtprüfung mit den Beispielseiten des Core-Browsertests (`TESTS/editorjs-blocks/browser/render-partials.php`, Seiten `timeline-page` und `incidents-page`) in kontor (hell), feder und technexus (dunkel).

## Einschränkungen

Kein Lauf in einer installierten 365CMS-Instanz. Geprüft wurden die Stile mit den echten Block-Ausgaben des Cores, nicht die vollständigen Theme-Vorlagen mit Kopf- und Fußzeile.
