<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Prüfung und Normalisierung der Customizer-Werte. Der Editor meldet Fehler je Feld und behält den alten Wert,
 * der Import übernimmt den nächstliegenden gültigen Wert.
 */

function theme_editor_normalize_slug_path(string $value): ?string
{
    if ($value === '' || str_starts_with($value, '//')) {
        return null;
    }

    if (preg_match('/[\x00-\x1F\x7F]/', $value) === 1) {
        return null;
    }

    if (preg_match('/\s/', $value) === 1 || str_contains($value, '\\')) {
        return null;
    }

    $parsed = parse_url($value);
    if (!is_array($parsed)) {
        return null;
    }

    if (isset($parsed['scheme']) || isset($parsed['host']) || isset($parsed['user']) || isset($parsed['pass'])) {
        return null;
    }

    $path = trim((string) ($parsed['path'] ?? ''));
    if ($path === '' || str_starts_with($path, '//')) {
        return null;
    }

    $path = '/' . ltrim($path, '/');
    $path = preg_replace('#/+#', '/', $path) ?? '';
    if ($path === '' || $path === '//') {
        return null;
    }

    $query = isset($parsed['query']) && $parsed['query'] !== '' ? '?' . $parsed['query'] : '';
    $fragment = isset($parsed['fragment']) && $parsed['fragment'] !== '' ? '#' . $parsed['fragment'] : '';

    return $path . $query . $fragment;
}

function theme_editor_normalize_link_value(string $value): ?string
{
    if ($value === '') {
        return '';
    }

    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
    if ($scheme === 'mailto') {
        $email = preg_replace('/^mailto:/i', '', $value) ?? '';
        $email = trim($email);

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? 'mailto:' . $email : null;
    }

    if (in_array($scheme, ['http', 'https'], true)) {
        return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
    }

    if ($scheme === 'tel') {
        return preg_match('/^tel:\+?[0-9][0-9\s().\/-]{2,31}$/i', $value) === 1 ? $value : null;
    }

    if ($scheme !== '') {
        return null;
    }

    // Anker auf derselben Seite, z. B. #installation.
    if (str_starts_with($value, '#')) {
        return preg_match('/^#[A-Za-z][A-Za-z0-9_:.-]*$/', $value) === 1 ? $value : null;
    }

    return theme_editor_normalize_slug_path($value);
}

/**
 * @param array<string, mixed> $field
 */
function theme_editor_field_default(array $field, string $locale = 'de'): string
{
    // Texte mit englischer Vorgabe (theme.json: `default_en`).
    $default = ($locale === 'en' ? ($field['default_en'] ?? null) : null) ?? $field['default'] ?? '';
    if (is_bool($default)) {
        return $default ? '1' : '0';
    }

    $default = is_scalar($default) ? (string) $default : '';

    return ($field['type'] ?? '') === 'widget_order' ? theme_editor_normalize_order($default, $field) : $default;
}

/**
 * @param array<string, mixed> $field
 */
function theme_editor_normalize_order(string $value, array $field): string
{
    $options = is_array($field['options'] ?? null) ? array_map('strval', array_keys($field['options'])) : [];
    $default = preg_split('/[\s,;|]+/', strtolower((string) ($field['default'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $default = array_values(array_unique(array_merge(array_values(array_intersect($default, $options)), $options)));
    $configured = preg_split('/[\s,;|]+/', strtolower($value), -1, PREG_SPLIT_NO_EMPTY) ?: [];

    return implode("\n", theme_editor_merge_widget_order(array_values($configured), $default));
}

/**
 * Prüft einen Wert. `value` ist immer speicherbar; `error` beschreibt, warum die Eingabe nicht unverändert gilt.
 *
 * @param array<string, mixed> $field
 * @return array{value: string, error: string}
 */
function theme_editor_validate_value(string $type, mixed $raw, array $field): array
{
    $default = theme_editor_field_default($field);
    $ok = static fn(string $value): array => ['value' => $value, 'error' => ''];
    $fail = static fn(string $error, ?string $value = null): array => ['value' => $value ?? $default, 'error' => $error];

    if ($type === 'checkbox') {
        return $ok(filter_var($raw, FILTER_VALIDATE_BOOLEAN) ? '1' : '0');
    }

    if ($raw !== null && !is_scalar($raw)) {
        return $fail('Ungültiger Wert.');
    }

    $raw = str_replace("\r\n", "\n", is_bool($raw) ? ($raw ? '1' : '0') : (string) $raw);
    if (preg_match('//u', $raw) !== 1) {
        return $fail('Der Text enthält ungültige Zeichen.');
    }
    $value = trim($raw);

    switch ($type) {
        case 'color':
            if ($value === '') {
                return $ok($default);
            }

            // Die Themes kennen nur sechsstellige Farben; die Kurzform wird ausgeschrieben.
            $value = preg_match('/^#[0-9a-f]{3}$/i', $value) === 1 ? (string) preg_replace('/([0-9a-f])/i', '$1$1', $value) : $value;

            return preg_match('/^#[0-9a-f]{6}$/i', $value) === 1
                ? $ok(strtolower($value))
                : $fail('Bitte einen Farbwert wie #1e3a5f eingeben.');

        case 'number':
            $value = str_replace(',', '.', $value);
            if ($value === '') {
                return $ok($default);
            }
            if (!is_numeric($value)) {
                return $fail('Bitte eine Zahl eingeben.');
            }

            $number = (float) $value;
            $allowed = array_map('floatval', array_filter((array) ($field['allowed_values'] ?? []), 'is_numeric'));
            if ($allowed !== []) {
                usort($allowed, static fn(float $a, float $b): int => abs($a - $number) <=> abs($b - $number));

                return $allowed[0] === $number
                    ? $ok((string) (int) $number)
                    : $fail('Erlaubt: ' . implode(', ', (array) $field['allowed_values']) . '.', (string) (int) $allowed[0]);
            }

            $min = is_numeric($field['min'] ?? null) ? (float) $field['min'] : null;
            $max = is_numeric($field['max'] ?? null) ? (float) $field['max'] : null;
            $clamped = $min !== null ? max($min, $number) : $number;
            $clamped = $max !== null ? min($max, $clamped) : $clamped;
            $formatted = is_numeric($field['step'] ?? null) && (float) $field['step'] >= 1.0
                ? (string) (int) round($clamped)
                : rtrim(rtrim(number_format($clamped, 4, '.', ''), '0'), '.');
            if ($clamped === $number) {
                return $ok($formatted);
            }

            return $fail(match (true) {
                $min !== null && $max !== null => 'Erlaubt sind Werte von ' . $field['min'] . ' bis ' . $field['max'] . '.',
                $min !== null => 'Der kleinste erlaubte Wert ist ' . $field['min'] . '.',
                default => 'Der größte erlaubte Wert ist ' . $field['max'] . '.',
            }, $formatted);

        case 'select':
            $options = is_array($field['options'] ?? null) ? $field['options'] : [];
            if ($options === []) {
                return $ok($value);
            }
            $resolved = theme_editor_resolve_select_value($value, $options);

            return $resolved !== null ? $ok($resolved) : $fail('Diese Auswahl gibt es nicht.');

        case 'post_picker':
            return $value === '' || ctype_digit($value) ? $ok(ltrim($value, '0')) : $fail('Bitte einen Beitrag auswählen.', '');

        case 'widget_order':
            return $ok(theme_editor_normalize_order($value, $field));

        case 'url':
            $link = theme_editor_normalize_link_value($value);

            return $link !== null ? $ok($link) : $fail('Bitte eine Adresse (https://…), einen Pfad (/kontakt), einen Anker (#installation), mailto: oder tel: angeben.');

        case 'textarea':
            if (($field['format'] ?? '') === 'hosts') {
                $hosts = theme_editor_tracking_hosts($raw);

                return count($hosts) === count(array_unique(preg_split('/[\s,]+/', strtolower($raw), -1, PREG_SPLIT_NO_EMPTY) ?: []))
                    ? $ok(implode("\n", $hosts))
                    : $fail('Bitte je Zeile eine HTTPS-Adresse wie https://matomo.example.de eingeben.', implode("\n", $hosts));
            }
            if (($field['format'] ?? '') === 'css') {
                return $ok(trim((string) preg_replace('#<\s*/?\s*style\b[^>]*>#i', '', $raw)));
            }

            return $ok(!empty($field['allow_raw']) ? $raw : strip_tags($raw));

        default:
            $value = trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', strip_tags($value, (string) ($field['allow_tags'] ?? ''))));
            if (!empty($field['allow_tags'])) {
                // Von erlaubten Elementen bleibt nur die Klasse.
                $value = (string) preg_replace_callback(
                    '/<(\w+)\b([^>]*)>/',
                    static fn(array $match): string => '<' . strtolower($match[1]) . (preg_match('/\bclass="([\w -]+)"/', $match[2], $class) === 1 ? ' class="' . $class[1] . '"' : '') . '>',
                    $value
                );
            }
            if (isset($field['pattern']) && $value !== '' && preg_match('/' . $field['pattern'] . '/', $value) !== 1) {
                return $fail((string) ($field['pattern_error'] ?? 'Die Eingabe hat nicht das erwartete Format.'));
            }

            return $ok($value);
    }
}

/**
 * Normalisierung ohne Fehlermeldung: Ungültige Werte werden auf die Vorgabe oder die nächste Grenze gesetzt.
 *
 * @param array<string, mixed> $fieldConfig
 */
function theme_editor_normalize_post_value(string $fieldType, mixed $rawValue, array $fieldConfig): string
{
    return theme_editor_validate_value($fieldType, $rawValue, $fieldConfig)['value'];
}

/**
 * Führt eine gespeicherte Widget-Reihenfolge mit der Standardreihenfolge zusammen,
 * ohne neu eingeführte Widgets stumpf ans Ende zu hängen.
 *
 * @param list<string> $configuredOrder
 * @param list<string> $defaultOrder
 * @return list<string>
 */
function theme_editor_merge_widget_order(array $configuredOrder, array $defaultOrder): array
{
    $normalizedOrder = array_values(array_unique(array_filter(array_map(
        static fn(mixed $item): string => is_string($item) ? strtolower(trim($item)) : '',
        $configuredOrder
    ), static fn(string $item): bool => $item !== '' && in_array($item, $defaultOrder, true))));

    foreach ($defaultOrder as $index => $widgetKey) {
        if (in_array($widgetKey, $normalizedOrder, true)) {
            continue;
        }

        $insertBefore = null;

        for ($nextIndex = $index + 1, $defaultCount = count($defaultOrder); $nextIndex < $defaultCount; $nextIndex++) {
            $candidateKey = $defaultOrder[$nextIndex];
            $candidatePosition = array_search($candidateKey, $normalizedOrder, true);

            if ($candidatePosition !== false) {
                $insertBefore = (int) $candidatePosition;
                break;
            }
        }

        if ($insertBefore === null) {
            $normalizedOrder[] = $widgetKey;
            continue;
        }

        array_splice($normalizedOrder, $insertBefore, 0, [$widgetKey]);
    }

    return $normalizedOrder;
}
