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
                'sections' => [
                    'home' => 'Aufbau',
                    'hero' => 'Kopfbereich',
                    'status' => 'Sendungsstatus',
                    'stats' => 'Kennzahlen',
                    'services' => 'Leistungen und Partner',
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
                    'title' => 'Sendungsstatus',
                    'fields' => ['colors.status_warehouse', 'colors.status_picked', 'colors.status_transit', 'colors.status_delivered', 'colors.status_delayed', 'colors.status_returned'],
                ],
                ['title' => 'Marke', 'fields' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.text_color', 'colors.muted_color']],
                [
                    'title' => 'Flächen und Linien',
                    'fields' => ['colors.dark_bg_color', 'colors.bg_color', 'colors.card_bg_color', 'colors.border_color'],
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
                    'fields' => ['typography.font_family_base', 'typography.font_family_heading', 'typography.font_family_data'],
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
                ['title' => 'Verhalten', 'strip' => ['Header-', 'Header '], 'fields' => ['header.header_height', 'layout.enable_sticky_header']],
                ['title' => 'Sendungssuche', 'toggle' => 'header.show_tracking_quick_search', 'fields' => ['header.tracking_placeholder']],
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
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_service_heading', 'texts.footer_account_heading'],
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
                    'fields' => ['logistics_hero.hero_badge', 'logistics_hero.hero_headline', 'logistics_hero.hero_subline'],
                ],
                ['title' => 'Buttons', 'fields' => ['logistics_hero.hero_cta_label', 'logistics_hero.hero_tracking_cta_label']],
                ['title' => 'Eckdaten', 'strip' => ['Eckdaten '], 'fields' => ['logistics_hero.hero_stat_*']],
            ],
        ],
        'status' => [
            'title' => 'Sendungsstatus',
            'preview' => '/',
            'description' => 'Überschrift und Beschriftungen der Status.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['Status-Label: '], 'fields' => ['logistics_tracking.*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_status_eyebrow', 'texts.home_status_text']],
            ],
        ],
        'stats' => [
            'title' => 'Kennzahlen',
            'preview' => '/',
            'description' => 'Beispielzahlen und ihre Beschriftung.',
            'groups' => [
                ['title' => 'Beispielinhalte', 'fields' => ['logistics_content.show_demo_content']],
                ['title' => 'Darstellung', 'fields' => ['layout.enable_dashboard_mode', 'layout.kpi_columns']],
                ['title' => 'Beschriftungen', 'strip' => ['KPI: '], 'fields' => ['logistics_content.kpi_*']],
                [
                    'title' => 'Weitere Texte',
                    'fields' => ['texts.home_shipments_eyebrow', 'texts.home_shipments_heading', 'texts.home_shipments_text', 'texts.home_stats_eyebrow', 'texts.home_stats_heading', 'texts.home_stats_text'],
                ],
            ],
        ],
        'services' => [
            'title' => 'Leistungen und Partner',
            'preview' => '/',
            'description' => 'Überschriften der Abschnitte.',
            'groups' => [
                [
                    'title' => 'Texte',
                    'fields' => ['logistics_content.services_section_title', 'logistics_content.network_section_title', 'logistics_content.capacity_*'],
                ],
                [
                    'title' => 'Weitere Texte',
                    'fields' => ['texts.home_services_eyebrow', 'texts.home_services_text', 'texts.home_service_1_title', 'texts.home_service_1_text', 'texts.home_service_2_title', 'texts.home_service_2_text', 'texts.home_service_3_title', 'texts.home_service_3_text', 'texts.home_service_4_title', 'texts.home_service_4_text', 'texts.home_capacity_eyebrow', 'texts.home_capacity_text', 'texts.home_partners_eyebrow', 'texts.home_partners_text'],
                ],
            ],
        ],
        'cta' => [
            'title' => 'Aufruf zur Registrierung',
            'preview' => '/',
            'description' => 'Band am Ende der Startseite. Erscheint nur, wenn die Registrierung offen ist.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['CTA-Sektion ', 'CTA-', 'CTA – '], 'fields' => ['logistics_content.cta_*']],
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
    'aliases' => [
        'logistics_hero' => 'hero',
        'logistics_tracking' => 'status',
        'logistics_content' => 'stats',
        'article' => 'boxes',
        'advanced' => 'code',
        'texts' => 'footer',
    ],
    'contrast' => [
        'colors.text_color' => 'colors.bg_color',
        'colors.muted_color' => 'colors.bg_color',
        'header.header_text_color' => 'header.header_bg_color',
        'footer.footer_text_color' => 'footer.footer_bg_color',
        'footer.footer_link_color' => 'footer.footer_bg_color',
        'content.link_color' => 'colors.bg_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color', 'colors.text_color'],
    'presets' => [
        'default' => ['label' => 'LogiLink', 'colors' => []],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.primary_color' => '#20793d',
                'colors.secondary_color' => '#0e6231',
                'colors.accent_color' => '#f288dd',
                'colors.dark_bg_color' => '#022013',
                'colors.text_color' => '#011d15',
                'colors.bg_color' => '#f2f6f4',
                'colors.card_bg_color' => '#ffffff',
                'colors.muted_color' => '#577162',
                'colors.border_color' => '#d4ddd7',
                'header.header_bg_color' => '#022013',
                'header.header_text_color' => '#e6f4e4',
                'footer.footer_bg_color' => '#022013',
                'footer.footer_text_color' => '#8fa99b',
                'footer.footer_link_color' => '#cfe7c3',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.primary_color' => '#9b436a',
                'colors.secondary_color' => '#7f3453',
                'colors.accent_color' => '#15d0b7',
                'colors.dark_bg_color' => '#2b1016',
                'colors.text_color' => '#270f12',
                'colors.bg_color' => '#f8f4f4',
                'colors.card_bg_color' => '#ffffff',
                'colors.muted_color' => '#7e6167',
                'colors.border_color' => '#e2d7d9',
                'header.header_bg_color' => '#2b1016',
                'header.header_text_color' => '#fde9f2',
                'footer.footer_bg_color' => '#2b1016',
                'footer.footer_text_color' => '#b6999e',
                'footer.footer_link_color' => '#f9d1ea',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.primary_color' => '#6c55a5',
                'colors.secondary_color' => '#584286',
                'colors.accent_color' => '#a7c232',
                'colors.dark_bg_color' => '#1f142a',
                'colors.text_color' => '#1f1224',
                'colors.bg_color' => '#f6f4f7',
                'colors.card_bg_color' => '#ffffff',
                'colors.muted_color' => '#6f647c',
                'colors.border_color' => '#dbd8e2',
                'header.header_bg_color' => '#1f142a',
                'header.header_text_color' => '#ededff',
                'footer.footer_bg_color' => '#1f142a',
                'footer.footer_text_color' => '#a79cb3',
                'footer.footer_link_color' => '#d8dcfe',
            ],
        ],
        'petrol' => [
            'label' => 'Petrol',
            'colors' => [
                'colors.primary_color' => '#03757a',
                'colors.secondary_color' => '#025d63',
                'colors.accent_color' => '#fd9089',
                'colors.dark_bg_color' => '#001e24',
                'colors.text_color' => '#001b24',
                'colors.bg_color' => '#f2f6f7',
                'colors.card_bg_color' => '#ffffff',
                'colors.muted_color' => '#4f7076',
                'colors.border_color' => '#d1ddde',
                'header.header_bg_color' => '#001e24',
                'header.header_text_color' => '#ddf5f3',
                'footer.footer_bg_color' => '#001e24',
                'footer.footer_text_color' => '#89a8ae',
                'footer.footer_link_color' => '#b6ebe4',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.primary_color' => '#5f6773',
                'colors.secondary_color' => '#4b525e',
                'colors.accent_color' => '#acb4c2',
                'colors.dark_bg_color' => '#141a24',
                'colors.text_color' => '#121822',
                'colors.bg_color' => '#f3f5f8',
                'colors.card_bg_color' => '#ffffff',
                'colors.muted_color' => '#626a77',
                'colors.border_color' => '#d5dbe3',
                'header.header_bg_color' => '#141a24',
                'header.header_text_color' => '#e7f0fe',
                'footer.footer_bg_color' => '#141a24',
                'footer.footer_text_color' => '#9aa2b0',
                'footer.footer_link_color' => '#d6dfee',
            ],
        ],
    ],
    'colorVars' => [
        'colors.primary_color' => '--ll-primary',
        'colors.secondary_color' => '--ll-primary-hover',
        'colors.accent_color' => '--ll-accent',
        'colors.dark_bg_color' => '--ll-ink',
        'colors.bg_color' => '--ll-paper',
        'colors.card_bg_color' => '--ll-surface',
        'colors.text_color' => '--ll-text',
        'colors.muted_color' => '--ll-text-mute',
        'colors.border_color' => '--ll-rule',
        'colors.status_warehouse' => '--status-warehouse',
        'colors.status_picked' => '--status-picked',
        'colors.status_transit' => '--status-transit',
        'colors.status_delivered' => '--status-delivered',
        'colors.status_delayed' => '--status-delayed',
        'colors.status_returned' => '--status-returned',
        'header.header_bg_color' => '--ll-header-bg',
        'header.header_text_color' => '--ll-header-text',
        'footer.footer_bg_color' => '--ll-footer-bg',
        'footer.footer_text_color' => '--ll-footer-text',
        'footer.footer_link_color' => '--ll-footer-link',
    ],
    'fontAliases' => [],
    'systemFonts' => ['monospace'],
];
