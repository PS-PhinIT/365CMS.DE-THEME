<?php
/**
 * Gemeinsame Vorlagen der öffentlichen Themes (Kit 1.8.0): Fehlerseite, Artikelvorschläge, Beitragsübersichten, Seiten des CMS
 * („Cookies und Dienste“, Upload) und gesperrte Inhalte.
 *
 * Die Datei ist in allen Public Themes identisch und wird von cms-v4-content.php geladen. Die Auswahl steht im Theme-Editor
 * (`notfound.*`, `posts.archive_layout`, `syspages.*`). Ohne Auswahl behält jede Ansicht die Gestaltung des Themes. Jedes Theme meldet
 * in functions.php mit theme_v4_frame() den Rahmen seiner Seiten an: Fehlerseite und Vorschläge sind dadurch so breit wie die Seiten.
 * Die Gestaltung steht in css/cms-v4.css und liest nur die Token `--tv4-*`.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_template')) {
    /** Im Theme-Editor gewählte Vorlage; '' für die Vorgabe des Themes und für unbekannte Werte. */
    function theme_v4_template(string $group, string $key, array $allowed): string
    {
        $value = theme_v4_setting($group, $key, '');

        return is_string($value) && in_array($value, $allowed, true) ? $value : '';
    }
}

if (!function_exists('theme_v4_frame')) {
    /**
     * Rahmen um den Inhalt einer Seite. Mit Angaben meldet das Theme ihn an, ohne Angaben kommt er zurück.
     *
     * @return array{0: string, 1: string} öffnendes und schließendes HTML
     */
    function theme_v4_frame(?string $open = null, string $close = ''): array
    {
        static $frame = ['', ''];
        if ($open !== null) {
            $frame = [$open, $close];
        }

        return $frame;
    }
}

// ── Fehlerseiten ─────────────────────────────────────────────────────────────

if (!function_exists('theme_v4_error_page')) {
    /**
     * Gibt die gewählte Vorlage der Fehlerseite aus. false = Gestaltung des Themes, dann rendert das Template selbst.
     *
     * @param array{code: int, eyebrow?: string, title: string, text: list<string>, links: list<array{label: string, url: string}>, search?: bool} $page Klartext
     * @param string $posts Überschrift der Artikelvorschläge, '' = ohne Vorschläge
     */
    function theme_v4_error_page(array $page, string $posts = ''): bool
    {
        $layout = theme_v4_template('notfound', 'layout', ['split', 'left', 'card', 'band', 'plain']);
        if ($layout === '') {
            return false;
        }

        $html = '<p class="theme-v4-errorpage__code" aria-hidden="true">' . (int) $page['code'] . '</p>';
        $eyebrow = trim((string) ($page['eyebrow'] ?? ''));
        $html .= $eyebrow !== '' ? '<p class="theme-v4-errorpage__eyebrow">' . theme_v4_e($eyebrow) . '</p>' : '';
        $html .= '<h1 class="theme-v4-errorpage__title">' . theme_v4_e($page['title']) . '</h1>';
        foreach ($page['text'] as $line) {
            $html .= trim($line) !== '' ? '<p class="theme-v4-errorpage__text">' . nl2br(theme_v4_e(trim($line)), false) . '</p>' : '';
        }
        if (!empty($page['search'])) {
            $label = theme_v4_e(theme_v4_t('Website durchsuchen', 'Search this website'));
            $html .= '<form class="theme-v4-errorpage__search" role="search" method="get" action="' . theme_v4_e(theme_v4_localized_url('/search')) . '">'
                . '<input type="search" name="q" maxlength="120" aria-label="' . $label . '" placeholder="' . $label . '">'
                . '<button type="submit">' . theme_v4_e(theme_v4_t('Suchen', 'Search')) . '</button></form>';
        }
        $links = '';
        foreach ($page['links'] as $link) {
            $links .= trim($link['label']) !== '' ? '<a class="theme-v4-errorpage__button" href="' . theme_v4_e($link['url']) . '">' . theme_v4_e($link['label']) . '</a>' : '';
        }
        $html .= $links !== '' ? '<p class="theme-v4-errorpage__actions">' . $links . '</p>' : '';

        [$open, $close] = theme_v4_frame();
        echo $open, '<section class="theme-v4-errorpage theme-v4-errorpage--', $layout, '">', $html, '</section>', $posts !== '' ? theme_v4_notfound_posts($posts) : '', $close;

        return true;
    }
}

if (!function_exists('theme_v4_notfound_posts')) {
    /** Neueste Beiträge für die Fehlerseite als fertiges HTML; '' wenn ausgeschaltet oder ohne Beiträge. */
    function theme_v4_notfound_posts(string $heading): string
    {
        if (!theme_v4_flag('notfound', 'posts', true)) {
            return '';
        }
        try {
            $db = \CMS\Database::instance();
            $prefix = $db->getPrefix();
            $posts = theme_v4_localize_posts($db->get_results(
                'SELECT p.id, p.title, p.title_en, p.slug, p.slug_en, p.excerpt, p.excerpt_en, p.content, p.content_en, p.featured_image, p.published_at, p.created_at,
                        c.name AS category_name, c.slug AS category_slug, ' . theme_v4_sponsored_column('p') . '
                 FROM ' . $prefix . 'posts p LEFT JOIN ' . $prefix . 'post_categories c ON c.id = p.category_id
                 WHERE ' . theme_v4_posts_where_sql('p') . ' ORDER BY ' . theme_v4_post_sort_sql('p') . ' DESC, p.id DESC LIMIT ' . max(1, min(9, (int) theme_v4_setting('notfound', 'posts_count', 3)))
            ) ?: []);
        } catch (\Throwable) {
            return '';
        }
        if ($posts === []) {
            return '';
        }

        return '<section class="theme-v4-suggest" aria-labelledby="theme-v4-suggest-title"><h2 class="theme-v4-suggest__title" id="theme-v4-suggest-title">' . theme_v4_e($heading) . '</h2>'
            . theme_v4_post_cards($posts, theme_v4_template('notfound', 'posts_layout', ['grid', 'overlay', 'feature', 'compact', 'list', 'lines']) ?: 'grid', 'h3', ['meta', 'title', 'excerpt'], 120) . '</section>';
    }
}

// ── Beitragskarten ───────────────────────────────────────────────────────────

if (!function_exists('theme_v4_post_cards')) {
    /**
     * Beiträge in einer der gemeinsamen Darstellungen (fertiges HTML).
     *
     * @param list<object> $posts aus theme_v4_localize_posts()
     * @param list<string> $parts Angaben in dieser Reihenfolge
     */
    function theme_v4_post_cards(array $posts, string $layout, string $heading, array $parts, int $excerptLength): string
    {
        $images = array_map(static fn(object $post): string => theme_v4_image_url($post->featured_image ?? ''), $posts);
        $plain = array_filter($images) === [];
        $html = '';
        foreach ($posts as $index => $post) {
            $url = theme_v4_e(theme_v4_post_url($post));
            $title = trim((string) ($post->title ?? ''));
            $category = theme_v4_flag('posts', 'show_terms', true) ? trim((string) ($post->category_name ?? '')) : '';
            $body = '';
            foreach ($parts as $part) {
                $body .= match ($part) {
                    'title' => theme_v4_sponsored($post) . '<' . $heading . ' class="theme-v4-post__title"><a href="' . $url . '">' . theme_v4_e($title) . '</a></' . $heading . '>',
                    'excerpt' => ($excerpt = theme_v4_list_excerpt($post, $excerptLength)) !== '' ? '<p class="theme-v4-post__excerpt">' . theme_v4_e($excerpt) . '</p>' : '',
                    'meta' => theme_v4_card_meta(in_array('terms', $parts, true) ? (object) (['category_name' => ''] + get_object_vars($post)) : $post),
                    'terms' => $category !== '' ? '<p class="theme-v4-card-meta theme-v4-post__term">' . theme_v4_e($category) . '</p>' : '',
                    'more' => '<p class="theme-v4-post__more"><a href="' . $url . '">' . theme_v4_e((string) theme_v4_setting('texts', 'blog_more', theme_v4_t('Weiterlesen', 'Read more'))) . '<span class="theme-v4-sr-only">: ' . theme_v4_e($title) . '</span></a></p>',
                    default => '', // Angaben, die es nur in der Karte des Themes gibt
                };
            }
            $media = $plain && $layout !== 'overlay' ? '' : '<a class="theme-v4-post__media" href="' . $url . '" tabindex="-1" aria-hidden="true">'
                . ($images[$index] !== '' ? theme_v4_img($images[$index], '', ['item' => $post, 'sizes' => '(max-width: 640px) 100vw, 420px']) : '') . '</a>';
            $html .= '<li class="theme-v4-post">' . $media . '<div class="theme-v4-post__body">' . $body . '</div></li>';
        }
        $ratio = (string) theme_v4_setting('posts', 'card_ratio', 'theme');
        $style = preg_match('/^\d{1,2}-\d{1,2}$/', $ratio) === 1 ? ' style="--theme-v4-ratio:' . str_replace('-', '/', $ratio) . '"' : '';

        return '<ul class="theme-v4-posts theme-v4-posts--' . $layout . '"' . $style . '>' . $html . '</ul>';
    }
}

if (!function_exists('theme_v4_archive_posts')) {
    /** Blog, Kategorie und Schlagwort in der gewählten Darstellung; '' = Karten des Themes. */
    function theme_v4_archive_posts(array $posts): string
    {
        $layout = theme_v4_template('posts', 'archive_layout', ['grid', 'overlay', 'feature', 'list', 'lines']);
        $posts = array_values(array_filter(array_map(static fn(mixed $post): mixed => is_array($post) ? (object) $post : $post, $posts), 'is_object'));
        if ($layout === '' || $posts === []) {
            return '';
        }

        return theme_v4_post_cards($posts, $layout, 'h2', theme_editor_order('posts', 'card_order'), 180);
    }
}

// ── Seiten des CMS und gesperrte Inhalte ─────────────────────────────────────

if (!function_exists('theme_v4_access_rows')) {
    /**
     * Zugriffsregeln (365CMS ab 4.6.1) auf Listen anwenden: Gesperrter Text ist danach leer, verborgene Beiträge entfallen.
     *
     * @param list<object> $posts
     * @return list<object>
     */
    function theme_v4_access_rows(array $posts): array
    {
        return function_exists('cms_content_access_rows') ? array_values(cms_content_access_rows($posts, 'post')) : $posts;
    }
}

if (!function_exists('theme_v4_content')) {
    /**
     * Text einer Seite oder eines Beitrags mit den Vorlagen für „Cookies und Dienste“, Upload-Seite und gesperrte Inhalte.
     *
     * @param mixed $row `$page` oder `$post` des Cores
     * @param string $html Vom Core gerendertes HTML; bleibt unverändert
     */
    function theme_v4_content(mixed $row, string $html): string
    {
        $row = is_object($row) ? get_object_vars($row) : (is_array($row) ? $row : []);
        $notice = theme_v4_locked_notice($row);
        if ($notice !== '') {
            return $notice;
        }
        if (preg_match('#^\s*(?:<link\b[^>]*>\s*)*<div class="cms-(cookie-page|upload)"#', $html, $match) !== 1) {
            return $html;
        }
        $class = static fn(string $key, string $prefix, array $allowed): string => ($value = theme_v4_template('syspages', $key, $allowed)) !== '' ? ' theme-v4-core--' . $prefix . $value : '';
        $classes = $match[1] === 'upload'
            ? $class('upload_layout', 'form-', ['card', 'split', 'center', 'lines', 'filled']) . $class('upload_drop', 'drop-', ['solid', 'filled', 'accent'])
            : $class('cookies_list', '', ['zebra', 'cards', 'grid', 'sections']);

        return '<div class="theme-v4-core' . $classes . '">' . $html . '</div>';
    }
}

if (!function_exists('theme_v4_locked_notice')) {
    /** Hinweis des Cores anstelle eines gesperrten Textes (365CMS ab 4.6.1, fertiges HTML), '' bei lesbarem Inhalt. */
    function theme_v4_locked_notice(array $row): string
    {
        if (isset($_GET['theme_locked']) && function_exists('theme_editor_preview_values') && theme_editor_preview_values() !== null) {
            // Administratoren lesen immer alles: Die Vorschau im Theme-Editor zeigt deshalb ein Beispiel.
            $notice = '<div class="cms-access-notice" role="note"><p>' . theme_v4_e(theme_v4_t('Beispiel: Diesen Text lesen nur Mitglieder.', 'Example: This text is only available to members.'))
                . '</p><p class="cms-access-notice__actions"><a class="cms-access-notice__button" href="#">' . theme_v4_e(theme_v4_t('Anmelden', 'Sign in'))
                . '</a> <a class="cms-access-notice__button" href="#">' . theme_v4_e(theme_v4_t('Pakete ansehen', 'View plans')) . '</a></p></div>';
        } elseif (!in_array((string) ($row['access_state'] ?? ''), ['', 'full'], true) && function_exists('cms_content_access_notice')) {
            $notice = cms_content_access_notice($row, theme_v4_locale());
        } else {
            return '';
        }

        $style = theme_v4_template('syspages', 'locked_style', ['center', 'row', 'accent', 'plain']);
        $title = trim((string) theme_v4_setting('syspages', 'locked_title', ''));
        $head = (theme_v4_flag('syspages', 'locked_icon', true) ? '<span class="cms-access-notice__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>' : '')
            . ($title !== '' ? '<h2 class="cms-access-notice__title">' . theme_v4_e($title) . '</h2>' : '');

        return preg_replace_callback(
            '#^<div class="cms-access-notice("[^>]*>)#',
            static fn(array $open): string => '<div class="cms-access-notice' . ($style !== '' ? ' cms-access-notice--' . $style : '') . $open[1] . $head,
            $notice,
            1
        ) ?? $notice;
    }
}
