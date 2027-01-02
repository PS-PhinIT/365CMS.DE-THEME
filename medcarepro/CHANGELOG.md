# MedCare Pro – Changelog

## 2.9.0 - 2027-01-02

- **Breite:** Seiten, Beiträge und Fehlerseiten, auch „Cookies und Dienste“ und die Upload-Seite, sind so breit wie die Breite aus dem Theme-Editor. Bisher hatte der Inhalt eine eigene, schmalere Breite. Eine Seitenleiste bleibt bestehen.
- **Theme-Editor:** Neue Einstellung „Inhalt von Seiten, Beiträgen und Fehlerseiten“ bei den Breiten. „Schmalere Textspalte“ stellt die bisherige Spalte wieder her.

## 2.8.0 - 2027-01-02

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

## 2.7.0 - 2027-01-01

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

## 2.6.0 - 2027-01-01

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

## 2.5.1 - 2026-12-28

- Autor ist jetzt PHINIT.DE, Autoren- und Projektadressen verweisen auf phinit.de und 365cms.de. Keine Änderung an Funktionen.

## 2.5.0 - 2026-12-28

### Audit 365CMS 4.3.8 (Befunde: `DOC/audit/THEMES-V4.3.8-2026-12-28.md`)

- Getestet mit 365CMS 4.3.8 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Bezahlte Beiträge** (365CMS ab 4.3.5) tragen jetzt das im Beitrag gewählte Etikett („Anzeige“, „Werbung“ oder „Gesponsert“) über dem Titel und in allen Listen, dazu den Hinweis des Cores vor dem Text. Vorher zeigte das Theme die Kennzeichnung nicht an.
- Kommentare: Ab 50 Kommentaren wird geblättert (365CMS ab 4.3.6), Links aus Benachrichtigungen führen zum richtigen Kommentar.
- „Titel ausblenden“ an Seiten wirkt; die Überschrift bleibt für Screenreader erhalten.
- Suchlinks auf englischen Seiten führen zur englischen Suche.
- `/autoren` und `/sitemap` haben eigene Vorlagen (`authors.php`, `sitemap.php`), wie es der Theme-Vertrag des Cores verlangt.
- Die erfundenen Zahlen im Hero (1.500+, 40+) tragen den Zusatz „Beispiel“, bis eigene Werte eingetragen sind; leere entfallen.
- Der Abschnitt „Warum MedCare Pro?“ verspricht geprüfte Arztprofile und verifizierte Bewertungen. Er ist als „Beispiel“ gekennzeichnet, bis der Betrieb die Aussagen im Theme-Editor bestätigt, oder lässt sich ausblenden.

#### Sicherheit und Datenschutz

- Die Kontaktseite zeigt nie mehr die E-Mail-Adresse des Administrators. Diese Adresse dient auch der Anmeldung.

#### Hinweise zum Update

- Fehlende Kontaktangaben im Theme kommen aus *Einstellungen › Allgemein › Kontaktangaben*. Sind auch dort keine gepflegt, entfällt die Kontaktspalte.
- Wer sich auf die Administrator-Adresse verlassen hat, trägt eine Kontaktadresse ein.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` und `css/cms-v4.css` 1.5.0, in allen öffentlichen Themes gleich.

## 2.4.0 - 2026-12-27

### Behoben

- **Kein Umspringen mehr:** Großschrift und Hochkontrast gelten schon vor dem ersten Rendern. Vorher setzte erst das Script am Seitenende die Darstellung.
- **Hochkontrast vollständig:** Er überschreibt jetzt alle Theme-Farben samt Kopf- und Fußzeile, Fachbereichen und eigenen Farben aus dem Theme-Editor. Texte der Theme-Seiten erreichen mindestens 7:1. Vorher blieben unter anderem Fußzeile, Bildunterschriften und selbst gewählte Farben unverändert.
- Ist ein Schalter im Theme-Editor ausgeblendet, gilt eine früher gespeicherte Wahl nicht mehr. Sie ließ sich vorher nicht zurücknehmen.

### Hinweis für eigenes CSS

- Die Klassen `mc-large-text` und `mc-high-contrast` stehen jetzt am `<html>`. Am `<body>` werden sie weiterhin zusätzlich gesetzt.

### Kompatibilität

- Getestet mit 365CMS 4.3.2 (`tested_up_to`).

## 2.3.0 - 2026-12-22

### Neu

- **Kommentare unter Beiträgen:** freigegebene Kommentare und Formular, standardmäßig aus. Einschalten unter *Design › Theme-Editor › Beiträge*. Kommentare müssen außerdem unter *Einstellungen › Allgemein* und am Beitrag erlaubt sein. Spamschutz und Freigabe übernimmt der Core; neue Kommentare erscheinen erst nach Prüfung.
- Gemeinsame Schicht 1.4.0 (in allen öffentlichen Themes gleich): `theme_v4_comments()`, `theme_v4_flag()`.

## 2.2.0 - 2026-12-22

### Audit 365CMS 4.3.1 (Befunde: `DOC/audit/THEMES-V4.3.x-2026-12-22.md`)

- Getestet mit 365CMS 4.3.1 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.

#### Behoben

- **Theme-Editor:** Unter *Design › Theme-Editor* erscheinen jetzt alle 79 Einstellungen des Themes. Bisher fehlte `admin/customizer.php`, der Core zeigte nur einen Hinweis und die Einstellungen aus `theme.json` waren nicht erreichbar.
- **Listen:** `/autoren` und `/sitemap` zeigen Autor:innen und Seitenübersicht (vorher leere Beitragsliste). Kategorie- und Schlagwortübersichten zeigen ihre Einträge. Browsertitel nennen Kategorie, Schlagwort, Autor:in, Suchbegriff und Seitenzahl; Fehlerseiten heißen „Seite nicht gefunden“.
- **Adressen:** Beitrags-, Archiv- und Autorenlinks kommen aus den Permalink-Einstellungen des Cores statt aus festen Pfaden. Auf englischen Seiten führen sie nach `/en/…`, Titel und Auszüge erscheinen auf Englisch, sofern gepflegt. Hat eine Kategorie keine englischen Beiträge, führt der Link auf das deutsche Archiv (vorher 404).
- **Anmelden und Registrieren:** Links folgen dem in den Login-Einstellungen gewählten Adressmodus. Ist die Registrierung abgeschaltet, erscheinen keine Registrierungslinks mehr.
- **Suche:** Treffer aus allen Inhaltsarten verlinken auf ihre richtige Adresse und tragen eine Bezeichnung. Hinweise des Cores (Suchbegriff zu kurz, Limit) werden angezeigt.
- Footer-Menüs `footer-nav` und `footer-legal` werden ausgegeben.
- Inhalte sind auch ohne JavaScript sichtbar; Formulare und Artikel werden nicht mehr eingeblendet.
- Filter „GKV/PKV“ ohne Wirkung sind jetzt einfache Kennzeichen.
- Kopfzeile auf dem Handy: Der Menüschalter lag bei 360 px außerhalb des Bildes.

#### Sicherheit und Datenschutz

- Registrierung mit Captcha-Feld, wenn es in den Login-Einstellungen aktiv ist; ohne dieses Feld wäre die Registrierung nicht möglich gewesen.
- Eigener Hinweistext bei abgeschalteter Registrierung wird angezeigt.

#### Entfernt

- Einstellungen ohne Wirkung: `layout.content_padding`, `layout.enable_accessibility_toolbar`, `medical_hero.hero_appointment_cta`, `medical_hero.hero_search_cta`, `medical_content.emergency_info_title`, `dsgvo_medical.enable_medical_dsgvo_mode`, `dsgvo_medical.cookie_banner_text`, `dsgvo_medical.disable_social_sharing`, `accessibility.enable_read_aloud_hint`.

#### Hinweise zum Update

- Der entfernte „DSGVO-Modus“ hatte keine Wirkung. Cookie-Hinweise steuert das Cookie-Modul des Cores.

#### Gemeinsame Schicht

- `includes/cms-v4-compat.php`, `includes/cms-v4-content.php` (neu) und `css/cms-v4.css` 1.3.0, in allen öffentlichen Themes gleich.

## 2.1.1 - 2026-12-13

### Kompatibilität mit 365CMS 4.2.24

- Getestet mit 365CMS 4.2.24 (`tested_up_to`). Voraussetzungen unverändert: 365CMS 4.0.0 und PHP 8.4.1.
- **Zeitleiste und Vorfallsanzeige:** Die Editor.js-Blöcke aus 365CMS 4.2.21 (`timeline`) und 4.2.23 (`incidents`) lesen eigene Farbvariablen. Ohne Anbindung erschienen sie in den Standardfarben des Cores (blauer Akzent, weiße Karten). Sie übernehmen jetzt Primärfarbe, Linkfarbe, Text-, Rahmen- und Flächenfarben sowie den Radius des Themes. Eine im Block fest gewählte Farbe (blau, grün, violett, rot, grau) bleibt erhalten.
- **Kontrast:** Die Schriftfarben der Schweregrade (kritisch bis Info) und der fest gewählten Zeitleisten-Farben entstehen aus Signalfarbe und Textfarbe des Themes. Auf der Kartenfläche liegt der Kontrast bei mindestens 5:1.
- Gemeinsame Integrationsstile `css/cms-v4.css` 1.2.0 (in allen öffentlichen Themes gleich).

## 2.1.0 - 2026-11-18

### Audit 365CMS 4.2.0 (Plan und Befunde: `DOC/audit/v4.2.0/medcarepro.md`)

#### Sicherheit
- `mc_safe_url()` (Menüs, Suche, Arztkarte) lehnt `/\host` ab: Ein Menüeintrag `/\evil.example` wurde als lokaler Pfad ausgegeben, Browser lesen ihn als `//evil.example` (fremde Adresse).
- `login.php`: Das Weiterleitungsziel nach dem Login verwirft auch Backslash- und Steuerzeichen-Adressen (der Core prüft zusätzlich).
- Suche: `?q[]=…` und `?page[]=…` (Arrays) führten zu „Array to string conversion“ und dem Suchbegriff „Array“; der Suchbegriff des Cores hat Vorrang.
- Arztkarte: Die Fachgebietsklasse entsteht über `theme_v4_slug()` (vorher konnten Leerzeichen weitere Klassen einschleusen).

#### Fehler
- Registrierung: `minlength="8"` und der Hinweis „Mindestens 8 Zeichen“ widersprachen der Passwort-Richtlinie des Cores (Standard 12 Zeichen, Einstellungen → Sicherheit); gültig wirkende Passwörter wurden serverseitig abgelehnt. Mindestlänge und Hinweis kommen jetzt aus `PasswordPolicyService`.
- Arztkarte: „Termin buchen“ erscheint nur, wenn `/termin` existiert.
- `declare(strict_types=1)` in allen Vorlagen (8 Dateien ergänzt).

#### 365CMS 4.2.0
- Gemeinsame Schicht **Kit 1.1.0** (`includes/cms-v4-compat.php`, `css/cms-v4.css`): Modulprüfung, Community-Helfer (nur bei aktivem Modul und vorhandenen Core-Vorlagen), `theme_v4_user_can()` (Rolle `moderator` ohne Admin-Zugang), `theme_v4_slug()`, Token-Brücke `--community-*`; Härtungen bei Backslash-Adressen und Unterverzeichnis-Erkennung.
- Fußzeile „Für Patienten“: Eintrag „Patienten-Community“, sobald das Modul aktiv ist.
- WCAG 2.2 (2.4.11): `scroll-padding-top` hält fokussierte Elemente unter dem festen Header sichtbar.
- `tested_up_to` 4.2.0; `requires_cms` bleibt 4.0.0.

## 2.0.0 – 2026-11-15

### Kompatibilität mit 365CMS 4.0.0 und 4.1.0

Setzt 365CMS 4.0.0 und PHP 8.4.1 voraus (`requires_cms`, `tested_up_to: 4.1.0`, `requires_php`).

#### Core-Verträge 4.0.0
- `error.php` wertet `$error_code` (Fallback `$errorCode`), `$error_title`, `$error_message`, `$error_standalone` und `$error_retry_after` aus; 403/429/503 behalten ihren Status. Die Vorlage ruft `get_header()`/`get_footer()` nicht mehr selbst auf (doppelter Seitenrahmen) und lädt im Fatal-Handler nur noch `includes/cms-v4-compat.php` statt `functions.php`. Eigenständig: vollständiges Dokument mit `style.css` und `css/cms-v4.css`.
- Hauptnavigation löst den Core-Hook `main_nav` aus (eine responsive Navigation → einmal Kontext `desktop`); Menüeinträge zeigen `title`, aktive Einträge tragen `aria-current="page"`.
- `ThemeManager::registerMenuLocation()` auf `init`/`cms_init` entfernt; Menü-Positionen nur über `register_menu_locations`.
- `theme_use_local_fonts()` über den `OptionStore` statt per SQL; Theme-URL über den Theme-Ordner.
- Login/Registrierung (Legacy-Modus): Formulare posten an den Core, der ausschließlich `\CMS\Auth::instance()->login()`/`register()` nutzt und neutrale Meldungen liefert. Neu: Feld `redirect`, Vorbelegung aus `auth_form_old` (nie Passwörter), Login per E-Mail oder Benutzername, Registrierungslinks/-formular nur bei aktivierter Registrierung, Hinweise zur Benutzernamen- und Passwort-Richtlinie, Umschalter Patient/Arzt mit `aria-current` statt Tab-Rollen.
- Logout als CSRF-geschütztes POST-Formular (`theme_v4_logout_form()`) im Header und im Mobilmenü.

#### Vorlagen und Core-Module
- Neu: `contact.php` (Core-Formular, Praxiskontakt aus dem Customizer-Bereich „Kontakt“, Telefon-Fallback Termin-Telefon, Notrufnummer).
- Neu: `knowledgebase/*.php`, `newsletter/*.php`, `includes/cms-v4-compat.php`, `css/cms-v4.css`; Token-Brücke `--tv4-*` (auch für `body.mc-high-contrast`) und Rahmen `.theme-v4-module` in `style.css`.
- Footer, 404, Startseite und Beitragsseite verlinken `/aerzte`, `/termin`, `/fachgebiete`, `/fachgebiet/…`, `/pricing` und Rechtsseiten nur, wenn Route bzw. veröffentlichte Seite existieren; leere Spalten entfallen; Hero-Suche fällt ohne Arztsuche auf `/search` zurück. Neu im Footer: Ratgeber, Newsletter, Kontakt.
- Blog-Pagination auf dem aktuellen Pfad statt immer `/blog`; Datumsangaben ohne TypeError bei ungültigen Werten, `datetime` im ISO-Format.
- Logo nur als lokale URL, Fallback `site_logo`, mit `width`/`height`; Favicon aus `site_favicon`.

#### 4.1.0
- Memberbereich und Newsletter-Widget in der MedCare-Palette über `member_head`; Stylesheet, Customizer-Variablen und Script werden in der Member-Shell nicht geladen.
- `login_page.colors` in `theme.json`; Login-Showcase in `login.php`/`register.php` über `CmsAuthPageService::renderShowcase(…, 'legacy')`.
- Beitrags- und Kartenbilder mit Fokus-Punkt; Vorschau-Links mit `noindex`, ohne JSON-LD, Hinweisleiste.

#### Sicherheit, Datenschutz, Performance
- Keine Google-Fonts-Requests mehr; Font-Stacks enden auf System-Schriften. Die Font-Stacks werden nicht mehr HTML-escaped (`&quot;` im `<style>` machte `--mc-font-*` ungültig).
- Core-SEO über `theme_v4_head_tags()`; entfernt: site-weite Description, `og:url` = Startseite, `robots: index,follow`. Dokumenttitel nach Seite/Modul.
- `cms_csp_runtime_tags(true)` direkt nach `<meta charset>`; Script weiter `defer`, Stylesheet-`preload` entfällt.
- Customizer-Werte im CSS validiert (Farben, geklemmte Zahlen, Auswahlwerte); Copyright-Text escaped (Entities bleiben). URLs aus Menü, Suche und Arztkarte über `mc_safe_url()`.
- Beitragsbild als LCP mit `fetchpriority="high"`, Karten-/Avatarbilder `loading="lazy"` mit `width`/`height`.

#### Barrierefreiheit
- `theme.json`-Standardfarben entsprechen jetzt der Teal-Palette des Stylesheets. Bisher galten die alten Sky-Blau-Werte (Primär `#0ea5e9` mit weißer Schrift 2,8:1, Akzent `#10b981` 2,5:1, Warnung `#f59e0b` 2,2:1, Muted auf Hintergrund 4,5:1 knapp darunter). Akzent `#047857` (5,5:1 mit weißer Schrift, bisher im CSS `#0f9d6a` 3,5:1).
- Fokusrahmen auf dunklen Flächen (Hero, CTA, Footer, Notfallbanner) hellgelb statt Teal (1,9:1 → 11,7:1).
- Desktop-Hauptnavigation nicht mehr per `aria-hidden="true"` vor Screenreadern versteckt; Mobilmenü fokussiert den ersten Eintrag und gibt den Fokus zurück; Kontolinks im Mobilmenü (die Header-Buttons sind mobil ausgeblendet).
- Footer-Überschriften `h2` statt `h3`, Notfallhinweise als `note` statt `alert` bei jedem Seitenaufruf, `html lang` nach Inhaltssprache.
- `supports` ohne `dark-mode`: Das Theme hat keinen Dark Mode (nur einen Hochkontrast-Schalter).

## 1.1.0 – 2026-09-26

### Kompatibilität mit 365CMS 3.4.00 (CSP, Trusted Types, Layout-Hooks)

- Kein doppelter Seitenrahmen mehr: Templates binden `header.php`/`footer.php` nicht mehr selbst ein – der Core rendert beide in `ThemeManager::render()`. `header.php`/`footer.php` sind zusätzlich gegen Doppel-Einbindung geschützt.
- `header.php` lädt die CSP-Runtime des Cores (`cms_csp_runtime_tags()`: DOMPurify + Trusted-Types-Policy) als erstes Script.
- Customizer-CSS (`<style id="…-custom-vars">`) trägt den CSP-Nonce (`theme_csp_nonce_attr()`); die Produktiv-CSP hatte den Block bisher verworfen, Farben/Typografie/Layout aus dem Customizer blieben wirkungslos.
- `footer.php` löst `body_end` vor `</body>` aus (Core-Cookie-Consent, Web-Vitals, PhotoSwipe). Das Navigations-Script wird nur noch einmal geladen (bisher doppelt über `before_footer`, wodurch Toggles sofort wieder schlossen).
- Google Fonts werden nicht mehr geladen, wenn im Core „Schriften lokal einbinden“ (`privacy_use_local_fonts`) aktiv ist (DSGVO).
- `error.php` lädt die Theme-Helfer nach, wenn der Fatal-Handler (`index.php`) die Datei direkt einbindet.
- Manifest: `requires_cms`/`min_cms_version` 3.4.00, `tested_up_to` 3.4.00.

## 1.0.3 – 2026-05-19 Nachtrag

### Abschlussdokumentation v3/PHP 8.4

- `README.md`, `CHANGELOG.md`, `functions.php`, Templates, `partials/doctor-card.php`, `style.css`, `theme.json`, `update.json` und `js/navigation.js` sind als finaler Healthcare-Re-Audit-Stand dokumentiert.
- Nachgetragen sind die Detailänderungen an Arztkarte, Blog-/Such-/Login-/Register-Templates, Notfallbanner, Search-/Mobile-Drawer-A11y, Font-Size-/Kontrast-Toggles und vollständigem Customizer-Mapping.
- Der Update-Feed trägt das Nachtragsdatum vom 19.05.2026, ohne die Version `1.0.3` erneut zu erhöhen.

## 1.0.3 – 2026-05-18

### Re-Audit und medizinische Trust-Identität

- Klinik-Anker-Teal (`#0e5b6b` / `#082f38`) ersetzt generisches SaaS-Sky-Blue; medizinisches Rot (`#b91c1c`) bleibt ausschließlich Notfall- und Warnzuständen vorbehalten.
- Spezialgebiet-Badges besitzen eigene, WCAG-AA-geprüfte Vordergrund-/Hintergrund-Paare.
- `enqueueStyles()` und `enqueueScripts()` liefern versionierte Assets mit Preload/defer; hartcodierte Stylesheet-Links wurden entfernt.
- Customizer-Verkabelung für Header, Footer, Buttons, Layout, Typografie, Accessibility und Spezialgebiet-Farben vollständig nachgezogen.
- Google-Fonts-URL lädt nur tatsächlich gewählte Familien; bei System-Stacks entfällt der externe Request.
- Inline-Styles und Inline-`<style>`-Hacks wurden durch semantische CSS-Klassen und Body-Klassen ersetzt.
- Mobile-Menü und Suchpanel nutzen `aria-controls`, `aria-hidden`, Escape-/Outside-Click-Close und Focus-Restore.
- `mc_tel_sanitize()`, `mc_safe_headline()`, `mc_href()`, `mc_body_class()` und weitere Helper sichern URL-, Headline-, Telefon- und Body-Class-Ausgaben ab.
- `theme.json`, `style.css`, `update.json` und `MEDCAREPRO_THEME_VERSION` sind auf `1.0.3` synchronisiert.

## 1.0.2 – 2026-05-17

- v3-Kompatibilität: Menü-Registrierung zusätzlich über `cms_init` abgesichert.
- Customizer-Key-Mapping in `functions.php` auf die tatsächlichen `theme.json`-Keys korrigiert.
- Google-Fonts-URL, Header-/CTA-Links und Suchpanel-ARIA nachgezogen.
- Sichtbare `:focus-visible`-States und Reduced-Motion-Fallbacks ergänzt.

## 1.0.1 – 2026-03-01

- Helper-Funktionen implementiert, optionaler Notfall-Banner, vier-spaltiger Footer und zusätzliche Healthcare-Templates ergänzt.

## 1.0.0 – 2026-02-21

- Erstveröffentlichung: Healthcare- und Praxis-Theme.
