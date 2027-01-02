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
            'header' => ['title' => 'Header & Menü', 'sections' => ['header' => 'Header', 'emergency' => 'Notfall und Termin']],
            'footer' => ['title' => 'Footer', 'sections' => ['footer' => 'Footer']],
            'home' => [
                'title' => 'Startseite',
                'label' => 'Abschnitt',
                'select' => true,
                'sections' => ['home' => 'Aufbau', 'hero' => 'Kopfbereich', 'sections' => 'Abschnitte', 'cta' => 'Registrierung'],
            ],
            'contact' => ['title' => 'Kontakt', 'sections' => ['contact' => 'Kontakt']],
            'a11y' => ['title' => 'Barrierefreiheit', 'sections' => ['a11y' => 'Barrierefreiheit']],
            'privacy' => ['title' => 'Datenschutz', 'sections' => ['privacy' => 'Datenschutz']],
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
                    'title' => 'Fachgebiete',
                    'fields' => ['colors.specialty_general', 'colors.specialty_dental', 'colors.specialty_surgery', 'colors.specialty_therapy'],
                ],
                ['title' => 'Marke', 'fields' => ['colors.primary_color', 'colors.secondary_color', 'colors.accent_color']],
                ['title' => 'Texte und Links', 'fields' => ['colors.text_color', 'colors.link_color', 'colors.muted_color']],
                ['title' => 'Flächen und Linien', 'fields' => ['colors.bg_color', 'colors.card_bg_color', 'colors.border_color']],
                ['title' => 'Signale', 'fields' => ['colors.warning_color', 'colors.urgent_color']],
            ],
        ],
        'typography' => [
            'title' => 'Schrift',
            'preview' => 'post',
            'description' => 'Schriftarten und Größen für die ganze Website.',
            'groups' => [
                [
                    'title' => 'Schriftarten',
                    'fields' => ['typography.font_family_base', 'typography.font_family_heading', 'typography.font_family_medical_text'],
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
                ['title' => 'Verhalten', 'strip' => ['Header-', 'Header '], 'fields' => ['header.header_height', 'layout.enable_sticky_header']],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'preview' => '/',
            'description' => 'Texte, Links und Farben im Fuß der Seite.',
            'groups' => [
                ['title' => 'Texte', 'strip' => ['Footer-'], 'fields' => ['footer.footer_text', 'footer.copyright_text', 'footer.footer_disclaimer']],
                [
                    'title' => 'Überschriften der Spalten',
                    'strip' => ['Spalte ', ': Überschrift'],
                    'description' => 'Spalten ohne Links erscheinen nicht.',
                    'fields' => ['texts.footer_menu_heading', 'texts.footer_patients_heading', 'texts.footer_doctors_heading', 'texts.footer_legal_heading'],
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
                    'fields' => ['medical_hero.hero_badge', 'medical_hero.hero_headline', 'medical_hero.hero_subline', 'medical_content.emergency_info_text'],
                ],
                ['title' => 'Buttons', 'fields' => ['medical_hero.hero_cta_*', 'medical_hero.hero_secondary_cta_*']],
                ['title' => 'Statistik', 'toggle' => 'medical_hero.show_stats_bar', 'strip' => ['Statistik: '], 'fields' => ['medical_hero.stat_*']],
            ],
        ],
        'sections' => [
            'title' => 'Abschnitte',
            'preview' => '/',
            'description' => 'Überschriften und Texte der Abschnitte.',
            'groups' => [
                [
                    'title' => 'Fachgebiete und Ärzte',
                    'fields' => ['medical_content.specialties_section_title', 'medical_content.doctor_section_title', 'medical_content.insurance_*'],
                ],
                ['title' => 'Termin', 'fields' => ['medical_content.booking_*']],
                ['title' => 'Vertrauen', 'fields' => ['medical_content.trust_section_mode']],
                [
                    'title' => 'Weitere Texte',
                    'fields' => ['texts.home_specialties_text', 'texts.home_doctors_text', 'texts.home_doctors_heading', 'texts.home_doctors_lead', 'texts.home_booking_point_1', 'texts.home_booking_point_2', 'texts.home_booking_point_3', 'texts.home_booking_point_4', 'texts.home_booking_note', 'texts.home_trust_heading', 'texts.home_trust_text', 'texts.home_trust_1_title', 'texts.home_trust_1_text', 'texts.home_trust_2_title', 'texts.home_trust_2_text', 'texts.home_trust_3_title', 'texts.home_trust_3_text', 'texts.home_trust_4_title', 'texts.home_trust_4_text'],
                ],
            ],
        ],
        'cta' => [
            'title' => 'Aufruf zur Registrierung',
            'preview' => '/',
            'description' => 'Band am Ende der Startseite. Erscheint nur, wenn die Registrierung offen ist.',
            'groups' => [
                ['title' => 'Inhalt', 'strip' => ['CTA-Sektion ', 'CTA-', 'CTA – '], 'fields' => ['medical_content.cta_*']],
                ['title' => 'Weitere Texte', 'fields' => ['texts.home_cta_fallback']],
            ],
        ],
        'emergency' => [
            'title' => 'Notfall und Termin',
            'preview' => '/',
            'description' => 'Rufnummern oben auf der Website.',
            'groups' => [
                [
                    'title' => 'Notfall-Leiste',
                    'toggle' => 'header.show_emergency_banner',
                    'fields' => ['header.emergency_phone', 'header.emergency_banner_text'],
                ],
                ['title' => 'Termin', 'fields' => ['header.appointment_phone']],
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
        'a11y' => [
            'title' => 'Barrierefreiheit',
            'preview' => '/',
            'description' => 'Schriftgröße und Kontrast.',
            'groups' => [
                ['title' => 'Werkzeuge', 'fields' => ['accessibility.*']],
            ],
        ],
        'privacy' => [
            'title' => 'Datenschutz',
            'preview' => 'contact',
            'description' => 'Hinweise an Formularen und im Impressum.',
            'groups' => [
                ['title' => 'Formulare', 'toggle' => 'dsgvo_medical.show_privacy_on_forms', 'fields' => ['dsgvo_medical.privacy_form_text']],
                ['title' => 'Impressum', 'fields' => ['dsgvo_medical.imprint_doctor_title']],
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
                [
                    'title' => 'Ähnliche Beiträge',
                    'toggle' => 'posts.show_related',
                    'strip' => ['Ähnliche Beiträge: '],
                    'fields' => ['texts.related_heading'],
                ],
                ['title' => 'Texte', 'fields' => ['texts.post_disclaimer_heading', 'texts.post_disclaimer_text']],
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
                    'fields' => ['texts.blog_eyebrow', 'texts.blog_title', 'texts.blog_text', 'texts.blog_more'],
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
                    'fields' => ['texts.search_placeholder', 'texts.search_button', 'texts.search_intro', 'texts.search_empty_title', 'texts.search_empty'],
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
        'medical_hero' => 'hero',
        'medical_content' => 'hero',
        'dsgvo_medical' => 'privacy',
        'accessibility' => 'a11y',
        'article' => 'boxes',
        'advanced' => 'code',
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
        'default' => ['label' => 'MedCare Pro', 'colors' => []],
        'forest' => [
            'label' => 'Wald',
            'colors' => [
                'colors.primary_color' => '#315d3b',
                'colors.secondary_color' => '#2b5033',
                'colors.accent_color' => '#746601',
                'colors.text_color' => '#122018',
                'colors.bg_color' => '#f5f9f8',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#467549',
                'colors.muted_color' => '#5d6d64',
                'colors.border_color' => '#dfe8e6',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#122018',
                'header.header_border_color' => '#dfe8e6',
                'footer.footer_bg_color' => '#18301e',
                'footer.footer_text_color' => '#c1d3c4',
                'footer.footer_link_color' => '#e6f1e6',
            ],
        ],
        'berry' => [
            'label' => 'Beere',
            'colors' => [
                'colors.primary_color' => '#714053',
                'colors.secondary_color' => '#623748',
                'colors.accent_color' => '#735596',
                'colors.text_color' => '#26181b',
                'colors.bg_color' => '#faf7f6',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#8e536f',
                'colors.muted_color' => '#756365',
                'colors.border_color' => '#ece3e1',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#26181b',
                'header.header_border_color' => '#ece3e1',
                'footer.footer_bg_color' => '#3b202b',
                'footer.footer_text_color' => '#dec6cf',
                'footer.footer_link_color' => '#f8e9ef',
            ],
        ],
        'violet' => [
            'label' => 'Violett',
            'colors' => [
                'colors.primary_color' => '#544975',
                'colors.secondary_color' => '#493f66',
                'colors.accent_color' => '#266b9d',
                'colors.text_color' => '#1f1a26',
                'colors.bg_color' => '#f9f7f9',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#685f96',
                'colors.muted_color' => '#6c6573',
                'colors.border_color' => '#eae3e8',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#1f1a26',
                'header.header_border_color' => '#eae3e8',
                'footer.footer_bg_color' => '#2b253d',
                'footer.footer_text_color' => '#cecae0',
                'footer.footer_link_color' => '#edebf9',
            ],
        ],
        'amber' => [
            'label' => 'Bernstein',
            'colors' => [
                'colors.primary_color' => '#6f4725',
                'colors.secondary_color' => '#603d1f',
                'colors.accent_color' => '#974958',
                'colors.text_color' => '#241a10',
                'colors.bg_color' => '#f9f8f5',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#8e5a34',
                'colors.muted_color' => '#71665a',
                'colors.border_color' => '#e7e6de',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#241a10',
                'header.header_border_color' => '#e7e6de',
                'footer.footer_bg_color' => '#3a2411',
                'footer.footer_text_color' => '#ddcabb',
                'footer.footer_link_color' => '#f8ebe1',
            ],
        ],
        'graphite' => [
            'label' => 'Graphit',
            'colors' => [
                'colors.primary_color' => '#4a525e',
                'colors.secondary_color' => '#404753',
                'colors.accent_color' => '#5e6672',
                'colors.text_color' => '#161d27',
                'colors.bg_color' => '#f6f8fa',
                'colors.card_bg_color' => '#ffffff',
                'colors.link_color' => '#616975',
                'colors.muted_color' => '#616975',
                'colors.border_color' => '#e2e6ec',
                'header.header_bg_color' => '#ffffff',
                'header.header_text_color' => '#161d27',
                'header.header_border_color' => '#e2e6ec',
                'footer.footer_bg_color' => '#232a35',
                'footer.footer_text_color' => '#c5cedc',
                'footer.footer_link_color' => '#e6eefa',
            ],
        ],
    ],
    'colorVars' => [
        'colors.primary_color' => '--mc-primary',
        'colors.secondary_color' => '--mc-primary-hover',
        'colors.accent_color' => '--mc-accent',
        'colors.warning_color' => '--mc-warning',
        'colors.urgent_color' => '--mc-urgent',
        'colors.link_color' => '--mc-link',
        'colors.specialty_general' => '--mc-spec-general',
        'colors.specialty_dental' => '--mc-spec-dental',
        'colors.specialty_surgery' => '--mc-spec-surgery',
        'colors.specialty_therapy' => '--mc-spec-therapy',
        'colors.bg_color' => '--mc-paper',
        'colors.card_bg_color' => '--mc-surface',
        'colors.text_color' => '--mc-ink',
        'colors.muted_color' => '--mc-text-mute',
        'colors.border_color' => '--mc-rule',
        'header.header_bg_color' => '--mc-header-bg',
        'header.header_text_color' => '--mc-header-text',
        'header.header_border_color' => '--mc-header-rule',
        'footer.footer_bg_color' => '--mc-footer-bg',
        'footer.footer_text_color' => '--mc-footer-text',
        'footer.footer_link_color' => '--mc-footer-link',
    ],
    'fontAliases' => ['source-sans-3' => 'source-sans-pro', 'source-serif-4' => 'source-serif-pro'],
    'systemFonts' => ['georgia'],
];
