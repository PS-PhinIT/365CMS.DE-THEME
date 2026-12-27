# Public Themes: Audit gegen 365CMS 4.3.x (Prüfung 2026-12-22)

Geprüft wurden alle 13 Themes dieses Repositorys gegen den Core-Stand 4.3.1 (`PS-PhinIT/365CMS.DE`). Anders als bei den früheren Audits lief jedes Theme in einer eigenen vollständigen 365CMS-Installation mit Datenbank, Core-Routing, CSP-Headern und Beispielinhalten. Die Befunde sind behoben, soweit unten nicht als offen aufgeführt.

## Ergebnis in Kürze

- **Sicherheit:** Keine ausnutzbare Lücke gefunden. Bösartige Inhalte, Einstellungen und Menüs brechen in keinem Theme aus.
- **Schwerster Befund:** In sieben Themes waren die Einstellungen im Backend nicht erreichbar. Der Core lädt für *Design › Theme-Editor* die Datei `admin/customizer.php` des Themes. Sie fehlte in academy365, buildbase, business, logilink, medcarepro, personalflow und technexus. 502 in `theme.json` beschriebene Felder ließen sich dadurch nicht ändern. Behoben.
- **Handy:** In PTC, medcarepro, personalflow und technexus lag der Menüschalter bei 360 px Breite außerhalb des Bildes oder die Kopfzeile überlagerte sich. Behoben.
- **Listen und Links:** Autorenübersicht und Seitenübersicht waren leer, Browsertitel fehlten, englische Listen führten auf deutsche oder nicht vorhandene Seiten. Behoben.
- **Geschwindigkeit:** Je Startseite bis zu 15 Datenbankabfragen weniger.

## Versionen

| Theme | Version | Abfragen Startseite | Abfragen Beitrag | Befundarten Browserprüfung |
|---|---|---|---|---|
| PTC | 4.1.1 → 4.2.0 | 13 → 12 | 19 → 18 | 7 → 1 |
| academy365 | 4.1.2 → 4.2.0 | 12 → 12 | 17 → 17 | 17 → 1 |
| buildbase | 4.1.2 → 4.2.0 | 12 → 12 | 17 → 17 | 11 → 1 |
| business | 4.1.2 → 4.2.0 | 12 → 12 | 17 → 17 | 5 → 1 |
| feder | 2.1.2 → 2.2.0 | 16 → 15 | 20 → 20 | hell 8 → 1, dunkel 12 → 1 |
| kompass | 2.1.1 → 2.2.0 | 18 → 14 | 20 → 18 | 4 → 1 |
| kontor | 2.1.1 → 2.2.0 | 15 → 13 | 21 → 19 | 7 → 1 |
| logilink | 2.1.1 → 2.2.0 | 14 → 12 | 19 → 17 | 12 → 1 |
| medcarepro | 2.1.1 → 2.2.0 | 27 → 12 | 24 → 17 | 13 → 1 |
| newspaper (`cms-newspaper`) | 2.1.1 → 2.2.0 | 19 → 13 | 21 → 17 | 4 → 1 |
| personalflow | 2.1.1 → 2.2.0 | 22 → 12 | 21 → 17 | 14 → 1 |
| rundschau | 2.1.1 → 2.2.0 | 23 → 22 | 24 → 23 | 13 → 1 |
| technexus | 2.1.1 → 2.2.0 | 17 → 14 | 20 → 17 | hell 16 → 1, dunkel 21 → 1 |

Zum Vergleich: `cms-default` braucht für die Startseite 21 Abfragen. Bei feder stieg die Suche von 21 auf 22 Abfragen. Der eine verbleibende Browserbefund stammt aus dem Core (siehe unten). `tested_up_to` ist 4.3.1, `requires_cms` bleibt 4.0.0, `requires_php` 8.4.1.

## Was geprüft wurde

| Prüfung | Umfang |
|---|---|
| Seitenlauf | 59 Seitenarten je Theme (Startseite, Listen, Beiträge, Seiten, Archive, Suche, Fehlerseiten, Forum, Wissensdatenbank, Downloads, Newsletter, Login, deutsch und englisch, Gast und angemeldet) und 644 interne Linkziele. Geprüft: Statuscode, PHP-Meldungen, eine `main`-Marke und eine `h1`, Titel, Canonical, doppelte IDs, Bezüge auf fehlende IDs, Bildmaße, Nonces, fremde Ressourcen, gefährliche Adressen, Entwürfe und geplante Beiträge |
| Bösartige Werte | Alle Einstellungen der Themes sowie Menüs, Titel, Namen und Slugs mit HTML, `javascript:`, `//host`, `/\host` und verschachteltem `</style>`; Parameter als Arrays und Extremwerte |
| Browser | Chromium, 38 Aufrufe je Theme (1280 und 360 px), axe-core mit WCAG 2.0 bis 2.2 A/AA und Best Practice, JavaScript- und CSP-Fehler, seitliches Scrollen, Layoutverschiebung. feder, technexus, rundschau und PTC zusätzlich mit dunkler Systemeinstellung |
| Bedienung | Menü und Suche bei 360 px öffnen, per Escape schließen; Kopfzeilen bei 320 bis 1280 px auf Überlagerung |
| Theme-Editor | Jeden Reiter in allen 13 Themes unverändert speichern: Die Startseite muss gleich bleiben. Danach Farbe ändern und Speichern ohne CSRF-Token versuchen |
| Anmeldung | Adressmodus „legacy“, Captcha bei der Registrierung, falsches Passwort, abgeschaltete Registrierung |
| Einstellungen | Jedes Feld aus `theme.json` auf Verwendung in PHP und CSS, jede CSS-Variable auf Verwendung |
| Core-Vertrag | `TESTS/theme-contract/run.php` des Cores, Renderlauf und Kit-Tests aus `v4.2.0/tools/`, `php -l`, `node --check`, JSON-Gültigkeit |

## Befunde und Umsetzung

### Sicherheit

| Befund | Themes | Umsetzung |
|---|---|---|
| Registrierung ohne Captcha-Feld. Ist das Captcha im Core eingeschaltet, scheitert jede Registrierung | PTC, medcarepro | Feld ergänzt, nur bei aktiver Einstellung |
| Kontaktseite fiel auf `ADMIN_EMAIL` zurück und veröffentlichte sie | kompass, kontor | Rückfall entfernt |
| Filter für eigene Head-Inhalte erkannte `<svg/onload=` nicht. Das Feld ist nur für Administratoren erreichbar | PTC | Muster erweitert |
| Jeder Aufruf startete eine Sitzung | newspaper | Sitzung nur bei vorhandener Meldung |

### Einstellungen und Variablen

| Befund | Themes | Umsetzung |
|---|---|---|
| `admin/customizer.php` fehlt, Theme-Editor zeigt keine Felder | academy365, buildbase, business, logilink, medcarepro, personalflow, technexus | Oberfläche der Schwester-Themes übernommen; sie erzeugt die Reiter aus `theme.json` |
| Auswahlfelder mit Zahlen als Schlüssel (`"600"`) boten die Beschriftung als Wert an, das Theme verwarf ihn | gemeinsame Vorlage in feder, kompass, kontor, rundschau (dort kein betroffenes Feld) und den sieben neuen Oberflächen | Liste und Zuordnung werden über `array_is_list()` unterschieden |
| Einstellungen ohne jede Wirkung | PTC, academy365, buildbase, business, logilink, medcarepro, personalflow, technexus | 54 Felder entfernt (Liste je Theme im CHANGELOG) |
| Header-Farben, Button-Maße, Linkfarben, Artikelbreite ohne Wirkung | PTC | Variablen in `style.css` angebunden, Standardwerte an das bisherige Aussehen angeglichen |
| Funktionen in `supports`, die es nicht gibt (Mega-Menü, Live-Karte, Vorher-Nachher-Vergleich, Portfolio) | technexus, logilink, buildbase | Einträge und Beschreibung im README entfernt |
| Erfundene Firmendaten als Standardwerte | kontor; Beispielfragen in kompass | Werte geleert, betroffene Abschnitte in kontor standardmäßig aus |

### Verweise, Listen, Sprache

- `/autoren` und `/sitemap` riefen die Beitragsliste ohne Beiträge auf. Alle Themes zeigen jetzt Autor:innen und Seitenübersicht.
- Listen, Archive und die Suche setzten Beitragsadressen fest aus `/blog/<slug>` zusammen. Bei eigener Permalink-Struktur entstanden Weiterleitungen oder 404. Adressen kommen jetzt vom Core.
- Englische Listen zeigten deutsche Titel und verlinkten deutsche Seiten. Kategorielinks auf `/en/` führten auf 404, wenn die Kategorie keine englischen Beiträge hat.
- Browsertitel von Listen, Suche, 404 und Folgeseiten bestanden nur aus dem Website-Namen.
- Bei abgeschalteter Registrierung blieben Registrierungslinks stehen.
- Footer-Menüs waren registriert, aber nie ausgegeben (academy365, medcarepro).

### Darstellung und Barrierefreiheit

- Kopfzeilen unter 400 px in PTC, medcarepro, personalflow und technexus. In technexus fehlte „Anmelden“ auf dem Handy ganz.
- Kontraste: academy365 (Textknöpfe und Paginierung 1,1:1, Seitenname 2,8:1), technexus dunkel (Zitate 1,1:1, Bildunterschriften 2,4:1, Fehlercode 2,7:1), feder dunkel (Felder der Wissensdatenbank 4,2:1).
- Seitliches Scrollen durch lange Wörter in feder, kompass, kontor und rundschau.
- medcarepro blendete Inhalte erst per JavaScript ein; ohne Skript blieben diese Abschnitte unsichtbar.
- Breite Codeblöcke sind in feder, kompass, kontor und rundschau per Tastatur scrollbar.
- Doppelte Nummerierung in den Prozessschritten von PTC und logilink.

### Geschwindigkeit

- Prüfungen auf vorhandene Seiten liefen je Link einzeln. Sie sind jetzt gebündelt (medcarepro: 27 auf 12 Abfragen).
- Wiederholte Listen- und Kategorieabfragen je Aufruf entfallen (kompass, kontor, rundschau).
- newspaper lädt das erste Bild der Startseite mit Vorrang.

## Kommentare (Nachtrag, Versionen 4.3.0 und 2.3.0)

Der Core speichert, prüft und moderiert Kommentare (`CommentService`, `/admin/comments`), bisher zeigte sie nur `cms-default`. `theme_v4_comments()` in `includes/cms-v4-content.php` (gemeinsame Schicht 1.4.0) gibt jetzt in allen 13 Themes freigegebene Kommentare und das Formular aus.

- **Standardmäßig aus.** Ein Update bringt keine öffentlichen Formulare auf bestehende Websites. Schalter: `blog.blog_single_show_comments` (PTC), `feder_article.show_comments` (feder), `rs_article.show_comments` (rundschau), sonst `article.show_comments`.
- Das Formular erscheint nur, wenn Kommentare auch global und am Beitrag erlaubt sind, und nie in der Vorschau.
- Gäste erhalten das signierte Token des Cores, der Aufruf startet keine Sitzung.
- Geprüft je Theme mit 19 Schritten: Schalter, Token, Lockfeld, Fehlermeldung mit erhaltenen Eingaben, Freigabe, Maskierung, angemeldete und anonyme Kommentare, englische Fassung, globale und einzelne Abschaltung. Dazu axe-core bei 1280 und 360 px ohne Befund.

## Nachtrag 2026-12-27: personalflow, logilink, medcarepro (2.4.0)

Beim erneuten Abgleich aller Protokolle blieben drei Punkte offen, die Besucher direkt bemerken. Sie sind behoben, geprüft mit 365CMS 4.3.2:

| Theme | Befund | Behebung |
|---|---|---|
| personalflow | Erfundene Kandidaten und Stellen waren weder gekennzeichnet noch abschaltbar. Die frühere Angabe in diesem Protokoll, sie seien abschaltbar, war falsch. | Kennzeichnung „Beispiel“, Schalter `hr_content.show_demo_content` |
| logilink | „Anfrage starten“ führte zur Registrierung, die Eingaben gingen verloren (seit 4.2.0 als Designskizze akzeptiert) | Übergabe an das Kontaktformular des Cores, Angaben stehen in Betreff und Nachricht |
| medcarepro | Großschrift und Hochkontrast griffen erst nach dem Laden (offen seit 4.0), der Hochkontrast ließ Fußzeile, Bildunterschriften und eigene Farben aus | Inline-Script im `<head>`, Klassen am `<html>`, alle Farbvariablen überschrieben |

Hochkontrast mit Großschrift: 28 Seiten bei 1280 und 360 px, mit Standardfarben und mit absichtlich blassen eigenen Farben. Texte der Theme-Seiten erreichen mindestens 7:1. Texte auf dem Farbverlauf im Hero kann axe-core nicht messen. Die Anmeldeseiten des Cores haben eine eigene Gestaltung und keinen Hochkontrast.

## Gemeinsame Schicht 1.3.0

`includes/cms-v4-content.php` ist neu und bündelt Permalinks, Sprachfassungen, Auszüge, Suchtreffer, Paginierung, Kategorien, Autor:innen und Seitenübersicht. `includes/cms-v4-compat.php` lädt die Datei. Beide und `css/cms-v4.css` sind in allen Themes byte-gleich. Vorher nutzten vier Themes Version 1.2.0 und neun Version 1.1.0 der PHP-Schicht.

## Offen

| Punkt | Themes | Warum nicht umgesetzt |
|---|---|---|
| Untermenüs werden flach ausgegeben | alle | Neue Funktion mit eigener Bedienung je Theme |
| Feste Oberflächentexte teils nur deutsch (z. B. Startseiten, Suche in der Kopfzeile, kompass, kontor, rundschau) | alle | Umfangreiche Übersetzung |
| Beispielinhalte standardmäßig an | academy365, logilink, personalflow | Als „Beispiel“ gekennzeichnet und im Theme-Editor abschaltbar (personalflow erst seit 2.4.0, siehe Nachtrag); ein neuer Standard würde bestehende Startseiten verändern |
| Hook `body_start` wird nicht ausgelöst | academy365, buildbase, business, logilink, medcarepro, newspaper, personalflow, technexus | Der Core hängt derzeit nichts daran |

### Im Core zu klären

- **Behoben in 365CMS 4.3.2.** Kommentare verlieren Zeilenumbrüche: `PublicRouter::requestString()` entfernt Steuerzeichen einschließlich `\n` ersatzlos. Aus „Zeile 1“ und „Zeile 2“ wird „Zeile 1Zeile 2“. Betrifft auch `cms-default`.
- Forum: `/forum` gibt Canonical doppelt aus, alle Forenseiten `robots` doppelt.
- Wissensdatenbank: `aside` liegt innerhalb von `main` (axe `landmark-complementary-is-top-level`). Das ist der eine verbleibende Browserbefund aller Themes.
- Autorenseiten lesen nur `page`, alle übrigen Listen `p`.
- `knowledgebase-tooltip.css` nutzt feste Farben, `hub-sites.css` enthält Variablen, die auf sich selbst verweisen.
- Bilder im Beitragstext können `fetchpriority="high"` zusätzlich zum Beitragsbild tragen.

## Einschränkungen

- Die Installationen liefen mit PHP 8.3.6; die Versionsprüfung des Cores (8.4.1) war dafür über den Vorlauf der Core-Tests angepasst.
- Ältere Core-Versionen (4.0 bis 4.2) wurden nicht erneut ausgeführt. Die Helfer prüfen vor jedem Aufruf neuer Core-Funktionen, ob es sie gibt.
- Kontraste gelten für die Standardfarben. Safari und Firefox wurden nicht geprüft.
- Antwortzeiten sind nicht verglichen, weil die Testumgebung zwischen den Läufen schwankte. Verglichen ist die Zahl der Abfragen.
