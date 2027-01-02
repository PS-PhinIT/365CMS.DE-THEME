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
                'sections' => ['home' => 'Aufbau', 'hero' => 'Kopfbereich', 'experts' => 'Experten', 'cta' => 'Registrierung'],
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
                ['title' => 'Dunkle Flächen und dunkles Design', 'fields' => ['colors.dark_bg_color', 'colors.dark_surface_color']],
                ['title' => 'Marke', 'fields' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.code_color', 'colors.text_color', 'colors.link_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.bg_color', 'colors.card_bg_color', 'colors.border_color']],
                ['title' => 'Signale', 'fields' => ['colors.success_color']],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                [
                    'title' => 'Schriftarten',
                    'fields' => ['typography.font_family_base', 'typography.font_family_heading', 'typography.font_family_code'],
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
                    'fields' => ['layout.container_width', 'layout.page_width', 'layout.content_padding', 'layout.border_radius', 'layout.section_spacing', 'layout.enable_grid_background'],
                ],
                ['title' => 'Dunkles Design', 'fields' => ['advanced.enable_dark_mode_toggle', 'advanced.prefers_dark_mode']],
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
                    'fields' => ['header.header_height', 'header.show_header_shadow', 'header.enable_blur_header', 'header.show_status_dot', 'layout.enable_sticky_header'],
                ],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Footer-'], 'fields' => ['footer.footer_text', 'footer.copyright_text', 'footer.show_tech_links']],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_network_heading', 'texts.footer_members_heading'],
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
                ['title' => 'Texte', 'strip' => ['Hero '], 'fields' => ['tech_hero.hero_badge', 'tech_hero.hero_headline', 'tech_hero.hero_subline']],
                ['title' => 'Buttons', 'fields' => ['tech_hero.hero_cta_*', 'tech_hero.hero_secondary_cta_*']],
                ['title' => 'Hintergrund', 'strip' => ['Hero '], 'fields' => ['tech_hero.hero_gradient_*']],
                ['title' => 'Statistik', 'toggle' => 'tech_hero.show_stats_bar', 'strip' => ['Statistik: '], 'fields' => ['tech_hero.stat_*']],
            ],
        ],
        'experts' => [
            'title' => 'Experten',
            'preview' => '/',
            'description' => 'Erscheint, sobald es ein Experten-Verzeichnis gibt.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Experten-Sektion '], 'fields' => ['tech_content.experts_*']],
                ['title' => 'Karten', 'fields' => ['layout.card_columns', 'tech_expert_cards.card_hover_effect']],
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
                    'fields' => ['tech_content.cta_*', 'tech_content.register_cta_label'],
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
    'aliases' => [
        'tech_hero' => 'hero',
        'tech_expert_cards' => 'experts',
        'tech_content' => 'experts',
        'article' => 'boxes',
        'advanced' => 'layout',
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
        'default' => ['label' => 'TechNexus', 'colors' => []],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.primary_color' => '#3d784b',
                'colors.secondary_color' => '#32613f',
                'colors.accent_color' => '#90d17b',
                'colors.text_color' => '#001d1c',
                'colors.bg_color' => '#f8fbfa',
                'colors.card_bg_color' => '#ffffff',
                'colors.dark_bg_color' => '#001d1c',
                'colors.dark_surface_color' => '#102f2c',
                'colors.link_color' => '#096e6b',
                'colors.muted_color' => '#576f68',
                'colors.border_color' => '#dfeae8',
                'header.header_bg_color' => '#001d1c',
                'header.header_text_color' => '#f0f6f4',
                'footer.footer_bg_color' => '#001d1c',
                'footer.footer_text_color' => '#8aa9a4',
                'footer.footer_link_color' => '#dfeae8',
                'tech_hero.hero_gradient_start' => '#001d1c',
                'tech_hero.hero_gradient_end' => '#01443c',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.primary_color' => '#93516c',
                'colors.secondary_color' => '#774256',
                'colors.accent_color' => '#f899d3',
                'colors.text_color' => '#27110a',
                'colors.bg_color' => '#fcf9f9',
                'colors.card_bg_color' => '#ffffff',
                'colors.dark_bg_color' => '#27110a',
                'colors.dark_surface_color' => '#39221d',
                'colors.link_color' => '#a92e02',
                'colors.muted_color' => '#7a6362',
                'colors.border_color' => '#f0e4e3',
                'header.header_bg_color' => '#27110a',
                'header.header_text_color' => '#f9f3f3',
                'footer.footer_bg_color' => '#27110a',
                'footer.footer_text_color' => '#b79a95',
                'footer.footer_link_color' => '#f0e4e3',
                'tech_hero.hero_gradient_start' => '#27110a',
                'tech_hero.hero_gradient_end' => '#5a2923',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.primary_color' => '#6d5d99',
                'colors.secondary_color' => '#594c7b',
                'colors.accent_color' => '#b3b4ff',
                'colors.text_color' => '#23101e',
                'colors.bg_color' => '#fbf9fb',
                'colors.card_bg_color' => '#ffffff',
                'colors.dark_bg_color' => '#23101e',
                'colors.dark_surface_color' => '#342231',
                'colors.link_color' => '#a20a8b',
                'colors.muted_color' => '#716474',
                'colors.border_color' => '#ece5ec',
                'header.header_bg_color' => '#23101e',
                'header.header_text_color' => '#f7f3f7',
                'footer.footer_bg_color' => '#23101e',
                'footer.footer_text_color' => '#af9aad',
                'footer.footer_link_color' => '#ece5ec',
                'tech_hero.hero_gradient_start' => '#23101e',
                'tech_hero.hero_gradient_end' => '#4e2b4d',
            ],
        ],
        'amber' => [
            'label' => 'Bernstein',
            'colors' => [
                'colors.primary_color' => '#905b2b',
                'colors.secondary_color' => '#744b25',
                'colors.accent_color' => '#fea372',
                'colors.text_color' => '#1b1802',
                'colors.bg_color' => '#fbfaf7',
                'colors.card_bg_color' => '#ffffff',
                'colors.dark_bg_color' => '#1b1802',
                'colors.dark_surface_color' => '#2e2913',
                'colors.link_color' => '#6c6101',
                'colors.muted_color' => '#716856',
                'colors.border_color' => '#eae7de',
                'header.header_bg_color' => '#1b1802',
                'header.header_text_color' => '#f7f4ef',
                'footer.footer_bg_color' => '#1b1802',
                'footer.footer_text_color' => '#a9a289',
                'footer.footer_link_color' => '#eae7de',
                'tech_hero.hero_gradient_start' => '#1b1802',
                'tech_hero.hero_gradient_end' => '#463802',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.primary_color' => '#626976',
                'colors.secondary_color' => '#4e5662',
                'colors.accent_color' => '#b5bdcb',
                'colors.text_color' => '#121822',
                'colors.bg_color' => '#f8fafc',
                'colors.card_bg_color' => '#ffffff',
                'colors.dark_bg_color' => '#121822',
                'colors.dark_surface_color' => '#222934',
                'colors.link_color' => '#59606d',
                'colors.muted_color' => '#626a76',
                'colors.border_color' => '#e3e8f0',
                'header.header_bg_color' => '#121822',
                'header.header_text_color' => '#f2f5f9',
                'footer.footer_bg_color' => '#121822',
                'footer.footer_text_color' => '#9aa2b0',
                'footer.footer_link_color' => '#e3e8f0',
                'tech_hero.hero_gradient_start' => '#121822',
                'tech_hero.hero_gradient_end' => '#333a45',
            ],
        ],
    ],
    'colorVars' => [
        'colors.primary_color' => '--tn-primary',
        'colors.secondary_color' => '--tn-primary-hover',
        'colors.accent_color' => '--tn-accent',
        'colors.code_color' => '--tn-code',
        'colors.text_color' => '--tn-text',
        'colors.bg_color' => '--tn-bg',
        'colors.card_bg_color' => '--tn-card-bg',
        'colors.dark_bg_color' => '--tn-dark-bg',
        'colors.dark_surface_color' => '--tn-dark-surface',
        'colors.link_color' => '--tn-link',
        'colors.muted_color' => '--tn-muted',
        'colors.border_color' => '--tn-border',
        'colors.success_color' => '--status-online',
        'header.header_bg_color' => '--tn-header-bg',
        'header.header_text_color' => '--tn-header-text',
        'footer.footer_bg_color' => '--tn-footer-bg',
        'footer.footer_text_color' => '--tn-footer-text',
        'footer.footer_link_color' => '--tn-footer-link',
        'tech_hero.hero_gradient_start' => '--hero-grad-start',
        'tech_hero.hero_gradient_end' => '--hero-grad-end',
    ],
    'fontAliases' => [],
    'systemFonts' => ['system', 'monospace'],
];
