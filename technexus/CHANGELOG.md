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
- Teilen einschalten (ab Werk aus), Ziele wählen und ordnen. Es sind einfache Links ohne fremde Skripte.
- Ähnliche Beiträge unter dem Text (ab Werk aus).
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
- Kategorie- und Schlagwortübersichten mit mehr als 18 Einträgen lassen sich blättern; vorher waren weitere Einträge nicht erreichbar.
- Kommentare: Ab 50 Kommentaren wird geblättert (365CMS ab 4.3.6), Links aus Benachrichtigungen führen zum richtigen Kommentar.
- „Titel ausblenden“ an Seiten wirkt; die Überschrift bleibt für Screenreader erhalten.
- Suchlinks auf englischen Seiten führen zur englischen Suche.
- Bilder in Beiträgen und Seiten öffnen in der Großansicht des Cores.
- `/autoren` und `/sitemap` haben eigene Vorlagen (`authors.php`, `sitemap.php`), wie es der Theme-Vertrag des Cores verlangt.
- Die erfundenen Zahlen im Hero (500+, 120+, 300+) tragen den Zusatz „Beispiel“ und sind im Theme-Editor pflegbar. Eigene Werte erscheinen ohne Zusatz, leere entfallen.

#### Sicherheit und Datenschutz

- Die Kontaktseite zeigt nie mehr die E-Mail-Adresse des Administrators. Diese Adresse dient auch der Anmeldung.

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

- **Theme-Editor:** Unter *Design › Theme-Editor* erscheinen jetzt alle 68 Einstellungen des Themes. Bisher fehlte `admin/customizer.php`, der Core zeigte nur einen Hinweis und die Einstellungen aus `theme.json` waren nicht erreichbar.
- **Listen:** `/autoren` und `/sitemap` zeigen Autor:innen und Seitenübersicht (vorher leere Beitragsliste). Kategorie- und Schlagwortübersichten zeigen ihre Einträge. Browsertitel nennen Kategorie, Schlagwort, Autor:in, Suchbegriff und Seitenzahl; Fehlerseiten heißen „Seite nicht gefunden“.
- **Adressen:** Beitrags-, Archiv- und Autorenlinks kommen aus den Permalink-Einstellungen des Cores statt aus festen Pfaden. Auf englischen Seiten führen sie nach `/en/…`, Titel und Auszüge erscheinen auf Englisch, sofern gepflegt. Hat eine Kategorie keine englischen Beiträge, führt der Link auf das deutsche Archiv (vorher 404).
- **Anmelden und Registrieren:** Links folgen dem in den Login-Einstellungen gewählten Adressmodus. Ist die Registrierung abgeschaltet, erscheinen keine Registrierungslinks mehr.
- **Suche:** Treffer aus allen Inhaltsarten verlinken auf ihre richtige Adresse und tragen eine Bezeichnung. Hinweise des Cores (Suchbegriff zu kurz, Limit) werden angezeigt.
- Kopfzeile auf dem Handy: Titel und Schalter überlagerten sich unter etwa 400 px. „Anmelden“ war auf dem Handy nicht erreichbar und steht jetzt mit „Registrieren“ im Menü.
- Zitate im Dunkelmodus lesbar (vorher 1,1:1), ebenso Bildunterschriften (2,4:1) und Fehlercode (2,7:1). Links im Fließtext sind unterstrichen.
- Schriftnamen nicht mehr maskiert.

#### Entfernt

- Einstellungen ohne Wirkung: `colors.error_color`, `colors.warning_color`, `tech_hero.show_particle_bg`, `tech_expert_cards.show_tech_stack`, `tech_expert_cards.show_skill_meter`, `tech_expert_cards.show_availability_status`, `tech_expert_cards.tech_stack_max_badges`, `tech_content.companies_section_title`, `tech_content.events_section_title`, `tech_content.jobs_section_title`.

#### Hinweise zum Update

- `theme.json` nennt „mega-menu“ nicht mehr als Funktion; das Theme hatte keine Umsetzung dafür.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` (neu) und `css/cms-v4.css` 1.3.0, in allen öffentlichen Themes gleich.

## 2.1.1 - 2026-12-13

### Kompatibilität mit 365CMS 4.2.24

- Getestet mit 365CMS 4.2.24 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- **Zeitleiste und Vorfallsanzeige:** Die Editor.js-Blöcke aus 365CMS 4.2.21 (`timeline`) und 4.2.23 (`incidents`) lesen eigene Farbvariablen. Ohne Anbindung erschienen sie in den Standardfarben des Cores (blauer Akzent, weiße Karten). Sie übernehmen jetzt Primärfarbe, Linkfarbe, Text-, Rahmen- und Flächenfarben sowie den Radius des Themes, auch im Dunkelmodus. Eine im Block fest gewählte Farbe (blau, grün, violett, rot, grau) bleibt erhalten.
- **Kontrast:** Die Schriftfarben der Schweregrade (kritisch bis Info) und der fest gewählten Zeitleisten-Farben entstehen aus Signalfarbe und Textfarbe des Themes. Auf der Kartenfläche liegt der Kontrast bei mindestens 5:1, im hellen wie im dunklen Modus.
- Gemeinsame Integrationsstile `css/cms-v4.css` 1.2.0 (in allen öffentlichen Themes gleich).

## 2.1.0 - 2026-11-18

### Audit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/technexus.md`)

#### Sicherheit
- Menü-URLs: `//host` und `/\host` galten als lokale Pfade und wurden als Link auf eine fremde Adresse ausgegeben. Neuer Prüfer `tn_menu_url()` (http(s), lokale Pfade, Anker, `mailto:`, `tel:`).
- `theme_logout_url()` (seit 2.0.0 ungenutzt, Logout läuft per POST-Formular) hängte das CSRF-Token an die URL (Leck über Server-Logs, Verlauf und Referer). Die Funktion liefert nur noch die Adresse.

#### Fehler
- **Dark Mode nach Systemeinstellung griff nie:** `header.php` setzt immer `data-theme`, die Prüfung auf `prefers-color-scheme` in `navigation.js` lief deshalb nicht. Zudem wurde eine gespeicherte Wahl erst vom Footer-Script angewendet (Aufblitzen des falschen Farbschemas). Neu: Nonce-Bootstrap im `<head>` (gespeicherte Wahl, sonst Systemeinstellung, wenn „Standardmäßig dunkel“ aus ist).
- `mailto:`- und `tel:`-Menüeinträge wurden zu `#`.
- `declare(strict_types=1)` in allen Vorlagen (6 Dateien ergänzt).

#### 365CMS 4.2.0
- Gemeinsame Schicht **Kit 1.1.0** (`includes/cms-v4-compat.php`, `css/cms-v4.css`): Modulprüfung, Community-Helfer (nur bei aktivem Modul und vorhandenen Core-Vorlagen), `theme_v4_user_can()` (Rolle `moderator` ohne Admin-Zugang), `theme_v4_slug()`, Token-Brücke `--community-*` (folgt dem Dark Mode über `--tv4-*`); Härtungen bei Backslash-Adressen und Unterverzeichnis-Erkennung.
- Fußzeile „Netzwerk“: Eintrag „Community-Forum“, sobald das Modul aktiv ist.
- WCAG 2.2 (2.4.11): `scroll-padding-top` für den Sticky-Header.
- `tested_up_to` 4.2.0; `requires_cms` bleibt 4.0.0.

## 2.0.0 – 2026-11-15

### Kompatibilität mit 365CMS 4.0.0 und 4.1.0

Setzt 365CMS 4.0.0 und PHP 8.4.1 voraus (`requires_cms`, `requires_php`, `tested_up_to: 4.1.0`).

#### Core-Verträge 4.0.0
- `error.php` wertet `$error_code` (Fallback `$errorCode`), `$error_title`, `$error_message`, `$error_standalone` und `$error_retry_after` aus. 403-, 429- und 503-Seiten antworten mit ihrem Status statt mit HTTP 500; eigenständige Fehler- und Wartungsseiten sind vollständige Dokumente mit Theme-Stylesheet (ohne Header, Hooks und Datenbank), bei 429/503 mit `Retry-After`. Bisher rief `error.php` selbst `get_header()`/`get_footer()` auf.
- Die Hauptnavigation löst den Core-Hook `main_nav` direkt nach den Menüeinträgen aus (Downloads, Knowledgebase, Newsletter), auch bei leerem Menü. Desktop und Mobil teilen sich eine Navigation, deshalb einmal mit dem Kontext `desktop`.
- Menüeinträge zeigen die Beschriftung aus `title` (der Core liefert `title`, das Theme las nur `label`), der aktive Eintrag trägt `aria-current="page"`; Menü-URLs mit fremdem Schema werden verworfen.
- `registerNavMenus()` mit dem nicht existierenden `ThemeManager::registerMenuLocation()` entfernt; Menüpositionen nur über den Filter `register_menu_locations`.
- Abmelden im Footer als POST-Formular mit CSRF-Token (`theme_v4_logout_form()`) statt GET-Link mit Token in der URL; `theme_logout_url()` ist veraltet.
- `home.php`: `LandingPageService` gibt es im Core 4.0.0 weiterhin; die Feature-Texte stehen im Feld `description` (das Theme las `text`, die Karten blieben ohne Text). Der Abschnitt hat jetzt immer eine `h2` (der Service liefert keinen `features_title`).
- `theme_use_local_fonts()` liest `privacy_use_local_fonts` über den `OptionStore` statt per SQL.

#### Vorlagen und Core-Module
- Neu: `contact.php` gibt das Core-Formular (`$contactFormHtml`) mit Kontaktdaten aus dem neuen Customizer-Bereich „Kontakt“ aus.
- Neu: `knowledgebase/archive.php`, `knowledgebase/single.php`, `newsletter/page.php`, `newsletter/action.php`, `newsletter/issue.php` binden die Core-Views ein und setzen sie in den Theme-Rahmen (Skip-Link-Ziel `#main`, kein doppeltes `<main>`).
- Neu: `css/cms-v4.css` (gemeinsam mit allen Public Themes) und die Token-Brücke `--tv4-*` in `style.css`, im Dark Mode mit eigener Palette.
- Neu: `includes/cms-v4-compat.php` mit den Helfern `theme_v4_*`.
- `page.php` gibt Inhalte auch ohne Titel aus (Downloads/Feeds rendert der Core mit `$page['id'] = 0`; bisher erschien „Diese Seite wurde nicht gefunden.“).
- Footer, Hero, Experten-Teaser und 404-Seite zeigen `/it-experts`, `/companies`, `/events`, `/jobs` (und Downloads, Wissensdatenbank, Newsletter, Kontakt) nur, wenn die Seite bzw. Route existiert. Logo-Fallback `site_logo`, Favicon `site_favicon`; Logo und Site-Titel verlinkten auf `…//`.

#### 4.1.0
- Memberbereich und Newsletter-Widget übernehmen die Theme-Palette über `member_head` (`--member-*`, hell und dunkel); im Admin geänderte Member-Farben haben Vorrang. Stylesheet, Custom-Vars und Navigation-Script werden in der Member-Shell nicht mehr geladen.
- Login: Farbvorschlag `login_page.colors` in `theme.json` für die Core-Loginseite.
- Beitragsbild mit Fokus-Punkt (`object-position`), `width`/`height` und `fetchpriority="high"` als LCP-Bild statt `loading="lazy"`.
- Vorschau-Links und nicht veröffentlichte Inhalte: `noindex, nofollow`, keine JSON-LD-Ausgabe, Hinweisleiste.

#### Sicherheit, Datenschutz, Performance
- Keine Google-Fonts-Requests mehr (auch ohne „Schriften lokal einbinden“); Schriften kommen aus der Core-Schriftverwaltung, sonst System-Font-Stack (`system-ui` ergänzt).
- Core-SEO-Ausgabe (`theme_v4_head_tags()`) statt der festen Tags aus `outputMetaTags()` (`robots index,follow` auch für Vorschauen, `og:url` der Startseite auf jeder Seite); Dokumenttitel aus Seitentitel/Core-SEO statt immer Site-Titel.
- `cms_csp_runtime_tags(true)` als erstes Script direkt nach `<meta charset>`; Navigation weiter per `defer`.
- Customizer-Farben und -Zahlen werden vor der Ausgabe im `<style>`-Block validiert (bisher nur HTML-escaped); `button_transform` und `card_columns` nur aus den erlaubten Werten. Copyright-Text wird escaped (Entities bleiben erhalten).
- `localStorage`-Zugriffe des Dark-Mode-Schalters abgesichert (privater Modus).

#### Dark Mode und Layout
- Dark Mode wirkte bisher kaum: Die Customizer-Variablen (`:root` in `#tn-custom-vars`) standen nach `style.css` und überschrieben `[data-theme="dark"]`. Jetzt `:root[data-theme="dark"]` mit `dark_bg_color`/`dark_surface_color` aus dem Customizer.
- Kartenraster: Die Customizer-Regel `.tech-grid{grid-template-columns:repeat(3…)}` überschrieb die Responsive-Regeln, und die 1024px-Regel stand nach der 768px-Regel – auf dem Smartphone blieben zwei bzw. drei Spalten. Spaltenzahl jetzt über `--tn-card-columns`.
- Generische Suchformular-Stile auf `.tn-search-form` begrenzt.

#### Barrierefreiheit
- Customizer-Standardfarben (`theme.json`, `style.css`, `functions.php` angeglichen): Primär `#0891b2` (Weiß darauf 3,7:1) → `#0e7490` (5,4:1), Link `#2563eb` (4,4:1 auf `--bg-secondary`) → `#1d4ed8` (5,7:1), Muted `#64748b` (4,0:1 auf `--bg-secondary`) → `#5c6b7a` (4,6:1), Code `#10b981` (2,2:1) → `#047857` (4,7:1); im Dark Mode Links/Badges `#22d3ee` (8,1:1), Code `#34d399` (7,6:1), Muted `#94a3b8` (5,7:1).
- Fokusrahmen: Petrol `#0e7490` auf hellen Flächen (Cyan 1,7:1 → 5,1:1), Cyan auf Header, Hero, CTA, Footer und im Dark Mode (9,9:1); Formularfelder mit vollem Ring statt 35-%-Schatten.
- Fehlercode, Tech-Badges und Kontakt-Badge nicht mehr Cyan auf Weiß (1,8:1); Hero-Statistik-Labels 6,6:1 statt 4,5:1 knapp darunter; „Alle Beiträge“-Button war unsichtbar (weiße Schrift auf weißer Karte).
- Dark-Mode-Schalter mit `aria-pressed` und fester Beschriftung; Mobil-Menü: Fokus beim Öffnen auf den ersten Link, Escape gibt den Fokus an den Schalter zurück.
- Fußzeilen-Überschriften `h2` statt `h3`, Fußzeilen-Spalten als benannte `nav`, `time datetime` im ISO-Format, „Weiterlesen“ mit Beitragstitel für Screenreader, `html lang` nach Inhaltssprache, redundante `role`-Attribute entfernt.

## 1.1.0 – 2026-09-26

### Kompatibilität mit 365CMS 3.4.00 (CSP, Trusted Types, Layout-Hooks)

- Kein doppelter Seitenrahmen mehr: Templates binden `header.php`/`footer.php` nicht mehr selbst ein – der Core rendert beide in `ThemeManager::render()`. `header.php`/`footer.php` sind zusätzlich gegen Doppel-Einbindung geschützt.
- `header.php` lädt die CSP-Runtime des Cores (`cms_csp_runtime_tags()`: DOMPurify + Trusted-Types-Policy) als erstes Script.
- Customizer-CSS (`<style id="…-custom-vars">`) trägt den CSP-Nonce (`theme_csp_nonce_attr()`); die Produktiv-CSP hatte den Block bisher verworfen, Farben/Typografie/Layout aus dem Customizer blieben wirkungslos.
- `footer.php` löst `body_end` vor `</body>` aus (Core-Cookie-Consent, Web-Vitals, PhotoSwipe). Das Navigations-Script wird nur noch einmal geladen (bisher doppelt über `before_footer`, wodurch Toggles sofort wieder schlossen).
- Google Fonts werden nicht mehr geladen, wenn im Core „Schriften lokal einbinden“ (`privacy_use_local_fonts`) aktiv ist (DSGVO).
- `error.php` lädt die Theme-Helfer nach, wenn der Fatal-Handler (`index.php`) die Datei direkt einbindet.
- Manifest: `requires_cms`/`min_cms_version` 3.4.00, `tested_up_to` 3.4.00.

## 1.0.1 – 2026-05-19 Nachtrag

### Abschlussdokumentation v3/PHP 8.4

- `README.md`, `CHANGELOG.md`, `functions.php`, Templates, `style.css`, `theme.json`, `update.json` und `js/navigation.js` sind als finaler TechNexus-Hardening- und Design-Pass dokumentiert.
- Nachgetragen sind Helper-Set, `tn_body_class()`, Customizer-CSS-Variablen, Dark-Mode-/Search-/Mobile-Menü-Verhalten, Reduced-Motion-Fallbacks und die Charcoal/Cyan-Designidentität.
- Der Update-Feed trägt das Nachtragsdatum vom 19.05.2026, ohne die Version `1.0.1` erneut zu erhöhen.

## 1.0.1 – 2026-05-18

### 365CMS-v3-Härtung & Design-Pass

Teilweise vorhandenes TechNexus-Theme auf vollständige v3-Konventionen
gebracht (Referenz: `business`, `logilink`, `cms-newspaper`).

### functions.php

- Singleton `TechNexus_Theme` (final), Konstanten `TECHNEXUS_THEME_VERSION`
  / `TECHNEXUS_THEME_SLUG`.
- `enqueueStyles()` mit Preload; versionierte Assets statt `filemtime`.
- Dynamische Google Fonts + Preconnect; Skip bei System-Stacks.
- `outputCustomStyles()` mappt alle `theme.json`-Keys auf CSS-Variablen
  (`--tn-*` + Legacy-Aliase).
- Menü-Registrierung auf `init` + `cms_init`.
- Helper-Set: `tn_get_setting`, `tn_href`, `tn_body_class`, Flash, usw.

### Templates

- Alle `style=""` entfernt; semantische Utility-Klassen in `style.css`.
- Inline-`<script>` aus `footer.php` entfernt (Logik nur in `navigation.js`).
- `header.php`: `tn_body_class()`, `aria-controls`, SVG-Icons, kein hardcoded
  Stylesheet.
- `home.php`, `index.php`, `page.php`, `404.php`, `error.php` bereinigt.

### Design

- Palette: Charcoal (`#0c1220`) + Electric Cyan (`#0891b2` / `#22d3ee`), kein
  generisches Indigo-Gradient-UI.
- Hero: dezentes Netz-Mesh statt Partikel/Glassmorphism.
- Card-Hover-Standard: farbiger Rahmen (`border`), nicht Lift+Shadow.
- `prefers-reduced-motion` in CSS und JS.

### Dokumentation

- `README.md`, `DOC/technexus/README.md` ergänzt.

## 1.0.0 – 2026-02-21

Erstveröffentlichung mit `theme.json`, Basis-Templates und Tech-Styling.
