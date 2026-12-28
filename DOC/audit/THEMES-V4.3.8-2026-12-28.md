# Audit der öffentlichen Themes gegen 365CMS 4.3.8

Stand: 2026-12-28 · Themes: 13 · Vorgänger: [THEMES-V4.3.x-2026-12-22.md](THEMES-V4.3.x-2026-12-22.md)

## Ergebnis

Keine ausnutzbare Sicherheitslücke gefunden (XSS, SQL-Injection, CSRF, offene Weiterleitung, Zugriff auf Entwürfe). Zwei Punkte zum Datenschutz sind behoben: Elf Themes zeigten ohne eigene Kontaktadresse die E-Mail-Adresse des Administrators, drei Themes ohne Autorennamen den Anmeldenamen.

Der größte Fehler: Kein Theme zeigte die Kennzeichnung bezahlter Beiträge an, die 365CMS seit 4.3.5 anbietet. Wer einen Beitrag im Admin als Anzeige markierte, veröffentlichte ihn ohne sichtbaren Hinweis.

| Versionen | Themes |
|---|---|
| 4.4.0 | PTC, academy365, buildbase, business |
| 2.4.0 | feder, kompass, kontor, newspaper, rundschau, technexus |
| 2.5.0 | logilink, medcarepro, personalflow |

## Prüfumfang

- Vollständige Durchsicht aller PHP-, JS- und CSS-Dateien auf Ein- und Ausgaben, Abfragen, Rechte, Token und Adressen.
- Vier laufende Installationen von 365CMS 4.3.8 mit 120 Beiträgen, allen sechs öffentlichen Plugins und jedem Theme als aktivem Theme: je Theme rund 65 Adressen (auch mit Schadeingaben, Arrays und ungültigen Seitenzahlen) und rund 210 interne Links.
- Gezielte Prüfungen: bezahlter Beitrag, nur englischer Beitrag, mehr als 18 Kategorien, mehr als 50 Kommentare, ausgeblendeter Seitentitel, Kontaktseite mit und ohne Angaben, englische Suche.
- Chromium bei 1280 px (hell) und 390 px (Dunkelmodus): Konsolenfehler, seitliches Scrollen, Kontrast der neuen Elemente auf Startseite, Beitrag, Liste und Kontaktseite.
- Theme-Vertrag des Cores (`TESTS/theme-contract/run.php`): vorher 30 Verstöße, jetzt keiner.
- `php -l`, `node --check` und JSON-Prüfung über alle Dateien.

## Behobene Befunde

| Befund | Themes | Behebung |
|---|---|---|
| Kennzeichnung bezahlter Beiträge fehlte | alle | `theme_v4_sponsored()`: Etikett über dem Titel und in allen Listen, Hinweis vor dem Text; eigene Abfragen laden die nötige Spalte |
| Kontaktseite zeigte `ADMIN_EMAIL`, die zugleich Anmeldeadresse ist | alle außer kompass und kontor | `theme_v4_contact_details()`: Theme-Einstellung, sonst Kontaktangaben des Cores, sonst keine Angabe |
| Gäste sahen den Bearbeitungshinweis „Kontaktdaten werden im Theme-Customizer hinterlegt“ | alle | Spalte entfällt ohne Angaben |
| Anmeldename als Autorenname | feder, kontor, rundschau | Rückfall „Redaktion“ |
| Nur englische Beiträge standen ohne Titel in deutschen Listen | feder, kompass, kontor, newspaper, rundschau | `theme_v4_posts_where_sql()` |
| Übersichten ab 18 Einträgen ohne Blättern | PTC, academy365, buildbase, business, logilink, newspaper, personalflow, technexus | Seitennavigation ausgegeben |
| Kommentare ab der 51. Stelle nicht erreichbar, Links auf einzelne Kommentare ohne Ziel | alle | Blättern über `cpage`, Sprung über `comment` (365CMS ab 4.3.6) |
| „Titel ausblenden“ ohne Wirkung | PTC, academy365, buildbase, business, logilink, medcarepro, newspaper, personalflow, technexus | Überschrift nur noch für Screenreader |
| „Aktualisiert am“ ignorierte das redaktionelle Datum | PTC, business, kompass, newspaper | `theme_v4_updated_at()` |
| Suchlinks auf englischen Seiten führten zur deutschen Suche | alle | `theme_v4_localized_url()` |
| Großansicht für Bilder griff nicht | PTC, academy365, buildbase, business, feder, kompass, kontor, newspaper, rundschau, technexus | `data-photoswipe` am Inhalt |
| `authors.php` und `sitemap.php` fehlten | alle | Vorlagen angelegt und in `theme.json` eingetragen |
| Theme-Editor lud `assets/css/main.css`, die es nicht gibt | PTC, newspaper | Verweis entfernt |
| Erfundene Zahlen ohne Kennzeichnung | technexus, medcarepro | „Beispiel“, bis eigene Werte eingetragen sind |
| Zusagen „Geprüfte Ärzte“ und „Echte Bewertungen“ ohne Grundlage | medcarepro | „Beispiel“, bis der Betrieb sie bestätigt; ausblendbar (`medical_content.trust_section_mode`) |
| Platzhalter-Adresse „Musterstraße 1“ öffentlich im Footer | PTC | kein Standardwert mehr |

Geschwindigkeit: Eigene Beitragsabfragen sortieren ab 365CMS 4.3.6 nach dem Sortierschlüssel des Cores. Haben alle Beiträge ein Veröffentlichungsdatum, kann die Datenbank dafür ihren Index nutzen.

## Gemeinsame Schicht 1.5.0

`includes/cms-v4-compat.php`, `includes/cms-v4-content.php` und `css/cms-v4.css` sind in allen Themes byte-gleich. Neue Helfer prüfen vor jedem Aufruf neuer Core-Funktionen, ob es sie gibt; ältere Cores verhalten sich wie bisher.

## Offen

| Punkt | Themes | Warum nicht umgesetzt |
|---|---|---|
| Untermenüs werden flach ausgegeben | alle | Neue Funktion mit eigener Bedienung je Theme |
| Feste Oberflächentexte teils nur deutsch | alle | Umfangreiche Übersetzung |
| Beispielinhalte standardmäßig an | academy365, logilink, medcarepro, personalflow, technexus | Als „Beispiel“ gekennzeichnet und abschaltbar; ein neuer Standard würde bestehende Startseiten verändern |
| Terminquelle des Plugins `cms-events` auf der Startseite | PTC | Das Plugin gehört nicht zu den öffentlichen Plugins und lag für den Test nicht vor; Fehler werden abgefangen |
| `/forum` gibt Canonical und Robots doppelt aus | alle | Ursache liegt im Core |

## Einschränkungen

- Die Installationen liefen mit PHP 8.3.6. Die Mindestversion des Cores (8.4.1) war dafür im Testserver angepasst.
- Ältere Core-Versionen (4.0 bis 4.2) wurden nicht erneut ausgeführt.
- Safari und Firefox wurden nicht geprüft, axe-core lief in diesem Durchgang nicht.
