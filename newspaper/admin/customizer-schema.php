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
                'sections' => ['home' => 'Aufbau', 'hero' => 'Kopfkarte', 'sections' => 'Meldungen', 'info' => 'Info-Boxen'],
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
                ['title' => 'Texte', 'fields' => ['colors.ink_color', 'colors.ink_mid', 'colors.ink_dim', 'colors.ink_ghost']],
                ['title' => 'Marke', 'fields' => ['colors.accent_color', 'colors.accent_hover']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.paper_color', 'colors.surface_color', 'colors.border_color']],
                ['title' => 'Signale', 'fields' => ['colors.live_color']],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                [
                    'title' => 'Schriftarten',
                    'fields' => ['typography.font_family_display', 'typography.font_family_base', 'typography.font_family_mono'],
                ],
                ['title' => 'Größe und Abstand', 'fields' => ['typography.font_size_base', 'typography.line_height_base']],
            ],
        ],
        'layout' => [
            'title' => 'Layout',
            'preview' => '/',
            'description' => 'Breiten, Abstände und Ecken.',
            'groups' => [
                ['title' => 'Aufbau', 'fields' => ['layout.container_width', 'layout.page_width', 'layout.section_spacing', 'layout.border_radius']],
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
                ['title' => 'Marke', 'fields' => ['header.logo_url', 'header.masthead_brand']],
                ['title' => 'Verhalten', 'fields' => ['header.enable_sticky_header', 'header.show_topics_bar', 'header.show_search']],
                ['title' => 'Obere Leiste', 'toggle' => 'header.show_utility_bar', 'strip' => ['Utility-Bar '], 'fields' => ['header.utility_*']],
                ['title' => 'Profile', 'fields' => ['header.social_*']],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Footer-'], 'fields' => ['footer.footer_tagline', 'footer.footer_copyright']],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_resources_heading', 'texts.footer_portal_heading'],
                ],
                ['title' => 'Partner', 'toggle' => 'footer.show_partner_strip', 'fields' => ['footer.partner_links']],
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
            'title' => 'Kopfkarte',
            'preview' => '/',
            'description' => 'Karte ganz oben.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['Hero '], 'fields' => ['news_hero.*']],
            ],
        ],
        'sections' => [
            'title' => 'Meldungen',
            'preview' => '/',
            'description' => 'Überschriften der Abschnitte.',
            'groups' => [
                [
                    'title' => 'Überschriften',
                    'fields' => ['news_content.breaking_heading', 'news_content.show_breaking_label', 'news_content.archive_heading', 'news_content.feed_*'],
                ],
            ],
        ],
        'info' => [
            'title' => 'Info-Boxen',
            'preview' => '/',
            'description' => 'Zwei Boxen nebeneinander.',
            'groups' => [
                ['title' => 'Links', 'strip' => ['Info-Box links: '], 'fields' => ['news_content.info_left_*']],
                ['title' => 'Rechts', 'strip' => ['Info-Box rechts: '], 'fields' => ['news_content.info_right_*']],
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
                    'fields' => ['texts.notfound_eyebrow', 'texts.notfound_title', 'texts.notfound_heading', 'texts.notfound_text', 'texts.notfound_hint', 'texts.notfound_button'],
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
    'aliases' => ['news_hero' => 'hero', 'news_content' => 'sections', 'article' => 'boxes', 'advanced' => 'code', 'texts' => 'footer'],
    'contrast' => [
        'colors.ink_color' => 'colors.paper_color',
        'colors.ink_mid' => 'colors.paper_color',
        'colors.ink_dim' => 'colors.paper_color',
        'colors.ink_ghost' => 'colors.paper_color',
        'colors.accent_color' => 'colors.paper_color',
        'content.link_color' => 'colors.paper_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.ink_color', 'colors.accent_color', 'colors.ink_ghost', 'colors.paper_color'],
    'presets' => [
        'default' => ['label' => 'CMS Newspaper', 'colors' => []],
        'ocean' => [
            'label' => 'Ozean',
            'colors' => [
                'colors.ink_color' => '#0b0b0a',
                'colors.ink_mid' => '#3b3b3a',
                'colors.ink_dim' => '#6c6c6b',
                'colors.ink_ghost' => '#70706f',
                'colors.paper_color' => '#f9f9f8',
                'colors.surface_color' => '#ffffff',
                'colors.accent_color' => '#0472a8',
                'colors.accent_hover' => '#065d8a',
                'colors.border_color' => '#e5e5e3',
            ],
        ],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.ink_color' => '#0c0a0b',
                'colors.ink_mid' => '#3c3a3b',
                'colors.ink_dim' => '#6d6b6c',
                'colors.ink_ghost' => '#716f70',
                'colors.paper_color' => '#faf8f9',
                'colors.surface_color' => '#ffffff',
                'colors.accent_color' => '#06813a',
                'colors.accent_hover' => '#07692f',
                'colors.border_color' => '#e7e4e4',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.ink_color' => '#0a0b0c',
                'colors.ink_mid' => '#3a3b3c',
                'colors.ink_dim' => '#6b6c6d',
                'colors.ink_ghost' => '#6f7071',
                'colors.paper_color' => '#f8f9fa',
                'colors.surface_color' => '#ffffff',
                'colors.accent_color' => '#b92271',
                'colors.accent_hover' => '#971c5c',
                'colors.border_color' => '#e3e5e7',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.ink_color' => '#0a0b0a',
                'colors.ink_mid' => '#3a3b3a',
                'colors.ink_dim' => '#6b6c6b',
                'colors.ink_ghost' => '#6f706f',
                'colors.paper_color' => '#f8f9f8',
                'colors.surface_color' => '#ffffff',
                'colors.accent_color' => '#7748cd',
                'colors.accent_hover' => '#613ba8',
                'colors.border_color' => '#e3e6e5',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.ink_color' => '#0a0b0c',
                'colors.ink_mid' => '#3a3b3c',
                'colors.ink_dim' => '#6b6c6d',
                'colors.ink_ghost' => '#6f7071',
                'colors.paper_color' => '#f8f9fa',
                'colors.surface_color' => '#ffffff',
                'colors.accent_color' => '#646b78',
                'colors.accent_hover' => '#505764',
                'colors.border_color' => '#e4e5e7',
            ],
        ],
    ],
    'colorVars' => [
        'colors.ink_color' => '--news-ink',
        'colors.ink_mid' => '--news-ink-mid',
        'colors.ink_dim' => '--news-ink-dim',
        'colors.ink_ghost' => '--news-ink-ghost',
        'colors.paper_color' => '--news-paper',
        'colors.surface_color' => '--news-surface',
        'colors.accent_color' => '--news-accent',
        'colors.accent_hover' => '--news-accent-hover',
        'colors.border_color' => '--news-rule',
        'colors.live_color' => '--news-live',
    ],
    'fontAliases' => [
        'source-sans-3' => 'source-sans',
        'source-serif-4' => 'source-serif',
        'playfair-display' => 'playfair',
        'ibm-plex-mono' => 'plex-mono',
        'jetbrains-mono' => 'jetbrains',
    ],
    'systemFonts' => ['system', 'system-mono'],
];
