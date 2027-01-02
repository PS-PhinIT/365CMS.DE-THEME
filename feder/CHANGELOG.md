# Changelog

## 2.8.0 - 2027-01-02

- **Breite:** Seiten, Beiträge und Fehlerseiten, auch „Cookies und Dienste“ und die Upload-Seite, sind so breit wie die Breite aus dem Theme-Editor. Bisher hatte der Inhalt eine eigene, schmalere Breite. Eine Seitenleiste bleibt bestehen.
- **Theme-Editor:** Neue Einstellung „Inhalt von Seiten, Beiträgen und Fehlerseiten“ bei den Breiten. „Schmalere Textspalte“ stellt die bisherige Spalte wieder her.
- Die „Breite der Lesespalte“ gilt für Seiten, Beiträge und Fehlerseiten nur noch mit „Schmalere Textspalte“, für Übersichten weiterhin immer.

## 2.7.0 - 2027-01-02

### Neu im Theme-Editor

- Fehlerseite: sechs Layouts, darunter „Große Zahl links, Text rechts“, „Karte, zentriert“ und „Fläche in der Hauptfarbe“. Das Layout gilt auch für andere Fehler innerhalb der Website.
- Artikelvorschläge auf der Fehlerseite: ein- und ausschalten, Anzahl, Überschrift und sechs Darstellungen.
- Beitragsübersichten: Karten des Themes oder fünf weitere Darstellungen, zum Beispiel „Titel auf dem Bild“ oder „Nummerierte Liste ohne Bilder“.
- „Cookies und Dienste“: fünf Darstellungen der Liste.
- Upload-Seite: sechs Layouts und vier Rahmen für das Feld mit den Dateien.
- Gesperrte Inhalte: fünf Vorlagen, Schloss und eigene Überschrift. Die Vorschau zeigt ein Beispiel.

### Geändert

- Der Inhalt der Fehlerseite samt Vorschlägen ist so breit wie der Inhalt der Seiten.
- Die Vorschläge haben weiterhin die Überschrift „Zuletzt erschienen“ und stehen jetzt als nummerierte Liste unter dem Button.
- Cookie- und Upload-Seite verwenden die Hauptfarbe des Themes für ihren Knopf.
- Beiträge mit Zugriffsregel (365CMS ab 4.6.1): In Listen bleibt gesperrter Text weg, im Beitrag steht der Hinweis des CMS.

### Hinweise zum Update

- Getestet mit 365CMS 4.6.0. Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- Ohne Auswahl im Theme-Editor behalten alle Ansichten außer der Fehlerseite ihr bisheriges Layout.
- Neue gemeinsame Datei `includes/cms-v4-templates.php`. Gemeinsame Schicht 1.8.0.

## 2.6.0 - 2027-01-01

### Neu im Theme-Editor

- Beitragskarten: Bildformat, Reihenfolge der Angaben und was ausgeblendet ist.
- Unter dem Beitrag: Reihenfolge der Boxen.
- Ziele zum Teilen wählen und ordnen. Es sind einfache Links ohne fremde Skripte.
- Seiten: Beschreibung, Bild und Datum der letzten Änderung ein- und ausblenden.
- Weitere bisher feste Texte sind einstellbar oder erscheinen auf Englisch übersetzt.

### 365CMS 4.5

- Getestet mit 365CMS 4.5.1 und 4.4.6. Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

### Hinweise zum Update

- Deutsche Seiten sehen ohne Änderung im Editor aus wie vorher.
- Jede Vorlage prüft jetzt, ob das Theme vollständig übertragen ist. Beim Upload per FTP erscheint bis dahin ein kurzer Hinweis mit Status 503 statt einer Fehlermeldung.
- Gemeinsame Schicht 1.7.0.

## 2.5.0 - 2027-01-01

### Neuer Theme-Editor

- Aufbau nach der [Richtlinie](../DOC/THEME-EDITOR-RICHTLINIE.md): kurzes Menü mit Reitern und Auswahlliste, Suche, Zahl der offenen Änderungen, Vorschau ohne Speichern.
- Deutsch und Englisch getrennt pflegbar. Ohne eigenen englischen Text gilt die Übersetzung des Themes.
- Farbpaletten, Kontrastanzeige, Verlauf mit „Rückgängig“, Export und Import.
- Gespeichert wird nur, was von der Vorgabe abweicht. Bisherige Einstellungen gelten weiter.

### Neu einstellbar

- Reihenfolge der Abschnitte auf der Startseite.
- Texte von Übersichten, Suche und Fehlerseite in beiden Sprachen.
- Länge der Textauszüge in Übersichten.
- Im Beitrag lassen sich Bild, Datum, Autor sowie Kategorie und Schlagwörter einzeln ausblenden.
- Links, Bilder, Zitate, Code und Tabellen im Text.
- Eigener Code im Seitenkopf und am Seitenende, mit Bestätigung und Freigabe einzelner Adressen in der Content Security Policy.

### Behoben

- Englische Seiten zeigen Copyright, Suche, Übersichten und Fehlerseite auf Englisch, soweit sie bisher deutsch blieben.

### Hinweise zum Update

- Deutsche Seiten sehen ohne Änderung im Editor aus wie vorher.
- Beim Upload per FTP zuerst `includes/` übertragen. Bis alles vollständig ist, zeigt die Website kurz einen Wartungshinweis.
- Gemeinsame Schicht 1.6.0.

## 2.4.1 - 2026-12-28

- Autor ist jetzt PHINIT.DE, Autoren- und Projektadressen verweisen auf phinit.de und 365cms.de. Keine Änderung an Funktionen.

## 2.4.0 - 2026-12-28

### Audit 365CMS 4.3.8 (Befunde: `DOC/audit/THEMES-V4.3.8-2026-12-28.md`)

- Getestet mit 365CMS 4.3.8 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Bezahlte Beiträge** (365CMS ab 4.3.5) tragen jetzt das im Beitrag gewählte Etikett („Anzeige“, „Werbung“ oder „Gesponsert“) über dem Titel und in allen Listen, dazu den Hinweis des Cores vor dem Text. Vorher zeigte das Theme die Kennzeichnung nicht an.
- Beiträge, die es nur auf Englisch gibt, erscheinen nicht mehr mit leerem Titel in deutschen Listen.
- Kommentare: Ab 50 Kommentaren wird geblättert (365CMS ab 4.3.6), Links aus Benachrichtigungen führen zum richtigen Kommentar.
- Suchlinks auf englischen Seiten führen zur englischen Suche.
- Bilder in Beiträgen und Seiten öffnen in der Großansicht des Cores.
- `/autoren` und `/sitemap` haben eigene Vorlagen (`authors.php`, `sitemap.php`), wie es der Theme-Vertrag des Cores verlangt.

#### Sicherheit und Datenschutz

- Die Kontaktseite zeigt nie mehr die E-Mail-Adresse des Administrators. Diese Adresse dient auch der Anmeldung.
- Beiträge ohne Autorennamen zeigen „Redaktion“ statt des Anmeldenamens.

#### Hinweise zum Update

- Fehlende Kontaktangaben im Theme kommen aus *Einstellungen › Allgemein › Kontaktangaben*. Sind auch dort keine gepflegt, entfällt die Kontaktspalte.
- Wer sich auf die Administrator-Adresse verlassen hat, trägt eine Kontaktadresse ein.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` und `css/cms-v4.css` 1.5.0, in allen öffentlichen Themes gleich.

## 2.3.0 - 2026-12-22

### Neu

- **Kommentare unter Beiträgen:** freigegebene Kommentare und Formular, standardmäßig aus. Einschalten unter *Design › Theme-Editor › Beiträge*. Kommentare müssen außerdem unter *Einstellungen › Allgemein* und am Beitrag erlaubt sein. Spamschutz und Freigabe übernimmt der Core; neue Kommentare erscheinen erst nach Prüfung.
- Gemeinsame Schicht 1.4.0 (in allen öffentlichen Themes gleich): `theme_v4_comments()`, `theme_v4_flag()`.

## 2.2.0 - 2026-12-22

### Audit 365CMS 4.3.1 (Befunde: `DOC/audit/THEMES-V4.3.x-2026-12-22.md`)

- Getestet mit 365CMS 4.3.1 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Listen:** `/autoren` und `/sitemap` zeigen Autor:innen und Seitenübersicht (vorher leere Beitragsliste). Kategorie- und Schlagwortübersichten zeigen ihre Einträge. Browsertitel nennen Kategorie, Schlagwort, Autor:in, Suchbegriff und Seitenzahl; Fehlerseiten heißen „Seite nicht gefunden“.
- **Adressen:** Beitrags-, Archiv- und Autorenlinks kommen aus den Permalink-Einstellungen des Cores statt aus festen Pfaden. Auf englischen Seiten führen sie nach `/en/…`, Titel und Auszüge erscheinen auf Englisch, sofern gepflegt. Hat eine Kategorie keine englischen Beiträge, führt der Link auf das deutsche Archiv (vorher 404).
- **Anmelden und Registrieren:** Links folgen dem in den Login-Einstellungen gewählten Adressmodus. Ist die Registrierung abgeschaltet, erscheinen keine Registrierungslinks mehr.
- **Suche:** Treffer aus allen Inhaltsarten verlinken auf ihre richtige Adresse und tragen eine Bezeichnung. Hinweise des Cores (Suchbegriff zu kurz, Limit) werden angezeigt.
- Älterer/neuerer Text: Beiträge mit gleichem Zeitstempel werden nicht mehr übersprungen.
- Autorenbox erscheint nicht mehr bei Gastbeiträgen.
- Lange Wörter in Beitragsnavigation und 404-Liste erzeugen auf dem Handy kein seitliches Scrollen mehr.
- Suchknöpfe behalten auf dem Handy ihren Namen für Screenreader.
- Auswahlfelder und Knöpfe der Wissensdatenbank im Dunkelmodus lesbar (vorher 4,2:1).
- Kopfzeile auf dem Handy rechtsbündig, Menü erst unter 960 px eingeklappt.
- Theme-Editor: Auswahlfelder mit Zahlen als Wert speichern den Wert statt der Beschriftung; Abstand zum Seitenrand.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` (neu) und `css/cms-v4.css` 1.3.0, in allen öffentlichen Themes gleich.

## 2.1.2 - 2026-12-13

### Kompatibilität mit 365CMS 4.2.24

- Getestet mit 365CMS 4.2.24 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- **Zeitleiste und Vorfallsanzeige:** Die Editor.js-Blöcke aus 365CMS 4.2.21 (`timeline`) und 4.2.23 (`incidents`) lesen eigene Farbvariablen. Ohne Anbindung erschienen sie in den Standardfarben des Cores (blauer Akzent, weiße Karten). Sie übernehmen jetzt Primärfarbe, Linkfarbe, Text-, Rahmen- und Flächenfarben sowie den Radius des Themes, auch im Dunkelmodus. Eine im Block fest gewählte Farbe (blau, grün, violett, rot, grau) bleibt erhalten.
- **Kontrast:** Die Schriftfarben der Schweregrade (kritisch bis Info) und der fest gewählten Zeitleisten-Farben entstehen aus Signalfarbe und Textfarbe des Themes. Auf der Kartenfläche liegt der Kontrast bei mindestens 5:1, im hellen wie im dunklen Modus.
- Gemeinsame Integrationsstile `css/cms-v4.css` 1.2.0 (in allen öffentlichen Themes gleich).

## 2.1.1 - 2026-11-20

### Folgeaudit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/feder.md`, Abschnitt 7)

Nachgeholt wurden die im ersten Audit offenen Punkte: Prüfung im Browser (Chromium, axe-core, WCAG 2.2 AA bei 1280, 375 und 320 px; Werkzeug unter `DOC/audit/v4.2.0/tools/`), Kosten der Standardlink-Prüfung, Zweisprachigkeit und die fest eingebauten Beispieltexte.

#### Fehler (Barrierefreiheit)
- **Suchknopf ohne Namen:** Unter 640 px blendet das CSS den Text „Suchen“ aus; der Knopf (Suchseite, 404, Kopfzeile) hatte dann keinen zugänglichen Namen (axe `button-name`, kritisch). Der Knopf trägt jetzt `aria-label`.
- **404/Fehlerseite:** Die große Zahl „404“ hatte als helle Füllung mit Kontur nur 1,2:1 Kontrast zum Hintergrund; sie ist jetzt in Akzentfarbe (Vollfläche).
- **Kontaktseite:** Der `<aside>` mit den Kontaktdaten lag in einem beschrifteten `<section>` (Landmark in Landmark, axe `landmark-complementary-is-top-level`); der Rahmen ist jetzt ein `<div>`.

- **Dunkelmodus, Formular-Button:** Der Absende-Button der Core-Formulare (`.cms-form__submit`, Kontaktseite) hat die Schrift fest auf Weiß; auf dem hellen Dunkelmodus-Akzent (#e8909b) ergab das 2,4:1. Die Schriftfarbe folgt jetzt dem Token „auf Akzent“.

#### Inhalte
- **Beispieltexte keine Standardwerte mehr:** `theme.json` lieferte auf jeder Installation ohne eigene Werte „Autorin & Redakteurin“, eine Kurzbiografie, das Intro („Notizen über Arbeit, Technik und das gute Leben“ mit der Angabe „Neue Texte erscheinen etwa zweimal im Monat“), den Newsletter-Text („Einmal im Monat eine kurze Mail … Kein Spam, jederzeit abbestellbar“) und die Fußzeilen-Kurzbeschreibung – Zusagen und Angaben, die nur Betreiber machen können. Die Felder sind jetzt leer (Intro-Überschrift: Seitentitel); bereits im Customizer gespeicherte Werte bleiben erhalten. **Wer die Texte weiter anzeigen möchte, trägt sie im Customizer ein.**

#### Performance
- **Standardlink-Prüfung:** Kit 1.2.0 prüft Seiten-Links mit einer Abfrage je Request statt einer `SELECT *`-Abfrage samt Seiteninhalt je Link. Bei feder (ein Standardlink auf der Startseite) ändert sich die Zahl nicht (1 → 1), die Abfrage lädt aber keine Inhalte mehr.

#### Zweisprachigkeit
- Header, Startseite, Archive, Beitrag (Teilen, Autorenbox, Vor/Zurück, Lesezeit), Seite, Suche, 404, Fußzeile, Suchformular, Paginierung, Standardmenüs und Dokumenttitel folgen der Seitensprache (`/en/…`); Datumsangaben je Sprache (`2. November 2026` / `November 2, 2026`). Die Rückmeldung des Knopfes „Link kopieren“ kommt aus dem Markup statt fest aus `theme.js`. Customizer-Standardtexte (Intro-Kicker, Überschriften, Newsletter-Button) erscheinen auf englischen Seiten englisch, solange sie nicht geändert wurden.

#### Wartung
- Gemeinsame Schicht **Kit 1.2.0** (`includes/cms-v4-compat.php`): `theme_v4_link_target()`, `theme_v4_page_index()`, `theme_v4_page_is_published()`, `theme_v4_pages_published()`; `theme_v4_link_available()`/`theme_v4_filter_links()` behalten ihre Signatur.
- Neue Helfer `feder_t()` und `feder_text_t()`.

## 2.1.0 - 2026-11-18

### Audit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/feder.md`)

#### Sicherheit
- `feder_safe_url()` und die URL-Felder des Customizers lehnen `/\host` ab: Ein Menüeintrag oder Customizer-Link `/\evil.example` wurde als lokaler Pfad ausgegeben, Browser lesen ihn als `//evil.example` (fremde Adresse).
- Customizer-Upload: Mehrfach-Uploads (`u_…[]`) werden abgewiesen statt mit „Array to string conversion“ verarbeitet.
- Paginierung und Archiv-Suchformular bauen auf dem normalisierten Anfragepfad statt auf `REQUEST_URI` auf.

#### Fehler
- Navigation: Bei einer Installation im Unterverzeichnis war nie ein Menüeintrag aktiv (Anfragepfad mit, Menüpfad ohne Unterverzeichnis verglichen). Jetzt über `theme_v4_is_current_path()`.
- Schlagwort-Links aus Namen mit Akzenten (`Café` → `/tag/caf`) zeigten ins Leere; Slugs jetzt wie der Core (`theme_v4_slug()`: `cafe`, `groesse`).

#### Performance
- Vor/Zurück-Links unter einem Beitrag laden den Beitragsinhalt nicht mehr mit (zwei Abfragen ohne `content`).

#### 365CMS 4.2.0
- Gemeinsame Schicht **Kit 1.1.0** (`includes/cms-v4-compat.php`, `css/cms-v4.css`): Modulprüfung, Community-Helfer (nur bei aktivem Modul und vorhandenen Core-Vorlagen), `theme_v4_user_can()` (Rolle `moderator` ohne Admin-Zugang), `theme_v4_slug()`, Token-Brücke `--community-*` (auch im Dark Mode über `--tv4-*`); Härtungen bei Backslash-Adressen und Unterverzeichnis-Erkennung.
- Standard-Footermenü: Eintrag „Community“, sobald das Modul aktiv ist.
- `tested_up_to` 4.2.0; `requires_cms` bleibt 4.0.0.

## 2.0.0 – 2026-11-15

### Kompatibilität mit 365CMS 4.0.0 und 4.1.0

Setzt 365CMS 4.0.0 und PHP 8.4.1 voraus (`requires_cms`, `tested_up_to: 4.1.0`, `requires_php`).

#### Breaking Change: CSS-Präfix `fdr-`
- Klassen, Custom Properties und `data-*`-Attribute heißen jetzt `fdr-…` statt `fd-…`. Der in 4.0.0 in den Core gewanderte Feed-Aggregator (`feeds.css`) und die gemeinsamen 4.x-Stile setzen selbst `--fd-accent`, `--fd-text`, `--fd-border` … sowie `.fd-header`, `.fd-card`, `.fd-main`, `.fd-pagination`; mit dem alten Präfix hätten sie Links, Header und Karten des Themes umgefärbt bzw. umgebaut. Eigenes CSS im Customizer (`advanced → custom_css`) bitte auf `fdr-` umstellen.

#### Core-Verträge 4.0.0
- `error.php` wertet `$error_code` (Fallback `$errorCode`), `$error_title`, `$error_message`, `$error_standalone` und `$error_retry_after` aus; 403-, 429- und 503-Seiten behalten ihren Status, bei 429/503 mit `Retry-After`. Eigenständige Fehler- und Wartungsseiten sind vollständige Dokumente mit Theme-Stylesheet und eigenem `<main>` (ohne Header, Hooks, Customizer und Datenbank); im Theme-Rahmen kein zweites `<main>`. Standardtexte je Status in Deutsch und Englisch.
- Desktop- und Mobilnavigation lösen den Core-Hook `main_nav` direkt nach den Menüeinträgen aus (Downloads, Knowledgebase, Newsletter) – auch wenn das Menü leer ist; aktive Einträge tragen `aria-current="page"`.
- `theme_use_local_fonts()` liest `privacy_use_local_fonts` über den `OptionStore` statt per SQL.
- `feder_get_categories()` zählt veröffentlichte Beiträge mit `JOIN` + `GROUP BY` in einer Abfrage je Request statt einer Zählabfrage je Kategorie.

#### Vorlagen und Core-Module
- Neu: `contact.php` gibt das Core-Formular (`$contactFormHtml`) mit Kontaktdaten aus dem neuen Customizer-Bereich „Kontakt“ aus (E-Mail-Fallback: Autor:innen-E-Mail, dann Administrator-Adresse).
- Neu: `knowledgebase/archive.php`, `knowledgebase/single.php`, `newsletter/page.php`, `newsletter/action.php`, `newsletter/issue.php` setzen die Core-Views in den Feder-Rahmen (Skip-Link-Ziel `#main-content`, kein doppeltes `<main>`).
- Neu: `css/cms-v4.css` (gemeinsam mit allen Public Themes) und die Token-Brücke `--tv4-*` in `style.css` für hell und dunkel: Downloads, Feeds, Formulare, Hub-Sites, Medien-Credits, Editor.js-Blöcke, Inhaltsverzeichnis, wiederverwendbare Blöcke.
- Neu: `includes/cms-v4-compat.php` mit den Helfern `theme_v4_*`.
- `page.php` läuft auch mit `$page['id'] = 0` und ohne Titel (Downloads, Feed-Aggregator).
- Fallback-Menüs, „Mehr über mich“ und die Newsletter-Box verlinken nur vorhandene Seiten und Routen (z. B. `/ueber-uns`, `/impressum`, `/datenschutz`). Die Newsletter-Box zeigt standardmäßig auf `/newsletter`; die Footer-Navigation enthält Newsletter und Kontakt, sofern vorhanden. Logo-Fallback `site_logo`, Favicon `site_favicon`.

#### 4.1.0
- Memberbereich und Newsletter-Widget übernehmen die Feder-Palette über `member_head` (`--member-*`); im Admin geänderte Member-Farben haben Vorrang. In der Member-Shell lädt das Theme keine Stylesheets, Schriften oder Scripts mehr. Nur die helle Palette: Die Tabler-Shell des Cores hat keinen Dunkelmodus.
- Login: Farbvorschlag `login_page.colors` in `theme.json` für die Core-Loginseite.
- Beitrags-, Seiten- und Startseitenbilder mit Fokus-Punkt (`object-position`).
- Vorschau-Links (`$isPreview`) und nicht veröffentlichte Inhalte: `noindex, nofollow`, keine JSON-LD-Ausgabe, Hinweisleiste.

#### Sicherheit, Datenschutz, Performance
- Keine Google-Fonts-Requests mehr, auch nicht bei ausgeschalteter Option „Schriften lokal einbinden“; Schriften kommen aus der Core-Schriftverwaltung (`local_font_slugs`), sonst greifen die System-Fallbacks der Font-Stacks.
- SEO-Kopf über `theme_v4_head_tags()` statt eigenem Hook; der Dokumenttitel berücksichtigt `$title` der Core-Module und Fehlerseiten.
- `cms_csp_runtime_tags(true)` als erstes Script im `<head>`; das Theme-Script lädt weiter mit `defer`.
- LCP-Bild (Beitrag, Seite, hervorgehobener Beitrag der Startseite) mit `fetchpriority="high"`, übrige Bilder `loading="lazy"`; `width`/`height` aus den echten Bildmaßen lokaler Uploads.

#### Barrierefreiheit
- Skip-Link und Vorschau-Hinweis in der Inhaltssprache, `html lang` nach Inhaltssprache (`de`/`en`).
- Kontraste geprüft (hell/dunkel, alle ≥ 4,5:1 für Text, Fokusrahmen ≥ 7:1); neue Formularrahmen der Core-Module ≥ 3:1.

## 1.0.0 – 2026-09-27

Erstveröffentlichung des Blog-Themes **Feder** für 365CMS 3.4.00.

- Lesefokussiertes Layout mit schmaler Lesespalte, Serifen-Typografie (Fraunces für Überschriften, Literata für den Lesetext, Inter für Metadaten) und Papier-Palette mit Bordeaux-Akzent.
- Hell-/Dunkelmodus: automatisch nach Systemeinstellung, erzwungen hell/dunkel oder per Schalter im Header (Auswahl wird im Browser gespeichert, ohne Aufblitzen beim Laden).
- Startseite: Autor:innen-Intro mit Portrait und Profil-Links, hervorgehobener neuester Beitrag, Beitragsliste gruppiert nach Jahren, Themen-Chips mit Beitragszahl, Newsletter-/Kontaktbox.
- Beiträge: Lesezeit, Lesefortschritt, Initiale, Aktualisierungsdatum, Schlagwörter, Teilen-Links (Link kopieren, E-Mail, LinkedIn, Bluesky – ohne Fremd-Scripts), Autorenbox, vorheriger/nächster Beitrag und verwandte Beiträge.
- Archive: Blog, Kategorie, Schlagwort und Autor:in in einem gemeinsamen Template inklusive Kategorie-/Schlagwort-Übersicht (`$isOverview`), Archivsuche und nummerierter Seitennavigation.
- Suche, 404 mit Suchfeld und neuesten Beiträgen, eigenständige Fehlerseite für den Fatal-Handler.
- 365CMS-3.4-Vertrag: Header/Footer gegen Doppel-Einbindung geschützt, `cms_csp_runtime_tags()` als erstes Script, CSP-Nonce für alle Inline-Blöcke, `body_start`/`before_footer`/`body_end`, SEO-Metadaten über `SEOService::renderCurrentHeadTags()`, Menüpositionen über `register_menu_locations`.
- Datenschutz: Google Fonts entfallen bei `privacy_use_local_fonts = 1`; die gewählten Schriften werden dann über `local_font_slugs` aus dem Font-Manager geladen. Teilen-Links sind reine Links.
- Customizer (`theme.json` → `customization`) mit eigener Admin-Oberfläche: Farben (hell/dunkel), Typografie, Layout, Header, Autor:in, Startseite, Beiträge, Footer und eigenes CSS; Bild-Upload pro Bildfeld.
