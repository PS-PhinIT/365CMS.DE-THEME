# Richtlinie: Theme-Editor

Gilt für alle Themes in diesem Repository sowie für `cms-phinit` und `cms-showcase` im Repository [365CMS.DE-PhinIT_THEME](https://github.com/PS-PhinIT/365CMS.DE-PhinIT_THEME). Stand: 01.01.2027, geprüft mit 365CMS 4.4.6 und 4.5.0.

**Vorlage zum Übernehmen:** `cms-showcase` (ab 1.13.0). Das Theme enthält den vollständigen Editor ohne Sonderfälle. `cms-phinit` nutzt denselben Aufbau und zusätzlich Menüs und Feeds im Editor.

**Muss**, **soll** und **kann** sind wörtlich gemeint: Muss gilt immer, von Soll wird nur mit Begründung im Changelog des Themes abgewichen.

## Inhalt

1. [Grundsätze](#1-grundsätze)
2. [Dateien und Zuständigkeiten](#2-dateien-und-zuständigkeiten)
3. [Felder in der theme.json](#3-felder-in-der-themejson)
4. [Aufbau der Oberfläche](#4-aufbau-der-oberfläche)
5. [Pflichtumfang der Einstellungen](#5-pflichtumfang-der-einstellungen)
6. [Speichern, Sprachen, frühere Vorgaben](#6-speichern-sprachen-frühere-vorgaben)
7. [Werte im Theme verwenden](#7-werte-im-theme-verwenden)
8. [Vorschau, Verlauf, Export und Import](#8-vorschau-verlauf-export-und-import)
9. [Sicherheit](#9-sicherheit)
10. [Barrierefreiheit und Betrieb ohne JavaScript](#10-barrierefreiheit-und-betrieb-ohne-javascript)
11. [Upload per FTP und Core-Versionen](#11-upload-per-ftp-und-core-versionen)
12. [Tests](#12-tests)
13. [Ein bestehendes Theme umstellen](#13-ein-bestehendes-theme-umstellen)
14. [Checkliste vor dem Pull Request](#14-checkliste-vor-dem-pull-request)

## 1. Grundsätze

1. **Jedes Feld hat eine sichtbare Wirkung.** Ein Feld ohne Wirkung wird nicht angelegt, ein wirkungslos gewordenes entfernt.
2. **Die Vorgabe ändert nichts.** Ohne Anpassung sieht die Website nach einem Update aus wie davor.
3. **Gespeichert wird nur die Abweichung von der Vorgabe.** So erreichen neue Vorgaben auch bestehende Websites.
4. **Eine Quelle je Angabe.** Typ, Vorgabe, Grenzen und Optionen stehen nur in der `theme.json`, die Anordnung nur im Schema.
5. **Der Server prüft.** Prüfungen im Browser helfen beim Ausfüllen, ersetzen die Prüfung in PHP aber nicht.
6. **Gleiche Bedienung in allen Themes.** Wer einen Editor kennt, kennt alle.

## 2. Dateien und Zuständigkeiten

| Datei | Aufgabe |
|---|---|
| `theme.json` → `customization` | Alle Felder mit Typ, Vorgabe, Grenzen und Optionen |
| `admin/customizer.php` | Einstieg: Rechte prüfen, Dateien laden, Anfragen verteilen |
| `admin/customizer-schema.php` | Bereiche, Seiten, Gruppen, alte Lesezeichen, Kontrastpaare, Paletten |
| `admin/customizer-config-builder.php` | Felder aufbereiten, Seiten zusammensetzen, Vorschauseiten, lokale Schriften |
| `admin/customizer-values.php` | Werte prüfen und normalisieren |
| `admin/customizer-storage.php` | Lesen, Schreiben, Sprachen, Verlauf, Export |
| `admin/customizer-request-handler.php` | Aktionen: Speichern, Vorschau, Import, Zurücksetzen, Wiederherstellen |
| `admin/customizer-field-renderer.php` | Ausgabe eines Feldes |
| `admin/customizer-view.php`, `admin/customizer-tools.php` | Oberfläche |
| `includes/customizer-runtime.php` | Werte je Sprache und Entwurf der Vorschau, von Website **und** Editor genutzt |
| `includes/customizer-styles.php` | CSS aus den Einstellungen |
| `css/customizer-admin.css`, `js/customizer-admin.js` | Gestaltung und Verhalten des Editors |
| `tests/customizer-editor.php`, `tests/customizer-admin.test.js`, `tests/run-all.php` | Tests |

- Funktionen, Konstanten und Sitzungsschlüssel **müssen** das Präfix des Themes tragen (`kontor_…`, `KONTOR_…`).
- Der Core lädt die `functions.php` im Editor nicht. Was Website und Editor brauchen, **muss** in `includes/` stehen.
- Liegen CSS und JavaScript eines Themes woanders (etwa `assets/`), bleiben die Dateinamen gleich.

## 3. Felder in der theme.json

```json
"customization": {
    "posts": {
        "label": "Beiträge",
        "settings": {
            "related_count": { "label": "Weitere Beiträge: Anzahl", "type": "number", "default": 3, "min": 1, "max": 6, "step": 1 },
            "related_title": { "label": "Weitere Beiträge: Überschrift", "type": "text", "default": "Weiterlesen", "default_en": "Read more" }
        }
    }
}
```

| Typ | Für | Zusätzliche Angaben |
|---|---|---|
| `text` | Kurze Texte | `pattern` und `pattern_error` für feste Formate |
| `textarea` | Längere Texte | `columns`: Liste mit Spalten, Trennzeichen `\|`. `format`: `css` oder `hosts` |
| `url` | Adressen | `media`: Auswahl aus der Mediathek |
| `checkbox` | Ein oder aus | |
| `number` | Zahlen | `min`, `max`, `step` sind Pflicht |
| `select` | Wenige feste Möglichkeiten | `options` |
| `color` | Farben | Leere Vorgabe bedeutet: folgt der Palette |
| `widget_order` | Reihenfolge, auch mit Ausblenden | `options`, `zones` |
| `post_picker` | Auswahl eines Beitrags | |

- **Namen:** Kleinbuchstaben und Unterstriche. Die Gruppe nennt den Ort, das Feld die Eigenschaft (`posts.related_count`). Schalter beginnen mit `show_`, `enable_` oder dem Namen des Bausteins.
- **Gespeicherte Namen bleiben.** Gruppe und Feld stehen in der Datenbank. Eine Umbenennung **muss** den alten Wert übernehmen.
- **Beschriftung:** sagt, was das Feld tut, in der Sprache der Bedienung. Einheit in Klammern: „Höhe des Logos (px)“.
- **Beschreibung:** nur, wenn die Beschriftung nicht reicht, etwa bei Nebenwirkungen oder Voraussetzungen. Kein Füllsatz.
- **Reihenfolge statt Schalterreihe:** Lassen sich Bausteine anordnen, ist es ein `widget_order` mit dem Trenner `hidden`, nicht je ein Schalter und ein Zahlenfeld.
- **Externe Dienste:** Felder, die Daten an Dritte übertragen, sind in der Vorgabe aus. Die Beschriftung nennt den Dienst und die Folge.
- **Rohtext:** `allow_raw` nur für Code. Alle übrigen Texte speichert der Editor ohne HTML.

## 4. Aufbau der Oberfläche

**Kopfleiste:** Titel mit Zahl der offenen Änderungen, Sprache, Vorschau, Verwerfen, Speichern. Sie bleibt beim Scrollen stehen.

**Navigation links:** Suche, Filter „Angepasst“, darunter die Bereiche. Diese Reihenfolge ist für alle Themes verbindlich; Bereiche ohne Inhalt entfallen:

| Bereich | Typische Seiten |
|---|---|
| Design | Farben, Dunkles Design, Schrift, Layout, Beitragskarten |
| Kopf und Fuß | Header, Footer, Nach-oben-Knopf, Cookie-Hinweis |
| Startseite | Aufbau, danach eine Seite je Abschnitt in der Reihenfolge der Website |
| Übersichten | Blog und Kategorien, Suche, Seite nicht gefunden, Seitenübersicht |
| Beiträge und Seiten | Beiträge, Boxen unter Beiträgen, Seiten, Inhaltsverzeichnis, Gestaltung der Inhalte |
| Community | Forum, Mitgliederbereich |
| System | Statistik, Eigener Code, Sichern und Verlauf |

Eine Seite im Schema:

```php
'boxes' => [
    'area' => 'content', 'title' => 'Boxen unter Beiträgen', 'preview' => 'post',
    'description' => 'Was nach dem Text folgt und in welcher Reihenfolge.',
    'groups' => [
        ['title' => 'Reihenfolge', 'fields' => ['posts.post_boxes']],
        ['title' => 'Kommentare', 'toggle' => 'layout.show_comments', 'strip' => ['Kommentare: '], 'fields' => ['posts.comments_*']],
    ],
],
```

- Jedes Feld **muss** genau einmal im Schema stehen. Der Test bricht sonst ab.
- Eine Seite behandelt ein Thema. Mehr als etwa 25 Felder **sollen** aufgeteilt werden, außer bei gleichartigen Reihen wie Kacheln oder Fragen.
- Der Hauptschalter einer Gruppe steht als `toggle` in ihrem Kopf. Ist er aus, sind die übrigen Felder ausgeblendet.
- `strip` entfernt Wörter aus der Beschriftung, die schon im Gruppentitel stehen. In der Suche bleibt die volle Beschriftung.
- `preview` nennt die Seite, auf der die Wirkung zu sehen ist.
- Die Seite „Aufbau“ der Startseite zeigt alle Abschnittsschalter mit Link zur jeweiligen Seite.
- Der Editor nutzt nur die Tokens der Administration (`--cms-…`), keine eigenen Farbwerte und kein `!important`.

## 5. Pflichtumfang der Einstellungen

Was ein Theme zeigt, **muss** sich auch einstellen lassen. Mindestens:

| Bereich | Einstellbar |
|---|---|
| Farben | Alle Grundfarben, mindestens drei Paletten, Farben des dunklen Designs, falls vorhanden |
| Schrift | Überschrift, Text, Code, Grundgröße, Zeilenhöhe im Text |
| Layout | Seitenbreite, Textbreite, Abstände, Eckenradius |
| Header und Footer | Logo mit Höhe, Name, Buttons, Symbole, Überschriften der Spalten, Copyright |
| Startseite | Reihenfolge, Schalter und Texte jedes Abschnitts |
| Beitragskarten | Bild, Format, Angaben mit Reihenfolge, Länge des Anreißers |
| Übersichten | Titel und Texte von Blog, Kategorie, Schlagwort, Autor, Suche und 404, Karten oder Liste |
| Beiträge | Angaben unter dem Titel, Boxen unter dem Text mit Reihenfolge, Ziele zum Teilen, weitere Beiträge |
| Seiten | Beschreibung, Bild, Datum der letzten Änderung |
| Inhalte | Links, Bilder, Zitate, Code, Tabellen |
| Forum | Titel, Text, Farben, falls das Theme eigene Vorlagen für das Modul Community hat |
| Eigener Code | CSS, Code im `<head>` und vor `</body>`, freigegebene Hosts |

Feste Texte in Vorlagen sind nur für Bedienhinweise zulässig (etwa „Nächste Seite“), dann in Deutsch und Englisch.

Die Seiten für Serverfehler und Wartung bleiben ohne Einstellungen: Sie müssen auch ohne Datenbank erscheinen.

## 6. Speichern, Sprachen, frühere Vorgaben

- Speicherort ist die Tabelle `theme_customizations` über `ThemeCustomizer`. Eigene Tabellen sind nicht zulässig.
- Der Browser überträgt nur geänderte Felder. Entspricht ein Wert der Vorgabe, wird der Eintrag gelöscht.
- Enthält eine Speicherung einen ungültigen Wert, wird **nichts** gespeichert. Die Meldung steht am betroffenen Feld.
- **Deutsch** steht unter dem Feldnamen, **Englisch** unter `__locale_en__<feld>` mit `__locale_en__set__<feld>` = `1`.
- **Rückfall für Englisch:** eigener englischer Wert, sonst `default_en`, sonst der deutsche Wert. Ein geleertes deutsches Feld bleibt auch auf Englisch leer. Weitere Sprachen zeigen die englische Fassung.
- Kurze Oberflächentexte **müssen** `default_en` haben.
- **Frühere Vorgaben:** Hat ein Editor früher auch unveränderte Felder gespeichert, blieben alte Texte stehen. `data/former-defaults.php` enthält Prüfsummen dieser Texte, Website und Editor behandeln sie als Vorgabe. Nur für Themes nötig, die so gespeichert haben.

## 7. Werte im Theme verwenden

- Vorlagen lesen Werte nur über die Helfer des Themes (`showcase_text()`, `showcase_flag()`, `showcase_int()`, `showcase_order()`). Nur so gelten Sprache und Vorschau.
- **Ausgabe:** Text immer maskieren, Adressen zusätzlich prüfen, Farben und Zahlen vor der Ausgabe im CSS erneut prüfen. Werte können älter sein als die heutige Prüfung.
- **CSS:** `includes/customizer-styles.php` gibt nur Regeln für abweichende Werte aus, in einem `<style>` mit CSP-Nonce. Die Vorgaben stehen in der `style.css`.
- **Leere Texte:** Das Element entfällt samt Abstand. Überschriften der Ebene 1 haben einen Ersatztext.
- **Abfragen:** Zusätzliche Daten nur laden, wenn eine Einstellung sie braucht. Anzahlen sind nach oben begrenzt.
- **Reihenfolge:** Unbekannte und doppelte Einträge entfallen. Neue Einträge eines Updates erscheinen, auch wenn die gespeicherte Reihenfolge sie nicht kennt.

## 8. Vorschau, Verlauf, Export und Import

- **Vorschau:** Der Entwurf liegt in der Sitzung der angemeldeten Person und gilt nur mit dem Token aus dieser Sitzung (`?<theme>_preview=…`), nur für Administratoren und höchstens zwei Stunden. Noch nicht gespeicherte Skripte führt die Vorschau nicht aus. Die Antwort darf nicht zwischengespeichert werden.
- **Verlauf:** Die letzten 20 Speicherungen mit Zeit, Person und Feldern. „Rückgängig“ nimmt den gewählten und alle neueren Schritte zurück und steht danach selbst im Verlauf.
- **Export:** JSON mit Theme, Zeitpunkt und allen Abweichungen in beiden Sprachen.
- **Import:** höchstens 512 KB, nur für dasselbe Theme. Vor dem Übernehmen zeigt der Editor, was sich ändert. Jeder Wert durchläuft dieselbe Prüfung wie beim Speichern, Unbekanntes wird übergangen und gezählt.

## 9. Sicherheit

- **Rechte:** `Auth::isAdmin()` im Einstieg und erneut vor dem Speichern von Code.
- **CSRF:** jede Aktion prüft das Token `admin_theme_editor`, auch Vorschau und Export.
- **Adressen:** erlaubt sind `http`, `https`, `mailto`, `tel`, Pfade mit `/` und Anker. `javascript:`, `data:`, `//host` und Rückstriche sind abzulehnen.
- **Farben, Zahlen, Auswahl:** nur gültige Hexwerte, Zahlen innerhalb der Grenzen und Werte aus den Optionen.
- **Eigener Code:** Speichern, Import und Wiederherstellen brauchen eine ausdrückliche Bestätigung und einen Eintrag im Audit-Log. Das Protokoll enthält Prüfsumme und Länge, nicht den Code.
- **CSS:** kein Ausbruch aus dem `<style>`-Element, kein `@import`.
- **Hosts:** für die CSP nur HTTPS-Ursprünge ohne Pfad. Schlüsselwörter wie `'unsafe-inline'` sind abzulehnen.
- **CSP und Trusted Types:** keine Attribute wie `onclick`, kein `innerHTML` im JavaScript des Editors.
- **Schriften:** Der Editor zeigt nur lokal gespeicherte Schriften und lädt nichts von Google.

## 10. Barrierefreiheit und Betrieb ohne JavaScript

- Jedes Feld hat ein `<label>`, zusammengehörige Felder ein `<fieldset>`. Fehler sind mit `aria-describedby` verbunden und werden angesagt.
- Alles ist mit der Tastatur bedienbar. Ziehen mit der Maus hat immer Knöpfe „nach oben“ und „nach unten“ als Ersatz.
- Strg+S speichert. Escape schließt zuerst den Dialog, dann die Vorschau.
- Textfarben zeigen das Kontrastverhältnis zu ihrem Hintergrund. Die Vorgaben erreichen mindestens 4,5:1.
- Ohne JavaScript erscheint jede Seite des Editors als normales Formular. Kürzt PHP das Formular wegen `max_input_vars`, meldet der Editor das und speichert nichts.
- Der Editor ist ab 360 Pixeln Breite ohne waagerechtes Scrollen nutzbar.

## 11. Upload per FTP und Core-Versionen

Themes werden auch per FTP aktualisiert. Währenddessen sind alte und neue Dateien gemischt.

- Neue Dateien bindet die `functions.php` nur mit `is_file()` ein.
- Vorlagen, die neue Bausteine brauchen, prüfen `function_exists()` und zeigen sonst einen kurzen Hinweis mit HTTP 503. Ein Abbruch mit Fehlermeldung ist nicht zulässig, und der 503 verhindert, dass ein Cache den Zwischenstand behält.
- Fehlt dem Editor eine Datei, nennt er sie und lässt die Administration weiterlaufen.
- Funktionen neuerer Core-Versionen werden vor der Nutzung geprüft, solange `min_cms_version` ältere Versionen zulässt.

## 12. Tests

`php tests/run-all.php` und `node tests/customizer-admin.test.js` **müssen** ohne Datenbank laufen. Sie prüfen mindestens:

- jedes Feld steht genau einmal im Editor, alte Lesezeichen und Paletten führen nicht ins Leere
- jede Vorgabe besteht die eigene Prüfung
- nur Abweichungen werden gespeichert, bei Fehlern nichts
- Deutsch und Englisch samt Rückfall
- ungültige Adressen, Hosts und Farben werden abgelehnt
- Code braucht Bestätigung und steht im Audit-Log, falsches CSRF-Token wird abgelehnt
- Export, Zurücksetzen und Import ergeben denselben Stand, der Verlauf ebenso
- die Vorschau speichert nichts und enthält keine Skripte

Zusätzlich in einer laufenden Installation, mit der ältesten und der neuesten unterstützten Core-Version:

1. HTML aller Seitentypen vor und nach der Änderung vergleichen. Ohne Anpassung ist es gleich.
2. Alle Felder auf abweichende Werte setzen, Texte mit `"` und `<b>`. Keine PHP-Meldung, kein unmaskiertes HTML, kein waagerechtes Scrollen bei 390 und 1366 Pixeln.
3. Speichern, Vorschau und Sprachwechsel im Browser, ohne Fehler in der Konsole.

## 13. Ein bestehendes Theme umstellen

Die Themes in diesem Repository haben noch einen Editor in einer einzigen `admin/customizer.php`. Umstellung je Theme in einem eigenen Pull Request:

1. Ausgangszustand sichern: HTML aller Seitentypen und die gespeicherten Werte einer Testinstallation.
2. Dateien aus `cms-showcase` nach Abschnitt 2 übernehmen und das Präfix `showcase_`/`SHOWCASE_` ersetzen. `includes/text-helpers.php` mit `data/former-defaults.php` nur übernehmen, wenn es frühere Vorgaben gibt, sonst die Aufrufe von `showcase_current_text()` entfernen.
3. `customizer-schema.php` aus den vorhandenen Gruppen der `theme.json` anlegen, bisherige `?tab=`-Namen als `aliases` eintragen. Gruppen und Felder **nicht** umbenennen.
4. Lesefunktion des Themes auf `…_customizer_value()` umstellen. Damit gelten Sprache und Vorschau überall.
5. Test übernehmen und laufen lassen. Bis hier darf sich die Website nicht ändern.
6. Fehlende Einstellungen nach Abschnitt 5 ergänzen, Vorgabe gleich heutigem Aussehen.
7. README, Changelog, Version und Katalog aktualisieren.

## 14. Checkliste vor dem Pull Request

- [ ] Website ohne Anpassung unverändert
- [ ] Jedes neue Feld hat eine Wirkung, eine Vorgabe und einen Platz im Schema
- [ ] Oberflächentexte mit `default_en`
- [ ] Gespeicherte Werte der Vorversion gelten weiter
- [ ] Prüfung auf dem Server, Maskierung bei der Ausgabe
- [ ] Tests grün, beide Core-Versionen geprüft
- [ ] Mobil, dunkles Design und Tastatur geprüft
- [ ] FTP-Zwischenstände ohne Abbruch
- [ ] README, Changelog und Version aktualisiert
