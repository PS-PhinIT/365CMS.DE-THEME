# Changelog

## 4.8.0 - 2027-01-02

- **Breite:** Seiten, Beiträge und Fehlerseiten, auch „Cookies und Dienste“ und die Upload-Seite, sind so breit wie die Breite aus dem Theme-Editor. Bisher hatte der Inhalt eine eigene, schmalere Breite. Eine Seitenleiste bleibt bestehen.
- **Theme-Editor:** Neue Einstellung „Inhalt von Seiten, Beiträgen und Fehlerseiten“ bei den Breiten. „Schmalere Textspalte“ stellt die bisherige Spalte wieder her.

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

## 4.5.0 - 2027-01-01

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

## 4.4.1 - 2026-12-28

- Autor ist jetzt PHINIT.DE, Autoren- und Projektadressen verweisen auf phinit.de und 365cms.de. Keine Änderung an Funktionen.

## 4.4.0 - 2026-12-28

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

#### Sicherheit und Datenschutz

- Die Kontaktseite zeigt nie mehr die E-Mail-Adresse des Administrators. Diese Adresse dient auch der Anmeldung.

#### Hinweise zum Update

- Fehlende Kontaktangaben im Theme kommen aus *Einstellungen › Allgemein › Kontaktangaben*. Sind auch dort keine gepflegt, entfällt die Kontaktspalte.
- Wer sich auf die Administrator-Adresse verlassen hat, trägt eine Kontaktadresse ein.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` und `css/cms-v4.css` 1.5.0, in allen öffentlichen Themes gleich.

## 4.3.0 - 2026-12-22

### Neu

- **Kommentare unter Beiträgen:** freigegebene Kommentare und Formular, standardmäßig aus. Einschalten unter *Design › Theme-Editor › Beiträge*. Kommentare müssen außerdem unter *Einstellungen › Allgemein* und am Beitrag erlaubt sein. Spamschutz und Freigabe übernimmt der Core; neue Kommentare erscheinen erst nach Prüfung.
- Gemeinsame Schicht 1.4.0 (in allen öffentlichen Themes gleich): `theme_v4_comments()`, `theme_v4_flag()`.

## 4.2.0 - 2026-12-22

### Audit 365CMS 4.3.1 (Befunde: `DOC/audit/THEMES-V4.3.x-2026-12-22.md`)

- Getestet mit 365CMS 4.3.1 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Theme-Editor:** Unter *Design › Theme-Editor* erscheinen jetzt alle 64 Einstellungen des Themes. Bisher fehlte `admin/customizer.php`, der Core zeigte nur einen Hinweis und die Einstellungen aus `theme.json` waren nicht erreichbar.
- **Listen:** `/autoren` und `/sitemap` zeigen Autor:innen und Seitenübersicht (vorher leere Beitragsliste). Kategorie- und Schlagwortübersichten zeigen ihre Einträge. Browsertitel nennen Kategorie, Schlagwort, Autor:in, Suchbegriff und Seitenzahl; Fehlerseiten heißen „Seite nicht gefunden“.
- **Adressen:** Beitrags-, Archiv- und Autorenlinks kommen aus den Permalink-Einstellungen des Cores statt aus festen Pfaden. Auf englischen Seiten führen sie nach `/en/…`, Titel und Auszüge erscheinen auf Englisch, sofern gepflegt. Hat eine Kategorie keine englischen Beiträge, führt der Link auf das deutsche Archiv (vorher 404).
- **Anmelden und Registrieren:** Links folgen dem in den Login-Einstellungen gewählten Adressmodus. Ist die Registrierung abgeschaltet, erscheinen keine Registrierungslinks mehr.
- **Suche:** Treffer aus allen Inhaltsarten verlinken auf ihre richtige Adresse und tragen eine Bezeichnung. Hinweise des Cores (Suchbegriff zu kurz, Limit) werden angezeigt.
- Footer und 404-Seite auf Englisch.
- „Profil anlegen“ im Footer ohne Weiterleitung.

#### Entfernt

- Einstellungen ohne Wirkung: `colors.success_color`, `colors.error_color`, `layout.content_padding`, `layout.enable_sticky_header`, `layout.portfolio_columns`, `layout.enable_before_after`, `header.show_header_shadow`, `build_content.directory_section_title`, `build_content.reviews_section_title`, `build_content.service_request_title`, `build_content.service_request_intro`, `build_content.coverage_area_label`, `build_content.certificate_section_title`, `advanced.enable_map_integration`.

#### Hinweise zum Update

- `theme.json` nennt „portfolio“ und „before-after-slider“ nicht mehr als Funktionen; das Theme hatte keine Umsetzung dafür.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` (neu) und `css/cms-v4.css` 1.3.0, in allen öffentlichen Themes gleich.

## 4.1.2 - 2026-12-13

### Kompatibilität mit 365CMS 4.2.24

- Getestet mit 365CMS 4.2.24 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- **Zeitleiste und Vorfallsanzeige:** Die Editor.js-Blöcke aus 365CMS 4.2.21 (`timeline`) und 4.2.23 (`incidents`) lesen eigene Farbvariablen. Ohne Anbindung erschienen sie in den Standardfarben des Cores (blauer Akzent, weiße Karten). Sie übernehmen jetzt Primärfarbe, Linkfarbe, Text-, Rahmen- und Flächenfarben sowie den Radius des Themes. Eine im Block fest gewählte Farbe (blau, grün, violett, rot, grau) bleibt erhalten.
- **Kontrast:** Die Schriftfarben der Schweregrade (kritisch bis Info) und der fest gewählten Zeitleisten-Farben entstehen aus Signalfarbe und Textfarbe des Themes. Auf der Kartenfläche liegt der Kontrast bei mindestens 5:1.
- Gemeinsame Integrationsstile `css/cms-v4.css` 1.2.0 (in allen öffentlichen Themes gleich).

## 4.1.1 - 2026-11-18

### Folgeaudit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/buildbase.md`, Abschnitt 8)

Nachgeholt wurden die im ersten Audit offenen Punkte: Prüfung im Browser (Chromium, axe-core, WCAG 2.2 AA bei 1280, 375 und 320 px; Werkzeug unter `DOC/audit/v4.2.0/tools/`), Kosten der Standardlink-Prüfung und Zweisprachigkeit.

#### Fehler
- **Mobil war die Navigation nicht erreichbar:** Unter 768 px blieb „Profil anlegen“ bzw. „Dashboard“ im Header und verdrängte den Menüknopf teilweise oder ganz aus dem Bild (bei 320 px nicht mehr sichtbar); „Anmelden“ war mobil gar nicht erreichbar (nur im Header, dort ausgeblendet). Die Konto-Aktionen stehen jetzt im Menüpanel, der Titel wird gekürzt statt umgebrochen.
- Wartungs- und Fehlerseite: „WARTUNGSARBEITEN“ in Versalien war auf 375 px breiter als die Karte (34 px horizontaler Überlauf).
- Menüknopf: Die Beschriftungen („Menü öffnen/schließen“) kamen fest aus `navigation.js`, jetzt aus dem Markup (Sprache der Seite).

#### Inhalte
- **Hero-Kennzahlen:** `theme.json` lieferte auf jeder Installation ohne eigene Werte „800+ Handwerker im Netzwerk“, „2.400+ Abgeschlossene Projekte“ und eine Kundenbewertung „4,8★“ (Schalter standardmäßig an): erfundene Leistungs- und Bewertungsangaben. Der Schalter ist jetzt standardmäßig aus, die Wert-Felder sind leer, und eine Kennzahl erscheint nur mit Wert und Beschriftung. Bereits im Customizer gespeicherte Werte bleiben erhalten. **Wer eigene Zahlen anzeigen möchte, schaltet „Hero-Kennzahlen anzeigen“ ein und trägt die Werte ein.**

#### Performance
- **Standardlink-Prüfung:** Jeder Link auf eine Seite (Fußzeile, Hero, 404) fragte `PageManager::getPageBySlug()` einzeln ab (`SELECT *` samt Inhalt, ungepuffert): 5 Abfragen je Seitenaufruf. Jetzt eine Abfrage je Request (Kit 1.2.0).

#### Zweisprachigkeit
- Header (Suche, Menüknopf, Konto-Buttons), Archiv (Titel, Paginierung), Beitrag, Seite, Suche, Fußzeile (Rechtslinks, Standard-Copyright) und Startseite folgen der Seitensprache (`/en/…`); Datumsangaben je Sprache (`02.11.2026` / `Nov 2, 2026`).

#### Wartung
- Doppelte `$safeUrl`-Closures in `blog-single.php` und `search.php` durch `buildbase_safe_url()` ersetzt, ungenutzte `$formatDate`-Closure in `search.php` entfernt, `buildbase_format_date()` für das Datum.
- Gemeinsame Schicht **Kit 1.2.0** (`includes/cms-v4-compat.php`): `theme_v4_link_target()`, `theme_v4_page_index()`, `theme_v4_page_is_published()`, `theme_v4_pages_published()`; `theme_v4_link_available()`/`theme_v4_filter_links()` behalten ihre Signatur.

## 4.1.0 - 2026-11-18

### Audit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/buildbase.md`)

#### Sicherheit
- `buildbase_safe_url()` lehnt `/\host` ab: Ein Menüeintrag `/\evil.example` wurde als lokaler Pfad ausgegeben, Browser lesen ihn als `//evil.example` (fremde Adresse). Pfade mit Steuerzeichen werden verworfen statt bereinigt.
- `theme_route_url()` fällt nie mehr auf die ungeprüfte URL zurück.

#### 365CMS 4.2.0
- Gemeinsame Schicht **Kit 1.1.0** (`includes/cms-v4-compat.php`, `css/cms-v4.css`): Modulprüfung (`theme_v4_module_enabled()`), Community-Helfer (nur bei aktivem Modul und vorhandenen Core-Vorlagen), `theme_v4_user_can()` (Rolle `moderator` ohne Admin-Zugang), `theme_v4_slug()`, Token-Brücke `--community-*`; Härtungen bei Backslash-Adressen und Unterverzeichnis-Erkennung.
- Fußzeile „Service“: Eintrag „Community“, sobald das Modul aktiv ist.
- WCAG 2.2 (2.4.11): `scroll-padding-top` hält fokussierte Elemente unter dem festen Header sichtbar.
- `tested_up_to` 4.2.0; `requires_cms` bleibt 4.0.0.

## 4.0.0 – 2026-11-15

### Kompatibilität mit 365CMS 4.0.0 und 4.1.0

Setzt 365CMS 4.0.0 und PHP 8.4.1 voraus (`requires_cms`, `tested_up_to: 4.1.0`, `requires_php`).

#### Core-Verträge 4.0.0
- `error.php` wertet `$error_code` (Fallback `$errorCode`), `$error_title`, `$error_message`, `$error_standalone` und `$error_retry_after` aus. 403-, 429- und 503-Seiten antworten mit ihrem Status statt mit HTTP 500; eigenständige Fehler- und Wartungsseiten sind vollständige Dokumente mit Theme-Stylesheet (ohne Header, Hooks und Datenbank), bei 429/503 mit `Retry-After`. `error.php` ruft `get_header()`/`get_footer()` nicht mehr selbst auf (doppelter Seitenrahmen, im Fatal-Handler mit Datenbankzugriff) und lädt im Fatal-Handler nur `includes/cms-v4-compat.php`.
- Die Hauptnavigation löst den Core-Hook `main_nav` direkt nach den Menüeinträgen aus (Downloads, Knowledgebase, Newsletter), auch ohne gepflegtes Menü. Die Navigation ist für Desktop und Mobil dieselbe, deshalb einmal mit dem Kontext `desktop`.
- Menüeinträge zeigen die Beschriftung aus `title` (der Core liefert `title`, das Theme las nur `label`); der aktive Eintrag trägt `aria-current="page"` und ist sichtbar markiert (bisher ohne Stil). Anker-, `mailto:`- und `tel:`-Einträge gelten nie als aktiv.
- `theme_use_local_fonts()` liest `privacy_use_local_fonts` über den OptionStore statt per SQL.

#### Vorlagen und Core-Module
- Neu: `contact.php` gibt das Core-Formular (`$contactFormHtml`) mit Kontaktdaten aus dem neuen Customizer-Bereich „Kontakt“ aus (Telefon-Fallback: Notfall-Nummer, E-Mail-Fallback: `ADMIN_EMAIL`).
- Neu: `knowledgebase/archive.php`, `knowledgebase/single.php`, `newsletter/page.php`, `newsletter/action.php`, `newsletter/issue.php` binden die Core-Views im Theme-Rahmen ein (Skip-Link-Ziel `#main`, genau ein `<main>`).
- Neu: `css/cms-v4.css` und `includes/cms-v4-compat.php` (gemeinsam mit allen Public Themes) sowie die Token-Brücke `--tv4-*` in `style.css`.
- Fußzeile, Startseite und 404-Seite verlinken nur noch vorhandene Seiten und Routen (z. B. `/handwerker`, `/angebot`, `/projekte`, `/pricing` nur, wenn veröffentlicht); leere Spalten und die Referenz-Sektion ohne Zielseite entfallen. Neue Footer-Spalte „Service“ (Kontakt, Newsletter, Wissensdatenbank), die registrierten Menüs `footer-nav` und `footer-legal` werden ausgegeben (bisher nie).
- Copyright: `&copy;` aus der Vorlage erschien als „&amp;copy;“.
- Blog-Archiv (`index.php`): Titel für Kategorie- und Schlagwort-Archive, Blätter-Links (bisher keine Paginierung), Beiträge auch als Array.
- `page.php` läuft auch für Downloads und Feeds (`id` 0) und gibt das Core-HTML unverändert aus; fehlende Seite mit `h1`.
- Logo-Fallback `site_logo` (mit echten Bildmaßen), Favicon `site_favicon`.

#### 4.1.0
- Memberbereich und Newsletter-Widget übernehmen die BuildBase-Palette über `member_head` (`--member-*`); im Admin geänderte Member-Farben haben Vorrang. Theme-Stylesheet und Scripts werden in der Member-Shell nicht mehr geladen.
- Login: Farbvorschlag `login_page.colors` in `theme.json` für die Core-Loginseite.
- Beitragsbild mit Fokus-Punkt (`object-position`).
- Vorschau-Links (`$isPreview`) und nicht veröffentlichte Inhalte: `noindex, nofollow`, keine JSON-LD-Ausgabe, Hinweisleiste.

#### Sicherheit, Datenschutz, Performance
- Keine Google-Fonts-Requests mehr (bisher sieben Familien auf jeder Seite); Schriften kommen aus der Core-Schriftverwaltung, sonst System-Stack. Die Customizer-Schriftwahl wirkt wieder: die Font-Stacks wurden HTML-escaped (`&quot;`) in den `<style>`-Block geschrieben, `--font-heading` war dadurch ungültig.
- Core-SEO-Ausgabe (`theme_v4_head_tags()`) statt nur Site-Beschreibung; Seitentitel aus Modulen (`$title`).
- `cms_csp_runtime_tags(true)` als erstes Script nach `<meta charset>`; Navigation weiter per `defer`.
- Beitragsbild als LCP-Bild mit `width`/`height` und `fetchpriority="high"` statt `loading="lazy"`.

#### Barrierefreiheit
- Farb-Mapping: `section_dark_bg` landete in `--bg-secondary` und färbte die helle Sektion `.bb-section--alt` (Registrierungs-CTA der Startseite) dunkel – Text 1,2:1, Überschrift 2,1:1. Jetzt `--section-dark`; die Alt-Sektion bleibt hell (Text 16,0:1, Überschrift 6,5:1).
- Kontraste: Muted-Farbe `#78716c` → `#6b645f` (4,4:1 → 5,3:1 auf `#f5f5f4`), Outline-Button im Hero 2,1:1 → 4,8:1 (Amber), Fußzeilen-Unterzeile 6,1:1 → 7,9:1.
- Fokusrahmen: auf hellen Flächen Dunkelbraun (6,8:1 statt Gold 3,1:1), auf Header, Hero, Footer Amber (4,8–8,1:1), im Notfall-Banner in Textfarbe.
- Fußzeilen-Überschriften `h2` statt `h3` (kein Sprung unter `h1`), `aria-current`, `html lang` nach Inhaltssprache, Notfall-Banner ohne `role="alert"` (wurde bei jedem Seitenaufruf vorgelesen).
- Escape schließt Mobil-Menü und Suchpanel und gibt den Fokus an den Schalter zurück; das Suchpanel nutzt nur noch `hidden`.
- Karten-Einblendung nur mit laufendem Script: ohne JavaScript (z. B. auf der eigenständigen Wartungsseite) waren `.bb-card`-Elemente unsichtbar.
- `supports` ohne `dark-mode`: Das Theme hat keinen Dark Mode.

## 3.1.0 – 2026-09-26

### Kompatibilität mit 365CMS 3.4.00 (CSP, Trusted Types, Layout-Hooks)

- Kein doppelter Seitenrahmen mehr: Templates binden `header.php`/`footer.php` nicht mehr selbst ein – der Core rendert beide in `ThemeManager::render()`. `header.php`/`footer.php` sind zusätzlich gegen Doppel-Einbindung geschützt.
- `header.php` lädt die CSP-Runtime des Cores (`cms_csp_runtime_tags()`: DOMPurify + Trusted-Types-Policy) als erstes Script.
- Customizer-CSS (`<style id="…-custom-vars">`) trägt den CSP-Nonce (`theme_csp_nonce_attr()`); die Produktiv-CSP hatte den Block bisher verworfen, Farben/Typografie/Layout aus dem Customizer blieben wirkungslos.
- `footer.php` löst `body_end` vor `</body>` aus (Core-Cookie-Consent, Web-Vitals, PhotoSwipe). Das Navigations-Script wird nur noch einmal geladen (bisher doppelt über `before_footer`, wodurch Toggles sofort wieder schlossen).
- Google Fonts werden nicht mehr geladen, wenn im Core „Schriften lokal einbinden“ (`privacy_use_local_fonts`) aktiv ist (DSGVO).
- `error.php` lädt die Theme-Helfer nach, wenn der Fatal-Handler (`index.php`) die Datei direkt einbindet.
- Manifest: `requires_cms`/`min_cms_version` 3.4.00, `tested_up_to` 3.4.00.

## 3.0.2 – 2026-05-19 Nachtrag

- Abschlussdokumentation für den Security-/Robustheits-Pass: validierte Customizer-CSS-Werte, fail-closed URL-Helper, strict_types/ABSPATH-Guards und ausgelagerte Template-Styles sind als finaler v3/PHP-8.4-Stand nachgetragen.
- `theme.json`, `update.json`, `style.css`, `functions.php` und `CHANGELOG.md` bleiben auf `3.0.2` synchron; der Update-Feed trägt das Nachtragsdatum vom 19.05.2026.

## 3.0.2 – 2026-05-18

### Security-/Robustheits-Pass (365CMS v3.x.x / PHP 8.4)

- Customizer-CSS-Werte werden vor der Ausgabe als CSS-Variablen über strikte Farb-, Zahlen- und Choice-Helper validiert bzw. auf die `theme.json`-Grenzen begrenzt.
- `advanced.custom_css` entfernt nun zusätzlich zu `</style>` auch `<style>`-Tags, `@import`, `expression()`, `javascript:`-URLs sowie Legacy-Sinks wie `behavior`/`binding`.
- Header-/Footer-/Home-/Index-/404-/Error-URLs laufen über `buildbase_safe_url()` mit sicheren Fallbacks; Logo-URLs und Post-URLs validieren fail-closed.
- Footer-Copyright wird als Text behandelt, Platzhalter werden ersetzt und anschließend escaped ausgegeben.
- `header.php`, `footer.php`, `home.php`, `page.php`, `index.php`, `404.php` und `error.php` verwenden jetzt einheitlich `declare(strict_types=1)` mit `ABSPATH`-Guard.
- `BUILDBASE_THEME_VERSION`, `style.css`, `theme.json` und `update.json` sind auf `3.0.2` synchronisiert.

## 3.0.1 – 2026-05-17

### Re-Audit-Pass (PHP 8.4 / 365CMS v3.x.x)

**Bootstrap & Konfiguration**
- Konstante `BUILDBASE_THEME_VERSION` (`3.0.1`) hinzugefügt; synchron zu `theme.json`, `style.css`-Header und `update.json`.
- `style.css` mit vollem Theme-Header inkl. `Requires PHP: 8.4`, `License`, `Text Domain`, `Tags`.
- `enqueueStyles()` als neuer `head`-Hook (Priorität 1): Preload + Stylesheet, beide mit `?v=VERSION` Cache-Busting.
- Hardcodierter `<link rel="stylesheet">` aus `header.php` entfernt.
- Google-Fonts-URL erweitert auf alle in `theme.json` deklarierten Optionen (Roboto, Roboto Condensed, Oswald, Open Sans, Lato, Inter, Bebas Neue).
- Navigation-Script bekommt jetzt ebenfalls `?v=VERSION`.

**Customizer-Verkabelung**
- `outputCustomStyles()` schreibt jetzt alle in `theme.json` deklarierten Tokens als CSS-Variablen:
  Header-/Footer-Farben, Hero-Gradient-Start/-End, Button-Radius/-Padding/-Transform,
  Container-Breite, Section-Spacing, Border-Radius, Font-Size-Base, Line-Height-Base, Font-Weight-Heading,
  Safety/Success/Error/Link-Color.
- `custom_css` aus Customizer wird gegen `</style>`-Injection gefiltert.
- `theme.json`: neue Keys `header.show_search_btn`, `build_hero.show_hero_stats`, `build_hero.hero_stat_{1,2,3}_{value,label}`, `build_content.cta_button_label`.
- `footer.php`: liest jetzt `footer.footer_show_crafts` (korrekt) statt nicht-deklariertem `show_trade_links`; Boolean via `filter_var(..., FILTER_VALIDATE_BOOLEAN)`.
- `home.php`: liest jetzt `cta_section_title` / `cta_section_text` / `cta_button_label` (alle in `theme.json` deklariert) statt nicht-deklarierter Keys `quote_section_*` / `register_cta_label`.
- Hero-Kennzahlen sind jetzt vollständig Customizer-getrieben (mit `show_hero_stats` Toggle) – keine fest verdrahteten Marketing-Zahlen mehr.

**Templates / Härtung**
- Inline `style=""` aus `index.php`, `page.php`, `404.php`, `error.php` komplett entfernt – ersetzt durch neue CSS-Utility-Klassen `.bb-page-section`, `.bb-page-title`, `.bb-page-article`, `.bb-container--narrow`, `.bb-post-title`, `.bb-post-excerpt`, `.bb-empty`, `.bb-error-screen`, `.bb-error-card`, `.bb-error-code`, `.bb-error-code--system`, `.bb-error-title`, `.bb-error-text`, `.bb-error-actions`.
- Inline `<script>document.body.classList.add('has-emergency-banner')</script>` aus `header.php` entfernt – `has-emergency-banner` wird jetzt serverseitig per `$bodyClasses[]` gesetzt.
- Body-Klassen werden gesammelt und einmal escaped ausgegeben.
- Tel-Link-Sanitation (`/[^0-9+]/`) beibehalten und vereinheitlicht.
- Alle `<a href="…">` jetzt durch `$safe()` escaped (auch interne Pfade auf Basis von `SITE_URL`).
- `SVG`-Icons bekommen `focusable="false"` zusätzlich zu `aria-hidden="true"`.
- `aria-controls="searchPanel"` / `aria-controls="site-navigation"` ergänzt für bessere Screenreader-Unterstützung.

**Design (KI-Slop Review)**
- Glassmorphism-Badge im Hero (`backdrop-filter: blur(4px)`) ersetzt durch solides Hi-Vis-Tag in Sicherheits-Amber mit schwarzen Seitenleisten – referenziert Baustellen-Schilder.
- Hero-Gradient nutzt jetzt Customizer-Werte (`--hero-gradient-start`/`--hero-gradient-end`) statt hardcodiertem Sekundär-Farbverlauf.
- Hero bekommt dezentes 36 × 36 px Blueprint-Raster als CSS-only Pseudo-Element mit Mask-Fade – direkter Verweis auf Architekten-Plan.
- Hero-Bodenkante: 45° Hazard-Stripe in Sicherheits-Amber/Schwarz als Baustellen-Markierung.
- Buttons mit solidem 2-px-Bottom-Shadow statt floating Card-Schatten – "Gewicht" statt "weicher Pill-Look".
- Cards bekommen 3-px-Top-Border (Primary → Safety-Amber im Hover) als Eck-Stempel-Referenz.
- Section-Header H2 mit 56 × 4 px Safety-Amber-Unterstreichung als Mess-Signatur.
- Standardpalette in `style.css` jetzt deckungsgleich mit `theme.json`-Defaults (vorher: Orange `#f97316` vs. Amber `#b45309`).
- Stats-Block bekommt Top-Border-Akzent und schrumpft auf 320 px sauber (responsive Tests).
- Mobile Menu (768 px): Hauptnavigation wird jetzt in dunkler Header-Farbe ausgeklappt statt heller Karten-BG – kontrastiert besser zur Sticky-Header-Optik.

**Accessibility**
- `:focus-visible` Outline + Offset bleibt; zusätzlich `.bb-focus-shadow` Utility für Form-Inputs (Search).
- `prefers-reduced-motion: reduce` Guard für Karten-Entry-Animation in `style.css`; bereits in `js/navigation.js` für IntersectionObserver vorhanden.
- `scroll-behavior: smooth` wird unter `prefers-reduced-motion: reduce` auf `auto` zurückgesetzt.
- Skip-Link bekommt Safety-Amber Hintergrund + Großbuchstaben – bewusst auffällig.

**Hinweis:** Theme enthält keine eigenen SQL-Statements (alle DB-Zugriffe via `\CMS\Services\*`); SQL-Härtungs-Audit daher nicht erforderlich.

## 3.0.0 – 2026-04-30

- Erstes Modernisierungs-Pass auf 365CMS v3.x.x: `cms_init`-Menüregistrierung,
  Font-Mapping-Helper, Reduced-Motion-Guard in Navigation, ARIA-Sync für Search-Panel.

## 1.0.0 – 2026-02-21

- Erstveröffentlichung des Bau- & Handwerk-Themes.
