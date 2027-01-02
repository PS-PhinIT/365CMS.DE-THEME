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
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header', 'emergency' => 'Notfall-Hinweis']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => ['home' => 'Aufbau', 'hero' => 'Kopfbereich', 'portfolio' => 'Referenzen', 'cta' => 'Registrierung'],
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
                ['title' => 'Marke', 'fields' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color', 'colors.safety_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.text_color', 'colors.link_color', 'colors.muted_color']],
                [
                    'title' => 'Flächen und Linien',
                    'fields' => ['colors.bg_color', 'colors.card_bg_color', 'colors.section_dark_bg', 'colors.border_color'],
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
                    'fields' => ['typography.font_family_base', 'typography.font_family_heading', 'typography.font_family_badge'],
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
                ['title' => 'Farben', 'strip' => ['Header-', 'Header '], 'fields' => ['header.header_bg_color', 'header.header_text_color']],
                ['title' => 'Verhalten', 'strip' => ['Header-', 'Header '], 'fields' => ['header.header_height', 'header.show_search_btn']],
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
                    'fields' => ['footer.footer_text', 'footer.copyright_text', 'footer.footer_show_crafts'],
                ],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_business_heading', 'texts.footer_trades_heading', 'texts.footer_service_heading'],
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
                    'fields' => ['build_hero.hero_badge', 'build_hero.hero_headline', 'build_hero.hero_subline'],
                ],
                ['title' => 'Buttons', 'fields' => ['build_hero.hero_cta_label', 'build_hero.hero_quote_request_label']],
                ['title' => 'Hintergrund', 'strip' => ['Hero '], 'fields' => ['build_hero.hero_gradient_*']],
                ['title' => 'Kennzahlen', 'toggle' => 'build_hero.show_hero_stats', 'fields' => ['build_hero.hero_stat_*']],
            ],
        ],
        'portfolio' => [
            'title' => 'Referenzen',
            'preview' => '/',
            'description' => 'Erscheint, sobald es die Seite /projekte gibt.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Portfolio-Sektion '], 'fields' => ['build_content.portfolio_*']],
            ],
        ],
        'cta' => [
            'title' => 'Aufruf zur Registrierung',
            'preview' => '/',
            'description' => 'Band am Ende der Startseite. Erscheint nur, wenn die Registrierung offen ist.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['CTA-Sektion ', 'CTA-', 'CTA – '], 'fields' => ['build_content.cta_*']],
            ],
        ],
        'emergency' => [
            'title' => 'Notfall-Hinweis',
            'preview' => '/',
            'description' => 'Leiste mit Telefonnummer über dem Header.',
            'groups' => [
                ['title' => 'Hinweis', 'toggle' => 'header.show_emergency_banner', 'fields' => ['header.emergency_label', 'header.emergency_phone']],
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
                ['title' => 'Texte', 'strip' => ['Übersicht: '], 'fields' => ['texts.blog_title', 'texts.blog_empty']],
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
    'aliases' => ['build_hero' => 'hero', 'build_content' => 'portfolio', 'article' => 'boxes', 'advanced' => 'code', 'texts' => 'footer'],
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
        'default' => ['label' => 'BuildBase', 'colors' => []],
        'ocean' => [
            'label' => 'Ozean',
            'colors' => [
                'colors.primary_color' => '#097bb4',
                'colors.secondary_color' => '#08638d',
                'colors.accent_color' => '#3698ef',
                'colors.text_color' => '#171a1c',
                'colors.bg_color' => '#fafafb',
                'colors.card_bg_color' => '#ffffff',
                'colors.section_dark_bg' => '#232728',
                'colors.link_color' => '#0078b1',
                'colors.muted_color' => '#60666c',
                'colors.border_color' => '#d2d4d6',
                'header.header_bg_color' => '#232728',
                'header.header_text_color' => '#fafafb',
                'footer.footer_bg_color' => '#171a1c',
                'footer.footer_text_color' => '#9fa4a9',
                'footer.footer_link_color' => '#d2d4d6',
                'build_hero.hero_gradient_start' => '#232728',
                'build_hero.hero_gradient_end' => '#3e4146',
            ],
        ],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.primary_color' => '#0f873e',
                'colors.secondary_color' => '#1b6e2e',
                'colors.accent_color' => '#15af72',
                'colors.text_color' => '#171b19',
                'colors.bg_color' => '#f9fafa',
                'colors.card_bg_color' => '#ffffff',
                'colors.section_dark_bg' => '#252724',
                'colors.link_color' => '#07843b',
                'colors.muted_color' => '#606863',
                'colors.border_color' => '#d1d5d3',
                'header.header_bg_color' => '#252724',
                'header.header_text_color' => '#f9fafa',
                'footer.footer_bg_color' => '#171b19',
                'footer.footer_text_color' => '#9fa5a1',
                'footer.footer_link_color' => '#d1d5d3',
                'build_hero.hero_gradient_start' => '#252724',
                'build_hero.hero_gradient_end' => '#3d4240',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.primary_color' => '#b24877',
                'colors.secondary_color' => '#8e3963',
                'colors.accent_color' => '#e06588',
                'colors.text_color' => '#1c1919',
                'colors.bg_color' => '#fbfaf9',
                'colors.card_bg_color' => '#ffffff',
                'colors.section_dark_bg' => '#282527',
                'colors.link_color' => '#b24877',
                'colors.muted_color' => '#6c6365',
                'colors.border_color' => '#d6d3d3',
                'header.header_bg_color' => '#282527',
                'header.header_text_color' => '#fbfaf9',
                'footer.footer_bg_color' => '#1c1919',
                'footer.footer_text_color' => '#a9a1a3',
                'footer.footer_link_color' => '#d6d3d3',
                'build_hero.hero_gradient_start' => '#282527',
                'build_hero.hero_gradient_end' => '#453f3f',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.primary_color' => '#7b5ebe',
                'colors.secondary_color' => '#5f4b9b',
                'colors.accent_color' => '#aa78e1',
                'colors.text_color' => '#1a191c',
                'colors.bg_color' => '#fbfafa',
                'colors.card_bg_color' => '#ffffff',
                'colors.section_dark_bg' => '#252629',
                'colors.link_color' => '#7b5ebe',
                'colors.muted_color' => '#67646b',
                'colors.border_color' => '#d4d3d6',
                'header.header_bg_color' => '#252629',
                'header.header_text_color' => '#fbfafa',
                'footer.footer_bg_color' => '#1a191c',
                'footer.footer_text_color' => '#a4a2a8',
                'footer.footer_link_color' => '#d4d3d6',
                'build_hero.hero_gradient_start' => '#252629',
                'build_hero.hero_gradient_end' => '#423f44',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.primary_color' => '#6c7480',
                'colors.secondary_color' => '#555c68',
                'colors.accent_color' => '#8c95a2',
                'colors.text_color' => '#181a1d',
                'colors.bg_color' => '#f9fafb',
                'colors.card_bg_color' => '#ffffff',
                'colors.section_dark_bg' => '#242629',
                'colors.link_color' => '#6c7480',
                'colors.muted_color' => '#62666d',
                'colors.border_color' => '#d2d4d7',
                'header.header_bg_color' => '#242629',
                'header.header_text_color' => '#f9fafb',
                'footer.footer_bg_color' => '#181a1d',
                'footer.footer_text_color' => '#a0a4a9',
                'footer.footer_link_color' => '#d2d4d7',
                'build_hero.hero_gradient_start' => '#242629',
                'build_hero.hero_gradient_end' => '#3e4146',
            ],
        ],
    ],
    'colorVars' => [
        'colors.primary_color' => '--primary-color',
        'colors.secondary_color' => '--primary-dark',
        'colors.accent_color' => '--accent-color',
        'colors.safety_color' => '--safety-color',
        'colors.bg_color' => '--bg-primary',
        'colors.section_dark_bg' => '--section-dark',
        'colors.card_bg_color' => '--bg-card',
        'colors.text_color' => '--text-primary',
        'colors.muted_color' => '--text-secondary',
        'colors.border_color' => '--border-color',
        'colors.link_color' => '--link-color',
        'header.header_bg_color' => '--header-bg',
        'header.header_text_color' => '--header-text',
        'footer.footer_bg_color' => '--footer-bg',
        'footer.footer_text_color' => '--footer-text',
        'footer.footer_link_color' => '--footer-link',
        'build_hero.hero_gradient_start' => '--hero-gradient-start',
        'build_hero.hero_gradient_end' => '--hero-gradient-end',
    ],
    'fontAliases' => [],
    'systemFonts' => ['system'],
];
