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
            'layout' => ['title' => 'Schrift & Layout', 'sections' => ['typography' => 'Schrift', 'layout' => 'Layout']],
            'content' => ['title' => 'Artikelinhalt', 'sections' => ['content' => 'Artikelinhalt']],
        ],
        'Website' => [
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header', 'ticker' => 'Ticker']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => ['home' => 'Aufbau', 'hero' => 'Top-Themen', 'ressorts' => 'Ressorts und Fokus', 'newsletter' => 'Newsletter-Band'],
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
                ['title' => 'Marke', 'fields' => ['colors.brand_color', 'colors.brand_dark', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.link_color', 'colors.text_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.paper_color', 'colors.surface_color', 'colors.border_color']],
                ['title' => 'Signale', 'fields' => ['colors.use_ressort_colors']],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                ['title' => 'Schriftarten', 'fields' => ['typography.font_headline', 'typography.font_body']],
                ['title' => 'Größe und Abstand', 'fields' => ['typography.font_size_article', 'typography.condensed_headlines']],
            ],
        ],
        'layout' => [
            'title' => 'Layout',
            'preview' => '/',
            'description' => 'Breiten, Abstände und Ecken.',
            'groups' => [
                ['title' => 'Aufbau', 'fields' => ['layout.container_width', 'layout.page_width', 'layout.border_radius', 'layout.show_sidebar']],
            ],
        ],
        'header' => [
            'title' => 'Header und Menü',
            'preview' => '/',
            'description' => 'Logo, Farben und Bedienelemente im Kopf der Seite.',
            'widget' => 'menus',
            'groups' => [
                ['title' => 'Marke', 'fields' => ['header.logo_url', 'header.brand_claim']],
                ['title' => 'Service-Leiste', 'toggle' => 'header.show_topbar', 'fields' => ['header.topbar_label', 'header.show_date']],
                ['title' => 'Navigation', 'fields' => ['header.show_search', 'header.enable_sticky_nav', 'header.nav_append_ressorts']],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'fields' => ['footer.*']],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_sections_heading'],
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
            'title' => 'Top-Themen',
            'preview' => '/',
            'description' => 'Aufmacher, neueste und meistgelesene Meldungen.',
            'groups' => [
                ['title' => 'Aufmacher', 'fields' => ['rs_home.top_heading']],
                ['title' => 'Neueste Meldungen', 'fields' => ['rs_home.latest_*']],
                ['title' => 'Meistgelesen', 'fields' => ['rs_home.popular_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_latest_link']],
            ],
        ],
        'ressorts' => [
            'title' => 'Ressorts und Fokus',
            'preview' => '/',
            'description' => 'Blöcke je Kategorie und ein Schwerpunktthema.',
            'groups' => [
                ['title' => 'Ressorts', 'fields' => ['rs_home.ressort_*']],
                ['title' => 'Im Fokus', 'strip' => ['Im Fokus: '], 'fields' => ['rs_home.focus_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_section_prefix', 'texts.home_focus_link']],
            ],
        ],
        'newsletter' => [
            'title' => 'Newsletter-Band',
            'preview' => '/',
            'description' => 'Band am Ende der Startseite.',
            'groups' => [
                ['title' => 'Inhalt', 'toggle' => 'rs_home.show_newsletter', 'strip' => ['Newsletter: '], 'fields' => ['rs_home.newsletter_*']],
            ],
        ],
        'ticker' => [
            'title' => 'Ticker',
            'preview' => '/',
            'description' => 'Laufende Meldungen unter der Navigation.',
            'groups' => [
                ['title' => 'Ticker', 'toggle' => 'rs_ticker.show_ticker', 'fields' => ['rs_ticker.ticker_*']],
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
                    'fields' => ['posts.show_image', 'posts.show_date', 'posts.show_author', 'posts.show_terms', 'rs_article.show_reading_time', 'rs_article.show_updated'],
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
                    'fields' => ['posts.box_order', 'rs_article.show_comments'],
                ],
                ['title' => 'Teilen', 'toggle' => 'rs_article.show_share', 'fields' => ['posts.share_targets']],
                ['title' => 'Mehr zum Thema', 'toggle' => 'rs_article.show_related', 'fields' => ['rs_article.related_heading']],
                ['title' => 'Texte', 'fields' => ['texts.post_tags_heading']],
            ],
        ],
        'archive' => [
            'title' => 'Blog, Kategorien und Schlagwörter',
            'preview' => 'blog',
            'description' => 'Texte der Beitragsübersicht und Länge der Textauszüge.',
            'groups' => [
                [
                    'title' => 'Texte',
                    'strip' => ['Übersicht: '],
                    'fields' => ['texts.blog_eyebrow', 'texts.blog_title', 'texts.blog_empty', 'texts.latest_heading'],
                ],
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
                    'fields' => ['notfound.posts', 'notfound.posts_layout', 'notfound.posts_count'],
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
    'aliases' => ['rs_ticker' => 'ticker', 'rs_home' => 'hero', 'rs_article' => 'posts', 'advanced' => 'code', 'texts' => 'footer'],
    'contrast' => [
        'colors.text_color' => 'colors.paper_color',
        'colors.muted_color' => 'colors.paper_color',
        'colors.link_color' => 'colors.paper_color',
        'colors.accent_color' => 'colors.paper_color',
        'content.link_color' => 'colors.paper_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.brand_color', 'colors.brand_dark', 'colors.accent_color', 'colors.text_color'],
    'presets' => [
        'default' => ['label' => 'Rundschau', 'colors' => []],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.brand_color' => '#203e27',
                'colors.brand_dark' => '#162b1a',
                'colors.accent_color' => '#a644a4',
                'colors.link_color' => '#2f5736',
                'colors.text_color' => '#131917',
                'colors.muted_color' => '#596964',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f2f4f3',
                'colors.border_color' => '#dde3e0',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.brand_color' => '#4c2937',
                'colors.brand_dark' => '#351c27',
                'colors.accent_color' => '#0c866d',
                'colors.link_color' => '#6a3b4f',
                'colors.text_color' => '#1c1615',
                'colors.muted_color' => '#70605f',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f5f3f3',
                'colors.border_color' => '#e6dfe0',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.brand_color' => '#38304f',
                'colors.brand_dark' => '#262138',
                'colors.accent_color' => '#73790a',
                'colors.link_color' => '#4e446f',
                'colors.text_color' => '#1a161a',
                'colors.muted_color' => '#6a616c',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f4f3f5',
                'colors.border_color' => '#e2e0e5',
            ],
        ],
        'amber' => [
            'label' => 'Bernstein',
            'colors' => [
                'colors.brand_color' => '#4a2f17',
                'colors.brand_dark' => '#34200f',
                'colors.accent_color' => '#0b7bb0',
                'colors.link_color' => '#694222',
                'colors.text_color' => '#191712',
                'colors.muted_color' => '#6a6457',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f5f3f2',
                'colors.border_color' => '#e4e1dc',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.brand_color' => '#2f3641',
                'colors.brand_dark' => '#1f2630',
                'colors.accent_color' => '#6b7380',
                'colors.link_color' => '#454d58',
                'colors.text_color' => '#15181c',
                'colors.muted_color' => '#5e6571',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f3f4f5',
                'colors.border_color' => '#dfe1e6',
            ],
        ],
    ],
    'colorVars' => [
        'colors.brand_color' => '--rs-brand',
        'colors.brand_dark' => '--rs-brand-dark',
        'colors.accent_color' => '--rs-accent',
        'colors.link_color' => '--rs-link',
        'colors.text_color' => '--rs-text',
        'colors.muted_color' => '--rs-muted',
        'colors.paper_color' => '--rs-paper',
        'colors.surface_color' => '--rs-surface',
        'colors.border_color' => '--rs-border',
    ],
    'fontAliases' => ['source-sans-3' => 'source-sans', 'source-serif-4' => 'source-serif'],
    'systemFonts' => ['system', 'system-serif'],
];
