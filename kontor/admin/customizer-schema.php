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
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer', 'cta' => 'Abschluss-Band']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => [
                    'home' => 'Aufbau',
                    'hero' => 'Kopfbereich',
                    'trust' => 'Referenzen',
                    'services' => 'Leistungen',
                    'about' => 'Über uns',
                    'stats' => 'Kennzahlen',
                    'process' => 'Ablauf',
                    'testimonial' => 'Kundenstimme',
                    'faq' => 'Häufige Fragen',
                    'news' => 'Aktuelles',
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
                ['title' => 'Marke', 'fields' => ['colors.primary_color', 'colors.primary_hover', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.ink_color', 'colors.text_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.paper_color', 'colors.sand_color', 'colors.border_color']],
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
                ['title' => 'Aufbau', 'fields' => ['layout.container_width', 'layout.page_width', 'layout.border_radius', 'layout.page_sidebar']],
            ],
        ],
        'header' => [
            'title' => 'Header und Menü',
            'preview' => '/',
            'description' => 'Logo, Farben und Bedienelemente im Kopf der Seite.',
            'widget' => 'menus',
            'groups' => [
                ['title' => 'Logo und Verhalten', 'fields' => ['header.logo_url', 'header.enable_sticky_header']],
                ['title' => 'Kontaktleiste', 'toggle' => 'header.show_contact_bar', 'fields' => ['header.contact_bar_text']],
                ['title' => 'Button', 'fields' => ['header.header_cta_*']],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'fields' => ['footer.footer_*']],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_contact_heading', 'texts.footer_services_heading'],
                ],
            ],
        ],
        'home' => [
            'title' => 'Aufbau der Startseite',
            'preview' => '/',
            'description' => 'Reihenfolge der Abschnitte. Inhalte stehen in den Abschnitten selbst.',
            'overview' => [
                'kt_trust.show_trust' => ['Referenzen', 'trust'],
                'kt_about.show_about' => ['Über uns', 'about'],
                'kt_stats.show_stats' => ['Kennzahlen', 'stats'],
                'kt_process.show_process' => ['Ablauf', 'process'],
                'kt_testimonial.show_testimonial' => ['Kundenstimme', 'testimonial'],
                'kt_faq.show_faq' => ['Häufige Fragen', 'faq'],
                'kt_news.show_news' => ['Aktuelles', 'news'],
            ],
            'groups' => [
                ['title' => 'Reihenfolge', 'fields' => ['home.section_order']],
            ],
        ],
        'hero' => [
            'title' => 'Kopfbereich',
            'preview' => '/',
            'description' => 'Oberster Abschnitt der Startseite.',
            'groups' => [
                ['title' => 'Texte', 'fields' => ['kt_hero.eyebrow', 'kt_hero.headline', 'kt_hero.text', 'kt_hero.trust_points']],
                ['title' => 'Buttons', 'fields' => ['kt_hero.cta_*']],
                ['title' => 'Bild und Plakette', 'fields' => ['kt_hero.image_url', 'kt_hero.badge_*']],
            ],
        ],
        'trust' => [
            'title' => 'Referenzen',
            'preview' => '/',
            'description' => 'Namen von Kunden oder Partnern.',
            'groups' => [
                ['title' => 'Inhalt', 'toggle' => 'kt_trust.show_trust', 'fields' => ['kt_trust.trust_*']],
            ],
        ],
        'services' => [
            'title' => 'Leistungen',
            'preview' => '/',
            'description' => 'Bis zu sechs Karten. Ohne Titel entfällt eine Karte.',
            'groups' => [
                ['title' => 'Texte', 'fields' => ['kt_services.services_*']],
                [
                    'title' => 'Leistung 1',
                    'strip' => ['Leistung 1: '],
                    'fields' => ['kt_services.service_1_title', 'kt_services.service_1_text', 'kt_services.service_1_icon', 'kt_services.service_1_url'],
                ],
                [
                    'title' => 'Leistung 2',
                    'strip' => ['Leistung 2: '],
                    'fields' => ['kt_services.service_2_title', 'kt_services.service_2_text', 'kt_services.service_2_icon', 'kt_services.service_2_url'],
                ],
                [
                    'title' => 'Leistung 3',
                    'strip' => ['Leistung 3: '],
                    'fields' => ['kt_services.service_3_title', 'kt_services.service_3_text', 'kt_services.service_3_icon', 'kt_services.service_3_url'],
                ],
                [
                    'title' => 'Leistung 4',
                    'strip' => ['Leistung 4: '],
                    'fields' => ['kt_services.service_4_title', 'kt_services.service_4_text', 'kt_services.service_4_icon', 'kt_services.service_4_url'],
                ],
                [
                    'title' => 'Leistung 5',
                    'strip' => ['Leistung 5: '],
                    'fields' => ['kt_services.service_5_title', 'kt_services.service_5_text', 'kt_services.service_5_icon', 'kt_services.service_5_url'],
                ],
                [
                    'title' => 'Leistung 6',
                    'strip' => ['Leistung 6: '],
                    'fields' => ['kt_services.service_6_title', 'kt_services.service_6_text', 'kt_services.service_6_icon', 'kt_services.service_6_url'],
                ],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_services_eyebrow']],
            ],
        ],
        'about' => [
            'title' => 'Über uns',
            'preview' => '/',
            'description' => 'Text, Aufzählung und Bild.',
            'groups' => [
                ['title' => 'Inhalt', 'toggle' => 'kt_about.show_about', 'fields' => ['kt_about.about_*']],
            ],
        ],
        'stats' => [
            'title' => 'Kennzahlen',
            'preview' => '/',
            'description' => 'Bis zu vier Zahlen mit Beschriftung.',
            'groups' => [
                ['title' => 'Zahlen', 'toggle' => 'kt_stats.show_stats', 'fields' => ['kt_stats.stat_*']],
            ],
        ],
        'process' => [
            'title' => 'Ablauf',
            'preview' => '/',
            'description' => 'Bis zu vier Schritte.',
            'groups' => [
                ['title' => 'Überschrift', 'toggle' => 'kt_process.show_process', 'fields' => ['kt_process.process_heading']],
                ['title' => 'Schritte', 'fields' => ['kt_process.step_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_steps_eyebrow']],
            ],
        ],
        'testimonial' => [
            'title' => 'Kundenstimme',
            'preview' => '/',
            'description' => 'Zitat mit Name und Rolle.',
            'groups' => [
                [
                    'title' => 'Inhalt',
                    'toggle' => 'kt_testimonial.show_testimonial',
                    'fields' => ['kt_testimonial.quote', 'kt_testimonial.person', 'kt_testimonial.role'],
                ],
            ],
        ],
        'faq' => [
            'title' => 'Häufige Fragen',
            'preview' => '/',
            'description' => 'Fragen und Antworten zum Aufklappen.',
            'groups' => [
                ['title' => 'Überschrift', 'toggle' => 'kt_faq.show_faq', 'fields' => ['kt_faq.faq_heading']],
                ['title' => 'Fragen', 'fields' => ['kt_faq.faq_1_*', 'kt_faq.faq_2_*', 'kt_faq.faq_3_*', 'kt_faq.faq_4_*', 'kt_faq.faq_5_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_faq_text']],
            ],
        ],
        'news' => [
            'title' => 'Aktuelles',
            'preview' => '/',
            'description' => 'Neueste Beiträge.',
            'groups' => [
                ['title' => 'Inhalt', 'toggle' => 'kt_news.show_news', 'fields' => ['kt_news.news_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_news_link']],
            ],
        ],
        'cta' => [
            'title' => 'Abschluss-Band',
            'preview' => '/',
            'description' => 'Steht auf allen Seiten über dem Footer.',
            'groups' => [
                ['title' => 'Inhalt', 'toggle' => 'kt_cta.show_cta', 'fields' => ['kt_cta.cta_*']],
            ],
        ],
        'contact' => [
            'title' => 'Kontakt',
            'preview' => 'contact',
            'description' => 'Diese Angaben stehen auf der Kontaktseite, in der Kontaktleiste und im Footer.',
            'groups' => [
                [
                    'title' => 'Angaben',
                    'fields' => ['kt_contact.company_name', 'kt_contact.address', 'kt_contact.phone', 'kt_contact.email', 'kt_contact.hours'],
                ],
                ['title' => 'Profile', 'fields' => ['kt_contact.linkedin_url', 'kt_contact.xing_url', 'kt_contact.instagram_url']],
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
                    'fields' => ['posts.box_order', 'article.show_comments'],
                ],
                ['title' => 'Teilen', 'toggle' => 'posts.show_share', 'fields' => ['posts.share_targets']],
                ['title' => 'Texte', 'fields' => ['texts.post_share_label', 'texts.post_latest_heading', 'texts.post_related_heading']],
            ],
        ],
        'archive' => [
            'title' => 'Blog, Kategorien und Schlagwörter',
            'preview' => 'blog',
            'description' => 'Texte der Beitragsübersicht und Länge der Textauszüge.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Übersicht: '], 'fields' => ['texts.blog_eyebrow', 'texts.blog_text', 'texts.blog_empty']],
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
                    'fields' => ['texts.search_eyebrow', 'texts.search_title', 'texts.search_placeholder', 'texts.search_button', 'texts.search_empty', 'texts.search_services'],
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
                    'fields' => ['texts.notfound_eyebrow', 'texts.notfound_title', 'texts.notfound_text', 'texts.notfound_button', 'texts.notfound_services'],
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
        'kt_hero' => 'hero',
        'kt_trust' => 'trust',
        'kt_services' => 'services',
        'kt_about' => 'about',
        'kt_stats' => 'stats',
        'kt_process' => 'process',
        'kt_testimonial' => 'testimonial',
        'kt_faq' => 'faq',
        'kt_news' => 'news',
        'kt_cta' => 'cta',
        'kt_contact' => 'contact',
        'article' => 'boxes',
        'advanced' => 'code',
        'texts' => 'footer',
    ],
    'contrast' => [
        'colors.text_color' => 'colors.paper_color',
        'colors.muted_color' => 'colors.paper_color',
        'colors.ink_color' => 'colors.paper_color',
        'content.link_color' => 'colors.paper_color',
        'content.code_text' => 'content.code_bg',
        'content.table_head_text' => 'content.table_head_bg',
    ],
    'swatches' => ['colors.primary_color', 'colors.primary_hover', 'colors.accent_color', 'colors.ink_color'],
    'presets' => [
        'default' => ['label' => 'Kontor', 'colors' => []],
        'ocean' => [
            'label' => 'Ozean',
            'colors' => [
                'colors.ink_color' => '#182a3c',
                'colors.primary_color' => '#236188',
                'colors.primary_hover' => '#1c4d6d',
                'colors.accent_color' => '#64c9ff',
                'colors.text_color' => '#1f2832',
                'colors.muted_color' => '#5c6873',
                'colors.paper_color' => '#ffffff',
                'colors.sand_color' => '#edf4f0',
                'colors.border_color' => '#e0e6e7',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.ink_color' => '#392026',
                'colors.primary_color' => '#82455e',
                'colors.primary_hover' => '#67364a',
                'colors.accent_color' => '#fa99c8',
                'colors.text_color' => '#312326',
                'colors.muted_color' => '#726166',
                'colors.paper_color' => '#ffffff',
                'colors.sand_color' => '#f0f2f9',
                'colors.border_color' => '#e7e3e8',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.ink_color' => '#2d2339',
                'colors.primary_color' => '#5f5188',
                'colors.primary_hover' => '#4c3f6c',
                'colors.accent_color' => '#bab0ff',
                'colors.text_color' => '#292530',
                'colors.muted_color' => '#686472',
                'colors.paper_color' => '#ffffff',
                'colors.sand_color' => '#ebf4f6',
                'colors.border_color' => '#e2e5ea',
            ],
        ],
        'petrol' => [
            'label' => 'Petrol',
            'colors' => [
                'colors.ink_color' => '#0a2e33',
                'colors.primary_color' => '#09686d',
                'colors.primary_hover' => '#015357',
                'colors.accent_color' => '#2bd6d5',
                'colors.text_color' => '#1b2a2d',
                'colors.muted_color' => '#586b6c',
                'colors.paper_color' => '#ffffff',
                'colors.sand_color' => '#f1f3ec',
                'colors.border_color' => '#e1e7e4',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.ink_color' => '#222934',
                'colors.primary_color' => '#545c68',
                'colors.primary_hover' => '#414955',
                'colors.accent_color' => '#b4bdcb',
                'colors.text_color' => '#212832',
                'colors.muted_color' => '#5f6774',
                'colors.paper_color' => '#ffffff',
                'colors.sand_color' => '#eef3f9',
                'colors.border_color' => '#e2e5ea',
            ],
        ],
    ],
    'colorVars' => [
        'colors.ink_color' => '--kt-ink',
        'colors.primary_color' => '--kt-primary',
        'colors.primary_hover' => '--kt-primary-hover',
        'colors.accent_color' => '--kt-accent',
        'colors.text_color' => '--kt-text',
        'colors.muted_color' => '--kt-muted',
        'colors.paper_color' => '--kt-paper',
        'colors.sand_color' => '--kt-sand',
        'colors.border_color' => '--kt-border',
    ],
    'fontAliases' => ['source-sans-3' => 'source-sans', 'source-serif-4' => 'source-serif'],
    'systemFonts' => ['system'],
];
