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
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header', 'a11y' => 'Barrierefreiheit', 'notice' => 'Hinweisbanner']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => [
                    'home' => 'Aufbau',
                    'hero' => 'Kopfbereich',
                    'quick' => 'Schnellzugriff',
                    'news' => 'Themen und Aktuelles',
                    'faq' => 'Häufige Fragen',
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
                ['title' => 'Marke', 'fields' => ['colors.brand_color', 'colors.brand_dark', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.text_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.paper_color', 'colors.surface_color', 'colors.border_color']],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                ['title' => 'Schriftarten', 'fields' => ['typography.font_heading', 'typography.font_body']],
                ['title' => 'Größe und Abstand', 'fields' => ['typography.font_size_base']],
            ],
        ],
        'layout' => [
            'title' => 'Layout',
            'preview' => '/',
            'description' => 'Breiten, Abstände und Ecken.',
            'groups' => [
                ['title' => 'Aufbau', 'fields' => ['layout.container_width', 'layout.page_width', 'layout.border_radius']],
            ],
        ],
        'header' => [
            'title' => 'Header und Menü',
            'preview' => '/',
            'description' => 'Logo, Farben und Bedienelemente im Kopf der Seite.',
            'widget' => 'menus',
            'groups' => [
                ['title' => 'Logo und Suche', 'fields' => ['header.logo_url', 'header.show_search']],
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
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_contact_heading'],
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
            'description' => 'Überschrift und Suche.',
            'groups' => [
                ['title' => 'Inhalt', 'fields' => ['kp_hero.*']],
            ],
        ],
        'quick' => [
            'title' => 'Schnellzugriff',
            'preview' => '/',
            'description' => 'Bis zu sechs Kacheln. Ohne Text oder Link entfällt eine Kachel.',
            'groups' => [
                ['title' => 'Überschrift', 'fields' => ['kp_quick.quick_heading']],
                [
                    'title' => 'Kachel 1',
                    'strip' => ['Kachel 1: '],
                    'fields' => ['kp_quick.quick_1_label', 'kp_quick.quick_1_url', 'kp_quick.quick_1_icon'],
                ],
                [
                    'title' => 'Kachel 2',
                    'strip' => ['Kachel 2: '],
                    'fields' => ['kp_quick.quick_2_label', 'kp_quick.quick_2_url', 'kp_quick.quick_2_icon'],
                ],
                [
                    'title' => 'Kachel 3',
                    'strip' => ['Kachel 3: '],
                    'fields' => ['kp_quick.quick_3_label', 'kp_quick.quick_3_url', 'kp_quick.quick_3_icon'],
                ],
                [
                    'title' => 'Kachel 4',
                    'strip' => ['Kachel 4: '],
                    'fields' => ['kp_quick.quick_4_label', 'kp_quick.quick_4_url', 'kp_quick.quick_4_icon'],
                ],
                [
                    'title' => 'Kachel 5',
                    'strip' => ['Kachel 5: '],
                    'fields' => ['kp_quick.quick_5_label', 'kp_quick.quick_5_url', 'kp_quick.quick_5_icon'],
                ],
                [
                    'title' => 'Kachel 6',
                    'strip' => ['Kachel 6: '],
                    'fields' => ['kp_quick.quick_6_label', 'kp_quick.quick_6_url', 'kp_quick.quick_6_icon'],
                ],
            ],
        ],
        'news' => [
            'title' => 'Themen und Aktuelles',
            'preview' => '/',
            'description' => 'Themenkacheln und neueste Beiträge.',
            'groups' => [
                ['title' => 'Themenbereiche', 'fields' => ['kp_home.topics_*']],
                ['title' => 'Aktuelles', 'fields' => ['kp_home.latest_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_topics_link', 'texts.home_news_link']],
            ],
        ],
        'faq' => [
            'title' => 'Häufige Fragen',
            'preview' => '/',
            'description' => 'Steht neben den aktuellen Beiträgen.',
            'groups' => [
                ['title' => 'Überschrift und Link', 'toggle' => 'kp_faq.show_faq', 'fields' => ['kp_faq.faq_heading', 'kp_faq.faq_more_*']],
                [
                    'title' => 'Fragen',
                    'fields' => ['kp_faq.faq_1_*', 'kp_faq.faq_2_*', 'kp_faq.faq_3_*', 'kp_faq.faq_4_*', 'kp_faq.faq_5_*', 'kp_faq.faq_6_*'],
                ],
            ],
        ],
        'a11y' => [
            'title' => 'Barrierefreiheit',
            'preview' => '/',
            'description' => 'Leiste mit Werkzeugen über dem Header.',
            'groups' => [
                [
                    'title' => 'Werkzeuge',
                    'toggle' => 'header.show_a11y_bar',
                    'fields' => ['header.show_textsize', 'header.show_contrast', 'header.easy_language_url', 'header.sign_language_url'],
                ],
            ],
        ],
        'notice' => [
            'title' => 'Hinweisbanner',
            'preview' => '/',
            'description' => 'Wichtige Meldung oben auf der Website.',
            'groups' => [
                ['title' => 'Hinweis', 'toggle' => 'kp_notice.show_notice', 'fields' => ['kp_notice.notice_*']],
            ],
        ],
        'contact' => [
            'title' => 'Kontakt',
            'preview' => 'contact',
            'description' => 'Diese Angaben stehen in der Kontaktbox, auf der Kontaktseite und im Footer.',
            'groups' => [
                ['title' => 'Kontaktbox', 'fields' => ['kp_service.service_*', 'kp_service.cta_*']],
                [
                    'title' => 'Angaben',
                    'fields' => ['kp_service.organisation', 'kp_service.address', 'kp_service.phone', 'kp_service.email', 'kp_service.hours'],
                ],
            ],
        ],
        'posts' => [
            'title' => 'Beiträge',
            'preview' => 'post',
            'description' => 'Aufbau einzelner Beiträge.',
            'groups' => [
                ['title' => 'Angaben zum Beitrag', 'fields' => ['posts.show_image', 'posts.show_date', 'posts.show_author', 'posts.show_terms']],
                ['title' => 'Inhaltsverzeichnis', 'toggle' => 'layout.show_toc', 'fields' => ['layout.toc_min_headings']],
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
                    'fields' => ['posts.box_order', 'kp_service.feedback', 'article.show_comments'],
                ],
                ['title' => 'Teilen', 'toggle' => 'posts.show_share', 'fields' => ['posts.share_targets']],
                ['title' => 'Texte', 'fields' => ['texts.post_tags_heading', 'texts.post_related_heading']],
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
                    'fields' => ['texts.blog_text', 'texts.blog_empty', 'texts.topics_title', 'texts.topics_text', 'texts.tags_title', 'texts.tags_text'],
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
                    'fields' => ['texts.search_title', 'texts.search_label', 'texts.search_placeholder', 'texts.search_button', 'texts.search_intro', 'texts.search_empty', 'texts.search_tips_title', 'texts.search_tips'],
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
                    'fields' => ['texts.notfound_eyebrow', 'texts.notfound_title', 'texts.notfound_text', 'texts.notfound_button', 'texts.notfound_topics', 'texts.notfound_quick'],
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
        'kp_notice' => 'notice',
        'kp_hero' => 'hero',
        'kp_quick' => 'quick',
        'kp_home' => 'news',
        'kp_faq' => 'faq',
        'kp_service' => 'contact',
        'article' => 'boxes',
        'advanced' => 'code',
        'texts' => 'footer',
    ],
    'contrast' => [
        'colors.text_color' => 'colors.paper_color',
        'colors.muted_color' => 'colors.paper_color',
        'content.link_color' => 'colors.paper_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.brand_color', 'colors.brand_dark', 'colors.accent_color', 'colors.text_color'],
    'presets' => [
        'default' => ['label' => 'Kompass', 'colors' => []],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.brand_color' => '#055f29',
                'colors.brand_dark' => '#074018',
                'colors.accent_color' => '#febbe4',
                'colors.text_color' => '#1a271d',
                'colors.muted_color' => '#4c5c4d',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f2f6f2',
                'colors.border_color' => '#d3ded4',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.brand_color' => '#7e2b52',
                'colors.brand_dark' => '#541e37',
                'colors.accent_color' => '#0df2e4',
                'colors.text_color' => '#2e1e24',
                'colors.muted_color' => '#655058',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f8f3f5',
                'colors.border_color' => '#e4d6db',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.brand_color' => '#543d89',
                'colors.brand_dark' => '#37295c',
                'colors.accent_color' => '#b6e767',
                'colors.text_color' => '#24212f',
                'colors.muted_color' => '#575467',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f5f4f9',
                'colors.border_color' => '#dbd8e5',
            ],
        ],
        'petrol' => [
            'label' => 'Petrol',
            'colors' => [
                'colors.brand_color' => '#065a5d',
                'colors.brand_dark' => '#013c3e',
                'colors.accent_color' => '#fec3b7',
                'colors.text_color' => '#132728',
                'colors.muted_color' => '#425c5d',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f0f6f6',
                'colors.border_color' => '#cededf',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.brand_color' => '#474f5b',
                'colors.brand_dark' => '#2e3440',
                'colors.accent_color' => '#cbd4e2',
                'colors.text_color' => '#1d242e',
                'colors.muted_color' => '#505763',
                'colors.paper_color' => '#ffffff',
                'colors.surface_color' => '#f2f5f9',
                'colors.border_color' => '#d4dbe6',
            ],
        ],
    ],
    'colorVars' => [
        'colors.brand_color' => '--kp-brand',
        'colors.brand_dark' => '--kp-brand-dark',
        'colors.accent_color' => '--kp-accent',
        'colors.text_color' => '--kp-text',
        'colors.muted_color' => '--kp-muted',
        'colors.paper_color' => '--kp-paper',
        'colors.surface_color' => '--kp-surface',
        'colors.border_color' => '--kp-border',
    ],
    'fontAliases' => ['source-sans-3' => 'source-sans', 'atkinson-hyperlegible' => 'atkinson'],
    'systemFonts' => ['system'],
];
