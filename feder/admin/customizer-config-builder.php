<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use CMS\Services\ThemeCustomizer;

/**
 * Baut die Basis-Config des Theme-Customizers direkt aus theme.json auf.
 *
 * @return array<string, array{title: string, sections: array<string, array<string, mixed>>}>
 */
function theme_editor_build_base_config(ThemeCustomizer $customizer): array
{
    $options = $customizer->getCustomizationOptions();
    $config = [];

    foreach ($options as $categoryKey => $categoryConfig) {
        if (!is_array($categoryConfig)) {
            continue;
        }

        $settings = $categoryConfig['settings'] ?? null;
        if (!is_array($settings) || $settings === []) {
            continue;
        }

        $sections = [];
        foreach ($settings as $settingKey => $settingConfig) {
            if (!is_array($settingConfig)) {
                continue;
            }

            $sections[(string) $settingKey] = theme_editor_normalize_field($settingConfig);
        }

        if ($sections === []) {
            continue;
        }

        $config[(string) $categoryKey] = [
            'title' => (string) ($categoryConfig['label'] ?? $categoryConfig['title'] ?? $categoryKey),
            'sections' => $sections,
        ];
    }

    return $config;
}

/**
 * @param array<string, mixed> $fieldConfig
 * @return array<string, mixed>
 */
function theme_editor_normalize_field(array $fieldConfig): array
{
    $normalized = $fieldConfig;
    $type = (string) ($normalized['type'] ?? 'text');

    switch ($type) {
        case 'toggle':
            $type = 'checkbox';
            break;

        case 'image':
            // Bildadresse mit Auswahl aus der Mediathek.
            $type = 'url';
            $normalized['media'] = true;
            break;

        case 'font':
            $type = isset($normalized['options']) ? 'select' : 'text';
            break;
    }

    $normalized['type'] = $type;

    if (isset($normalized['options'])) {
        $normalized['options'] = theme_editor_normalize_options($normalized['options']);
    }

    return $normalized;
}

/**
 * Normalisiert Select-Optionen zu value => label.
 *
 * Wie im Core-Customizer ist der Key immer der Optionswert. json_decode() und PHP-Arrays
 * legen numerische String-Keys ("600", "4", Kanal-IDs) als int ab – das ist kein Listenindex.
 * Listen-Optionen stehen als {"value": …, "label": …} oder als reine Werteliste in theme.json.
 *
 * @param mixed $options
 * @return array<int|string, string>
 */
function theme_editor_normalize_options(mixed $options): array
{
    if (!is_array($options)) {
        return [];
    }

    $isList = array_is_list($options);
    $normalized = [];
    foreach ($options as $optionKey => $optionValue) {
        if (is_array($optionValue)) {
            $value = (string) ($optionValue['value'] ?? $optionKey);
            $label = (string) ($optionValue['label'] ?? $value);
            $normalized[$value] = $label;
            continue;
        }

        // Listen ohne Schlüssel (["2", "3", "4"]) zeigen den Wert selbst.
        $normalized[$isList ? (string) $optionValue : (string) $optionKey] = is_scalar($optionValue) ? (string) $optionValue : (string) $optionKey;
    }

    return $normalized;
}

/**
 * Ordnet einen gespeicherten oder übermittelten Wert einer Select-Option zu.
 *
 * Steht dort die Beschriftung statt des Schlüssels (z. B. in einem bearbeiteten Export), gilt der passende Schlüssel.
 *
 * @param array<int|string, mixed> $options
 */
function theme_editor_resolve_select_value(string $value, array $options): ?string
{
    $labelMatch = null;

    foreach ($options as $optionKey => $option) {
        $optionValue = is_array($option) ? (string) ($option['value'] ?? $optionKey) : (string) $optionKey;
        if ($value === $optionValue) {
            return $optionValue;
        }

        $optionLabel = is_array($option) ? ($option['label'] ?? '') : $option;
        if ($labelMatch === null && is_scalar($optionLabel) && $value !== '' && $value === (string) $optionLabel) {
            $labelMatch = $optionValue;
        }
    }

    return $labelMatch;
}

/**
 * Seiten des Editors mit aufgelösten Feldlisten (`kategorie.feld*` wird zu allen passenden Feldern).
 *
 * @param array<string, mixed> $schema
 * @param array<string, array<string, mixed>> $config
 * @return array<string, array<string, mixed>>
 */
function theme_editor_sections(array $schema, array $config): array
{
    $sections = [];
    foreach ($schema['sections'] ?? [] as $id => $section) {
        foreach ($section['groups'] as $index => $group) {
            $fields = [];
            foreach ($group['fields'] as $pattern) {
                [$category, $key] = explode('.', $pattern, 2);
                $available = array_keys($config[$category]['sections'] ?? []);
                $fields = array_merge($fields, array_map(
                    static fn(string $match): string => $category . '.' . $match,
                    str_ends_with($key, '*')
                        ? array_filter(array_map('strval', $available), static fn(string $name): bool => str_starts_with($name, rtrim($key, '*')))
                        : array_values(array_intersect($available, [$key]))
                ));
            }
            $section['groups'][$index]['fields'] = array_values(array_unique($fields));
        }
        $sections[(string) $id] = $section;
    }

    return $sections;
}

/**
 * Adresse eines Beitrags für die Vorschau.
 *
 * @param array<string, mixed> $post
 */
function theme_editor_post_url(array $post, string $base): string
{
    try {
        $path = (string) \CMS\Services\PermalinkService::getInstance()->buildPostPathFromValues(
            (string) ($post['slug'] ?? ''),
            (string) ($post['published_at'] ?? ''),
            (string) ($post['created_at'] ?? '')
        );
    } catch (\Throwable) {
        $path = '';
    }

    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '/blog/' . rawurlencode((string) ($post['slug'] ?? '')));
}

/**
 * Seiten für die Vorschau: Startseite, Übersichten, neuester Beitrag, und eine Seite.
 *
 * @return array<string, array{label: string, url: string}>
 */
function theme_editor_preview_pages(string $locale): array
{
    $base = rtrim((string) SITE_URL, '/') . ($locale !== theme_editor_get_default_content_locale() ? '/' . $locale : '');
    $pages = [
        '/' => ['label' => 'Startseite', 'url' => $base . '/'],
        'blog' => ['label' => 'Blog', 'url' => $base . '/blog'],
        'search' => ['label' => 'Suche', 'url' => $base . '/search?q=a'],
        'authors' => ['label' => 'Autoren', 'url' => $base . '/authors'],
        'sitemap' => ['label' => 'Sitemap', 'url' => $base . '/sitemap'],
        'notfound' => ['label' => 'Fehlerseite 404', 'url' => $base . '/seite-nicht-gefunden'],
    ];
    if (function_exists('cms_get_archive_url')) {
        $pages['categories'] = ['label' => 'Alle Kategorien', 'url' => cms_get_archive_url('category', '', $locale)];
        $pages['tags'] = ['label' => 'Alle Schlagwörter', 'url' => cms_get_archive_url('tag', '', $locale)];
    }

    try {
        $site = rtrim((string) SITE_URL, '/');
        if (class_exists('\\CMS\\Services\\Cookies\\CookiePage')) {
            $pages['cookies'] = ['label' => 'Cookies und Dienste', 'url' => $site . \CMS\Services\Cookies\CookiePage::path($locale)];
        }
        if (class_exists('\\CMS\\Services\\PublicUpload\\UploadPage') && \CMS\Services\PublicUpload\UploadPage::isEnabled()) {
            $pages['upload'] = ['label' => 'Upload-Seite', 'url' => $site . \CMS\Services\PublicUpload\UploadPage::path($locale)];
        }
    } catch (\Throwable) {
        // Ohne lesbare Einstellungen bleiben diese Seiten ohne Vorschau.
    }

    try {
        $db = \CMS\Database::instance();
        $prefix = $db->getPrefix();
        $post = (array) ($db->get_row(
            "SELECT * FROM {$prefix}posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) ORDER BY COALESCE(published_at, created_at) DESC, id DESC LIMIT 1"
        ) ?? []);
        if ($post !== []) {
            $pages['post'] = ['label' => 'Neuester Beitrag', 'url' => theme_editor_post_url($post, $base)];
            if (function_exists('cms_content_access')) {
                $pages['locked'] = ['label' => 'Gesperrter Beitrag (Beispiel)', 'url' => $pages['post']['url'] . (str_contains($pages['post']['url'], '?') ? '&' : '?') . 'theme_locked=1'];
            }
        }
        $slug = (string) (((array) ($db->get_row("SELECT slug FROM {$prefix}pages WHERE status = 'published' AND slug <> '' ORDER BY id LIMIT 1") ?? []))['slug'] ?? '');
        if ($slug !== '') {
            $pages['page'] = ['label' => 'Seite', 'url' => $base . '/' . ltrim($slug, '/')];
        }
        foreach (function_exists('cms_get_archive_url') ? ['category' => ['post_categories', 'Kategorie'], 'tag' => ['post_tags', 'Schlagwort']] : [] as $type => [$table, $label]) {
            $slug = (string) (((array) ($db->get_row("SELECT slug FROM {$prefix}{$table} WHERE slug <> '' ORDER BY id LIMIT 1") ?? []))['slug'] ?? '');
            if ($slug !== '') {
                $pages[$type] = ['label' => $label, 'url' => cms_get_archive_url($type, $slug, $locale)];
            }
        }
    } catch (\Throwable) {
        // Ohne lesbare Inhalte bleiben die festen Seiten.
    }

    return $pages;
}

/**
 * Lokal gespeicherte Schriften des Cores für die Schriftprobe im Editor.
 *
 * @param array<string, string> $aliases Name im Schrift-Manager des Cores => Auswahl im Theme
 * @return array<string, string>
 */
function theme_editor_local_fonts(array $aliases = []): array
{
    $fonts = [];
    try {
        $db = \CMS\Database::instance();
        foreach ($db->get_results("SELECT slug, css_path FROM {$db->getPrefix()}custom_fonts WHERE css_path IS NOT NULL AND css_path != ''") ?: [] as $font) {
            $slug = strtolower(trim((string) ($font->slug ?? '')));
            $path = ltrim((string) ($font->css_path ?? ''), '/');
            $isLocal = preg_match('#^uploads/fonts/[A-Za-z0-9._-]+\.css$#', $path) === 1 && !str_contains($path, '..') && is_file(ABSPATH . $path);
            $url = $isLocal ? rtrim((string) SITE_URL, '/') . '/' . $path . '?ver=' . (int) filemtime(ABSPATH . $path) : '';
            if ($slug !== '' && $url !== '') {
                $fonts[$aliases[$slug] ?? $slug] = $url;
            }
        }
    } catch (\Throwable) {
        return [];
    }

    return $fonts;
}

/**
 * Verlauf für die Anzeige, ohne die gespeicherten Werte.
 *
 * @param array<string, array<string, mixed>> $config
 * @param array<string, array<string, string>> $stored
 * @return list<array{id: string, at: string, by: string, label: string, fields: list<string>, more: int}>
 */
function theme_editor_history_view(array $config, array $stored): array
{
    return array_map(static function (array $entry) use ($config): array {
        $labels = theme_editor_step_labels($config, $entry['changes']);

        return [
            'id' => (string) $entry['id'],
            'at' => date('d.m.Y, H:i', (int) $entry['at']) . ' Uhr',
            'by' => (string) ($entry['by'] ?? ''),
            'label' => (string) $entry['label'],
            'fields' => array_slice($labels, 0, 6),
            'more' => max(0, count($labels) - 6),
        ];
    }, theme_editor_history($stored));
}
