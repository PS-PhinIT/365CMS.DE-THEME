<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Aufbau des Theme-Editors.
 *
 * Typ, Vorgabe, Grenzen und Optionen eines Feldes stehen ausschließlich in `theme.json` (`customization`). Diese Datei
 * beschreibt nur, wo ein Feld im Editor steht:
 *
 * - `menu`     Navigation: je Bereich die Menüpunkte und darunter die Seiten. Mehrere Seiten erscheinen als Reiter, mit
 *              `select` als Auswahlliste. Neue Seiten gehören unter einen vorhandenen Menüpunkt.
 * - `sections` Seiten des Editors. Eine Gruppe listet Felder als `kategorie.feld` (am Ende auch mit `*`), `toggle` ist der
 *              Schalter im Kopf der Gruppe, `strip` entfernt einen Präfix, der durch die Gruppe schon klar ist.
 * - `aliases`  frühere `?tab=`-Werte.
 * - `contrast` Textfarbe => Hintergrundfarbe für die Kontrastanzeige.
 * - `presets`  Farbpaletten; nicht genannte Farben behalten ihren Wert. `swatches` nennt die vier Farben im Muster.
 * - `colorVars` Farbe => CSS-Variable, damit die Vorschau sofort reagiert.
 * - `fontAliases`, `systemFonts` Schriften, die im Schrift-Manager des Cores anders heißen oder keine Datei brauchen.
 *
 * `DOC/tools/theme-editor-tests/` (Repository der Public Themes) stellt sicher, dass jedes Feld genau einmal vorkommt.
 */
return [
    'menu' => [
        'Design' => [
            'colors' => ['title' => 'Farben', 'sections' => ['colors' => 'Allgemein', 'areas' => 'Bereiche']],
            'layout' => ['title' => 'Schrift & Layout', 'sections' => ['typography' => 'Schrift', 'layout' => 'Layout', 'buttons' => 'Buttons']],
            'content' => ['title' => 'Artikelinhalt', 'sections' => ['content' => 'Artikelinhalt']],
        ],
        'Website' => [
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => [
                    'home' => 'Aufbau',
                    'hero' => 'Kopfbereich',
                    'pipeline' => 'Bewerbungsstufen',
                    'kpis' => 'Kennzahlen',
                    'jobs' => 'Kandidaten und Stellen',
                    'cta' => 'Registrierung',
                ],
            ],
            'contact' => ['title' => 'Kontakt', 'sections' => ['contact' => 'Kontakt']],
        ],
        'Inhalte' => [
            'posts' => ['title' => 'Beiträge', 'sections' => ['posts' => 'Beiträge', 'boxes' => 'Unter dem Beitrag']],
            'archives' => ['title' => 'Übersichten', 'sections' => ['archive' => 'Blog & Archive', 'cards' => 'Karten', 'search' => 'Suche']],
            'pages' => ['title' => 'Seiten', 'sections' => ['pages' => 'Seiten', 'notfound' => 'Fehlerseite', 'cookies' => 'Cookies und Dienste', 'upload' => 'Upload-Seite', 'locked' => 'Gesperrte Inhalte']],
        ],
        'Technik' => [
            'code' => ['title' => 'Eigener Code', 'sections' => ['code' => 'Eigener Code', 'services_ext' => 'Externe Dienste']],
            'tools' => ['title' => 'Sichern & Verlauf', 'sections' => ['tools' => 'Sichern & Verlauf']],
        ],
    ],
    'sections' => [
        'colors' => [
            'title' => 'Farben',
            'preview' => '/',
            'description' => 'Palette des Themes. Eine Farbpalette setzt alle Farben auf einmal, danach lässt sich jede einzeln anpassen.',
            'widget' => 'presets',
            'groups' => [
                [
                    'title' => 'Marke',
                    'fields' => ['colors.primary_color', 'colors.secondary_color', 'colors.primary_soft', 'colors.primary_ink', 'colors.accent_color'],
                ],
                ['title' => 'Texte und Links', 'fields' => ['colors.text_color', 'colors.muted_color', 'colors.link_color']],
                [
                    'title' => 'Flächen und Linien',
                    'fields' => ['colors.bg_color', 'colors.bg_secondary', 'colors.card_bg_color', 'colors.border_color', 'colors.border_strong_color'],
                ],
                ['title' => 'Signale', 'fields' => ['colors.error_color']],
            ],
        ],
        'areas' => [
            'title' => 'Farben der Bereiche',
            'preview' => '/',
            'description' => 'Hintergründe und Texte einzelner Bereiche.',
            'groups' => [
                [
                    'title' => 'Stufen der Bewerbung',
                    'fields' => ['colors.stage_applied_fg', 'colors.stage_applied_bg', 'colors.stage_screened_fg', 'colors.stage_screened_bg', 'colors.stage_interview_fg', 'colors.stage_interview_bg', 'colors.stage_offer_fg', 'colors.stage_offer_bg', 'colors.stage_hired_fg', 'colors.stage_hired_bg', 'colors.stage_archived_fg', 'colors.stage_archived_bg'],
                ],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                [
                    'title' => 'Schriftarten',
                    'fields' => ['typography.font_family_base', 'typography.font_family_heading', 'typography.font_family_stats'],
                ],
                [
                    'title' => 'Größe und Abstand',
                    'fields' => ['typography.font_size_base', 'typography.line_height_base', 'typography.font_weight_heading'],
                ],
            ],
        ],
        'layout' => [
            'title' => 'Layout',
            'preview' => '/',
            'description' => 'Breiten, Abstände und Ecken.',
            'groups' => [
                ['title' => 'Aufbau', 'fields' => ['layout.container_width', 'layout.page_width', 'layout.border_radius', 'layout.section_spacing']],
            ],
        ],
        'buttons' => [
            'title' => 'Buttons',
            'preview' => '/',
            'description' => 'Form und Schrift der Schaltflächen.',
            'groups' => [
                ['title' => 'Gestaltung', 'strip' => ['Button-', 'Button '], 'fields' => ['buttons.*']],
            ],
        ],
        'header' => [
            'title' => 'Header und Menü',
            'preview' => '/',
            'description' => 'Logo, Farben und Bedienelemente im Kopf der Seite.',
            'widget' => 'menus',
            'groups' => [
                ['title' => 'Logo', 'fields' => ['header.logo_url', 'header.logo_max_height']],
                [
                    'title' => 'Farben',
                    'strip' => ['Header-', 'Header '],
                    'fields' => ['header.header_bg_color', 'header.header_text_color', 'header.header_border_color'],
                ],
                [
                    'title' => 'Verhalten',
                    'strip' => ['Header-', 'Header '],
                    'fields' => ['header.header_height', 'header.show_header_shadow', 'layout.enable_sticky_header'],
                ],
                ['title' => 'Suche', 'toggle' => 'header.show_search', 'fields' => ['header.search_placeholder']],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                [
                    'title' => 'Texte',
                    'strip' => ['Footer-'],
                    'fields' => ['footer.footer_text', 'footer.copyright_text', 'footer.show_pipeline_links', 'footer.show_employer_links'],
                ],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_candidates_heading', 'texts.footer_employers_heading', 'texts.footer_knowledge_heading'],
                ],
                [
                    'title' => 'Farben',
                    'strip' => ['Footer-'],
                    'fields' => ['footer.footer_bg_color', 'footer.footer_text_color', 'footer.footer_link_color'],
                ],
            ],
        ],
        'home' => [
            'title' => 'Aufbau der Startseite',
            'preview' => '/',
            'description' => 'Reihenfolge der Abschnitte. Inhalte stehen in den Abschnitten selbst.',
            'groups' => [
                ['title' => 'Reihenfolge', 'fields' => ['home.section_order']],
            ],
        ],
        'hero' => [
            'title' => 'Kopfbereich',
            'preview' => '/',
            'description' => 'Oberster Abschnitt der Startseite.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Hero-'], 'fields' => ['hr_hero.hero_*']],
                ['title' => 'Buttons', 'fields' => ['hr_hero.cta_*']],
            ],
        ],
        'pipeline' => [
            'title' => 'Bewerbungsstufen',
            'preview' => '/',
            'description' => 'Band im Kopfbereich und Namen der Stufen.',
            'groups' => [
                [
                    'title' => 'Stufen',
                    'toggle' => 'hr_hero.show_pipeline_ribbon',
                    'strip' => ['Label – '],
                    'fields' => ['pipeline.stage_applied_label', 'pipeline.stage_screened_label', 'pipeline.stage_interview_label', 'pipeline.stage_offer_label', 'pipeline.stage_hired_label', 'pipeline.stage_archived_label'],
                ],
                [
                    'title' => 'Beispielzahlen',
                    'strip' => ['Beispiel-Count – '],
                    'fields' => ['pipeline.stage_applied_count', 'pipeline.stage_screened_count', 'pipeline.stage_interview_count', 'pipeline.stage_offer_count', 'pipeline.stage_hired_count'],
                ],
            ],
        ],
        'kpis' => [
            'title' => 'Kennzahlen',
            'preview' => '/',
            'description' => 'Ohne Werte entfällt der Abschnitt.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['KPI – ', 'KPI-Sektion '], 'fields' => ['hr_content.kpi_*']],
            ],
        ],
        'jobs' => [
            'title' => 'Kandidaten und Stellen',
            'preview' => '/',
            'description' => 'Beispielinhalte und Überschriften.',
            'groups' => [
                ['title' => 'Beispielinhalte', 'fields' => ['hr_content.show_demo_content']],
                ['title' => 'Kandidaten', 'strip' => ['Kandidaten-Sektion '], 'fields' => ['hr_content.talent_*', 'hr_content.available_label']],
                [
                    'title' => 'Stellen',
                    'strip' => ['Jobs-Sektion '],
                    'fields' => ['hr_content.jobs_*', 'hr_content.salary_label', 'hr_content.remote_label'],
                ],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_talent_eyebrow', 'texts.home_jobs_eyebrow']],
            ],
        ],
        'cta' => [
            'title' => 'Aufruf zur Registrierung',
            'preview' => '/',
            'description' => 'Band am Ende der Startseite. Erscheint nur, wenn die Registrierung offen ist.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['CTA-Sektion ', 'CTA-', 'CTA – '], 'fields' => ['hr_content.cta_*']],
            ],
        ],
        'contact' => [
            'title' => 'Kontakt',
            'preview' => 'contact',
            'description' => 'Angaben auf der Kontaktseite. Leere Felder werden nicht angezeigt.',
            'groups' => [
                ['title' => 'Kontaktdaten', 'fields' => ['contact.*']],
            ],
        ],
        'posts' => [
            'title' => 'Beiträge',
            'preview' => 'post',
            'description' => 'Aufbau einzelner Beiträge.',
            'groups' => [
                ['title' => 'Angaben zum Beitrag', 'fields' => ['posts.show_image', 'posts.show_date', 'posts.show_author', 'posts.show_terms']],
            ],
        ],
        'boxes' => [
            'title' => 'Unter dem Beitrag',
            'preview' => 'post',
            'description' => 'Boxen unter dem Text, Teilen und ähnliche Beiträge.',
            'groups' => [
                [
                    'title' => 'Boxen',
                    'description' => 'Alles, was unter dem Text eines Beitrags steht.',
                    'fields' => ['posts.box_order', 'posts.show_back', 'article.show_comments'],
                ],
                ['title' => 'Teilen', 'toggle' => 'posts.show_share', 'fields' => ['posts.share_targets']],
                [
                    'title' => 'Ähnliche Beiträge',
                    'toggle' => 'posts.show_related',
                    'strip' => ['Ähnliche Beiträge: '],
                    'fields' => ['texts.related_heading'],
                ],
            ],
        ],
        'archive' => [
            'title' => 'Blog, Kategorien und Schlagwörter',
            'preview' => 'blog',
            'description' => 'Texte der Beitragsübersicht und Länge der Textauszüge.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Übersicht: '], 'fields' => ['texts.blog_eyebrow', 'texts.blog_title', 'texts.blog_empty']],
                ['title' => 'Textauszug', 'fields' => ['posts.excerpt_length']],
            ],
        ],
        'content' => [
            'title' => 'Gestaltung der Inhalte',
            'preview' => 'post',
            'description' => 'Links, Bilder, Zitate, Code und Tabellen im Text. Ohne eigene Angabe gilt die Gestaltung des Themes.',
            'groups' => [
                ['title' => 'Links', 'fields' => ['content.link_color', 'content.link_underline']],
                ['title' => 'Bilder', 'fields' => ['content.image_radius']],
                ['title' => 'Zitate', 'fields' => ['content.quote_color']],
                ['title' => 'Code', 'fields' => ['content.code_*']],
                ['title' => 'Tabellen', 'fields' => ['content.table_*']],
            ],
        ],
        'search' => [
            'title' => 'Suche',
            'preview' => 'search',
            'description' => 'Texte der Suchseite und des Suchfelds.',
            'groups' => [
                [
                    'title' => 'Texte',
                    'strip' => ['Suche: '],
                    'fields' => ['texts.search_title', 'texts.search_placeholder', 'texts.search_button', 'texts.search_empty'],
                ],
            ],
        ],
        'notfound' => [
            'title' => 'Fehlerseite',
            'preview' => 'notfound',
            'description' => 'Erscheint, wenn eine Adresse nicht existiert. Das Layout gilt auch für andere Fehler.',
            'groups' => [
                ['title' => 'Layout', 'fields' => ['notfound.layout']],
                [
                    'title' => 'Texte',
                    'strip' => ['Fehlerseite: '],
                    'fields' => ['texts.notfound_title', 'texts.notfound_text', 'texts.notfound_button'],
                ],
                [
                    'title' => 'Artikelvorschläge',
                    'strip' => ['Fehlerseite: '],
                    'fields' => ['notfound.posts', 'texts.notfound_posts', 'notfound.posts_layout', 'notfound.posts_count'],
                ],
            ],
        ],
        'cookies' => [
            'title' => 'Cookies und Dienste',
            'preview' => 'cookies',
            'description' => 'Seite des CMS ab 365CMS 4.5.2. Titel und Texte stehen in den Cookie-Einstellungen des CMS.',
            'groups' => [
                ['title' => 'Layout', 'fields' => ['syspages.cookies_list']],
            ],
        ],
        'upload' => [
            'title' => 'Upload-Seite',
            'preview' => 'upload',
            'description' => 'Öffentliche Upload-Seite ab 365CMS 4.5.2. Die Vorschau zeigt sie, sobald sie im CMS eingeschaltet ist.',
            'groups' => [
                ['title' => 'Layout', 'fields' => ['syspages.upload_layout', 'syspages.upload_drop']],
            ],
        ],
        'locked' => [
            'title' => 'Gesperrte Inhalte',
            'preview' => 'locked',
            'description' => 'Hinweis anstelle eines Textes, den nur bestimmte Mitglieder lesen dürfen (ab 365CMS 4.6.1).',
            'groups' => [
                ['title' => 'Hinweis', 'fields' => ['syspages.locked_style', 'syspages.locked_icon', 'syspages.locked_title']],
            ],
        ],
        'code' => [
            'title' => 'Eigener Code',
            'preview' => '/',
            'widget' => 'code',
            'description' => 'Zusätzliches CSS und eigener Code für alle Seiten.',
            'groups' => [
                ['title' => 'CSS', 'fields' => ['advanced.custom_css']],
                ['title' => 'Code im Seitenkopf und am Seitenende', 'fields' => ['advanced.custom_head_code', 'advanced.custom_footer_code']],
            ],
        ],
        'tools' => [
            'title' => 'Sichern und Verlauf',
            'preview' => '',
            'widget' => 'tools',
            'description' => 'Einstellungen sichern, übertragen und frühere Stände zurückholen.',
            'groups' => [],
        ],
        'services_ext' => [
            'title' => 'Externe Dienste',
            'preview' => '',
            'description' => 'Adressen, von denen eigener Code Skripte, Bilder oder Daten laden darf.',
            'groups' => [
                ['title' => 'Freigaben', 'fields' => ['advanced.tracking_csp_hosts']],
            ],
        ],
        'cards' => [
            'title' => 'Beitragskarten',
            'preview' => 'blog',
            'description' => 'Darstellung, Bildformat und Angaben der Beiträge in Übersichten.',
            'groups' => [
                ['title' => 'Layout', 'fields' => ['posts.archive_layout']],
                ['title' => 'Bild', 'fields' => ['posts.card_ratio']],
                ['title' => 'Angaben', 'fields' => ['posts.card_order']],
            ],
        ],
        'pages' => [
            'title' => 'Seiten',
            'preview' => 'page',
            'description' => 'Angaben auf einzelnen Seiten wie „Über uns“.',
            'groups' => [
                ['title' => 'Anzeige', 'fields' => ['pages.show_description', 'pages.show_image', 'pages.show_updated']],
            ],
        ],
    ],
    'aliases' => ['hr_hero' => 'hero', 'hr_content' => 'kpis', 'article' => 'boxes', 'advanced' => 'code', 'texts' => 'footer'],
    'contrast' => [
        'colors.text_color' => 'colors.bg_color',
        'colors.muted_color' => 'colors.bg_color',
        'colors.link_color' => 'colors.bg_color',
        'header.header_text_color' => 'header.header_bg_color',
        'footer.footer_text_color' => 'footer.footer_bg_color',
        'footer.footer_link_color' => 'footer.footer_bg_color',
        'colors.stage_applied_fg' => 'colors.stage_applied_bg',
        'colors.stage_screened_fg' => 'colors.stage_screened_bg',
        'colors.stage_interview_fg' => 'colors.stage_interview_bg',
        'colors.stage_offer_fg' => 'colors.stage_offer_bg',
        'colors.stage_hired_fg' => 'colors.stage_hired_bg',
        'colors.stage_archived_fg' => 'colors.stage_archived_bg',
        'content.link_color' => 'colors.bg_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color', 'colors.text_color'],
    'presets' => [
        'default' => ['label' => 'PersonalFlow', 'colors' => []],
        'ocean' => [
            'label' => 'Ozean',
            'colors' => [
                'colors.primary_color' => '#097bb4',
                'colors.secondary_color' => '#08638d',
                'colors.primary_soft' => '#f1f1ff',
                'colors.primary_ink' => '#012c42',
                'colors.accent_color' => '#915154',
                'colors.bg_color' => '#fafbff',
                'colors.bg_secondary' => '#f4f6ff',
                'colors.card_bg_color' => '#ffffff',
                'colors.text_color' => '#171a1c',
                'colors.muted_color' => '#60666c',
                'colors.border_color' => '#e3e6ff',
                'colors.border_strong_color' => '#cdd0fe',
                'colors.link_color' => '#08638d',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#171a1c',
                'header.header_border_color' => '#e3e6ff',
                'footer.footer_bg_color' => '#171a1c',
                'footer.footer_text_color' => '#9fa4a9',
                'footer.footer_link_color' => '#e4e3fe',
            ],
        ],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.primary_color' => '#0f873e',
                'colors.secondary_color' => '#1b6e2e',
                'colors.primary_soft' => '#c8ffff',
                'colors.primary_ink' => '#083210',
                'colors.accent_color' => '#635e95',
                'colors.bg_color' => '#f6fefc',
                'colors.bg_secondary' => '#e8fcf8',
                'colors.card_bg_color' => '#ffffff',
                'colors.text_color' => '#171b19',
                'colors.muted_color' => '#606863',
                'colors.border_color' => '#c4f3ef',
                'colors.border_strong_color' => '#97e5e1',
                'colors.link_color' => '#1b6e2e',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#171b19',
                'header.header_border_color' => '#c4f3ef',
                'footer.footer_bg_color' => '#171b19',
                'footer.footer_text_color' => '#9fa5a1',
                'footer.footer_link_color' => '#85fdfe',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.primary_color' => '#b24877',
                'colors.secondary_color' => '#8e3963',
                'colors.primary_soft' => '#ffefe9',
                'colors.primary_ink' => '#43162d',
                'colors.accent_color' => '#53713b',
                'colors.bg_color' => '#fffafa',
                'colors.bg_secondary' => '#fff4f2',
                'colors.card_bg_color' => '#ffffff',
                'colors.text_color' => '#1c1919',
                'colors.muted_color' => '#6c6365',
                'colors.border_color' => '#ffe0d8',
                'colors.border_strong_color' => '#fec5b4',
                'colors.link_color' => '#8e3963',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#1c1919',
                'header.header_border_color' => '#ffe0d8',
                'footer.footer_bg_color' => '#1c1919',
                'footer.footer_text_color' => '#a9a1a3',
                'footer.footer_link_color' => '#feded2',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.primary_color' => '#7b5ebe',
                'colors.secondary_color' => '#5f4b9b',
                'colors.primary_soft' => '#ffecf7',
                'colors.primary_ink' => '#2a204a',
                'colors.accent_color' => '#845e28',
                'colors.bg_color' => '#fffaff',
                'colors.bg_secondary' => '#fff2fd',
                'colors.card_bg_color' => '#ffffff',
                'colors.text_color' => '#1a191c',
                'colors.muted_color' => '#67646b',
                'colors.border_color' => '#fddcf5',
                'colors.border_strong_color' => '#f6c1e7',
                'colors.link_color' => '#5f4b9b',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#1a191c',
                'header.header_border_color' => '#fddcf5',
                'footer.footer_bg_color' => '#1a191c',
                'footer.footer_text_color' => '#a4a2a8',
                'footer.footer_link_color' => '#ffd9f0',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.primary_color' => '#6c7480',
                'colors.secondary_color' => '#555c68',
                'colors.primary_soft' => '#ecf3ff',
                'colors.primary_ink' => '#222934',
                'colors.accent_color' => '#5f6773',
                'colors.bg_color' => '#fafcff',
                'colors.bg_secondary' => '#f2f7ff',
                'colors.card_bg_color' => '#ffffff',
                'colors.text_color' => '#181a1d',
                'colors.muted_color' => '#62666d',
                'colors.border_color' => '#e0e9f7',
                'colors.border_strong_color' => '#ccd5e3',
                'colors.link_color' => '#555c68',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#181a1d',
                'header.header_border_color' => '#e0e9f7',
                'footer.footer_bg_color' => '#181a1d',
                'footer.footer_text_color' => '#a0a4a9',
                'footer.footer_link_color' => '#dee7f5',
            ],
        ],
    ],
    'colorVars' => [
        'colors.primary_color' => '--pf-primary',
        'colors.secondary_color' => '--pf-primary-hover',
        'colors.primary_soft' => '--pf-primary-soft',
        'colors.primary_ink' => '--pf-primary-ink',
        'colors.accent_color' => '--pf-accent',
        'colors.stage_applied_fg' => '--pf-stage-applied-fg',
        'colors.stage_applied_bg' => '--pf-stage-applied-bg',
        'colors.stage_screened_fg' => '--pf-stage-screened-fg',
        'colors.stage_screened_bg' => '--pf-stage-screened-bg',
        'colors.stage_interview_fg' => '--pf-stage-interview-fg',
        'colors.stage_interview_bg' => '--pf-stage-interview-bg',
        'colors.stage_offer_fg' => '--pf-stage-offer-fg',
        'colors.stage_offer_bg' => '--pf-stage-offer-bg',
        'colors.stage_hired_fg' => '--pf-stage-hired-fg',
        'colors.stage_hired_bg' => '--pf-stage-hired-bg',
        'colors.stage_archived_fg' => '--pf-stage-archived-fg',
        'colors.stage_archived_bg' => '--pf-stage-archived-bg',
        'colors.bg_color' => '--pf-paper',
        'colors.bg_secondary' => '--pf-paper-alt',
        'colors.card_bg_color' => '--pf-surface',
        'colors.text_color' => '--pf-ink',
        'colors.muted_color' => '--pf-text-mute',
        'colors.border_color' => '--pf-rule',
        'colors.border_strong_color' => '--pf-rule-strong',
        'colors.link_color' => '--pf-link',
        'colors.error_color' => '--pf-error',
        'header.header_bg_color' => '--pf-header-bg',
        'header.header_text_color' => '--pf-header-text',
        'header.header_border_color' => '--pf-header-rule',
        'footer.footer_bg_color' => '--pf-footer-bg',
        'footer.footer_text_color' => '--pf-footer-text',
        'footer.footer_link_color' => '--pf-footer-link',
    ],
    'fontAliases' => [],
    'systemFonts' => ['system-mono'],
];
