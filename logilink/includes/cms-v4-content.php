<?php
/**
 * 365CMS 4.3.x – gemeinsame Inhaltshelfer der öffentlichen Themes (Kit 1.8.0, Ergänzung zu cms-v4-compat.php).
 *
 * Die Datei ist in allen Public Themes identisch und wird von cms-v4-compat.php geladen. Sie setzt den Datenvertrag des
 * Core-ThemeRouters für Listen, Suche und Beiträge einmal um, statt ihn in jedem Theme einzeln nachzubauen:
 *
 *  - Sprache:    theme_v4_localize_post(s)(), theme_v4_post_url(), theme_v4_localized_url()
 *  - Links:      theme_v4_archive_url(), theme_v4_author_url(), theme_v4_result_url(), theme_v4_auth_url()
 *  - Text:       theme_v4_plain_text() (Editor.js-JSON und HTML), theme_v4_excerpt()
 *  - Listen:     theme_v4_listing() (Titel, Beschreibung, Art), theme_v4_listing_index() (Kategorie-/Schlagwort-Übersicht,
 *                Autorenliste, Seitenübersicht), theme_v4_page_url(), theme_v4_pagination()
 *  - Abfragen:   theme_v4_posts_where_sql() (veröffentlicht und in der Seitensprache lesbar), theme_v4_post_sort_sql()
 *  - Beitrag:    theme_v4_post_tags(), theme_v4_post_terms(), theme_v4_comments() (freigegebene Kommentare und Formular),
 *                theme_v4_sponsored() (Kennzeichnung „Anzeige“), theme_v4_updated_at() (Aktualisierungsdatum)
 *  - Kontakt:    theme_v4_contact_details() (Theme-Angaben, sonst Einstellungen › Allgemein)
 *  - Suche:      theme_v4_search_notice() (HTTP 429)
 *  - Konto:      theme_v4_registration_enabled()
 *  - Legacy:     theme_v4_register_auth_fallback() leitet /login, /register, /forgot-password auf die Core-Seiten um, wenn
 *                das Theme im Modus `auth_slug_mode = legacy` keine eigene Vorlage hat
 *  - Vorlagen:   cms-v4-templates.php (Fehlerseite, Artikelvorschläge, Übersichten, Seiten des CMS, gesperrte Inhalte)
 *  - Landmark:   theme_v4_register_main_landmark() ergänzt `<main>` auf Seiten, die der Core ohne Theme-Vorlage ausgibt
 *
 * Alle Rückgaben mit HTML sind bereits maskiert; URLs und Klartext-Rückgaben maskiert der Aufrufer.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// ── Sprache und Links ────────────────────────────────────────────────────────

if (!function_exists('theme_v4_localized_url')) {
    /** Interne Adresse in der Sprache der Anfrage: `/search` → `/en/search` unter `/en/…`. */
    function theme_v4_localized_url(string $path = '/', mixed $contentLocale = null): string
    {
        $path = '/' . ltrim($path, '/');
        $locale = theme_v4_locale($contentLocale);
        try {
            if ($locale !== 'de' && class_exists('\\CMS\\Services\\ContentLocalizationService')) {
                $path = '/' . ltrim((string) \CMS\Services\ContentLocalizationService::getInstance()->buildLocalizedPath($path, $locale), '/');
            }
        } catch (\Throwable) {
            $path = '/en' . ($path === '/' ? '' : $path);
        }

        return theme_v4_site_url($path);
    }
}

if (!function_exists('theme_v4_localize_post')) {
    /**
     * Beitrag mit Titel, Auszug und Slug in der Sprache der Anfrage. Der ThemeRouter liefert Listen mit allen
     * Sprachspalten (`title`, `title_en` …); ohne diesen Schritt zeigen `/en/…`-Listen deutsche Titel.
     */
    function theme_v4_localize_post(object|array $post, mixed $contentLocale = null): object
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        $locale = theme_v4_locale($contentLocale);
        if ($locale !== 'de') {
            try {
                if (class_exists('\\CMS\\Services\\ContentLocalizationService')) {
                    $data = \CMS\Services\ContentLocalizationService::getInstance()->localizePost($data, $locale);
                }
            } catch (\Throwable) {
            }
        }

        return (object) $data;
    }
}

if (!function_exists('theme_v4_localize_posts')) {
    /**
     * @param array<int, object|array<string, mixed>> $posts
     * @return list<object>
     */
    function theme_v4_localize_posts(array $posts, mixed $contentLocale = null): array
    {
        $result = [];
        foreach ($posts as $post) {
            if (is_array($post) || is_object($post)) {
                $result[] = theme_v4_localize_post($post, $contentLocale);
            }
        }

        return theme_v4_access_rows($result);
    }
}

if (!function_exists('theme_v4_post_url')) {
    /**
     * Permalink eines Beitrags in der Sprache der Anfrage. Ohne englische Fassung bleibt es beim deutschen Permalink
     * (`/en/blog/<slug>` wäre dort 404), z. B. auf der englischen Startseite.
     */
    function theme_v4_post_url(object|array $post, mixed $contentLocale = null): string
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        $locale = theme_v4_locale($contentLocale);
        if ($locale === 'en') {
            $hasEnglish = false;
            if (isset($data['has_locale_en'])) {
                $hasEnglish = (int) $data['has_locale_en'] === 1;
            } else {
                foreach (['slug_en', 'title_en', 'content_en'] as $field) {
                    $hasEnglish = $hasEnglish || trim((string) ($data[$field] ?? '')) !== '';
                }
            }
            if (!$hasEnglish) {
                $locale = 'de';
                $data['slug'] = trim((string) ($data['slug_base'] ?? '')) !== '' ? $data['slug_base'] : ($data['slug'] ?? '');
            }
        }
        try {
            if (class_exists('\\CMS\\Services\\PermalinkService')) {
                return (string) \CMS\Services\PermalinkService::getInstance()->buildPostUrl($data, $locale);
            }
        } catch (\Throwable) {
        }

        return theme_v4_site_url(($locale === 'en' ? 'en/' : '') . 'blog/' . rawurlencode((string) ($data['slug'] ?? '')));
    }
}

if (!function_exists('theme_v4_build_archive_url')) {
    /** Adresse aus dem Core ohne Prüfung, ob das Archiv in dieser Sprache Beiträge hat. */
    function theme_v4_build_archive_url(string $type, string $slug = '', mixed $contentLocale = null): string
    {
        $type = $type === 'tag' ? 'tag' : 'category';
        $locale = theme_v4_locale($contentLocale);
        try {
            if (function_exists('cms_get_archive_url')) {
                return (string) cms_get_archive_url($type, $slug, $locale);
            }
        } catch (\Throwable) {
        }
        $base = $type === 'tag' ? 'tag' : ($locale === 'en' ? 'category' : 'kategorie');

        return theme_v4_site_url(($locale === 'en' ? 'en/' : '') . $base . ($slug !== '' ? '/' . rawurlencode($slug) : ''));
    }
}

if (!function_exists('theme_v4_archive_url')) {
    /**
     * Adresse einer Kategorie/eines Schlagworts (ohne `$slug`: der Übersicht) in der Sprache der Anfrage, mit den im
     * Core eingestellten Archiv-Basen. Eine Kategorie ohne englische Beiträge ist unter `/en/…` 404: Dann führt der Link
     * auf das deutsche Archiv.
     */
    function theme_v4_archive_url(string $type, string $slug = '', mixed $contentLocale = null): string
    {
        $locale = theme_v4_locale($contentLocale);
        if ($locale === 'en' && $type !== 'tag' && $slug !== '' && !in_array($slug, array_column(theme_v4_category_items('en'), 'slug'), true)) {
            $locale = 'de';
        }

        return theme_v4_build_archive_url($type, $slug, $locale);
    }
}

if (!function_exists('theme_v4_author_url')) {
    /** Autorenseite (`/author/user-<id>`) oder leer. */
    function theme_v4_author_url(int $authorId, mixed $contentLocale = null): string
    {
        if ($authorId <= 0) {
            return '';
        }
        $path = '/author/user-' . $authorId;
        try {
            if (class_exists('\\CMS\\Services\\MemberService')) {
                $path = (string) \CMS\Services\MemberService::getInstance()->buildPublicAuthorPath($authorId);
            }
        } catch (\Throwable) {
        }

        return theme_v4_localized_url($path, $contentLocale);
    }
}

if (!function_exists('theme_v4_auth_url')) {
    /** Core-Anmeldeseite (`login`, `register`, `forgot-password`) im eingestellten Slug-Modus und in der Seitensprache. */
    function theme_v4_auth_url(string $page = 'login', mixed $contentLocale = null): string
    {
        try {
            if (class_exists('\\CMS\\Services\\CmsAuthPageService')) {
                $service = \CMS\Services\CmsAuthPageService::getInstance();
                if (method_exists($service, 'getPublicPath')) {
                    return theme_v4_site_url((string) $service->getPublicPath($page, theme_v4_locale($contentLocale)));
                }
            }
        } catch (\Throwable) {
        }

        return theme_v4_site_url(['register' => 'cms-register', 'forgot-password' => 'cms-password-forgot'][$page] ?? 'cms-login');
    }
}

if (!function_exists('theme_v4_registration_enabled')) {
    /** true, wenn sich Besucher selbst registrieren dürfen – sonst keine Links auf die Registrierung ausgeben. */
    function theme_v4_registration_enabled(): bool
    {
        static $enabled = null;
        if ($enabled !== null) {
            return $enabled;
        }
        try {
            if (class_exists('\\CMS\\Services\\CmsAuthPageService')) {
                $service = \CMS\Services\CmsAuthPageService::getInstance();
                if (method_exists($service, 'isRegistrationEnabled')) {
                    return $enabled = (bool) $service->isRegistrationEnabled();
                }
            }
        } catch (\Throwable) {
        }

        return $enabled = theme_v4_option('registration_enabled', '1') === '1';
    }
}

// ── Text ─────────────────────────────────────────────────────────────────────

if (!function_exists('theme_v4_plain_text')) {
    /** Klartext aus gespeichertem Inhalt: Editor.js-JSON (Rohdaten in Listen und Suche) oder HTML. */
    function theme_v4_plain_text(string $content): string
    {
        $content = trim($content);
        if ($content === '') {
            return '';
        }
        if ($content[0] === '{') {
            $decoded = json_decode($content, true);
            if (is_array($decoded) && is_array($decoded['blocks'] ?? null)) {
                $parts = [];
                // Nur Textfelder: Optionen, Adressen und Kennungen der Blöcke gehören nicht in einen Auszug.
                $textKeys = ['text', 'title', 'caption', 'content', 'message', 'items', 'description', 'question', 'answer', 'heading', 'label'];
                $collect = static function (mixed $value) use (&$collect, &$parts, $textKeys): void {
                    if (is_string($value)) {
                        $parts[] = $value;
                    } elseif (is_array($value)) {
                        foreach ($value as $key => $item) {
                            if (is_int($key) || in_array($key, $textKeys, true)) {
                                $collect($item);
                            }
                        }
                    }
                };
                foreach ($decoded['blocks'] as $block) {
                    if (is_array($block)) {
                        $collect(is_array($block['data'] ?? null) ? $block['data'] : []);
                    }
                }
                $content = implode(' ', $parts);
            } else {
                return ''; // unlesbares JSON nie roh anzeigen
            }
        }
        $content = preg_replace('#<(script|style|template|noscript)\b[^>]*>.*?</\1\s*>#is', ' ', $content) ?? $content;
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', $content)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }
}

if (!function_exists('theme_v4_excerpt')) {
    /** Teasertext: Auszug, sonst Meta-Beschreibung, sonst (optional) Inhaltsanfang. Klartext, noch nicht maskiert. */
    function theme_v4_excerpt(object|array $item, int $length = 220, bool $allowContent = true): string
    {
        $data = is_array($item) ? $item : get_object_vars($item);
        $text = '';
        foreach ($allowContent ? ['excerpt', 'meta_description', 'content'] : ['excerpt', 'meta_description'] as $field) {
            $text = theme_v4_plain_text(is_scalar($data[$field] ?? null) ? (string) $data[$field] : '');
            if ($text !== '') {
                break;
            }
        }
        if ($length > 0 && mb_strlen($text, 'UTF-8') > $length) {
            $cut = rtrim(mb_substr($text, 0, $length, 'UTF-8'));
            $text = (preg_replace('/\s+\S*$/u', '', $cut) ?? $cut) . ' …';
        }

        return $text;
    }
}

// ── Suche ────────────────────────────────────────────────────────────────────

if (!function_exists('theme_v4_result_url')) {
    /**
     * Adresse eines Suchtreffers: `url` der Plugins (nur eigene Website), Beiträge über den PermalinkService,
     * Kategorien/Schlagwörter über die Archiv-Basen, Seiten mit Sprachpräfix.
     */
    function theme_v4_result_url(object|array $result, mixed $contentLocale = null): string
    {
        $data = is_array($result) ? $result : get_object_vars($result);
        $type = (string) ($data['_type'] ?? '');

        $url = theme_v4_local_asset_url(is_scalar($data['url'] ?? null) ? (string) $data['url'] : '');
        if ($url !== '') {
            return str_starts_with($url, '/') ? theme_v4_site_url($url) : $url;
        }
        if ($type === 'post') {
            return theme_v4_post_url($data, $contentLocale);
        }

        $locale = theme_v4_locale($contentLocale);
        if ($type === 'category' || $type === 'tag') {
            $slug = $locale === 'en' && trim((string) ($data['slug_en'] ?? '')) !== ''
                ? (string) $data['slug_en']
                : rawurldecode((string) preg_replace('#^(?:en/)?(?:category|kategorie|tag)/#', '', ltrim((string) ($data['slug'] ?? ''), '/')));

            return theme_v4_archive_url($type, $slug, $locale);
        }

        $english = false;
        if ($type === 'page' && $locale === 'en') {
            foreach (['title_en', 'content_en'] as $field) {
                $english = $english || trim((string) ($data[$field] ?? '')) !== '';
            }
            if ($english && trim((string) ($data['slug_en'] ?? '')) !== '') {
                $data['slug'] = $data['slug_en'];
            }
        }
        $path = implode('/', array_map(static fn (string $part): string => rawurlencode(rawurldecode($part)), explode('/', ltrim((string) ($data['slug'] ?? ''), '/'))));

        return theme_v4_site_url(($english ? 'en/' : '') . $path);
    }
}

if (!function_exists('theme_v4_result_title')) {
    /** Titel eines Suchtreffers in der Seitensprache. */
    function theme_v4_result_title(object|array $result, mixed $contentLocale = null): string
    {
        $data = is_array($result) ? $result : get_object_vars($result);
        if (theme_v4_locale($contentLocale) === 'en' && trim((string) ($data['title_en'] ?? '')) !== '') {
            return (string) $data['title_en'];
        }

        return (string) ($data['title'] ?? $data['name'] ?? '');
    }
}

if (!function_exists('theme_v4_result_excerpt')) {
    /** Auszug eines Suchtreffers in der Seitensprache; nie rohes Editor.js-JSON. */
    function theme_v4_result_excerpt(object|array $result, int $length = 220, mixed $contentLocale = null): string
    {
        $data = is_array($result) ? $result : get_object_vars($result);
        if (theme_v4_locale($contentLocale) === 'en') {
            foreach (['excerpt', 'meta_description', 'content'] as $field) {
                if (trim((string) ($data[$field . '_en'] ?? '')) !== '') {
                    $data[$field] = $data[$field . '_en'];
                }
            }
        }

        return theme_v4_excerpt($data, $length);
    }
}

if (!function_exists('theme_v4_result_label')) {
    /** Art des Treffers (`_type_label` des Cores bzw. des Plugins), auf /en für die Core-Typen übersetzt. */
    function theme_v4_result_label(object|array $result, mixed $contentLocale = null): string
    {
        $data = is_array($result) ? $result : get_object_vars($result);
        $english = ['page' => 'Page', 'post' => 'Post', 'category' => 'Category', 'tag' => 'Tag', 'expert' => 'Expert', 'company' => 'Company', 'speaker' => 'Speaker', 'event' => 'Event'];
        $type = (string) ($data['_type'] ?? '');
        if (theme_v4_locale($contentLocale) === 'en' && isset($english[$type])) {
            return $english[$type];
        }

        return trim((string) ($data['_type_label'] ?? ''));
    }
}

if (!function_exists('theme_v4_search_notice')) {
    /**
     * Hinweis des Cores statt „Keine Treffer“ (Suchlimit, HTTP 429). Leer, wenn die Suche gelaufen ist.
     *
     * @param array<string, mixed> $vars get_defined_vars() der Vorlage
     */
    function theme_v4_search_notice(array $vars, mixed $contentLocale = null): string
    {
        $notice = trim((string) (is_scalar($vars['search_notice'] ?? null) ? $vars['search_notice'] : ''));
        if ($notice !== '' && http_response_code() === 429) {
            return theme_v4_t($notice, 'Too many searches in a short time. Please try again in a minute.', $contentLocale);
        }

        return $notice;
    }
}

// ── Beitrag: Schlagwörter, Kategorie, Autor ──────────────────────────────────

if (!function_exists('theme_v4_post_tags')) {
    /**
     * Schlagwörter mit den Slugs des Cores (`tag_items`). Fehlen sie, entsteht der Slug wie im Core aus dem Namen –
     * ein Link auf den rohen Namen (`/tag/Schlagwort 2`) endet auf 404.
     *
     * @return list<array{name:string,url:string}>
     */
    function theme_v4_post_tags(object|array $post, mixed $contentLocale = null): array
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        $items = is_array($data['tag_items'] ?? null) ? $data['tag_items'] : [];
        if ($items === []) {
            $raw = $data['tags'] ?? '';
            $items = is_array($raw) ? $raw : explode(',', is_scalar($raw) ? (string) $raw : '');
        }

        $tags = [];
        foreach ($items as $item) {
            $item = is_object($item) ? get_object_vars($item) : $item;
            $name = trim((string) (is_array($item) ? ($item['name'] ?? $item['title'] ?? '') : (is_scalar($item) ? $item : '')));
            if ($name === '') {
                continue;
            }
            $slug = trim((string) (is_array($item) ? ($item['slug'] ?? '') : ''));
            if ($slug === '') {
                $slug = theme_v4_archive_slug($name);
            }
            if ($slug !== '') {
                $tags[] = ['name' => $name, 'url' => theme_v4_archive_url('tag', $slug, $contentLocale)];
            }
        }

        return $tags;
    }
}

if (!function_exists('theme_v4_archive_slug')) {
    /** Archiv-Slug aus einem Namen, wie der Core ihn im ThemeRouter auflöst. */
    function theme_v4_archive_slug(string $name): string
    {
        try {
            if (class_exists('\\CMS\\Routing\\ThemeArchiveRepository')) {
                static $repository = null;
                $repository ??= new \CMS\Routing\ThemeArchiveRepository();

                return (string) $repository->normalizeArchiveSlug($name);
            }
        } catch (\Throwable) {
        }

        return theme_v4_slug($name);
    }
}

if (!function_exists('theme_v4_post_terms')) {
    /**
     * Kategorie und Schlagwörter unter einem Beitrag als Linkliste (fertiges HTML, leer ohne Zuordnung).
     */
    function theme_v4_post_terms(object|array $post, mixed $contentLocale = null, bool $withCategory = true): string
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        $links = [];
        $category = trim((string) ($data['category_name'] ?? ''));
        $categorySlug = trim((string) ($data['category_slug'] ?? ''));
        if ($withCategory && $category !== '' && $categorySlug !== '') {
            $links[] = '<li><a class="theme-v4-terms__link theme-v4-terms__link--category" href="' . theme_v4_e(theme_v4_archive_url('category', $categorySlug, $contentLocale)) . '">' . theme_v4_e($category) . '</a></li>';
        }
        foreach (theme_v4_post_tags($post, $contentLocale) as $tag) {
            $links[] = '<li><a class="theme-v4-terms__link" href="' . theme_v4_e($tag['url']) . '" rel="tag">' . theme_v4_e($tag['name']) . '</a></li>';
        }

        return $links === [] ? '' : '<ul class="theme-v4-terms" aria-label="' . theme_v4_e(theme_v4_t('Themen dieses Beitrags', 'Topics of this post', $contentLocale)) . '">' . implode('', $links) . '</ul>';
    }
}

// ── Einstellungen ────────────────────────────────────────────────────────────

if (!function_exists('theme_v4_setting')) {
    /**
     * Wert aus dem Theme-Editor in der Sprache der Seite, mit dem Entwurf der Vorschau darüber. Ohne gespeicherten Wert gilt
     * die Vorgabe aus theme.json.
     */
    function theme_v4_setting(string $group, string $key, mixed $default = null): mixed
    {
        try {
            return function_exists('theme_editor_value')
                ? theme_editor_value($group, $key, $default, theme_v4_locale())
                : \CMS\Services\ThemeCustomizer::instance()->get($group, $key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}

if (!function_exists('theme_v4_flag')) {
    /**
     * Liest einen Schalter aus dem Theme-Editor.
     */
    function theme_v4_flag(string $section, string $key, bool $default = false): bool
    {
        return filter_var(theme_v4_setting($section, $key, $default), FILTER_VALIDATE_BOOLEAN);
    }
}

if (!function_exists('theme_v4_copy')) {
    /**
     * Fester Text einer Seite (Fehlerseite, Suche, Übersicht) aus der Gruppe `texts` des Theme-Editors. Die Vorgaben stehen
     * hier und gleichlautend in theme.json; tests/customizer-editor.php vergleicht beide.
     */
    function theme_v4_copy(string $key, string $de, string $en): string
    {
        return trim((string) theme_v4_setting('texts', $key, theme_v4_t($de, $en)));
    }
}

if (!function_exists('theme_v4_list_excerpt')) {
    /** Kurztext in Übersichten, Länge aus dem Theme-Editor (0 = ohne). */
    function theme_v4_list_excerpt(object|array $item, int $default): string
    {
        $length = (int) theme_v4_setting('posts', 'excerpt_length', $default);

        return $length < 1 ? '' : theme_v4_excerpt($item, min(600, $length));
    }
}

if (!function_exists('theme_v4_section')) {
    /**
     * Gibt Abschnitte in der Reihenfolge aus dem Theme-Editor aus: Vor jedem Abschnitt steht theme_v4_section('name'), nach dem
     * letzten theme_v4_section(null). Abschnitte, die das Reihenfolge-Feld nicht kennt, folgen am Ende.
     *
     * Vorgabe ist die Startseite (`home.section_order`). Karten und Beiträge haben eigene Felder, siehe theme_v4_card() und
     * theme_v4_box(); sie dürfen innerhalb eines Abschnitts der Startseite stehen.
     */
    function theme_v4_section(?string $id, string $group = 'home', string $key = 'section_order'): void
    {
        static $parts = [];
        static $current = [];

        $list = $group . '.' . $key;
        if (isset($current[$list])) {
            $parts[$list][$current[$list]] = (string) ob_get_clean();
        }
        $current[$list] = $id;
        if ($id !== null) {
            ob_start();

            return;
        }

        $found = $parts[$list] ?? [];
        $known = [];
        $order = array_keys($found);
        if (function_exists('theme_editor_order')) {
            $known = array_map('strval', array_keys((array) (theme_editor_field($group, $key)['options'] ?? [])));
            $order = $known !== [] ? theme_editor_order($group, $key) : $order;
        }
        foreach (array_merge($order, array_diff(array_keys($found), $known, $order)) as $name) {
            echo $found[$name] ?? '';
        }
        unset($parts[$list], $current[$list]);
    }
}

// ── Beitragskarten, Boxen, Teilen, Seiten ────────────────────────────────────

if (!function_exists('theme_v4_card')) {
    /** Teil einer Beitragskarte; Reihenfolge und Auswahl aus `posts.card_order`. */
    function theme_v4_card(?string $id = null): void
    {
        theme_v4_section($id, 'posts', 'card_order');
    }
}

if (!function_exists('theme_v4_box')) {
    /** Box unter dem Text eines Beitrags; Reihenfolge aus `posts.box_order`. */
    function theme_v4_box(?string $id = null): void
    {
        theme_v4_section($id, 'posts', 'box_order');
    }
}

if (!function_exists('theme_v4_date')) {
    /** Datum in der Schreibweise der Seitensprache, leer bei ungültigem Wert. */
    function theme_v4_date(mixed $value, mixed $contentLocale = null): string
    {
        $time = is_string($value) && trim($value) !== '' ? strtotime($value) : false;

        return $time === false ? '' : date(theme_v4_t('d.m.Y', 'M j, Y', $contentLocale), $time);
    }
}

if (!function_exists('theme_v4_card_meta')) {
    /** Datum, Autor und Kategorie eines Beitrags für Karten (fertiges HTML). Die Auswahl folgt den Angaben zum Beitrag. */
    function theme_v4_card_meta(object|array $post): string
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        $parts = array_filter([
            theme_v4_flag('posts', 'show_date', true) ? theme_v4_date($data['published_at'] ?? $data['created_at'] ?? '') : '',
            theme_v4_flag('posts', 'show_author', true) ? trim((string) ($data['author_name'] ?? '')) : '',
            theme_v4_flag('posts', 'show_terms', true) ? trim((string) ($data['category_name'] ?? '')) : '',
        ], static fn(string $part): bool => $part !== '');

        return $parts === [] ? '' : '<p class="theme-v4-card-meta">' . theme_v4_e(implode(' · ', $parts)) . '</p>';
    }
}

if (!function_exists('theme_v4_card_image')) {
    /** Beitragsbild einer Karte mit Link (fertiges HTML, leer ohne Bild). */
    function theme_v4_card_image(object|array $post): string
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        $image = theme_v4_image_url($data['featured_image'] ?? '');

        return $image === '' ? '' : '<a class="theme-v4-card-image" href="' . theme_v4_e(theme_v4_post_url($post)) . '" tabindex="-1" aria-hidden="true">'
            . theme_v4_img($image, '', ['item' => $post, 'sizes' => '(max-width: 768px) 100vw, 420px']) . '</a>';
    }
}

if (!function_exists('theme_v4_image_url')) {
    /** Bildadresse aus dem Core: absolute Adresse oder Pfad der eigenen Website, sonst leer. */
    function theme_v4_image_url(mixed $value): string
    {
        $url = trim(is_scalar($value) ? (string) $value : '');
        if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url) === 1 || str_starts_with($url, '//')) {
            return '';
        }
        if (preg_match('#^https?://#i', $url) === 1) {
            return filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : '';
        }

        return preg_match('#^[a-z][a-z0-9+.-]*:#i', $url) === 1 ? '' : theme_v4_site_url('/' . ltrim($url, '/'));
    }
}

if (!function_exists('theme_v4_share_links')) {
    /**
     * Ziele zum Teilen in der Reihenfolge aus `posts.share_targets`. `link` und `print` haben keine Adresse; das Theme zeigt
     * sie nur, wenn es die Schaltflächen dafür mitbringt.
     *
     * @return list<array{id: string, label: string, url: string}>
     */
    function theme_v4_share_links(string $title, string $url): array
    {
        $link = rawurlencode($url);
        $text = rawurlencode($title);
        $both = rawurlencode($title . ' ' . $url);
        $targets = [
            'link' => [theme_v4_t('Link kopieren', 'Copy link'), ''],
            'print' => [theme_v4_t('Artikel drucken', 'Print article'), ''],
            'mail' => [theme_v4_t('Per E-Mail teilen', 'Share by email'), 'mailto:?subject=' . $text . '&body=' . $link],
            'linkedin' => [theme_v4_t('Auf LinkedIn teilen', 'Share on LinkedIn'), 'https://www.linkedin.com/sharing/share-offsite/?url=' . $link],
            'xing' => [theme_v4_t('Auf XING teilen', 'Share on XING'), 'https://www.xing.com/spi/shares/new?url=' . $link],
            'facebook' => [theme_v4_t('Auf Facebook teilen', 'Share on Facebook'), 'https://www.facebook.com/sharer/sharer.php?u=' . $link],
            'x' => [theme_v4_t('Auf X teilen', 'Share on X'), 'https://x.com/intent/post?text=' . $text . '&url=' . $link],
            'bluesky' => [theme_v4_t('Auf Bluesky teilen', 'Share on Bluesky'), 'https://bsky.app/intent/compose?text=' . $both],
            'whatsapp' => [theme_v4_t('Per WhatsApp teilen', 'Share via WhatsApp'), 'https://wa.me/?text=' . $both],
        ];
        $links = [];
        foreach (function_exists('theme_editor_order') ? theme_editor_order('posts', 'share_targets') : [] as $id) {
            if (isset($targets[$id])) {
                $links[] = ['id' => $id, 'label' => $targets[$id][0], 'url' => $targets[$id][1]];
            }
        }

        return $links;
    }
}

if (!function_exists('theme_v4_share_icon')) {
    /** Symbol eines Ziels zum Teilen als Inline-SVG, für Ziele ohne eigenes Symbol im Theme. */
    function theme_v4_share_icon(string $id, string $class = ''): string
    {
        $paths = [
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
            'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 10v7M8 7v.01M12 17v-7m0 3.5a2.5 2.5 0 0 1 5 0V17"/>',
            'xing' => '<path d="M5 7h3l2.5 4L7 17H4l3.5-6zM17 3h3l-6 10 4 8h-3l-4-8z"/>',
            'facebook' => '<path d="M14 21v-8h3l.5-3.5H14V7.5C14 6.5 14.5 6 15.5 6h2V3h-3A4 4 0 0 0 10.5 7v2.5H8V13h2.5v8"/>',
            'x' => '<path d="M4 4l16 16M20 4 4 20"/>',
            'bluesky' => '<path d="M6.3 4.5C8.6 6.2 11 9.8 12 11.8c1-2 3.4-5.6 5.7-7.3 1.7-1.2 4.3-2.1 4.3.9 0 .6-.3 5-.5 5.7-.7 2.4-3 3-5 2.7 3.6.6 4.5 2.7 2.5 4.7-3.8 3.9-5.4-1-5.8-2.2-.1-.3-.2-.3-.3 0-.4 1.2-2 6.1-5.8 2.2-2-2-1.1-4.1 2.5-4.7-2 .3-4.3-.3-5-2.7C2.3 10.4 2 6 2 5.4c0-3 2.6-2.1 4.3-.9z"/>',
            'whatsapp' => '<path d="M4 20l1.2-3.6A8 8 0 1 1 8 19z"/><path d="M9.5 9.5c.3 2 2 3.7 4 4l1-1.2"/>',
        ];

        return isset($paths[$id]) ? '<svg' . ($class !== '' ? ' class="' . theme_v4_e($class) . '"' : '') . ' viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$id] . '</svg>' : '';
    }
}

if (!function_exists('theme_v4_share')) {
    /** Leiste zum Teilen eines Beitrags (fertiges HTML, leer wenn im Theme-Editor ausgeschaltet). Nur Links, keine fremden Skripte. */
    function theme_v4_share(object|array $post): string
    {
        if (!theme_v4_flag('posts', 'show_share')) {
            return '';
        }
        $data = is_array($post) ? $post : get_object_vars($post);
        $url = theme_v4_post_url($post);
        $html = '';
        foreach (theme_v4_share_links(trim((string) ($data['title'] ?? '')), preg_match('#^https?://#i', $url) === 1 ? $url : theme_v4_site_url($url)) as $link) {
            $html .= $link['url'] === '' ? '' : '<li><a href="' . theme_v4_e($link['url']) . '"' . (str_starts_with($link['url'], 'http') ? ' target="_blank" rel="noopener noreferrer"' : '') . ' aria-label="' . theme_v4_e($link['label']) . '" title="' . theme_v4_e($link['label']) . '">'
                . theme_v4_share_icon($link['id']) . '</a></li>';
        }

        return $html === '' ? '' : '<div class="theme-v4-share"><span>' . theme_v4_e(theme_v4_t('Teilen', 'Share')) . '</span><ul>' . $html . '</ul></div>';
    }
}

if (!function_exists('theme_v4_related')) {
    /** Weitere Beiträge derselben Kategorie (fertiges HTML, leer wenn im Theme-Editor ausgeschaltet oder ohne Treffer). */
    function theme_v4_related(object|array $post, int $limit = 3): string
    {
        $data = is_array($post) ? $post : get_object_vars($post);
        if (!theme_v4_flag('posts', 'show_related') || (int) ($data['category_id'] ?? 0) < 1) {
            return '';
        }

        try {
            $db = \CMS\Database::instance();
            $posts = theme_v4_localize_posts($db->get_results(
                'SELECT p.id, p.title, p.title_en, p.slug, p.slug_en, p.published_at, p.created_at FROM ' . $db->getPrefix() . 'posts p
                 WHERE p.category_id = ? AND p.id <> ? AND ' . theme_v4_posts_where_sql('p') . ' ORDER BY p.published_at DESC, p.id DESC LIMIT ' . max(1, min(12, $limit)),
                [(int) $data['category_id'], (int) ($data['id'] ?? 0)]
            ) ?: []);
        } catch (\Throwable) {
            return '';
        }
        $html = '';
        foreach ($posts as $item) {
            $html .= '<li><a href="' . theme_v4_e(theme_v4_post_url($item)) . '">' . theme_v4_e((string) ($item->title ?? '')) . '</a> <span>' . theme_v4_e(theme_v4_date($item->published_at ?? $item->created_at ?? '')) . '</span></li>';
        }

        return $html === '' ? '' : '<section class="theme-v4-related" aria-labelledby="theme-v4-related-title"><h2 id="theme-v4-related-title">' . theme_v4_e(theme_v4_copy('related_heading', 'Ähnliche Beiträge', 'Related posts')) . '</h2><ul>' . $html . '</ul></section>';
    }
}

if (!function_exists('theme_v4_page_intro')) {
    /**
     * Beschreibung, Datum der letzten Änderung und Bild unter dem Titel einer Seite (fertiges HTML). Was erscheint, steht in der
     * Gruppe `pages` des Theme-Editors. `$parts` begrenzt die Angaben, wenn das Theme eine davon selbst zeigt. Ansichten der Core-Module haben keine Nummer und bleiben ohne diese Angaben.
     */
    function theme_v4_page_intro(object|array $page, array $parts = ['description', 'updated', 'image']): string
    {
        $data = is_array($page) ? $page : get_object_vars($page);
        if ((int) ($data['id'] ?? 0) < 1) {
            return '';
        }
        $html = '';
        $description = trim((string) ($data['meta_description'] ?? $data['excerpt'] ?? ''));
        if (in_array('description', $parts, true) && $description !== '' && theme_v4_flag('pages', 'show_description')) {
            $html .= '<p class="theme-v4-lead">' . theme_v4_e($description) . '</p>';
        }
        $updated = in_array('updated', $parts, true) && theme_v4_flag('pages', 'show_updated') ? theme_v4_date(theme_v4_updated_at($page)) : '';
        if ($updated !== '') {
            $html .= '<p class="theme-v4-card-meta">' . theme_v4_e(theme_v4_t('Zuletzt aktualisiert:', 'Last updated:') . ' ' . $updated) . '</p>';
        }
        $image = in_array('image', $parts, true) && theme_v4_flag('pages', 'show_image') ? theme_v4_image_url($data['featured_image'] ?? '') : '';
        if ($image !== '') {
            $html .= '<figure class="theme-v4-page-image">' . theme_v4_img($image, trim((string) ($data['title'] ?? '')), ['lcp' => true, 'item' => $page, 'sizes' => '(max-width: 900px) 100vw, 900px']) . '</figure>';
        }

        return $html;
    }
}

// ── Beitrag: Abfragen, Kennzeichnung, Datum ──────────────────────────────────

if (!function_exists('theme_v4_posts_where_sql')) {
    /**
     * Bedingung für eigene Beitragsabfragen: veröffentlicht und in der Seitensprache lesbar. Deutsche Seiten zeigen keine
     * Beiträge, die es nur auf Englisch gibt (sie hätten dort keinen Titel). Englische Seiten zeigen wie bisher auch deutsche
     * Beiträge, siehe theme_v4_post_url().
     */
    function theme_v4_posts_where_sql(string $alias = 'p', mixed $contentLocale = null): string
    {
        $alias = preg_replace('/[^a-z0-9_]/i', '', $alias) ?: 'p';
        $where = function_exists('cms_post_publication_where') ? cms_post_publication_where($alias) : "{$alias}.status = 'published'";
        $readable = theme_v4_post_locale_sql($alias, 'de');
        if (theme_v4_locale($contentLocale) === 'en') {
            $readable = '(' . $readable . ' OR ' . theme_v4_post_locale_sql($alias, 'en') . ')';
        }

        return $where . ' AND ' . $readable;
    }
}

if (!function_exists('theme_v4_post_sort_sql')) {
    /**
     * Datumsausdruck für ORDER BY. Ab 365CMS 4.3.6 liefert der Core die reine Spalte, solange alle Beiträge ein
     * Veröffentlichungsdatum haben; nur dann kann die Datenbank ihren Index zum Sortieren nutzen.
     */
    function theme_v4_post_sort_sql(string $alias = 'p'): string
    {
        static $cache = [];
        $alias = preg_replace('/[^a-z0-9_]/i', '', $alias) ?: 'p';
        if (!isset($cache[$alias])) {
            $cache[$alias] = "COALESCE({$alias}.published_at, {$alias}.created_at)";
            try {
                if (class_exists('\\CMS\\Routing\\ThemeArchiveRepository') && method_exists('\\CMS\\Routing\\ThemeArchiveRepository', 'postSortKey')) {
                    $cache[$alias] = (new \CMS\Routing\ThemeArchiveRepository())->postSortKey($alias);
                }
            } catch (\Throwable) {
            }
        }

        return $cache[$alias];
    }
}

if (!function_exists('theme_v4_sponsored')) {
    /**
     * Kennzeichnung bezahlter Beiträge (365CMS ab 4.3.5) als fertiges HTML, sonst leer. `notice` ist der Hinweis am Anfang
     * des Beitrags, `card` das Etikett in Listen. Eigene Abfragen brauchen dafür die Spalte aus theme_v4_sponsored_column().
     */
    function theme_v4_sponsored(mixed $post, string $context = 'card', mixed $contentLocale = null): string
    {
        if (!function_exists('cms_post_sponsored_badge') || (!is_array($post) && !is_object($post))) {
            return '';
        }
        try {
            return (string) cms_post_sponsored_badge($post, $context, theme_v4_locale($contentLocale));
        } catch (\Throwable) {
            return '';
        }
    }
}

if (!function_exists('theme_v4_sponsored_column')) {
    /** Spalte mit der Kennzeichnung für eigene Abfragen; ältere Cores ohne Kennzeichnung erhalten einen leeren Wert. */
    function theme_v4_sponsored_column(string $alias = 'p'): string
    {
        $alias = preg_replace('/[^a-z0-9_]/i', '', $alias) ?: 'p';

        return function_exists('cms_post_sponsored_badge') ? $alias . '.post_meta_json' : 'NULL AS post_meta_json';
    }
}

if (!function_exists('theme_v4_updated_at')) {
    /** Von der Redaktion gesetztes Aktualisierungsdatum, sonst der Zeitpunkt der letzten Speicherung. */
    function theme_v4_updated_at(mixed $item): string
    {
        $data = is_array($item) ? $item : (is_object($item) ? get_object_vars($item) : []);
        $date = trim((string) ($data['content_updated_at'] ?? ''));

        return $date !== '' ? $date : trim((string) ($data['updated_at'] ?? ''));
    }
}

// ── Kontaktangaben ───────────────────────────────────────────────────────────

if (!function_exists('theme_v4_contact_details')) {
    /**
     * Kontaktangaben für die Kontaktseite: Theme-Einstellung, sonst *Einstellungen › Allgemein › Kontaktangaben*.
     *
     * Kein Rückfall auf ADMIN_EMAIL oder die Empfängeradresse der Formulare: Beide sind nicht zur Veröffentlichung
     * bestimmt, die erste ist zugleich eine Anmeldeadresse.
     *
     * @param array<string, mixed> $theme Werte des Themes (contact_email, contact_phone, contact_address, contact_hours)
     * @return array{contact_email:string,contact_phone:string,contact_address:string,contact_hours:string}
     */
    function theme_v4_contact_details(array $theme = []): array
    {
        $core = theme_v4_options(['contact_email_display', 'contact_phone', 'contact_address', 'contact_hours']);
        $details = [];
        foreach (['contact_email' => 'contact_email_display', 'contact_phone' => 'contact_phone', 'contact_address' => 'contact_address', 'contact_hours' => 'contact_hours'] as $key => $option) {
            foreach ([$theme[$key] ?? '', $core[$option] ?? ''] as $value) {
                $value = is_scalar($value) ? trim((string) $value) : '';
                if ($key === 'contact_email') {
                    $value = (string) (filter_var($value, FILTER_VALIDATE_EMAIL) ?: '');
                }
                $details[$key] = $value;
                if ($value !== '') {
                    break;
                }
            }
        }

        return $details;
    }
}

// ── Beitrag: Kommentare ──────────────────────────────────────────────────────

if (!function_exists('theme_v4_comments')) {
    /**
     * Kommentarbereich eines Beitrags: freigegebene Kommentare und Formular (fertiges HTML).
     *
     * Speichern, Spamschutz und Moderation übernimmt der Core (`POST /comments/post`, CommentService). Leer, wenn der
     * Schalter des Themes aus ist oder es nichts zu zeigen gibt. Das Formular fehlt, wenn Kommentare global oder am
     * Beitrag abgeschaltet sind, und in der Vorschau unveröffentlichter Beiträge.
     *
     * Gäste erhalten statt eines Sitzungs-Tokens das signierte Token des Cores; die Seite bleibt so zwischenspeicherbar.
     *
     * @param bool $enabled Schalter aus dem Theme-Customizer
     */
    function theme_v4_comments(mixed $post, bool $enabled, mixed $contentLocale = null): string
    {
        $service = '\CMS\Services\CommentService';
        $data = is_array($post) ? $post : (is_object($post) ? get_object_vars($post) : []);
        $postId = (int) ($data['id'] ?? 0);
        if (!$enabled || $postId <= 0 || !class_exists($service)) {
            return '';
        }

        try {
            $commentService = $service::getInstance();
            if (method_exists($commentService, 'getApprovedPageForPost')) {
                // Ab 365CMS 4.3.6 seitenweise (`?cpage=N`); `?comment=<id>` führt auf die Seite, auf der der Kommentar steht.
                $requested = is_scalar($_GET['cpage'] ?? null) ? max(1, (int) $_GET['cpage']) : 1;
                $commentId = is_scalar($_GET['comment'] ?? null) ? (int) $_GET['comment'] : 0;
                if (!isset($_GET['cpage']) && $commentId > 0 && method_exists($commentService, 'pageForComment')) {
                    $requested = max(1, (int) $commentService->pageForComment($postId, $commentId));
                }
                $result = $commentService->getApprovedPageForPost($postId, $requested);
                [$comments, $count, $page, $pages] = [$result['comments'], (int) $result['total'], (int) $result['page'], (int) $result['pages']];
            } else {
                $comments = $commentService->getApprovedForPost($postId);
                [$count, $page, $pages] = [count($comments), 1, 1];
            }
            $open = (int) ($data['allow_comments'] ?? 1) === 1
                && (!method_exists($service, 'areCommentsEnabledGlobally') || $service::getInstance()->areCommentsEnabledGlobally());
        } catch (\Throwable) {
            return '';
        }
        $isPreview = theme_v4_is_preview(['post' => $post]);
        if ($comments === [] && (!$open || $isPreview)) {
            return '';
        }

        $locale = theme_v4_locale($contentLocale);
        $t = static fn(string $de, string $en): string => theme_v4_e(theme_v4_t($de, $en, $locale));

        $html = '<section id="comments" class="theme-v4-comments" aria-labelledby="comments-heading">'
            . '<h2 id="comments-heading" class="theme-v4-comments__title">' . $t('Kommentare', 'Comments') . ($count > 0 ? ' (' . $count . ')' : '') . '</h2>';

        if ($count > 0) {
            $html .= '<ol class="theme-v4-comments__list">';
            foreach ($comments as $comment) {
                $author = trim((string) ($comment->author ?? ''));
                $author = !empty($comment->is_anonymous)
                    ? theme_v4_t('Anonym', 'Anonymous', $locale)
                    : ($author !== '' ? $author : theme_v4_t('Gast', 'Guest', $locale));
                $timestamp = strtotime((string) ($comment->post_date ?? ''));
                // Der Core speichert bereinigten, bereits maskierten Text; ohne Rückwandlung erschiene „&amp;“.
                $text = html_entity_decode(strip_tags((string) ($comment->content ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');

                $html .= '<li><article class="theme-v4-comments__item" id="comment-' . (int) ($comment->id ?? 0) . '">'
                    . '<p class="theme-v4-comments__meta"><strong class="theme-v4-comments__author">' . theme_v4_e($author) . '</strong>'
                    . ($timestamp !== false
                        ? ' <time datetime="' . theme_v4_e(date(DATE_ATOM, $timestamp)) . '">' . theme_v4_e(date($locale === 'en' ? 'Y-m-d' : 'd.m.Y', $timestamp)) . '</time>'
                        : '')
                    . '</p><div class="theme-v4-comments__text">' . nl2br(theme_v4_e(trim($text))) . '</div>'
                    . (!empty($comment->edited_at) ? '<p class="theme-v4-comments__note">' . $t('Von der Redaktion bearbeitet', 'Edited by the editors') . '</p>' : '')
                    . '</article></li>';
            }
            $html .= '</ol>';
            if ($pages > 1) {
                $permalink = theme_v4_post_url($data, $locale);
                $link = static fn (int $number, string $rel, string $label): string => '<a class="theme-v4-pagination__link" rel="' . $rel . '" href="'
                    . theme_v4_e($permalink . ($number > 1 ? (str_contains($permalink, '?') ? '&' : '?') . 'cpage=' . $number : '') . '#comments') . '">' . $label . '</a>';
                $html .= '<nav class="theme-v4-pagination" aria-label="' . $t('Kommentarseiten', 'Comment pages') . '">'
                    . ($page > 1 ? $link($page - 1, 'prev', $t('Ältere Kommentare', 'Older comments')) : '')
                    . '<span class="theme-v4-pagination__status">' . $t('Seite', 'Page') . ' ' . $page . ' ' . $t('von', 'of') . ' ' . $pages . '</span>'
                    . ($page < $pages ? $link($page + 1, 'next', $t('Neuere Kommentare', 'Newer comments')) : '')
                    . '</nav>';
            }
        } else {
            $html .= '<p class="theme-v4-comments__note">' . $t('Noch keine Kommentare.', 'No comments yet.') . '</p>';
        }

        if ($isPreview) {
            return $html . '</section>';
        }
        if (!$open) {
            return $html . '<p class="theme-v4-comments__note">' . $t('Zu diesem Beitrag sind keine weiteren Kommentare möglich.', 'Comments are closed for this post.') . '</p></section>';
        }

        return $html . theme_v4_comment_form($postId, $locale) . '</section>';
    }
}

if (!function_exists('theme_v4_comment_form')) {
    /**
     * Formular zu theme_v4_comments(). Zeigt nach dem Absenden die Rückmeldung des Cores und bei Fehlern die Eingaben.
     */
    function theme_v4_comment_form(int $postId, string $locale): string
    {
        $t = static fn(string $de, string $en): string => theme_v4_e(theme_v4_t($de, $en, $locale));

        $user = class_exists('\CMS\Auth') ? \CMS\Auth::getCurrentUser() : null;
        $isMember = is_object($user) && (int) ($user->id ?? 0) > 0;

        $state = $_SESSION['comment_form_state'][$postId] ?? null;
        if ($state !== null) {
            unset($_SESSION['comment_form_state'][$postId]);
        }
        $state = is_array($state) ? $state : [];
        $sent = is_array($state['values'] ?? null) ? $state['values'] : [];
        $value = static fn(string $key): string => theme_v4_e(is_scalar($sent[$key] ?? null) ? (string) $sent[$key] : '');

        $notice = '';
        if (($state['message'] ?? '') !== '') {
            $notice = ($state['type'] ?? '') === 'success'
                ? '<p class="theme-v4-comments__notice theme-v4-comments__notice--success" role="status">'
                    . $t('Danke! Der Kommentar wurde gespeichert und erscheint nach der Prüfung.', 'Thank you! Your comment was saved and will appear after review.') . '</p>'
                : '<p class="theme-v4-comments__notice theme-v4-comments__notice--error" role="alert">'
                    . $t('Der Kommentar konnte nicht gespeichert werden. Bitte die Eingaben prüfen und nach kurzer Zeit erneut absenden.', 'Your comment could not be saved. Please check your input and try again in a moment.') . '</p>';
        }

        // Signierte Startzeit: Ohne sie weist der Spamschutz des Cores den Kommentar ab.
        $startedAt = class_exists('\CMS\Services\Forms\FormSpamGuard') && method_exists('\CMS\Services\Forms\FormSpamGuard', 'timestampToken')
            ? (string) \CMS\Services\Forms\FormSpamGuard::timestampToken('comment-post|' . $postId)
            : '';
        $token = !$isMember && $startedAt !== ''
            ? $startedAt
            : (string) \CMS\Security::instance()->generateToken('comment_' . $postId);

        $required = ' <span aria-hidden="true">*</span>';
        $html = $notice
            . '<form class="theme-v4-comments__form" method="post" action="' . theme_v4_e(theme_v4_site_url('/comments/post')) . '" aria-labelledby="comment-form-heading">'
            . '<h3 id="comment-form-heading" class="theme-v4-comments__subtitle">' . $t('Kommentar schreiben', 'Leave a comment') . '</h3>'
            . '<input type="hidden" name="post_id" value="' . $postId . '">'
            . '<input type="hidden" name="csrf_token" value="' . theme_v4_e($token) . '">'
            . '<input type="hidden" name="comment_started_at" value="' . theme_v4_e($startedAt) . '">'
            // Lockfelder: Nur Bots füllen sie aus.
            . '<div class="theme-v4-sr-only" aria-hidden="true">'
            . '<input type="text" name="comment_hp" value="" tabindex="-1" autocomplete="off">'
            . '<input type="text" name="url" value="" tabindex="-1" autocomplete="off"></div>';

        if ($isMember) {
            $name = trim((string) ($user->display_name ?? ''));
            $name = $name !== '' ? $name : trim((string) ($user->username ?? ''));
            $html .= '<p class="theme-v4-comments__note">' . $t('Angemeldet als', 'Signed in as') . ' <strong>' . theme_v4_e($name) . '</strong></p>';
        } else {
            $html .= '<div class="theme-v4-comments__row">'
                . '<p class="theme-v4-comments__field"><label for="comment-author">' . $t('Name', 'Name') . $required . '</label>'
                . '<input type="text" id="comment-author" name="author" required maxlength="100" autocomplete="name" value="' . $value('author') . '"></p>'
                . '<p class="theme-v4-comments__field"><label for="comment-email">' . $t('E-Mail', 'Email') . $required . '</label>'
                . '<input type="email" id="comment-email" name="email" required maxlength="150" autocomplete="email" aria-describedby="comment-hint" value="' . $value('email') . '"></p>'
                . '</div>';
        }

        return $html
            . '<p class="theme-v4-comments__field"><label for="comment-text">' . $t('Kommentar', 'Comment') . $required . '</label>'
            . '<textarea id="comment-text" name="comment" rows="6" required maxlength="5000">' . $value('comment') . '</textarea></p>'
            . ($isMember
                ? '<p class="theme-v4-comments__check"><label><input type="checkbox" name="comment_anonymous" value="1"' . (!empty($sent['comment_anonymous']) ? ' checked' : '') . '> '
                    . $t('Ohne meinen Namen veröffentlichen', 'Publish without my name') . '</label></p>'
                : '')
            . '<p class="theme-v4-comments__note" id="comment-hint">'
            . ($isMember ? '' : $t('Die E-Mail-Adresse wird nicht veröffentlicht.', 'Your email address will not be published.') . ' ')
            . $t('Kommentare erscheinen nach einer Prüfung.', 'Comments appear after review.') . '</p>'
            . '<button type="submit" class="theme-v4-comments__submit">' . $t('Kommentar absenden', 'Submit comment') . '</button>'
            . '</form>';
    }
}

// ── Listen: Titel, Übersichten, Blättern ─────────────────────────────────────

if (!function_exists('theme_v4_listing')) {
    /**
     * Ordnet eine Listenseite ein. `kind`: blog, category, tag, author, categories, tags, authors, sitemap, search oder ''.
     *
     * @param array<string, mixed> $vars get_defined_vars() der Vorlage bzw. von header.php
     * @return array{kind:string,title:string,description:string}
     */
    function theme_v4_listing(array $vars): array
    {
        $locale = theme_v4_locale($vars['contentLocale'] ?? null);
        $t = static fn (string $de, string $en): string => theme_v4_t($de, $en, $locale);
        $read = static function (mixed $value): array {
            $value = is_object($value) ? get_object_vars($value) : (is_array($value) ? $value : []);

            return [
                trim((string) ($value['name'] ?? $value['display_name'] ?? $value['username'] ?? '')),
                trim(strip_tags((string) ($value['description'] ?? $value['bio'] ?? ''))),
            ];
        };

        foreach (['category' => 'categories', 'tag' => 'tags'] as $key => $overview) {
            if (isset($vars[$key]) && !is_scalar($vars[$key])) {
                [$name, $description] = $read($vars[$key]);
                if ($name !== '') {
                    return ['kind' => !empty($vars['isOverview']) ? $overview : $key, 'title' => $name, 'description' => $description];
                }
            }
        }
        if (isset($vars['author']) && !is_scalar($vars['author'])) {
            [$name, $description] = $read($vars['author']);
            if ($name !== '') {
                return ['kind' => 'author', 'title' => $t('Beiträge von ', 'Posts by ') . $name, 'description' => $description];
            }
        }

        $path = theme_v4_request_path();
        $path = $path === '/en' || str_starts_with($path, '/en/') ? '/' . ltrim(substr($path, 3), '/') : $path;
        if (http_response_code() === 404) {
            return ['kind' => '', 'title' => '', 'description' => ''];
        }

        return match ($path) {
            '/autoren', '/authors' => ['kind' => 'authors', 'title' => $t('Autorinnen und Autoren', 'Authors'), 'description' => ''],
            '/sitemap' => ['kind' => 'sitemap', 'title' => $t('Seitenübersicht', 'Site overview'), 'description' => ''],
            '/blog' => ['kind' => 'blog', 'title' => $t('Beiträge', 'Posts'), 'description' => ''],
            '/search', '/suche' => ['kind' => 'search', 'title' => $t('Suche', 'Search'), 'description' => ''],
            default => ['kind' => '', 'title' => '', 'description' => ''],
        };
    }
}

if (!function_exists('theme_v4_list_block')) {
    /**
     * Linkliste mit optionaler Überschrift, Anzahl und Beschreibung (gemeinsames Markup der Übersichten).
     *
     * @param list<array{label:string,url:string,count?:int,text?:string,badge?:string}> $items
     */
    function theme_v4_list_block(array $items, string $heading = '', string $id = ''): string
    {
        if ($items === []) {
            return '';
        }
        $html = '<ul class="theme-v4-index__list">';
        foreach ($items as $item) {
            $count = (int) ($item['count'] ?? 0);
            $text = trim((string) ($item['text'] ?? ''));
            // `badge`: fertiges HTML aus theme_v4_sponsored()
            $html .= '<li class="theme-v4-index__item">' . (string) ($item['badge'] ?? '') . '<a class="theme-v4-index__link" href="' . theme_v4_e($item['url']) . '">' . theme_v4_e($item['label']) . '</a>'
                . ($count > 0 ? ' <span class="theme-v4-index__count">' . theme_v4_e($count === 1 ? theme_v4_t('1 Beitrag', '1 post') : $count . ' ' . theme_v4_t('Beiträge', 'posts')) . '</span>' : '')
                . ($text !== '' ? '<p class="theme-v4-index__text">' . theme_v4_e($text) . '</p>' : '')
                . '</li>';
        }
        $html .= '</ul>';
        if ($heading === '') {
            return $html;
        }
        $id = $id !== '' ? $id : 'theme-v4-' . theme_v4_slug($heading);

        return '<section class="theme-v4-index__section" aria-labelledby="' . theme_v4_e($id) . '"><h2 id="' . theme_v4_e($id) . '">' . theme_v4_e($heading) . '</h2>' . $html . '</section>';
    }
}

if (!function_exists('theme_v4_listing_index')) {
    /**
     * Inhalt der Übersichtsseiten `/kategorie`, `/tag`, `/autoren` und `/sitemap` als fertiges HTML; leer auf allen
     * anderen Seiten. Der Core rendert diese Adressen mit HTTP 200 – ohne eigene Vorlage stand dort „Noch keine Beiträge“.
     *
     * @param array<string, mixed> $vars get_defined_vars() der Vorlage
     */
    function theme_v4_listing_index(array $vars): string
    {
        $locale = theme_v4_locale($vars['contentLocale'] ?? null);
        $kind = theme_v4_listing($vars)['kind'];
        $empty = '<p class="theme-v4-index__empty">' . theme_v4_e(theme_v4_t('Hier gibt es noch keine Einträge.', 'There are no entries yet.', $locale)) . '</p>';

        if ($kind === 'categories' || $kind === 'tags') {
            $items = [];
            foreach (is_array($vars['overviewItems'] ?? null) ? $vars['overviewItems'] : [] as $item) {
                $item = is_object($item) ? get_object_vars($item) : (array) $item;
                $label = trim((string) ($item['title'] ?? ''));
                $slug = trim((string) ($item['slug'] ?? ''));
                if ($label !== '' && $slug !== '') {
                    $items[] = [
                        'label' => $label,
                        'url' => theme_v4_archive_url($kind === 'tags' ? 'tag' : 'category', $slug, $locale),
                        'count' => (int) ($item['count'] ?? 0),
                        'text' => theme_v4_plain_text((string) ($item['description'] ?? '')),
                    ];
                }
            }

            return '<div class="theme-v4-index theme-v4-index--' . $kind . '">' . ($items !== [] ? theme_v4_list_block($items) : $empty) . '</div>';
        }
        if ($kind === 'authors') {
            $items = theme_v4_authors($locale);

            return '<div class="theme-v4-index theme-v4-index--authors">' . ($items !== [] ? theme_v4_list_block($items) : $empty) . '</div>';
        }
        if ($kind === 'sitemap') {
            $html = theme_v4_list_block(theme_v4_sitemap_areas($locale), theme_v4_t('Bereiche', 'Sections', $locale), 'theme-v4-sitemap-areas')
                . theme_v4_list_block(theme_v4_sitemap_pages($locale), theme_v4_t('Seiten', 'Pages', $locale), 'theme-v4-sitemap-pages')
                . theme_v4_list_block(theme_v4_category_items($locale), theme_v4_t('Kategorien', 'Categories', $locale), 'theme-v4-sitemap-categories')
                . theme_v4_list_block(theme_v4_sitemap_posts($locale), theme_v4_t('Neueste Beiträge', 'Latest posts', $locale), 'theme-v4-sitemap-posts');

            return '<div class="theme-v4-index theme-v4-index--sitemap">' . ($html !== '' ? $html : $empty) . '</div>';
        }

        return '';
    }
}

if (!function_exists('theme_v4_post_locale_sql')) {
    /** SQL-Ausdruck des Cores „Beitrag in dieser Sprache vorhanden“ (fester Text, keine Eingaben). */
    function theme_v4_post_locale_sql(string $alias, string $locale): string
    {
        $alias = preg_replace('/[^a-z0-9_]/i', '', $alias) ?? 'p';
        $locale = $locale === 'en' ? 'en' : 'de';
        try {
            if (class_exists('\\CMS\\Services\\ContentLocalizationService')) {
                $service = \CMS\Services\ContentLocalizationService::getInstance();
                if (method_exists($service, 'buildPostAvailabilitySql')) {
                    return '(' . $service->buildPostAvailabilitySql($alias, $locale) . ')';
                }
            }
        } catch (\Throwable) {
        }

        return $locale === 'en' ? "(COALESCE({$alias}.title_en, '') <> '')" : '(1=1)';
    }
}

if (!function_exists('theme_v4_category_items')) {
    /**
     * Kategorien mit veröffentlichten Beiträgen **in der Seitensprache** (Haupt- und Nebenzuordnung, aus dem Core-Cache).
     * Kategorien ohne Beiträge in dieser Sprache liefern im Core 404 und fehlen deshalb.
     *
     * @return list<array{label:string,url:string,count:int,text:string,slug:string}>
     */
    function theme_v4_category_items(mixed $contentLocale = null, int $limit = 0): array
    {
        static $cache = [];
        $locale = theme_v4_locale($contentLocale);
        if (!isset($cache[$locale])) {
            $cache[$locale] = [];
            try {
                if (class_exists('\\CMS\\Routing\\ThemeArchiveRepository')) {
                    $rows = (new \CMS\Routing\ThemeArchiveRepository())->getPublishedCategoryOverview($locale, theme_v4_post_locale_sql('p', $locale));
                    foreach ($rows as $row) {
                        $slug = trim((string) ($row['slug'] ?? ''));
                        $label = trim((string) ($row['title'] ?? ''));
                        if ($slug !== '' && $label !== '') {
                            $cache[$locale][] = [
                                'label' => $label,
                                'url' => theme_v4_build_archive_url('category', $slug, $locale),
                                'count' => (int) ($row['count'] ?? 0),
                                'text' => theme_v4_plain_text((string) ($row['description'] ?? '')),
                                'slug' => $slug,
                            ];
                        }
                    }
                }
            } catch (\Throwable) {
            }
        }

        return $limit > 0 ? array_slice($cache[$locale], 0, $limit) : $cache[$locale];
    }
}

if (!function_exists('theme_v4_authors')) {
    /**
     * Konten mit veröffentlichten Beiträgen in der Seitensprache (höchstens 200). Ohne Anzeigenamen steht „Redaktion“:
     * Der Benutzername ist zugleich der Anmeldename und gehört nicht in eine öffentliche Liste.
     *
     * @return list<array{label:string,url:string,count:int}>
     */
    function theme_v4_authors(mixed $contentLocale = null): array
    {
        $locale = theme_v4_locale($contentLocale);
        $items = [];
        try {
            $db = \CMS\Database::instance();
            $prefix = $db->getPrefix();
            $where = function_exists('cms_post_publication_where') ? cms_post_publication_where('p') : "p.status = 'published'";
            $rows = $db->get_results(
                "SELECT u.id, u.display_name, COUNT(p.id) AS post_count
                 FROM {$prefix}posts p
                 INNER JOIN {$prefix}users u ON u.id = p.author_id
                 WHERE {$where} AND " . theme_v4_post_locale_sql('p', $locale) . " AND COALESCE(u.status, 'active') <> 'banned'
                 GROUP BY u.id, u.display_name
                 ORDER BY u.display_name ASC
                 LIMIT 200"
            );
            foreach (is_array($rows) ? $rows : [] as $row) {
                $name = trim((string) ($row->display_name ?? ''));
                $items[] = [
                    'label' => $name !== '' ? $name : theme_v4_t('Redaktion', 'Editorial team', $locale),
                    'url' => theme_v4_author_url((int) ($row->id ?? 0), $locale),
                    'count' => (int) ($row->post_count ?? 0),
                ];
            }
        } catch (\Throwable) {
        }

        return $items;
    }
}

if (!function_exists('theme_v4_sitemap_areas')) {
    /** @return list<array{label:string,url:string}> Bereiche des Cores, die auf dieser Website erreichbar sind. */
    function theme_v4_sitemap_areas(mixed $contentLocale = null): array
    {
        $links = [
            ['label' => theme_v4_t('Startseite', 'Home', $contentLocale), 'url' => theme_v4_localized_url('/', $contentLocale)],
            ['label' => theme_v4_t('Beiträge', 'Posts', $contentLocale), 'url' => theme_v4_localized_url('/blog', $contentLocale)],
            ['label' => theme_v4_t('Kategorien', 'Categories', $contentLocale), 'url' => theme_v4_archive_url('category', '', $contentLocale)],
            ['label' => theme_v4_t('Schlagwörter', 'Tags', $contentLocale), 'url' => theme_v4_archive_url('tag', '', $contentLocale)],
            ['label' => theme_v4_t('Autorinnen und Autoren', 'Authors', $contentLocale), 'url' => theme_v4_localized_url('/autoren', $contentLocale)],
            ['label' => theme_v4_t('Suche', 'Search', $contentLocale), 'url' => theme_v4_localized_url('/search', $contentLocale)],
        ];
        $community = theme_v4_community_link($contentLocale);

        return $community !== null ? [...$links, $community] : $links;
    }
}

if (!function_exists('theme_v4_sitemap_pages')) {
    /**
     * Veröffentlichte Seiten der Seitensprache ohne `noindex` (höchstens 500, wie die XML-Sitemap).
     *
     * @return list<array{label:string,url:string}>
     */
    function theme_v4_sitemap_pages(mixed $contentLocale = null): array
    {
        $english = theme_v4_locale($contentLocale) === 'en';
        $items = [];
        try {
            $db = \CMS\Database::instance();
            $prefix = $db->getPrefix();
            $rows = $db->get_results(
                "SELECT p.title, p.title_en, p.slug, p.slug_en
                 FROM {$prefix}pages p
                 LEFT JOIN {$prefix}seo_meta sm ON sm.content_type = 'page' AND sm.content_id = p.id
                 WHERE p.status = 'published' AND (p.published_at IS NULL OR p.published_at <= ?)
                   AND COALESCE(sm.robots_index, 1) = 1"
                . ($english ? " AND (COALESCE(p.title_en, '') <> '' OR COALESCE(p.content_en, '') <> '')" : '')
                . ' ORDER BY p.title ASC LIMIT 500',
                [date('Y-m-d H:i:s')]
            );
            foreach (is_array($rows) ? $rows : [] as $row) {
                $title = trim((string) ($english && trim((string) $row->title_en) !== '' ? $row->title_en : $row->title));
                $slug = trim((string) ($english && trim((string) $row->slug_en) !== '' ? $row->slug_en : $row->slug), '/');
                if ($title !== '' && $slug !== '') {
                    $items[] = ['label' => $title, 'url' => theme_v4_site_url(($english ? 'en/' : '') . implode('/', array_map('rawurlencode', explode('/', $slug))))];
                }
            }
        } catch (\Throwable) {
        }

        return $items;
    }
}

if (!function_exists('theme_v4_sitemap_posts')) {
    /** @return list<array{label:string,url:string,badge:string}> die neuesten Beiträge der Seitensprache (ohne Inhalt geladen) */
    function theme_v4_sitemap_posts(mixed $contentLocale = null, int $limit = 50): array
    {
        $locale = theme_v4_locale($contentLocale);
        $items = [];
        try {
            $db = \CMS\Database::instance();
            $prefix = $db->getPrefix();
            $where = function_exists('cms_post_publication_where') ? cms_post_publication_where('p') : "p.status = 'published'";
            $rows = $db->get_results(
                "SELECT p.title, p.title_en, p.slug, p.slug_en, p.published_at, p.created_at, " . theme_v4_sponsored_column('p') . "
                 FROM {$prefix}posts p
                 WHERE {$where} AND " . theme_v4_post_locale_sql('p', $locale) . '
                 ORDER BY ' . theme_v4_post_sort_sql('p') . ' DESC, p.id DESC
                 LIMIT ' . max(1, min(200, $limit))
            );
            foreach (theme_v4_localize_posts(is_array($rows) ? $rows : [], $locale) as $post) {
                if (trim((string) ($post->title ?? '')) !== '') {
                    $items[] = ['label' => (string) $post->title, 'url' => theme_v4_post_url($post, $locale), 'badge' => theme_v4_sponsored($post, 'card', $locale)];
                }
            }
        } catch (\Throwable) {
        }

        return $items;
    }
}

if (!function_exists('theme_v4_page_url')) {
    /**
     * Adresse einer Seite der aktuellen Liste. Entfernt `p` **und** `page` (sonst bleibt `?page=2&p=3` auf Seite 2 stehen)
     * und erhält alle übrigen Parameter (z. B. `q`). Seit 365CMS 4.3.6 lesen alle Listen `page`, der Canonical zeigt darauf;
     * davor las der Blog nur `p` und Autorenseiten nur `page`.
     */
    function theme_v4_page_url(int $number): string
    {
        $path = (string) (parse_url(theme_v4_site_url(theme_v4_request_path()), PHP_URL_PATH) ?? '/');
        $query = array_filter($_GET, static fn (mixed $value): bool => is_scalar($value));
        unset($query['p'], $query['page']);
        if ($number > 1) {
            $usesPage = (class_exists('\\CMS\\Version') && version_compare(\CMS\Version::CURRENT, '4.3.6', '>='))
                || preg_match('#(?:^|/)author/#', theme_v4_request_path()) === 1;
            $query[$usesPage ? 'page' : 'p'] = $number;
        }
        $queryString = http_build_query($query, '', '&', PHP_QUERY_RFC3986);

        return $path . ($queryString !== '' ? '?' . $queryString : '');
    }
}

if (!function_exists('theme_v4_pagination')) {
    /**
     * Blättern für Listenseiten (fertiges HTML, leer bei nur einer Seite).
     *
     * @param array<string, mixed> $vars get_defined_vars() der Vorlage ($currentPage, $totalPages)
     */
    function theme_v4_pagination(array $vars, string $linkClass = ''): string
    {
        $total = max(1, (int) (is_scalar($vars['totalPages'] ?? null) ? $vars['totalPages'] : 1));
        $current = max(1, min($total, (int) (is_scalar($vars['currentPage'] ?? null) ? $vars['currentPage'] : 1)));
        if ($total <= 1) {
            return '';
        }
        $locale = theme_v4_locale($vars['contentLocale'] ?? null);
        $link = static fn (int $page, string $rel, string $label): string => '<a class="' . theme_v4_e(trim('theme-v4-pagination__link ' . $linkClass)) . '" href="' . theme_v4_e(theme_v4_page_url($page)) . '" rel="' . $rel . '">' . $label . '</a>';

        return '<nav class="theme-v4-pagination" aria-label="' . theme_v4_e(theme_v4_t('Seitennavigation', 'Pagination', $locale)) . '">'
            . ($current > 1 ? $link($current - 1, 'prev', '<span aria-hidden="true">←</span> ' . theme_v4_e(theme_v4_t('Zurück', 'Previous', $locale))) : '')
            . '<span class="theme-v4-pagination__status">' . theme_v4_e(theme_v4_t('Seite', 'Page', $locale) . ' ' . $current . ' ' . theme_v4_t('von', 'of', $locale) . ' ' . $total) . '</span>'
            . ($current < $total ? $link($current + 1, 'next', theme_v4_e(theme_v4_t('Weiter', 'Next', $locale)) . ' <span aria-hidden="true">→</span>') : '')
            . '</nav>';
    }
}

// ── Landmark <main> auf Core-Seiten ohne Theme-Vorlage ───────────────────────

if (!function_exists('theme_v4_ensure_main')) {
    /** Umhüllt den Seiteninhalt mit `<main>`, wenn er keins enthält (HTML-Kommentare zählen nicht). */
    function theme_v4_ensure_main(string $html): string
    {
        $markup = (string) preg_replace('/<!--.*?-->/s', '', $html);
        if (trim($markup) === '' || preg_match('/<main\b/i', $markup) === 1) {
            return $html;
        }
        $mainId = defined('THEME_V4_MAIN_ID') ? (string) THEME_V4_MAIN_ID : 'main';
        // Community-Vorlagen tragen `id="main"` auf ihrem eigenen Wurzelelement: Sprungziel nicht doppelt vergeben.
        $hasId = preg_match('/\sid=["\']' . preg_quote($mainId, '/') . '["\']/i', $markup) === 1;

        return '<main' . ($hasId ? '' : ' id="' . theme_v4_e($mainId) . '"') . ' class="theme-v4-main">' . $html . '</main>';
    }
}

if (!function_exists('theme_v4_register_main_landmark')) {
    /**
     * Community-, KB- und Fehlerseiten der Core-Module rufen nur Header und Footer des Themes auf. Öffnet das Theme
     * `<main>` nicht selbst in header.php (THEME_V4_HEADER_HAS_MAIN = false), fehlte dort der Hauptbereich.
     * Seiten mit Theme-Vorlage (Hook `before_render`) bleiben unberührt.
     */
    function theme_v4_register_main_landmark(): void
    {
        static $registered = false;
        if ($registered || !class_exists('\\CMS\\Hooks')) {
            return;
        }
        $registered = true;
        $state = (object) ['template' => false, 'level' => 0];

        \CMS\Hooks::addAction('before_render', static function () use ($state): void {
            $state->template = true;
        }, 1);
        \CMS\Hooks::addAction('after_header', static function () use ($state): void {
            if (!$state->template && $state->level === 0 && defined('THEME_V4_HEADER_HAS_MAIN') && !THEME_V4_HEADER_HAS_MAIN && ob_start()) {
                $state->level = ob_get_level();
            }
        }, 9999);
        \CMS\Hooks::addAction('before_footer', static function () use ($state): void {
            // Nur den eigenen Puffer schließen; hat der Core die Ausgabe inzwischen verworfen, nichts tun.
            if ($state->level > 0 && ob_get_level() === $state->level) {
                echo theme_v4_ensure_main((string) ob_get_clean());
            }
            $state->level = 0;
        }, 1);
    }
}

// ── Anmeldeseiten im Legacy-Modus ohne eigene Vorlage ────────────────────────

if (!function_exists('theme_v4_register_auth_fallback')) {
    /**
     * Bei `auth_slug_mode = legacy` rendert der Core /login, /register und /forgot-password über das Theme. Fehlt die
     * Vorlage, erschien index.php („Noch keine Beiträge“) – eine Anmeldung war so nicht möglich. Die Core-Seiten
     * (/cms-login …) funktionieren in beiden Modi und kennen auch Passkey, Firmenkonto und Captcha.
     */
    function theme_v4_register_auth_fallback(): void
    {
        static $registered = false;
        if ($registered || !class_exists('\\CMS\\Hooks')) {
            return;
        }
        $registered = true;
        \CMS\Hooks::addAction('before_render', static function (mixed $template = ''): void {
            $targets = ['login' => 'cms-login', 'register' => 'cms-register', 'forgot-password' => 'cms-password-forgot'];
            $target = is_string($template) ? ($targets[$template] ?? '') : '';
            if ($target === '' || headers_sent() || is_file(dirname(__DIR__) . '/' . $template . '.php')) {
                return;
            }
            // Rücksprungziel erhalten; geprüft wird es wie bisher vom Core.
            $redirect = is_string($_GET['redirect'] ?? null) ? substr($_GET['redirect'], 0, 2048) : '';
            header('Location: ' . theme_v4_localized_url($target) . ($redirect !== '' ? '?redirect=' . rawurlencode($redirect) : ''), true, 302);
            exit;
        }, 0);
    }
}

require_once __DIR__ . '/cms-v4-templates.php';
