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
            'colors' => ['title' => 'Farben', 'sections' => ['colors' => 'Allgemein', 'dark' => 'Dunkles Design']],
            'layout' => ['title' => 'Schrift & Layout', 'sections' => ['typography' => 'Schrift', 'layout' => 'Layout']],
            'content' => ['title' => 'Artikelinhalt', 'sections' => ['content' => 'Artikelinhalt']],
        ],
        'Website' => [
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => ['home' => 'Aufbau', 'hero' => 'Vorstellung', 'stream' => 'Beiträge und Themen', 'newsletter' => 'Newsletter-Box'],
            ],
            'contact' => ['title' => 'Kontakt', 'sections' => ['contact' => 'Kontakt']],
        ],
        'Inhalte' => [
            'posts' => ['title' => 'Beiträge', 'sections' => ['posts' => 'Beiträge', 'boxes' => 'Unter dem Beitrag', 'author' => 'Autorenbox']],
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
                ['title' => 'Marke', 'fields' => ['colors.accent_color', 'colors.accent_hover']],
                ['title' => 'Texte und Links', 'fields' => ['colors.ink_color', 'colors.text_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.paper_color', 'colors.surface_color', 'colors.border_color']],
            ],
        ],
        'dark' => [
            'title' => 'Dunkles Design',
            'preview' => '/',
            'description' => 'Farben, wenn Besucher das dunkle Design nutzen.',
            'groups' => [
                [
                    'title' => 'Farben',
                    'fields' => ['colors.dark_paper_color', 'colors.dark_surface_color', 'colors.dark_text_color', 'colors.dark_muted_color', 'colors.dark_accent_color', 'colors.dark_border_color'],
                ],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                ['title' => 'Schriftarten', 'fields' => ['typography.font_heading', 'typography.font_body', 'typography.font_ui']],
                [
                    'title' => 'Größe und Abstand',
                    'fields' => ['typography.font_size_base', 'typography.line_height_base', 'typography.enable_dropcap'],
                ],
            ],
        ],
        'layout' => [
            'title' => 'Layout',
            'preview' => '/',
            'description' => 'Breiten, Abstände und Ecken.',
            'groups' => [
                ['title' => 'Aufbau', 'fields' => ['layout.content_width', 'layout.wide_width', 'layout.page_width', 'layout.border_radius']],
            ],
        ],
        'header' => [
            'title' => 'Header und Menü',
            'preview' => '/',
            'description' => 'Logo, Farben und Bedienelemente im Kopf der Seite.',
            'widget' => 'menus',
            'groups' => [
                ['title' => 'Logo', 'fields' => ['header.logo_url', 'header.show_tagline']],
                ['title' => 'Verhalten', 'fields' => ['header.enable_sticky_header', 'header.show_search']],
                ['title' => 'Hell und dunkel', 'fields' => ['header.show_darkmode_toggle', 'header.color_scheme']],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'fields' => ['footer.footer_tagline', 'footer.footer_copyright']],
                ['title' => 'Nach oben', 'fields' => ['footer.show_back_to_top']],
            ],
        ],
        'home' => [
            'title' => 'Aufbau der Startseite',
            'preview' => '/',
            'description' => 'Reihenfolge der Abschnitte. Inhalte stehen in den Abschnitten selbst.',
            'overview' => [
                'feder_home.show_featured' => ['Hervorgehobener Beitrag', 'stream'],
                'feder_home.show_topics' => ['Themen', 'stream'],
                'feder_home.show_newsletter' => ['Newsletter-Box', 'newsletter'],
            ],
            'groups' => [
                ['title' => 'Reihenfolge', 'fields' => ['home.section_order']],
            ],
        ],
        'hero' => [
            'title' => 'Vorstellung',
            'preview' => '/',
            'description' => 'Begrüßung ganz oben.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Intro: '], 'fields' => ['feder_home.intro_*']],
            ],
        ],
        'stream' => [
            'title' => 'Beiträge und Themen',
            'preview' => '/',
            'description' => 'Hervorgehobener Beitrag, Beitragsliste und Themen.',
            'groups' => [
                ['title' => 'Hervorgehobener Beitrag', 'toggle' => 'feder_home.show_featured', 'fields' => []],
                ['title' => 'Beitragsliste', 'fields' => ['feder_home.stream_*']],
                ['title' => 'Themen', 'toggle' => 'feder_home.show_topics', 'fields' => ['feder_home.topics_heading']],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter-Box',
            'preview' => '/',
            'description' => 'Box am Ende der Startseite.',
            'groups' => [
                ['title' => 'Inhalt', 'toggle' => 'feder_home.show_newsletter', 'strip' => ['Box: '], 'fields' => ['feder_home.newsletter_*']],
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
                [
                    'title' => 'Angaben zum Beitrag',
                    'fields' => ['posts.show_image', 'posts.show_date', 'posts.show_author', 'posts.show_terms', 'feder_article.show_reading_time', 'feder_article.show_progress_bar'],
                ],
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
                    'fields' => ['posts.box_order', 'feder_article.show_author_box', 'feder_article.show_post_navigation', 'feder_article.show_comments'],
                ],
                ['title' => 'Teilen', 'toggle' => 'feder_article.show_share', 'fields' => ['posts.share_targets']],
                ['title' => 'Verwandte Beiträge', 'toggle' => 'feder_article.show_related', 'fields' => ['feder_article.related_heading']],
            ],
        ],
        'author' => [
            'title' => 'Autorenbox',
            'preview' => 'post',
            'description' => 'Erscheint unter Beiträgen und in der Vorstellung auf der Startseite.',
            'groups' => [
                ['title' => 'Person', 'fields' => ['feder_author.author_*']],
                ['title' => 'Profile', 'fields' => ['feder_author.social_*', 'feder_author.show_rss']],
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
                    'fields' => ['texts.search_eyebrow', 'texts.search_title', 'texts.search_placeholder', 'texts.search_button', 'texts.search_empty'],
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
                    'fields' => ['texts.notfound_eyebrow', 'texts.notfound_title', 'texts.notfound_text', 'texts.notfound_button'],
                ],
                [
                    'title' => 'Artikelvorschläge',
                    'strip' => ['Fehlerseite: '],
                    'fields' => ['notfound.posts', 'texts.notfound_latest', 'notfound.posts_layout', 'notfound.posts_count'],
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
    'aliases' => ['feder_author' => 'author', 'feder_home' => 'hero', 'feder_article' => 'posts', 'advanced' => 'code', 'texts' => 'archive'],
    'contrast' => [
        'colors.text_color' => 'colors.paper_color',
        'colors.muted_color' => 'colors.paper_color',
        'colors.ink_color' => 'colors.paper_color',
        'colors.accent_color' => 'colors.paper_color',
        'colors.dark_text_color' => 'colors.dark_paper_color',
        'colors.dark_muted_color' => 'colors.dark_paper_color',
        'colors.dark_accent_color' => 'colors.dark_paper_color',
        'content.link_color' => 'colors.paper_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.accent_color', 'colors.ink_color', 'colors.text_color', 'colors.surface_color'],
    'presets' => [
        'default' => ['label' => 'Feder', 'colors' => []],
        'ocean' => [
            'label' => 'Ozean',
            'colors' => [
                'colors.accent_color' => '#045a85',
                'colors.accent_hover' => '#044466',
                'colors.ink_color' => '#1c1d22',
                'colors.text_color' => '#2b2c33',
                'colors.muted_color' => '#636370',
                'colors.paper_color' => '#f9f7fd',
                'colors.surface_color' => '#ffffff',
                'colors.border_color' => '#e0dcea',
                'colors.dark_paper_color' => '#131216',
                'colors.dark_surface_color' => '#1a1a20',
                'colors.dark_text_color' => '#e7e3f0',
                'colors.dark_muted_color' => '#a09cad',
                'colors.dark_accent_color' => '#64b7e8',
                'colors.dark_border_color' => '#2d2e37',
            ],
        ],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.accent_color' => '#05652d',
                'colors.accent_hover' => '#014d1f',
                'colors.ink_color' => '#181f1e',
                'colors.text_color' => '#252f2e',
                'colors.muted_color' => '#576869',
                'colors.paper_color' => '#f3fafb',
                'colors.surface_color' => '#ffffff',
                'colors.border_color' => '#d0e2e6',
                'colors.dark_paper_color' => '#0f1414',
                'colors.dark_surface_color' => '#151d1d',
                'colors.dark_text_color' => '#d8e9ec',
                'colors.dark_muted_color' => '#8ea4a6',
                'colors.dark_accent_color' => '#80bf83',
                'colors.dark_border_color' => '#263131',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.accent_color' => '#5b4094',
                'colors.accent_hover' => '#453073',
                'colors.ink_color' => '#201c1f',
                'colors.text_color' => '#312a2f',
                'colors.muted_color' => '#6d6067',
                'colors.paper_color' => '#fdf6f8',
                'colors.surface_color' => '#ffffff',
                'colors.border_color' => '#ead9df',
                'colors.dark_paper_color' => '#151113',
                'colors.dark_surface_color' => '#1f191d',
                'colors.dark_text_color' => '#f0e0e5',
                'colors.dark_muted_color' => '#ac99a1',
                'colors.dark_accent_color' => '#ada1ec',
                'colors.dark_border_color' => '#342c32',
            ],
        ],
        'petrol' => [
            'label' => 'Petrol',
            'colors' => [
                'colors.accent_color' => '#066064',
                'colors.accent_hover' => '#01494c',
                'colors.ink_color' => '#191e21',
                'colors.text_color' => '#272e33',
                'colors.muted_color' => '#5b6670',
                'colors.paper_color' => '#f6f8fe',
                'colors.surface_color' => '#ffffff',
                'colors.border_color' => '#d7dfec',
                'colors.dark_paper_color' => '#101316',
                'colors.dark_surface_color' => '#171c20',
                'colors.dark_text_color' => '#dfe6f2',
                'colors.dark_muted_color' => '#95a0af',
                'colors.dark_accent_color' => '#46c2c3',
                'colors.dark_border_color' => '#283036',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.accent_color' => '#4d5460',
                'colors.accent_hover' => '#39404b',
                'colors.ink_color' => '#1b1d22',
                'colors.text_color' => '#292d34',
                'colors.muted_color' => '#5d6571',
                'colors.paper_color' => '#f6f9fe',
                'colors.surface_color' => '#ffffff',
                'colors.border_color' => '#d7dfec',
                'colors.dark_paper_color' => '#111316',
                'colors.dark_surface_color' => '#181b20',
                'colors.dark_text_color' => '#dee6f2',
                'colors.dark_muted_color' => '#97a0ad',
                'colors.dark_accent_color' => '#a5aebb',
                'colors.dark_border_color' => '#2a2f37',
            ],
        ],
    ],
    'colorVars' => [
        'colors.accent_color' => '--fdr-accent',
        'colors.accent_hover' => '--fdr-accent-hover',
        'colors.ink_color' => '--fdr-ink',
        'colors.text_color' => '--fdr-text',
        'colors.muted_color' => '--fdr-muted',
        'colors.paper_color' => '--fdr-paper',
        'colors.surface_color' => '--fdr-surface',
        'colors.border_color' => '--fdr-border',
        'colors.dark_accent_color' => '--fdr-accent',
        'colors.dark_text_color' => '--fdr-ink',
        'colors.dark_muted_color' => '--fdr-muted',
        'colors.dark_paper_color' => '--fdr-paper',
        'colors.dark_surface_color' => '--fdr-surface',
        'colors.dark_border_color' => '--fdr-border',
    ],
    'fontAliases' => ['source-sans-3' => 'source-sans', 'source-serif-4' => 'source-serif'],
    'systemFonts' => ['system', 'system-serif'],
];
