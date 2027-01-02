# Richtlinie: Theme-Editor

Gilt für alle Themes in diesem Repository sowie für `cms-phinit` und `cms-showcase` im Repository [365CMS.DE-PhinIT_THEME](https://github.com/PS-PhinIT/365CMS.DE-PhinIT_THEME). Stand: 02.01.2027, geprüft mit 365CMS 4.4.6 und 4.5.1, die Regeln zu Vorlagen und Seiten des CMS unter 4.6.0.

**Vorlage zum Übernehmen:** Für Themes in diesem Repository ist es `kontor/`, der Editor ist dort wie in allen 13 Public Themes derselbe ([Abschnitt 2](#2-dateien-und-zuständigkeiten)). Für eigenständige Themes ist es `cms-showcase` (ab 1.14.0). Beispiele für viele Seiten unter einem Menüpunkt, Beitragsvorlagen und Downloads zeigt `cms-phinit` (ab 1.28.0), Vorlagen für Fehlerseiten und Seiten des CMS zeigen `cms-phinit` (ab 1.33.0) und `cms-showcase` (ab 1.15.0).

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
7. **Das Menü bleibt kurz.** Zusammengehörige Seiten stehen unter einem Menüpunkt als Reiter, nicht einzeln in der Navigation.

## 2. Dateien und Zuständigkeiten

| Datei | Aufgabe |
|---|---|
| `theme.json` → `customization` | Alle Felder mit Typ, Vorgabe, Grenzen und Optionen |
| `admin/customizer.php` | Einstieg: Rechte prüfen, Dateien laden, Anfragen verteilen |
| `admin/customizer-schema.php` | Menü, Seiten, Gruppen, alte Lesezeichen, Kontrastpaare, Paletten |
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

- **Public Themes:** Alle Dateien der Tabelle außer `theme.json` und `admin/customizer-schema.php` sind in allen Themes byte-gleich und nutzen das Präfix `theme_editor_`. Geändert werden sie nur in `kontor/`, danach überträgt `php DOC/tools/sync-theme-editor.php` sie in die übrigen Themes; `--check` meldet Abweichungen. Die Tests liegen einmal unter `DOC/tools/theme-editor-tests/`.
- **Eigenständige Themes:** Funktionen, Konstanten und Sitzungsschlüssel **müssen** das Präfix des Themes tragen (`showcase_…`, `SHOWCASE_…`).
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

Der Editor hat drei Ebenen: **Menüpunkt** links, **Seite** als Reiter oder Auswahlliste darüber, **Gruppe** als Karte mit Feldern.

### Menü links

Suche, Filter „Angepasst“, darunter höchstens 18 Menüpunkte in vier Bereichen. Diese Reihenfolge ist für alle Themes verbindlich; Menüpunkte ohne Inhalt entfallen:

| Bereich | Menüpunkt | Seiten darunter |
|---|---|---|
| Design | Marke | Logo & Marke, Social Media |
| | Farben | Hell & allgemein, Dark Mode, Badges |
| | Schrift & Layout | Schrift, Layout |
| Website | Header & Menüs | Header, Englische Menüs |
| | Footer & Hinweise | Footer, Cookie-Hinweis, Nach-oben-Knopf |
| | Startseite | Aufbau, danach die Abschnitte in der Reihenfolge der Website |
| Inhalte | Beiträge | Aufbau, Unter dem Beitrag, Seitenleiste, Artikelinhalt |
| | Beitragsvorlagen | Auswahlliste, ein Eintrag je Vorlage |
| | Seiten | Seiten, Cookies & Dienste, Upload-Seite, Gesperrte Inhalte, Fehlerseiten |
| | Übersichten | Liste, Karten, Artikel-Archiv, Kategorien, Schlagwörter, Suche, Autoren & Sitemap |
| | Boxen | Bei Beiträgen, Bei Seiten, Inhalte, Gestaltung, Autor & Dienstleistung |
| | Downloads | Übersicht, Detailseite, Weiterleitung, Farben |
| | Forum | nur eine Seite |
| | Mitgliederbereich | nur eine Seite |
| Technik | SEO & Sprache | SEO & Statistik, Sprache |
| | Performance & Code | Performance, Eigener Code |
| | Sichern & Verlauf | nur eine Seite |

### Regeln für neue Seiten

1. **Zuerst einen vorhandenen Menüpunkt nutzen.** Ein neuer Menüpunkt ist nur zulässig, wenn die Seite zu keinem passt und ein eigener Teil der Website ist (Beispiel: Downloads).
2. **Zwei bis sieben Seiten: Reiter.** Ihre Namen sind kurz, ein bis zwei Wörter, und wiederholen den Menüpunkt nicht („Detailseite“, nicht „Download-Detailseite“).
3. **Mehr als sieben oder viele gleichartige Seiten: Auswahlliste** (`select`), etwa Beitragsvorlagen. Die Namen der Vorlagen stehen nie im Menü.
4. **Eine Seite: weder Reiter noch Auswahlliste.** Der Menüpunkt darf dann so heißen wie die Seite („Kontakt“).
5. **Aufbau einer Seite mit Layouts:** zuerst „Layout“ (Layout, Seitentitel, Breite), dann Inhalt mit Schaltern, dann Texte. Farben, die für mehrere Seiten gelten, bekommen einen eigenen Reiter „Farben“.
6. **Felder, die nur bei einer bestimmten Auswahl wirken,** nennen sie in der `theme.json` mit `when` und sind sonst ausgeblendet.

### Vorlagen

Gilt für neue und überarbeitete Seiten; vorhandene stellt ein Theme um, wenn es sie das nächste Mal ändert.

- Kann eine Seite oder Liste unterschiedlich aussehen, **soll** der Theme-Editor 4 bis 6 fertige Vorlagen als `select` anbieten. Das betrifft mindestens Übersichten, Artikelvorschläge, Fehlerseiten, „Cookies und Dienste“, Upload-Seite und gesperrte Inhalte.
- Vorlagen unterscheiden sich im Aufbau, nicht nur in einer Farbe. Der Name beschreibt, was man sieht („Große Zahl links, Text rechts“), nicht „Variante 2“.
- Die gewählte Vorlage wird als Klasse ausgegeben und im PHP gegen eine feste Liste geprüft. Unbekannte Werte ergeben die Vorgabe.
- Das HTML ist für alle Vorlagen gleich, den Unterschied macht das CSS. So bleiben Reihenfolge und Überschriften für Screenreader gleich.
- Jede Vorlage ist in hell, dunkel und bei 390 Pixeln geprüft. Auf schmalen Bildschirmen werden mehrere Spalten zu einer.
- Ein Test vergleicht die Auswahl in der `theme.json` mit der Liste im PHP und dem CSS.

### Verhalten

- Offene Änderungen stehen als Zahl am Menüpunkt, am Reiter und in der Auswahlliste, damit auch verdeckte Seiten auffallen.
- Ein Klick auf einen Menüpunkt öffnet seine erste Seite.
- Die Adresse enthält die geöffnete Seite (`?section=…`), damit Neuladen und Lesezeichen sie wieder öffnen.
- Die Suche findet Felder aller Seiten und nennt Menüpunkt und Seite.
- Auf schmalen Bildschirmen ersetzt eine Auswahlliste der Menüpunkte das Menü; Reiter und Auswahlliste der Seiten bleiben.
- **Kennungen bleiben.** Wird eine Seite verschoben, behält sie ihre Kennung. Fällt sie weg oder wird zusammengelegt, zeigt ein Eintrag in `aliases` auf die neue.

### Schema

Die Anordnung steht in `menu`, der Inhalt der Seiten in `sections`. Eine Seite nennt ihren Menüpunkt nicht selbst; so lässt sich die Anordnung ändern, ohne die Seiten anzufassen:

```php
'menu' => [
    'Inhalte' => [
        'templates' => ['title' => 'Beitragsvorlagen', 'select' => true, 'label' => 'Vorlage', 'sections' => ['tpl_news' => 'News', 'tpl_guide' => 'Anleitung']],
        'downloads' => ['title' => 'Downloads', 'sections' => ['downloads' => 'Übersicht', 'downloads-single' => 'Detailseite']],
    ],
],
```

Eine Seite im Schema:

```php
'boxes' => [
    'title' => 'Boxen unter Beiträgen', 'preview' => 'post',
    'description' => 'Was nach dem Text folgt und in welcher Reihenfolge.',
    'groups' => [
        ['title' => 'Reihenfolge', 'fields' => ['posts.post_boxes']],
        ['title' => 'Kommentare', 'toggle' => 'layout.show_comments', 'strip' => ['Kommentare: '], 'fields' => ['posts.comments_*']],
    ],
],
```

- Jedes Feld **muss** genau einmal in `sections` stehen, jede Seite genau einmal in `menu`. Der Test bricht sonst ab.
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
| Fehlerseiten | Layout und Texte der Seite 404, Artikelvorschläge mit Schalter, Anzahl, Überschrift und Darstellung |
| Seiten des CMS | „Cookies und Dienste“, Upload-Seite und Hinweis bei gesperrten Inhalten: Vorlage, Breite, Farben in hell und dunkel, falls das Theme sie gestaltet |
| Inhalte | Links, Bilder, Zitate, Code, Tabellen |
| Downloads | Layout von Übersicht, Detailseite und Weiterleitung, sichtbare Angaben, Texte der Weiterleitung, Farben, falls das Theme die Download-Seiten des Cores gestaltet |
| Forum | Titel, Text, Farben, falls das Theme eigene Vorlagen für das Modul Community hat |
| Eigener Code | CSS, Code im `<head>` und vor `</body>`, freigegebene Hosts |

Feste Texte in Vorlagen sind nur für Bedienhinweise zulässig (etwa „Nächste Seite“), dann in Deutsch und Englisch.

Die Notseiten bei schweren Fehlern und Wartung bleiben ohne Einstellungen: Sie müssen auch ohne Datenbank erscheinen.

**Breite der Seiten:** Der Inhalt von Seiten und Beiträgen **muss** in der Vorgabe so breit sein wie die eingestellte Breite der Website, abzüglich Seitenleiste oder Inhaltsverzeichnis. Eine schmalere Textspalte ist nur als Auswahl zulässig. In den Public Themes ist das `layout.page_width`: Die `style.css` setzt `max-width: var(--tv4-page-width, var(--tv4-max))` oder innerhalb eines Containers `var(--tv4-page-width, none)` und nennt die Textspalte in `--tv4-text-width`.

**Breite der Fehlerseiten:** Ihr Inhalt samt Artikelvorschlägen **muss** so breit sein wie der Inhalt der Seiten und der dafür eingestellten Breite folgen. Eine eigene, feste Breite ist nicht zulässig.

## 6. Speichern, Sprachen, frühere Vorgaben

- Speicherort ist die Tabelle `theme_customizations` über `ThemeCustomizer`. Eigene Tabellen sind nicht zulässig.
- Der Browser überträgt nur geänderte Felder. Entspricht ein Wert der Vorgabe, wird der Eintrag gelöscht.
- Enthält eine Speicherung einen ungültigen Wert, wird **nichts** gespeichert. Die Meldung steht am betroffenen Feld.
- **Deutsch** steht unter dem Feldnamen, **Englisch** unter `__locale_en__<feld>` mit `__locale_en__set__<feld>` = `1`.
- **Rückfall für Englisch:** eigener englischer Wert, sonst `default_en`, sonst der deutsche Wert. Ein geleertes deutsches Feld bleibt auch auf Englisch leer. Weitere Sprachen zeigen die englische Fassung.
- Kurze Oberflächentexte **müssen** `default_en` haben.
- **Frühere Vorgaben:** Hat ein Editor früher auch unveränderte Felder gespeichert, blieben alte Texte stehen. `data/former-defaults.php` enthält Prüfsummen dieser Texte, Website und Editor behandeln sie als Vorgabe. Nur für Themes nötig, die so gespeichert haben.

## 7. Werte im Theme verwenden

- Vorlagen lesen Werte nur über die Helfer des Themes (`showcase_text()`, `showcase_flag()`, `showcase_int()`, `showcase_order()`). Nur so gelten Sprache und Vorschau. In den Public Themes sind es `theme_v4_setting()`, `theme_v4_flag()`, `theme_v4_copy('schlüssel', 'Deutsch', 'English')` für Texte der Gruppe `texts` und `theme_v4_section('kennung')` vor jedem Abschnitt der Startseite. Weitere gemeinsame Bausteine stehen in der Tabelle unten.
- **Ausgabe:** Text immer maskieren, Adressen zusätzlich prüfen, Farben und Zahlen vor der Ausgabe im CSS erneut prüfen. Werte können älter sein als die heutige Prüfung.
- **CSS:** `includes/customizer-styles.php` gibt nur Regeln für abweichende Werte aus, in einem `<style>` mit CSP-Nonce. Die Vorgaben stehen in der `style.css`.
- **Leere Texte:** Das Element entfällt samt Abstand. Überschriften der Ebene 1 haben einen Ersatztext.
- **Abfragen:** Zusätzliche Daten nur laden, wenn eine Einstellung sie braucht. Anzahlen sind nach oben begrenzt.
- **Reihenfolge:** Unbekannte und doppelte Einträge entfallen. Neue Einträge eines Updates erscheinen, auch wenn die gespeicherte Reihenfolge sie nicht kennt.

Gemeinsame Bausteine der Public Themes (`includes/cms-v4-content.php`, `includes/cms-v4-templates.php`, `includes/customizer-styles.php`):

| Baustein | Felder | Verwendung in der Vorlage |
|---|---|---|
| `theme_v4_card('titel')` … `theme_v4_card(null)` | `posts.card_order` | Vor jeder Angabe einer Beitragskarte, am Ende `null`. Der Titel lässt sich nicht ausblenden. |
| `theme_v4_card_meta()`, `theme_v4_card_image()` | `posts.card_order` | Angaben und Bild für Karten, die beides bisher nicht zeigen |
| `theme_editor_card_css()` | `posts.card_ratio` | Selektoren der Kartenbilder als zweites Argument von `theme_editor_boot()` |
| `theme_v4_box('kennung')` … `theme_v4_box(null)` | `posts.box_order` | Vor jeder Box unter dem Text eines Beitrags |
| `theme_v4_share()`, `theme_v4_share_links()` | `posts.show_share`, `posts.share_targets` | Fertige Leiste oder nur die Ziele für eine eigene Gestaltung |
| `theme_v4_related()` | `posts.show_related`, `texts.related_heading` | Ähnliche Beiträge derselben Kategorie |
| `theme_v4_page_intro()` | `pages.show_description`, `pages.show_image`, `pages.show_updated` | Unter dem Titel einer Seite |
| `theme_v4_frame($auf, $zu)` | – | In `functions.php`: Rahmen der Seiten. Fehlerseite und Vorschläge übernehmen damit deren Breite. |
| `theme_v4_error_page($angaben, $überschrift)` | `notfound.layout` | In `404.php` und `error.php` vor der eigenen Gestaltung. `false` heißt: Das Theme rendert selbst. |
| `theme_v4_notfound_posts($überschrift)` | `notfound.posts`, `notfound.posts_count`, `notfound.posts_layout` | In der eigenen Gestaltung der `404.php`, innerhalb der Seitenbreite |
| `theme_v4_archive_posts($posts)` | `posts.archive_layout` | In Übersichten vor den eigenen Karten. Leer heißt: Karten des Themes. |
| `theme_v4_content($zeile, $html)` | `syspages.*` | Um den Text in `page.php` und `blog-single.php`: Vorlagen für die Seiten des CMS, Hinweis bei gesperrten Inhalten |

Kennungen in der Vorlage und Optionen in der `theme.json` müssen übereinstimmen, und jede Auswahl braucht eine eigene Gestaltung im CSS; der Test prüft beides.

Die gemeinsamen Vorlagen nehmen Farben aus der Token-Brücke `--tv4-*` und die Breite aus dem Rahmen der Seiten. Eigene Farb- und Breitenfelder für diese Ansichten gibt es in den Public Themes deshalb nicht.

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
- Vorlagen, die neue Bausteine brauchen, prüfen `function_exists()` und zeigen sonst einen kurzen Hinweis mit HTTP 503. In den Public Themes steht diese Prüfung direkt nach der Zeile mit `ABSPATH` in jeder Vorlage und fragt nach dem neuesten gemeinsamen Baustein; der Name wird bei jeder Erweiterung angepasst. Ein Abbruch mit Fehlermeldung ist nicht zulässig, und der 503 verhindert, dass ein Cache den Zwischenstand behält.
- Fehlt dem Editor eine Datei, nennt er sie und lässt die Administration weiterlaufen.
- Funktionen neuerer Core-Versionen werden vor der Nutzung geprüft, solange `min_cms_version` ältere Versionen zulässt.

## 12. Tests

`php tests/run-all.php` und `node tests/customizer-admin.test.js` **müssen** ohne Datenbank laufen. In diesem Repository sind es `php DOC/tools/theme-editor-tests/customizer-editor.php [theme]` und `node DOC/tools/theme-editor-tests/customizer-admin.test.js [theme]`. Sie prüfen mindestens:

- jedes Feld und jede Seite stehen genau einmal im Editor, das Menü hat höchstens 18 Punkte, alte Lesezeichen und Paletten führen nicht ins Leere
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

Die Public Themes sind seit 01.01.2027 umgestellt. Für ein neues oder fremdes Theme gilt:

1. Ausgangszustand sichern: HTML aller Seitentypen und die gespeicherten Werte einer Testinstallation.
2. Dateien übernehmen: in diesem Repository mit `DOC/tools/sync-theme-editor.php`, sonst aus `cms-showcase` mit eigenem Präfix. `includes/text-helpers.php` mit `data/former-defaults.php` nur, wenn es frühere Vorgaben gibt.
3. `customizer-schema.php` aus den vorhandenen Gruppen der `theme.json` anlegen, Anordnung nach Abschnitt 4, bisherige `?tab=`-Namen als `aliases` eintragen. Gruppen und Felder **nicht** umbenennen.
4. Lesefunktion des Themes auf den Helfer aus Abschnitt 7 umstellen. Damit gelten Sprache und Vorschau überall.
5. Tests laufen lassen. Bis hier darf sich die Website nicht ändern.
6. Fehlende Einstellungen nach Abschnitt 5 ergänzen, Vorgabe gleich heutigem Aussehen.
7. README, Changelog, Version und Katalog aktualisieren.

## 14. Checkliste vor dem Pull Request

- [ ] Website ohne Anpassung unverändert
- [ ] Jedes neue Feld hat eine Wirkung, eine Vorgabe und einen Platz im Schema
- [ ] Neue Seite unter einem vorhandenen Menüpunkt, sonst Begründung im Pull Request
- [ ] Neue Seite oder Liste mit 4 bis 6 Vorlagen, jede in hell, dunkel und mobil geprüft
- [ ] Seiten und Beiträge so breit wie die eingestellte Breite der Website
- [ ] Fehlerseiten so breit wie die Seiten, auch bei geänderter Breite
- [ ] Oberflächentexte mit `default_en`
- [ ] Gespeicherte Werte der Vorversion gelten weiter
- [ ] Prüfung auf dem Server, Maskierung bei der Ausgabe
- [ ] Tests grün, beide Core-Versionen geprüft
- [ ] Mobil, dunkles Design und Tastatur geprüft
- [ ] FTP-Zwischenstände ohne Abbruch
- [ ] README, Changelog und Version aktualisiert
- [ ] Bei `cms-showcase` auch die öffentlichen Texte auf aktuellem Stand: „Was ist neu?“, Ankündigung, Funktionen, Fragen
