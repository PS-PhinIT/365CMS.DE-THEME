# Kontor – Business-Theme für 365CMS

**Version:** 2.8.0
**Ziel:** 365CMS 4.0.0 – 4.6.0 · PHP 8.4.1+
**Slug:** `kontor`
**Kategorie:** Business / Unternehmenswebsite

Seriöses, modernes Theme für Mittelständler, Kanzleien, Steuerbüros, Beratungen,
Agenturen und Dienstleister. Tannengrün als Markenanker, Mint als Akzent und warme
Sand-Flächen sorgen für Vertrauen ohne Konzern-Kälte. Die komplette Startseite ist
über den Customizer pflegbar – ganz ohne Seitenbaukasten.

## Startseite

`Hero → Kundenleiste → Leistungen → Über uns → Kennzahlen → Ablauf → Referenz → FAQ → Aktuelles → Kontakt-Band`

Jede Sektion lässt sich einzeln ein- oder ausblenden. Wörter in `*Sternchen*` werden in
Überschriften farbig hervorgehoben (z. B. „Wir machen Ihr Unternehmen *zukunftssicher*.“).

## Templates

| Datei | Zweck |
| --- | --- |
| `home.php` | Startseite mit allen Sektionen |
| `page.php` | Unterseite mit Seitenkopf und Kontaktkarte (Impressum/Datenschutz ohne Seitenleiste) |
| `blog.php` | „Aktuelles“: Blog, Kategorien, Schlagwörter, Autor:innen, Übersichten |
| `category.php`, `tag.php`, `author.php` | nutzen `blog.php` |
| `blog-single.php` | Beitrag mit Seitenleiste, Teilen-Links und verwandten Beiträgen |
| `search.php` | Suche mit Leistungs-Vorschlägen |
| `404.php` | Nicht gefunden im Hero-Stil |
| `error.php` | Fehlerseite aller Status außer 404 (Router-Vertrag 4.0.0, eigenständig für Wartung/Fatal-Handler) |
| `contact.php` | Kontaktseite mit Core-Formular und den Kontaktdaten aus `kt_contact` |
| `knowledgebase/*.php`, `newsletter/*.php` | Core-Views der Module im Kontor-Rahmen (gemeinsame Overrides) |
| `index.php` | Fallback (z. B. `/autoren`, `/sitemap`) |

## Menüpositionen

| Slug | Verwendung |
| --- | --- |
| `primary` | Hauptnavigation (Fallback: Start, Leistungen, Über uns, Aktuelles, Kontakt) |
| `footer-nav` | Footer-Spalte „Unternehmen“ |
| `footer-services` | Footer-Spalte „Leistungen“ (Fallback: Titel der Leistungen) |
| `footer-legal` | Rechtliche Links |

## Customizer

Der Theme-Editor (`/admin/theme-editor`) ist in allen Public Themes gleich aufgebaut: links ein kurzes Menü mit den Bereichen Design, Website, Inhalte und Technik, darüber Reiter oder eine Auswahlliste. Deutsch und Englisch lassen sich getrennt pflegen, dazu kommen Vorschau ohne Speichern, Farbpaletten, Verlauf mit „Rückgängig“ sowie Export und Import. Felder stehen in `theme.json` (`customization`), ihre Anordnung in `admin/customizer-schema.php`. Zusätzlich zu den Gruppen unten gibt es `content` (Links, Bilder, Zitate, Code, Tabellen), `texts` (Texte von Übersichten, Suche und Fehlerseite), `posts` (Angaben zum Beitrag, Beitragskarten, Boxen unter dem Text, Ziele zum Teilen), `pages` (Angaben auf Seiten) und `home` (Reihenfolge der Startseite). Regeln: [Richtlinie](../DOC/THEME-EDITOR-RICHTLINIE.md).

| Gruppe | Inhalt |
| --- | --- |
| `colors` | Anker, Primär-/Hover-Farbe, Akzent, Text, Flächen, Linien |
| `typography` | Überschrift-/Fließtextschrift, Grundgröße |
| `layout` | Seitenbreite, Eckenradius, Kontaktkarte in Seitenleisten |
| `header` | Logo, fixierter Header, Kontaktleiste, Header-Button |
| `kt_hero` | Hero-Texte, Buttons, Bild, Vertrauenspunkte, Bewertungs-Plakette |
| `kt_trust` | Kundenleiste |
| `kt_services` | Überschrift, Einleitung, bis zu sechs Leistungen (Titel, Text, Symbol, Link) |
| `kt_about` | Über uns: Texte, Stichpunkte, Bild, Link |
| `kt_stats` | Vier Kennzahlen |
| `kt_process` | Vier Ablaufschritte |
| `kt_testimonial` | Zitat, Name, Funktion |
| `kt_faq` | Bis zu fünf Fragen und Antworten |
| `kt_news` | Aktuelles: Überschrift, Anzahl |
| `kt_cta` | Kontakt-Band |
| `kt_contact` | Firmenname, Anschrift, Telefon, E-Mail, Öffnungszeiten, Social-Links |
| `footer` | Kurzbeschreibung, Copyright |
| `advanced` | Eigenes CSS (wird gefiltert) |

## 365CMS-4.x-Vertrag

- Header/Footer über `ThemeManager::render()`, gegen Doppel-Einbindung geschützt; `header.php` öffnet `<main id="main-content">` (`THEME_V4_HEADER_HAS_MAIN`, `THEME_V4_MAIN_ID`).
- `includes/cms-v4-compat.php` und `css/cms-v4.css` – gemeinsame 4.x-Schicht aller Public Themes (Fehlerseiten-Vertrag, `main_nav`, Standardlinks, OptionStore, SEO/Vorschau, Fokus-Punkt, Memberbereich, Token-Brücke `--tv4-*` zu den Core-Modulen). Die Token-Brücke steht am Ende von `style.css`.
- `contact.php`, `knowledgebase/*.php`, `newsletter/*.php` – Core-Formular bzw. Core-Views im Kontor-Rahmen; Kontaktdaten aus `kt_contact`.
- `cms_csp_runtime_tags(true)` als erstes Script (Theme-Script mit `defer`), CSP-Nonce für Inline-Styles, keine Inline-Handler, keine HTML-Sinks.
- Kopfbereich über `theme_v4_head_tags()` (Core-SEO); Vorschau-Links und Entwürfe mit `noindex, nofollow`, ohne JSON-LD und mit Hinweisleiste. Der Titel berücksichtigt `$title` der Core-Module und läuft über `page_title`.
- Desktop- und Mobilnavigation mit Core-Hook `main_nav`; Fallback-Menüs und Buttons verlinken nur vorhandene Ziele, leere Footer-Spalten entfallen.
- Memberbereich: keine Frontend-Assets, nur die Kontor-Palette über `member_head`.
- `before_footer`/`body_end` im Footer, `body_start` nach `<body>`.
- Beitragslinks über `PermalinkService`, Archivlinks über `cms_get_archive_url()`.
- Keine Google Fonts: Die Schriften kommen über `local_font_slugs` aus der Core-Schriftverwaltung (`manrope` …), sonst greift der System-Fallback.

## Barrierearmut

Skip-Link, sichtbarer Fokus (hell: Tannengrün-Tinte, dunkel: Weiß), `aria-current`, beschriftete Icon-Buttons, FAQ mit nativen
`details`/`summary`, reduzierte Bewegung, `forced-colors` und Druckansicht.
