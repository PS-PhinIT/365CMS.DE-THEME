# Changelog

## 2.8.0 - 2027-01-02

- **Breite:** Seiten, Beiträge und Fehlerseiten, auch „Cookies und Dienste“ und die Upload-Seite, sind so breit wie die Breite aus dem Theme-Editor. Bisher hatte der Inhalt eine eigene, schmalere Breite. Eine Seitenleiste bleibt bestehen.
- **Theme-Editor:** Neue Einstellung „Inhalt von Seiten, Beiträgen und Fehlerseiten“ bei den Breiten. „Schmalere Textspalte“ stellt die bisherige Spalte wieder her.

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
- Die Fehlerseite zeigt drei statt vier Meldungen in schmalerer Darstellung; die Anzahl ist einstellbar.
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
- Ziele zum Teilen wählen und ordnen, auch in der Leiste neben dem Text. Es sind einfache Links ohne fremde Skripte.
- Seiten: Beschreibung, Bild und Datum der letzten Änderung ein- und ausblenden.
- Überschriften der Spalten im Footer.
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

- Reihenfolge der Abschnitte auf der Startseite, einzelne lassen sich ausblenden.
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

- **Kommentare unter Beiträgen:** freigegebene Kommentare und Formular, standardmäßig aus. Einschalten unter *Design › Theme-Editor › Artikel*. Kommentare müssen außerdem unter *Einstellungen › Allgemein* und am Beitrag erlaubt sein. Spamschutz und Freigabe übernimmt der Core; neue Kommentare erscheinen erst nach Prüfung.
- Gemeinsame Schicht 1.4.0 (in allen öffentlichen Themes gleich): `theme_v4_comments()`, `theme_v4_flag()`.

## 2.2.0 - 2026-12-22

### Audit 365CMS 4.3.1 (Befunde: `DOC/audit/THEMES-V4.3.x-2026-12-22.md`)

- Getestet mit 365CMS 4.3.1 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Listen:** `/autoren` und `/sitemap` zeigen Autor:innen und Seitenübersicht (vorher leere Beitragsliste). Kategorie- und Schlagwortübersichten zeigen ihre Einträge. Browsertitel nennen Kategorie, Schlagwort, Autor:in, Suchbegriff und Seitenzahl; Fehlerseiten heißen „Seite nicht gefunden“.
- **Adressen:** Beitrags-, Archiv- und Autorenlinks kommen aus den Permalink-Einstellungen des Cores statt aus festen Pfaden. Auf englischen Seiten führen sie nach `/en/…`, Titel und Auszüge erscheinen auf Englisch, sofern gepflegt. Hat eine Kategorie keine englischen Beiträge, führt der Link auf das deutsche Archiv (vorher 404).
- **Anmelden und Registrieren:** Links folgen dem in den Login-Einstellungen gewählten Adressmodus. Ist die Registrierung abgeschaltet, erscheinen keine Registrierungslinks mehr.
- **Suche:** Treffer aus allen Inhaltsarten verlinken auf ihre richtige Adresse und tragen eine Bezeichnung. Hinweise des Cores (Suchbegriff zu kurz, Limit) werden angezeigt.
- Beitragszahlen je Ressort zählen Nebenkategorien mit.
- Ticker und Ressortleiste als eindeutig benannte Seitenbereiche, Dachzeilen mit 24 px Zielhöhe, kein seitliches Scrollen bei breitem Inhalt.
- Theme-Editor: Auswahlfelder mit Zahlen als Wert speichern den Wert statt der Beschriftung; Abstand zum Seitenrand.

#### Hinweise zum Update

- Claim, Kopfleisten-Text, Newslettertext und Fußzeilen-Slogan sind neutral formuliert; gespeicherte Werte bleiben.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` (neu) und `css/cms-v4.css` 1.3.0, in allen öffentlichen Themes gleich.

## 2.1.1 - 2026-12-13

### Kompatibilität mit 365CMS 4.2.24

- Getestet mit 365CMS 4.2.24 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- **Zeitleiste und Vorfallsanzeige:** Die Editor.js-Blöcke aus 365CMS 4.2.21 (`timeline`) und 4.2.23 (`incidents`) lesen eigene Farbvariablen. Ohne Anbindung erschienen sie in den Standardfarben des Cores (blauer Akzent, weiße Karten). Sie übernehmen jetzt Primärfarbe, Linkfarbe, Text-, Rahmen- und Flächenfarben sowie den Radius des Themes. Eine im Block fest gewählte Farbe (blau, grün, violett, rot, grau) bleibt erhalten.
- **Kontrast:** Die Schriftfarben der Schweregrade (kritisch bis Info) und der fest gewählten Zeitleisten-Farben entstehen aus Signalfarbe und Textfarbe des Themes. Auf der Kartenfläche liegt der Kontrast bei mindestens 5:1.
- Gemeinsame Integrationsstile `css/cms-v4.css` 1.2.0 (in allen öffentlichen Themes gleich).

## 2.1.0 - 2026-11-18

### Audit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/rundschau.md`)

#### Sicherheit
- `rundschau_safe_url()` und die URL-Felder des Customizers lehnen `/\host` ab: Ein Menüeintrag oder Customizer-Link `/\evil.example` wurde als lokaler Pfad ausgegeben, Browser lesen ihn als `//evil.example` (fremde Adresse).
- Schlagwort-Archiv: `%` und `_` im Schlagwort wurden in der `LIKE`-Suche nicht maskiert (`/tag/a%25b` passte auf beliebige Schlagwörter).
- Customizer-Upload: Mehrfach-Uploads (`u_…[]`) werden abgewiesen statt mit „Array to string conversion“ verarbeitet.
- Paginierung und Archiv-Suchformular bauen auf dem normalisierten Anfragepfad statt auf `REQUEST_URI` auf.

#### Fehler
- `mailto:`- und `tel:`-Menüeinträge galten als extern und öffneten einen neuen Tab; die Aktiv-Erkennung nutzt den Kit-Helfer (Pfadgrenze beim Unterverzeichnis).
- Schlagwort-Links aus Namen mit Akzenten (`Café` → `/tag/caf`) zeigten ins Leere; Slugs jetzt wie der Core.

#### 365CMS 4.2.0
- Gemeinsame Schicht **Kit 1.1.0** (`includes/cms-v4-compat.php`, `css/cms-v4.css`): Modulprüfung, Community-Helfer (nur bei aktivem Modul und vorhandenen Core-Vorlagen), `theme_v4_user_can()` (Rolle `moderator` ohne Admin-Zugang), `theme_v4_slug()`, Token-Brücke `--community-*`; Härtungen bei Backslash-Adressen und Unterverzeichnis-Erkennung.
- Standard-Footermenü: Eintrag „Leserforum“, sobald das Community-Modul aktiv ist.
- `tested_up_to` 4.2.0; `requires_cms` bleibt 4.0.0.

## 2.0.0 – 2026-11-15

### Kompatibilität mit 365CMS 4.0.0 und 4.1.0

Setzt 365CMS 4.0.0 und PHP 8.4.1 voraus (`requires_cms`, `tested_up_to: 4.1.0`, `requires_php`).

#### Core-Verträge 4.0.0
- `error.php` wertet `$error_code` (Fallback `$errorCode`), `$error_title`, `$error_message`, `$error_standalone` und `$error_retry_after` aus. Bisher las die Seite nur `$GLOBALS['error_code']`/`$errorCode` und ignorierte den Titel des Routers; 403-, 429- und 503-Seiten behalten ihren Status, bei 429/503 mit `Retry-After`. Eigenständige Fehler- und Wartungsseiten sind vollständige Dokumente mit `style.css` und `css/cms-v4.css` (ohne Header, Hooks, Datenbank und Customizer, auch ohne `functions.php`), im Seitenrahmen entsteht kein zweites `<main>`.
- Ressort-Leiste und Mobilmenü lösen den Core-Hook `main_nav` direkt nach den Menüeinträgen aus (Kontext `desktop` bzw. `mobile`, als `<li>` im Theme-Markup) – auch beim Fallback-Menü.
- Aktive Menüeinträge erhalten `aria-current="page"` jetzt auch bei Installationen in einem Unterverzeichnis (der aktuelle Pfad wurde bisher nicht um den Pfad von `SITE_URL` gekürzt).
- `theme_use_local_fonts()` liest `privacy_use_local_fonts` über den `OptionStore` statt per SQL. Die Ressort-Zählung (`rundschau_categories()`) nutzt eine gruppierte Abfrage statt einer Unterabfrage je Kategorie; alle Beitragsabfragen filtern weiter über `cms_post_publication_where()` (`status = 'published'`, 4.1.0-Status `pending` bleibt unsichtbar).

#### Vorlagen und Core-Module
- Neu: `contact.php` gibt das Core-Formular (`$contactFormHtml`) mit Redaktionskontakt aus dem neuen Customizer-Bereich „Kontakt“ aus (E-Mail-Fallback `ADMIN_EMAIL`).
- Neu: `knowledgebase/archive.php`, `knowledgebase/single.php`, `newsletter/page.php`, `newsletter/action.php`, `newsletter/issue.php` binden die Core-Views ein und setzen sie in den Theme-Rahmen (`THEME_V4_HEADER_HAS_MAIN`, Skip-Link-Ziel `#main-content`).
- Neu: `includes/cms-v4-compat.php` und `css/cms-v4.css` (gemeinsam mit allen Public Themes), Token-Brücke `--tv4-*` am Ende von `style.css` und Rahmen `.theme-v4-module` in Containerbreite.
- `page.php` (auch Downloads und Feeds mit `$page['id'] = 0`) setzt `aria-label` nur bei vorhandenem Titel.
- Fallback-Menüs (Service-Leiste, Footer „Service“, rechtliche Links) zeigen nur vorhandene Routen bzw. veröffentlichte Seiten; leere Footer-Spalten und Navigationen entfallen. Das Newsletter-Band verlinkt standardmäßig `/newsletter` und blendet den Button aus, wenn das Ziel fehlt (bisher `/kontakt`).
- Logo-Fallback auf die Core-Option `site_logo` (mit `width`/`height`), Favicon aus `site_favicon`.

#### 4.1.0
- Memberbereich und Newsletter-Widget übernehmen die Rundschau-Palette über `member_head` (`--member-*`); im Admin geänderte Member-Farben haben Vorrang. Stylesheet, Customizer-Variablen und `theme.js` werden in der Member-Shell nicht mehr geladen.
- Farbvorschlag `login_page.colors` in `theme.json` für die Core-Loginseite und den Login-Showcase.
- Aufmacher-, Artikel- und Seitenbild mit Fokus-Punkt (`object-position` aus `focal_x`/`focal_y` bzw. Filter `cms_media_focal_point`).
- Vorschau-Links (`$isPreview`) und nicht veröffentlichte Inhalte: `noindex, nofollow`, keine JSON-LD-Ausgabe, Hinweisleiste `.theme-v4-preview-banner`. Der Dokumenttitel übernimmt `$title` der Core-Module.

#### Sicherheit, Datenschutz, Performance
- Keine Google-Fonts-Requests mehr (bisher bei ausgeschalteter Option „Schriften lokal einbinden“). Schriften kommen aus der Core-Schriftverwaltung (`local_font_slugs`), alle Font-Stacks enden auf System-Schriften.
- SEO-Ausgabe über `theme_v4_head_tags()` (Core-SEO) statt des eigenen `head`-Callbacks; eigener Header-Code des SEO-Moduls bleibt erhalten.
- `cms_csp_runtime_tags(true)` als erstes Script im `<head>`; `theme.js` lädt weiter mit `defer`.
- Aufmacher-, Artikel- und Seitenbild als LCP mit `fetchpriority="high"` (nicht lazy), Teaser- und Autorenbilder `loading="lazy"`, alle mit `width`/`height`.

#### Barrierefreiheit
- Signalfarbe `#c2410c` statt `#e8590c`: weiße Schrift auf Orange (Skip-Link, Ticker-Label, Akzent-Button) und orangefarbene Uhrzeiten auf Weiß/Fläche erreichen 5,2:1 bzw. 4,7:1 statt 3,6:1 bzw. 3,3:1. Hover des Akzent-Buttons `#9a3412`.
- Skip-Link mit doppeltem Fokusring (weiß/dunkel), sichtbar auf Service-Leiste und hellem Grund.
- `html lang` weiter nach Inhaltssprache, Skip-Link-Text zweisprachig.

## 1.0.0 – 2026-09-27

Erstveröffentlichung des News-Themes **Rundschau** für 365CMS 3.4.00.

- Header in drei Ebenen: Service-Leiste mit Datum und Claim, Masthead mit Wortmarke (oder Logo) und Suche, fixierte Ressort-Navigation in Petrol mit Signal-Orange-Markierung; mobil horizontal scrollbar mit Verlaufskanten.
- Nachrichten-Ticker unter der Navigation: neueste Beiträge oder Beiträge eines Schlagworts (z. B. „eilmeldung“), gleichmäßige Laufgeschwindigkeit, Pause beim Überfahren/Fokussieren und per Schalter, statische Liste bei `prefers-reduced-motion`.
- Startseite komplett aus der Datenbank: Aufmacher + vier Top-Meldungen, Seitenleiste „Neueste Meldungen“ (Zeitleiste) und „Meistgelesen“ (Aufrufe im wählbaren Zeitraum), automatische Ressort-Blöcke (Auswahl und Reihenfolge per Slug-Liste steuerbar), optionales „Im Fokus“-Band für ein Schlagwort und Newsletter-Band.
- Stabile Ressortfarben je Kategorie für Kicker, Rubrikenlinien, Archivköpfe und Listen (abschaltbar).
- Artikel: Brotkrumen, Kicker, Teaser, Byline mit Datum/Uhrzeit, Aktualisierung und Lesezeit, Teilen-Leiste (Link kopieren, E-Mail, WhatsApp, LinkedIn, Drucken – ohne Fremd-Scripts), Themen-Chips, Seitenleiste „Mehr aus dem Ressort“/„Meistgelesen“ und „Mehr zum Thema“.
- Archive für alle Meldungen, Ressorts, Themen und Autor:innen inklusive Übersichten (`$isOverview`), Archivsuche und nummerierter Seitennavigation; Suche, 404 und eigenständige Fehlerseite.
- 365CMS-3.4-Vertrag: Header/Footer gegen Doppel-Einbindung geschützt, `cms_csp_runtime_tags()`, CSP-Nonce für Inline-Blöcke, `body_start`/`before_footer`/`body_end`, SEO über `SEOService::renderCurrentHeadTags()`, Menüpositionen über `register_menu_locations`, lokale Schriften über `local_font_slugs`.
- Customizer mit Farben, Typografie, Layout, Header, Ticker, Startseite, Artikel, Footer und eigenem CSS.
