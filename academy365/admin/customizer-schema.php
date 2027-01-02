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
            'colors' => ['title' => 'Farben', 'sections' => ['colors' => 'Farben']],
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
                'sections' => ['home' => 'Aufbau', 'hero' => 'Kopfbereich', 'courses' => 'Kurse', 'tutors' => 'Dozenten', 'cta' => 'Registrierung'],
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
                    'title' => 'Kategorien',
                    'fields' => ['colors.category_tech', 'colors.category_business', 'colors.category_design', 'colors.category_language'],
                ],
                ['title' => 'Marke', 'fields' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.text_color', 'colors.link_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.bg_color', 'colors.card_bg_color', 'colors.border_color']],
                ['title' => 'Signale', 'fields' => ['colors.success_color', 'colors.progress_color']],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                [
                    'title' => 'Schriftarten',
                    'fields' => ['typography.font_family_base', 'typography.font_family_heading', 'typography.font_family_display'],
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
                [
                    'title' => 'Aufbau',
                    'fields' => ['layout.container_width', 'layout.page_width', 'layout.content_padding', 'layout.border_radius', 'layout.section_spacing'],
                ],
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
                ['title' => 'Farben', 'strip' => ['Header-', 'Header '], 'fields' => ['header.header_bg_color', 'header.header_text_color']],
                [
                    'title' => 'Verhalten',
                    'strip' => ['Header-', 'Header '],
                    'fields' => ['header.header_height', 'header.show_header_shadow', 'header.show_search_btn', 'layout.enable_sticky_header'],
                ],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Footer-'], 'fields' => ['footer.footer_text', 'footer.copyright_text']],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_learners_heading', 'texts.footer_tutors_heading', 'texts.footer_business_heading', 'texts.footer_platform_heading'],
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
                [
                    'title' => 'Texte',
                    'strip' => ['Hero '],
                    'fields' => ['learning_hero.hero_badge', 'learning_hero.hero_headline', 'learning_hero.hero_subline'],
                ],
                ['title' => 'Buttons', 'strip' => ['CTA: '], 'fields' => ['learning_hero.hero_cta_*']],
                [
                    'title' => 'Kennzahlen',
                    'strip' => ['Statistik: '],
                    'description' => 'Leere Kennzahlen werden nicht angezeigt.',
                    'fields' => ['learning_hero.hero_stat_*'],
                ],
            ],
        ],
        'courses' => [
            'title' => 'Kurse',
            'preview' => '/',
            'description' => 'Beispielkurse auf der Startseite.',
            'groups' => [
                [
                    'title' => 'Abschnitt',
                    'toggle' => 'learning_courses.show_demo_courses',
                    'fields' => ['learning_courses.featured_courses_title', 'layout.course_grid_columns'],
                ],
                [
                    'title' => 'Angaben je Kurs',
                    'fields' => ['learning_courses.show_course_rating', 'learning_courses.show_participant_count', 'learning_courses.show_duration', 'layout.show_progress_bars', 'advanced.enable_gamification'],
                ],
                [
                    'title' => 'Beschriftungen',
                    'fields' => ['learning_courses.free_label', 'learning_courses.certificate_label', 'learning_courses.new_badge_label', 'learning_courses.bestseller_label'],
                ],
            ],
        ],
        'tutors' => [
            'title' => 'Dozenten',
            'preview' => '/',
            'description' => 'Beispiel-Dozenten auf der Startseite.',
            'groups' => [
                ['title' => 'Abschnitt', 'toggle' => 'learning_content.show_demo_tutors', 'fields' => ['learning_content.tutors_section_title']],
            ],
        ],
        'cta' => [
            'title' => 'Aufruf zur Registrierung',
            'preview' => '/',
            'description' => 'Band am Ende der Startseite. Erscheint nur, wenn die Registrierung offen ist.',
            'groups' => [
                [
                    'title' => 'Inhalt',
                    'strip' => ['CTA-Sektion ', 'CTA-', 'CTA – '],
                    'fields' => ['learning_content.cta_section_title', 'learning_content.cta_section_text', 'learning_content.subscription_cta_label'],
                ],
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
                ['title' => 'Texte', 'strip' => ['Übersicht: '], 'fields' => ['texts.blog_title', 'texts.blog_empty', 'texts.blog_more']],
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
                    'fields' => ['texts.notfound_title', 'texts.notfound_text', 'texts.notfound_button', 'texts.notfound_courses'],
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
                ['title' => 'Bild', 'fields' => ['posts.card_ratio', 'posts.show_card_image']],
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
    'aliases' => [
        'learning_hero' => 'hero',
        'learning_courses' => 'courses',
        'learning_content' => 'tutors',
        'article' => 'boxes',
        'advanced' => 'courses',
        'texts' => 'footer',
    ],
    'contrast' => [
        'colors.text_color' => 'colors.bg_color',
        'colors.muted_color' => 'colors.bg_color',
        'colors.link_color' => 'colors.bg_color',
        'header.header_text_color' => 'header.header_bg_color',
        'footer.footer_text_color' => 'footer.footer_bg_color',
        'footer.footer_link_color' => 'footer.footer_bg_color',
        'content.link_color' => 'colors.bg_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color', 'colors.text_color'],
    'presets' => [
        'default' => ['label' => 'Academy365', 'colors' => []],
        'ocean' => [
            'label' => 'Ozean',
            'colors' => [
                'colors.primary_color' => '#0677ae',
                'colors.secondary_color' => '#005680',
                'colors.accent_color' => '#ff8d94',
                'colors.progress_color' => '#0a98a7',
                'colors.text_color' => '#012836',
                'colors.bg_color' => '#f3f8ff',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#0677ae',
                'colors.muted_color' => '#53686a',
                'colors.border_color' => '#cae1fe',
                'header.header_bg_color' => '#012836',
                'header.header_text_color' => '#dceffe',
                'footer.footer_bg_color' => '#012836',
                'footer.footer_text_color' => '#83cafd',
                'footer.footer_link_color' => '#dceffe',
            ],
        ],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.primary_color' => '#07863d',
                'colors.secondary_color' => '#03612a',
                'colors.accent_color' => '#afa7fd',
                'colors.progress_color' => '#829102',
                'colors.text_color' => '#0c2c01',
                'colors.bg_color' => '#effbf5',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#0c823c',
                'colors.muted_color' => '#626555',
                'colors.border_color' => '#bbecd4',
                'header.header_bg_color' => '#0c2c01',
                'header.header_text_color' => '#dff2e3',
                'footer.footer_bg_color' => '#0c2c01',
                'footer.footer_text_color' => '#90d49f',
                'footer.footer_link_color' => '#dff2e3',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.primary_color' => '#c50a75',
                'colors.secondary_color' => '#920356',
                'colors.accent_color' => '#8bc951',
                'colors.progress_color' => '#b958c9',
                'colors.text_color' => '#3d0d2e',
                'colors.bg_color' => '#fff4f5',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#c50a75',
                'colors.muted_color' => '#6a5f6c',
                'colors.border_color' => '#ffd1d8',
                'header.header_bg_color' => '#3d0d2e',
                'header.header_text_color' => '#fde5ed',
                'footer.footer_bg_color' => '#3d0d2e',
                'footer.footer_text_color' => '#f6a6c4',
                'footer.footer_link_color' => '#fde5ed',
            ],
        ],
        'petrol' => [
            'label' => 'Petrol',
            'colors' => [
                'colors.primary_color' => '#097e84',
                'colors.secondary_color' => '#035c60',
                'colors.accent_color' => '#f487d9',
                'colors.progress_color' => '#099f76',
                'colors.text_color' => '#012a27',
                'colors.bg_color' => '#edfafd',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#097e84',
                'colors.muted_color' => '#566860',
                'colors.border_color' => '#b1eaf7',
                'header.header_bg_color' => '#012a27',
                'header.header_text_color' => '#d7f2f4',
                'footer.footer_bg_color' => '#012a27',
                'footer.footer_text_color' => '#67d5dc',
                'footer.footer_link_color' => '#d7f2f4',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.primary_color' => '#68707c',
                'colors.secondary_color' => '#49515d',
                'colors.accent_color' => '#acb4c2',
                'colors.progress_color' => '#7f8895',
                'colors.text_color' => '#1d242e',
                'colors.bg_color' => '#f3f8ff',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#68707c',
                'colors.muted_color' => '#5c6470',
                'colors.border_color' => '#d6dfee',
                'header.header_bg_color' => '#1d242e',
                'header.header_text_color' => '#e4edfc',
                'footer.footer_bg_color' => '#1d242e',
                'footer.footer_text_color' => '#b9c2d0',
                'footer.footer_link_color' => '#e4edfc',
            ],
        ],
    ],
    'colorVars' => [
        'colors.primary_color' => '--primary-color',
        'colors.secondary_color' => '--primary-dark',
        'colors.accent_color' => '--accent-color',
        'colors.bg_color' => '--bg-primary',
        'colors.card_bg_color' => '--bg-secondary',
        'colors.text_color' => '--text-primary',
        'colors.link_color' => '--link-color',
        'colors.muted_color' => '--muted-color',
        'colors.border_color' => '--border-color',
        'colors.success_color' => '--badge-free',
        'colors.progress_color' => '--badge-new',
        'colors.category_tech' => '--cat-tech',
        'colors.category_business' => '--cat-business',
        'colors.category_design' => '--cat-design',
        'colors.category_language' => '--cat-language',
        'header.header_bg_color' => '--header-bg',
        'header.header_text_color' => '--header-text',
        'footer.footer_bg_color' => '--footer-bg',
        'footer.footer_text_color' => '--footer-text',
        'footer.footer_link_color' => '--footer-link',
    ],
    'fontAliases' => [],
    'systemFonts' => ['system'],
];
