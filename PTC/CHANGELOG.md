# PTC Theme – Changelog

## 4.8.0 - 2027-01-02

- **Breite:** Seiten, Beiträge und Fehlerseiten, auch „Cookies und Dienste“ und die Upload-Seite, sind so breit wie die Breite aus dem Theme-Editor. Bisher hatte der Inhalt eine eigene, schmalere Breite. Eine Seitenleiste bleibt bestehen.
- **Theme-Editor:** Neue Einstellung „Inhalt von Seiten, Beiträgen und Fehlerseiten“ bei den Breiten. „Schmalere Textspalte“ stellt die bisherige Spalte wieder her.
- Die „Maximale Artikelbreite“ gilt nur noch mit „Schmalere Textspalte“.

## 4.7.0 - 2027-01-02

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

## 4.6.0 - 2027-01-01

### Neu im Theme-Editor

- Beitragskarten: Bildformat, Reihenfolge der Angaben und was ausgeblendet ist.
- Unter dem Beitrag: Reihenfolge der Boxen.
- Teilen einschalten (ab Werk aus), Ziele wählen und ordnen. Es sind einfache Links ohne fremde Skripte.
- Seiten: Beschreibung unter dem Titel ein- und ausblenden.
- Überschriften der Spalten im Footer.
- Weitere bisher feste Texte sind einstellbar oder erscheinen auf Englisch übersetzt.

### 365CMS 4.5

- Getestet mit 365CMS 4.5.1 und 4.4.6. Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

### Hinweise zum Update

- Deutsche Seiten sehen ohne Änderung im Editor aus wie vorher.
- Jede Vorlage prüft jetzt, ob das Theme vollständig übertragen ist. Beim Upload per FTP erscheint bis dahin ein kurzer Hinweis mit Status 503 statt einer Fehlermeldung.
- Gemeinsame Schicht 1.7.0.

## 4.5.0 - 2027-01-01

### Neuer Theme-Editor

- Aufbau nach der [Richtlinie](../DOC/THEME-EDITOR-RICHTLINIE.md): kurzes Menü mit Reitern und Auswahlliste, Suche, Zahl der offenen Änderungen, Vorschau ohne Speichern.
- Deutsch und Englisch getrennt pflegbar. Ohne eigenen englischen Text gilt die Übersetzung des Themes.
- Farbpaletten, Kontrastanzeige, Verlauf mit „Rückgängig“, Export und Import.
- Gespeichert wird nur, was von der Vorgabe abweicht. Bisherige Einstellungen gelten weiter.

### Neu einstellbar

- Reihenfolge der Abschnitte auf der Startseite.
- Texte von Übersichten, Suche und Fehlerseite in beiden Sprachen.
- Länge der Textauszüge in Übersichten.
- Links, Bilder, Zitate, Code und Tabellen im Text.
- Abschnitt „Ablauf“ auf der Startseite: Texte einstellbar und abschaltbar, auf Englisch jetzt übersetzt.
- Vier Auswahlfelder (Header-Animation, Footer-Breite, Blog-Layout, Spalten) haben wieder Optionen.

### Behoben

- Englische Seiten zeigen Copyright, Suche, Übersichten und Fehlerseite auf Englisch, soweit sie bisher deutsch blieben.

### Hinweise zum Update

- Deutsche Seiten sehen ohne Änderung im Editor aus wie vorher.
- Beim Upload per FTP zuerst `includes/` übertragen. Bis alles vollständig ist, zeigt die Website kurz einen Wartungshinweis.
- Gemeinsame Schicht 1.6.0.

## 4.4.2 - 2026-12-28

- Autor ist jetzt PHINIT.DE, Autoren- und Projektadressen verweisen auf phinit.de und 365cms.de. Keine Änderung an Funktionen.

## 4.4.1 - 2026-12-28

- Autorenangabe vereinheitlicht: PHINIT.DE / Andreas Hepp. Keine Änderung an Funktionen.

## 4.4.0 - 2026-12-28

### Audit 365CMS 4.3.8 (Befunde: `DOC/audit/THEMES-V4.3.8-2026-12-28.md`)

- Getestet mit 365CMS 4.3.8 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Bezahlte Beiträge** (365CMS ab 4.3.5) tragen jetzt das im Beitrag gewählte Etikett („Anzeige“, „Werbung“ oder „Gesponsert“) über dem Titel und in allen Listen, dazu den Hinweis des Cores vor dem Text. Vorher zeigte das Theme die Kennzeichnung nicht an.
- Kategorie- und Schlagwortübersichten mit mehr als 18 Einträgen lassen sich blättern; vorher waren weitere Einträge nicht erreichbar.
- Kommentare: Ab 50 Kommentaren wird geblättert (365CMS ab 4.3.6), Links aus Benachrichtigungen führen zum richtigen Kommentar.
- „Titel ausblenden“ an Seiten wirkt; die Überschrift bleibt für Screenreader erhalten.
- „Aktualisiert am“ nutzt das redaktionelle Datum, wenn eines gesetzt ist.
- Suchlinks auf englischen Seiten führen zur englischen Suche.
- Bilder in Beiträgen und Seiten öffnen in der Großansicht des Cores.
- `/autoren` und `/sitemap` haben eigene Vorlagen (`authors.php`, `sitemap.php`), wie es der Theme-Vertrag des Cores verlangt.
- Die Platzhalter-Adresse „Musterstraße 1“ ist kein Standardwert mehr und erscheint nicht mehr im Footer und auf der Kontaktseite.
- Der Theme-Editor lädt keine nicht vorhandene CSS-Datei mehr.
- Die Startseite zeigt die nächsten Termine aus dem Plugin „365CMS | Events & Speaker“, wenn es aktiv ist. Vorher fragte sie die Tabelle des Vorgängers `cms-events` ab, blieb leer und schrieb bei jedem Aufruf einen Fehler ins Protokoll. Datenquelle „Nur manuell“ im Theme-Editor behält die eigenen Termine.

#### Sicherheit und Datenschutz

- Die Kontaktseite zeigt nie mehr die E-Mail-Adresse des Administrators. Diese Adresse dient auch der Anmeldung.

#### Hinweise zum Update

- Fehlende Kontaktangaben im Theme kommen aus *Einstellungen › Allgemein › Kontaktangaben*. Sind auch dort keine gepflegt, entfällt die Kontaktspalte.
- Wer sich auf die Administrator-Adresse verlassen hat, trägt eine Kontaktadresse ein.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` und `css/cms-v4.css` 1.5.0, in allen öffentlichen Themes gleich.

## 4.3.0 - 2026-12-22

### Neu

- **Kommentare unter Beiträgen:** freigegebene Kommentare und Formular, standardmäßig aus. Einschalten unter *Design › Theme-Editor › Blog › Einzelbeitrag*. Kommentare müssen außerdem unter *Einstellungen › Allgemein* und am Beitrag erlaubt sein. Spamschutz und Freigabe übernimmt der Core; neue Kommentare erscheinen erst nach Prüfung.
- Gemeinsame Schicht 1.4.0 (in allen öffentlichen Themes gleich): `theme_v4_comments()`, `theme_v4_flag()`.

## 4.2.0 - 2026-12-22

### Audit 365CMS 4.3.1 (Befunde: `DOC/audit/THEMES-V4.3.x-2026-12-22.md`)

- Getestet mit 365CMS 4.3.1 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Listen:** `/autoren` und `/sitemap` zeigen Autor:innen und Seitenübersicht (vorher leere Beitragsliste). Kategorie- und Schlagwortübersichten zeigen ihre Einträge. Browsertitel nennen Kategorie, Schlagwort, Autor:in, Suchbegriff und Seitenzahl; Fehlerseiten heißen „Seite nicht gefunden“.
- **Adressen:** Beitrags-, Archiv- und Autorenlinks kommen aus den Permalink-Einstellungen des Cores statt aus festen Pfaden. Auf englischen Seiten führen sie nach `/en/…`, Titel und Auszüge erscheinen auf Englisch, sofern gepflegt. Hat eine Kategorie keine englischen Beiträge, führt der Link auf das deutsche Archiv (vorher 404).
- **Anmelden und Registrieren:** Links folgen dem in den Login-Einstellungen gewählten Adressmodus. Ist die Registrierung abgeschaltet, erscheinen keine Registrierungslinks mehr.
- **Suche:** Treffer aus allen Inhaltsarten verlinken auf ihre richtige Adresse und tragen eine Bezeichnung. Hinweise des Cores (Suchbegriff zu kurz, Limit) werden angezeigt.
- Header-Farben, Button-Maße, -Gewicht und -Schreibweise, Linkfarben, Überschriften-Gewicht, Innenabstand, Hinweisfarben und die Artikelbreite aus dem Customizer wirken jetzt. Die Standardwerte in `theme.json` entsprechen dem bisherigen Aussehen; gespeicherte alte Standardwerte ändern nichts.
- Verwandte Beiträge berücksichtigen die Sprache. Das Aufrufziel `/#kontakt` ohne Sprungmarke heißt jetzt `/contact`.
- Kopfzeile auf dem Handy: Der Menüschalter lag bei 360 px teilweise außerhalb des Bildes.
- Prozessschritte ohne doppelte Nummerierung.

#### Sicherheit und Datenschutz

- Registrierung mit Captcha-Feld, wenn es in den Login-Einstellungen aktiv ist; ohne dieses Feld wäre die Registrierung nicht möglich gewesen.
- Der Filter für eigene Head-Inhalte erkennt auch Handler ohne Leerzeichen (`<svg/onload=`).

#### Entfernt

- Einstellungen ohne Wirkung: `header.logo_text`, `header.show_header_shadow`, `events.events_booking_height`, `blog.page_max_width`.

#### Hinweise zum Update

- Logo und Hero-Bild lassen sich durch Leeren des Feldes entfernen, „Zurücksetzen“ nutzt die Standardwerte aus `theme.json`.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` (neu) und `css/cms-v4.css` 1.3.0, in allen öffentlichen Themes gleich.

## 4.1.1 - 2026-12-13

### Kompatibilität mit 365CMS 4.2.24

- Getestet mit 365CMS 4.2.24 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- **Zeitleiste und Vorfallsanzeige:** Die Editor.js-Blöcke aus 365CMS 4.2.21 (`timeline`) und 4.2.23 (`incidents`) lesen eigene Farbvariablen. Ohne Anbindung erschienen sie in den Standardfarben des Cores (blauer Akzent, weiße Karten). Sie übernehmen jetzt Primärfarbe, Linkfarbe, Text-, Rahmen- und Flächenfarben sowie den Radius des Themes. Eine im Block fest gewählte Farbe (blau, grün, violett, rot, grau) bleibt erhalten.
- **Kontrast:** Die Schriftfarben der Schweregrade (kritisch bis Info) und der fest gewählten Zeitleisten-Farben entstehen aus Signalfarbe und Textfarbe des Themes. Auf der Kartenfläche liegt der Kontrast bei mindestens 5:1.
- Gemeinsame Integrationsstile `css/cms-v4.css` 1.2.0 (in allen öffentlichen Themes gleich).

## 4.1.0 - 2026-11-18

### Audit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/PTC.md`)

#### Sicherheit
- **Geplante Beiträge vorzeitig sichtbar:** „Verwandte Beiträge“ unter einem Artikel sowie Kategorien und Schlagwörter in der Blog-Seitenleiste filterten nur `status = 'published'`. Beiträge mit Veröffentlichungsdatum in der Zukunft erschienen dadurch vorab mit Titel, Auszug und Bild. Alle drei Abfragen nutzen jetzt `cms_post_publication_where()` des Cores.
- **Custom Head/Footer Code** wurde roh ausgegeben (Stored XSS, sobald die CSP abgeschaltet ist). Head-Code: nur noch `<meta>`- und `<link>`-Tags ohne `http-equiv` und Event-Handler. Footer-Code: Scripts, iframes, `object`/`embed`, Formulare, Event-Handler und `javascript:`/`data:`-Ziele (auch Entity-kodiert) werden entfernt. Unter der 365CMS-CSP hätten diese Inhalte ohnehin nicht funktioniert.
- `ptc_safe_url()` lehnt `/\host` ab und verwirft Pfade mit Steuerzeichen statt sie zu bereinigen.
- `login.php`: Das Weiterleitungsziel wird zusätzlich auf interne Pfade geprüft.
- Customizer-Upload: Mehrfach-Uploads (`feld[]`) werden abgewiesen statt mit „Array to string conversion“ verarbeitet.

#### 365CMS 4.2.0
- Gemeinsame Schicht **Kit 1.1.0** (`includes/cms-v4-compat.php`, `css/cms-v4.css`): Modulprüfung, Community-Helfer (nur bei aktivem Modul und vorhandenen Core-Vorlagen), `theme_v4_user_can()` (Rolle `moderator` ohne Admin-Zugang; der Admin-Link im Profilmenü hängt weiter an `isAdmin()`), `theme_v4_slug()`, Token-Brücke `--community-*`; Härtungen bei Backslash-Adressen und Unterverzeichnis-Erkennung.
- Standard-Footermenü: Eintrag „Community“, sobald das Modul aktiv ist.
- WCAG 2.2 (2.4.11): `scroll-padding-top` hält Fokus und Sprungziele unter dem festen Header sichtbar.
- `tested_up_to` 4.2.0; `requires_cms` bleibt 4.0.0.

## 4.0.0 – 2026-11-15

### Kompatibilität mit 365CMS 4.0.0 und 4.1.0

Setzt 365CMS 4.0.0 und PHP 8.4.1 voraus (`requires_cms`, `tested_up_to: 4.1.0`, `requires_php`).

#### Core-Verträge 4.0.0
- `error.php` wertet `$error_code` (Fallback `$errorCode`), `$error_title`, `$error_message`, `$error_standalone` und `$error_retry_after` aus (bisher nur `$GLOBALS['error_code']`, Status immer 500 bei fehlender Variable). 403-, 429- und 503-Seiten antworten mit ihrem Status; eigenständige Fehler- und Wartungsseiten sind vollständige Dokumente mit Theme-Stylesheet und genau einem `<main>` (ohne Header, Hooks, Datenbank, Customizer); im normalen Fall kein zweites `<main>`, weil `header.php` es öffnet. Der Fatal-Handler lädt nur noch `includes/cms-v4-compat.php` statt der kompletten `functions.php`.
- Desktop-Navigation und Mobil-Drawer lösen den Core-Hook `main_nav` direkt nach den Menüeinträgen aus (Kontexte `desktop` und `mobile`), auch bei leerem Menü.
- Menüeinträge zeigen die Beschriftung aus `title` (der Core liefert `title`, das Theme las nur `label`); aktive Einträge tragen `aria-current="page"`. Anker-Einträge (`/#…`) gelten nicht mehr alle gleichzeitig als aktiv.
- `ThemeManager::registerMenuLocation()` (entfernt) wird nicht mehr aufgerufen; Menüpositionen nur über `register_menu_locations`. Die Standardmenüs wurden bisher bei jedem Request (`cms_init`) in die Datenbank geschrieben; sie gelten jetzt nur zur Laufzeit, solange kein Menü gepflegt ist, und verlinken nur vorhandene Seiten und Routen.
- Abmelden überall als POST-Formular mit CSRF-Token (`theme_v4_logout_form()`); `theme_logout_url()` mit Token in der Adresse ist entfernt.
- `login.php`/`register.php` senden weiter an den Core (`Auth::login()`/`Auth::register()` über `PublicRouter`); Meldungen kommen neutral aus dem Core. Neu: Altwerte aus `$_SESSION['auth_form_old']` (bisher `$_POST`, nach dem Redirect leer), Weiterleitungsziel `$login_redirect`, „Angemeldet bleiben“, „Passwort vergessen?“, Mindestlänge und Zeichenklassen aus der Passwort-Richtlinie (bisher fest 12 Zeichen), Hinweis bei deaktivierter Registrierung, Rechtstext-Links nur zu veröffentlichten Seiten, doppeltes `class`-Attribut am Absende-Button entfernt.
- `theme_use_local_fonts()` liest `privacy_use_local_fonts` über den OptionStore statt per SQL.

#### Vorlagen und Core-Module
- Neu: `contact.php` gibt das Core-Formular (`$contactFormHtml`) mit den vorhandenen Kontaktfeldern des Footer-Customizers aus (E-Mail-Fallback `ADMIN_EMAIL`).
- Neu: `knowledgebase/archive.php`, `knowledgebase/single.php`, `newsletter/page.php`, `newsletter/action.php`, `newsletter/issue.php` binden die Core-Views im Theme-Rahmen ein (kein zweites `<main>`, Skip-Link-Ziel `#main-content`).
- Neu: `css/cms-v4.css` und `includes/cms-v4-compat.php` (gemeinsam mit allen Public Themes) sowie die Token-Brücke `--tv4-*` in `style.css`.
- `page.php` und `blog-single.php` geben das gerenderte Core-HTML unverändert aus; `strip_tags()` entfernte bisher `<picture>`, `<form>`, `<button>`, `<input>` und `<svg>` (Editor.js-Bilder mit WebP/AVIF, Formular-, Download- und Feed-Blöcke). `page.php` läuft auch für Downloads und Feeds (`id` 0, `content_updated_at`) ohne Warnungen und in voller Inhaltsbreite; ungültige Datumswerte führen nicht mehr zu einem TypeError.
- `blog-single.php` ohne Beitrag: 404 statt `Location`-Header nach bereits gesendetem Header.
- Blog, Kategorie- und Schlagwort-Archive: Titel aus `$category`/`$tag` des Cores, Beitrags-Links über den PermalinkService, Kategorie-/Tag-Links auf die kanonischen Archiv-URLs (statt `/blog?category=…` mit 301), Blätter-Links auf der aktuellen Archiv-URL.
- Startseite: Termine aus `cms-events` mit gültigem `LIMIT` (bisher als String gebunden) und ohne Exception bei ungültigem Datum.
- Fußzeile, 404-Seite und Header-CTA verlinken nur vorhandene Ziele; leere Footer-Spalten entfallen. 404-CTA „Kontakt“ auf `/contact`, zusätzlich „Suche öffnen“. `ptc_href('#anker')` verlor das `#` und führte auf `/<anker>`.
- Logo-Fallback `site_logo`, Favicon `site_favicon`.

#### 4.1.0
- Memberbereich und Newsletter-Widget übernehmen die PTC-Palette über `member_head` (`--member-*`); in der Member-Shell werden weder Theme-Stylesheet noch Scripts oder eigener Kopf-/Fußcode geladen.
- Login: `login_page.colors` in `theme.json`; Login-Showcase im Legacy-Modus (`CmsAuthPageService::renderShowcase()`) unter der Karte.
- Hero-, Seiten- und Beitragsbilder mit Fokus-Punkt (`object-position`) und `width`/`height`.
- Vorschau-Links (`$isPreview`) und nicht veröffentlichte Inhalte: `noindex, nofollow`, keine JSON-LD-Ausgabe, Hinweisleiste.

#### Sicherheit, Datenschutz, Performance
- Keine Google-Fonts-Requests mehr (auch nicht bei ausgeschalteter lokaler Schrifteinbindung); Schriften aus der Core-Schriftverwaltung, sonst System-Stack. Die Customizer-Schriftwahl wirkt jetzt tatsächlich (`--font-body`/`--font-heading` waren im Stylesheet nicht verdrahtet und wurden HTML-escaped in den `<style>`-Block geschrieben).
- Core-SEO-Ausgabe (`theme_v4_head_tags()`) statt eigener `description`, `og:url` und `robots` (bisher fest `index,follow`, auch in der Vorschau); Seitentitel aus Modulen (`$title`) statt immer Site-Titel – `header.php` überschrieb `$title`.
- `cms_csp_runtime_tags(true)` als erstes Script nach `<meta charset>`; Theme-Script per `defer`.
- Customizer-Auswahlwerte (Schriftgewichte, Button-Transform) nur aus festen Listen ins CSS; Customizer-URLs (Hero, Karten, CTAs, Termine, Social, Network-Bar) werden vor der Ausgabe validiert; Copyright-Vorlage escaped.
- LCP-Bilder (Hero, Beitrags- und Seitenbild) mit `fetchpriority="high"` statt `loading="lazy"`; übrige Bilder lazy mit `width`/`height`.
- `after_header` wird nicht mehr doppelt ausgelöst (Core und `header.php`).

#### Barrierefreiheit
- Kontraste (Standardpalette): Akzent-Buttons 2,4:1 → 5,2:1 (weiße Schrift), Primär-Button-Hover 1,1:1 → 12,2:1, Muted-Farbe 2,6:1 → 5,5:1 (`#5b6b78`), Sekundärfarbe 4,4:1 → 5,4:1 (`#546e7a`), Footer-Unterzeile/Rechtliches 3,6:1 → 7,8:1, Network-Bar-Links 3,0:1 → 8,7:1, Hero-Overline 3,2:1 → 6,0:1, Blog-Hero-Meta 3,6:1 → 6,0:1, Untermenü-Links im Mobil-Drawer 1,0:1 → 7,6:1, Hover auf dunklem Footer 2,8:1 → 8,4:1.
- Fokusrahmen auf dunklen Flächen (Footer, CTA, Seiten-/Blog-Hero) in Mint `#8fd3b8` (5,4–8,4:1 statt 1,8–2,8:1).
- Untermenüs öffnen auch per Tastatur (`:focus-within`), Escape schließt sie; Escape außerhalb des Menüs verschob bisher den Fokus auf den Menüschalter. Geschlossener Mobil-Drawer ist `inert` (Links waren unsichtbar per Tab erreichbar); beim Öffnen erhält der erste Link den Fokus. Profil-Dropdown als Disclosure (`aria-controls`, schließt bei Fokusverlust und Escape) statt unvollständigem `role="menu"`.
- Überschriften ohne Sprünge: Footer `h4` → `h2`, Termin-Karten `h4` → `h3`, Blog-Sidebar `h3` → `h2`; Login und Registrierung haben eine `h1`.
- `html lang` nach Inhaltssprache, Skip-Link-Ziel `#main-content` auf allen Seiten, Dekor-Emojis `aria-hidden`, Hinweis „öffnet in neuem Fenster“ bei externen Links.

## 3.1.0 – 2026-09-26

### Kompatibilität mit 365CMS 3.4.00 (CSP, Trusted Types, Layout-Hooks)

- Kein doppelter Seitenrahmen mehr: Templates binden `header.php`/`footer.php` nicht mehr selbst ein – der Core rendert beide in `ThemeManager::render()`. `header.php`/`footer.php` sind zusätzlich gegen Doppel-Einbindung geschützt.
- `header.php` lädt die CSP-Runtime des Cores (`cms_csp_runtime_tags()`: DOMPurify + Trusted-Types-Policy) als erstes Script.
- Customizer-CSS (`<style id="…-custom-vars">`) trägt den CSP-Nonce (`theme_csp_nonce_attr()`); die Produktiv-CSP hatte den Block bisher verworfen, Farben/Typografie/Layout aus dem Customizer blieben wirkungslos.
- `footer.php` löst `body_end` vor `</body>` aus (Core-Cookie-Consent, Web-Vitals, PhotoSwipe). Das Navigations-Script wird nur noch einmal geladen (bisher doppelt über `before_footer`, wodurch Toggles sofort wieder schlossen).
- Google Fonts werden nicht mehr geladen, wenn im Core „Schriften lokal einbinden“ (`privacy_use_local_fonts`) aktiv ist (DSGVO).
- `error.php` lädt die Theme-Helfer nach, wenn der Fatal-Handler (`index.php`) die Datei direkt einbindet.
- Theme-Customizer: Aufruf der entfernten Legacy-Funktionen `renderAdminSidebar()`/`renderAdminSidebarStyles()` beseitigt (Fatal Error im Theme Editor); der Customizer bettet sich jetzt in das Admin-Layout ein.
- Theme-Customizer: Inline-Handler (`onclick`/`onchange`/`oninput`) und Inline-`<script>`/`<style>` nach `js/customizer-admin.js` und `css/customizer-admin.css` ausgelagert; Bildvorschauen per DOM-API statt `innerHTML`.
- Theme-Customizer (Sicherheit): SVG-Uploads entfernt (Stored-XSS), MIME-Prüfung per `finfo`, `is_uploaded_file()`, 2-MB-Limit und zufällige Dateinamen; Bild-URLs nur noch als http(s) oder wurzelrelativer Pfad; CSRF-Prüfung kompatibel mit der Section-Shell des Theme Editors.
- Manifest: `requires_cms`/`min_cms_version` 3.4.00, `tested_up_to` 3.4.00.

## 3.0.0 Nachtrag (2026-05-19)

### Abschlussdokumentation der Generisierung

- `PTC-Corporate.color-theme.json` ist bewusst entfernt; das Theme nutzt nur noch neutrale Customizer-/CSS-Tokens statt firmenspezifischer CI-Artefakte.
- `admin/customizer.php`, Templates, `js/navigation.js` und `style.css` sind als generisches Branchen-Theme dokumentiert: Personalvermittlung, Arbeitnehmerüberlassung und Weiterbildung ohne Betreiber-Festverdrahtung.
- `README.md`, `theme.json`, `update.json`, `style.css` und `functions.php` bilden den finalen v3/PHP-8.4-Stand `3.0.0` ab.

## 3.0.0 (2026-05-18)

### Generalisierung (Breaking für alte CI)

- Entfernt: firmenspezifische Namen, Slogans, Adressen, Logos und Navy/Gold-CI-Bezüge
- Neutrale Platzhaltertexte für Personalvermittlung & Weiterbildung
- CSS-Variablen: `--color-primary`, `--color-accent`, `--color-*` statt `--ptc-navy` / `--ptc-gold`
- Gelöscht: `PTC-Corporate.color-theme.json`
- Network-Bar-Defaults leer (optional)

### v3 / PHP 8.4

- `PTC_THEME_VERSION` 3.0.0, sync mit `theme.json`, `style.css`, `update.json`
- Hooks: `head`, `before_footer`, `init`, `cms_init`
- Styles: preload + versioniert; `navigation.js` defer
- `mapFontChoice()`, Google Fonts mit preconnect
- `outputCustomStyles()` für alle Customizer-Farben/Layout-Tokens
- `filter_var`, `htmlspecialchars`, `sanitizeCustomCss`
- `theme_nav_menu`, `get_header`, `get_footer`, `ptc_get_setting`, `ptc_href`, `ptc_body_class`, `ptc_safe_headline`
- Events-Query: prepared `LIMIT`
- `--focus-ring`, `:focus-visible`, `prefers-reduced-motion`
- Mobile-Menü: Fokus-Wiederherstellung nach Schließen

### Design

- Pipeline-Sektion (Vermittlungsprozess)
- Dual-CTA-Karten (Kandidaten / Arbeitgeber)
- Keine generischen SaaS-Gradienten; vertrauensorientierte Farbpalette

## 1.1.0 (2026-03-01)

- Services 12 Karten, MS Booking, Network Bar, CTA-/Seitenrand-Farben

## 1.0.0 (2026-02-21)

- Erstveröffentlichung
