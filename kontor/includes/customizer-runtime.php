<?php
declare(strict_types=1);

/**
 * Grundlage des Theme-Editors, gemeinsam genutzt von Website und Administration
 *
 * - Eingaben lesen, Standardsprache, Reihenfolge-Listen zerlegen
 * - gespeicherte Werte je Sprache lesen (`theme_editor_value()`), Reihenfolge mit ausgeblendeten Einträgen
 * - Vorschau ungespeicherter Einstellungen: Der Editor legt den Entwurf in der Sitzung ab und lädt die Website mit
 *   `?theme_preview=<token>`. Der Entwurf gilt nur für diese Anfrage, nur für Administratoren und nur mit dem Token
 *   aus derselben Sitzung.
 *
 * Der Theme-Editor lädt die functions.php nicht, deshalb stehen diese Funktionen in einer eigenen Datei.
 *
 * @package Theme_Editor
 */

if (!defined('ABSPATH')) {
    exit;
}

const THEME_EDITOR_PREVIEW_SESSION_KEY = 'theme_editor_preview';
const THEME_EDITOR_PREVIEW_TTL = 7200;

if (!function_exists('theme_editor_input_string')) {
    /** @param array<mixed> $source */
    function theme_editor_input_string(array $source, string $key, string $default = '', int $maxLength = 255): string
    {
        $value = $source[$key] ?? null;

        return is_scalar($value) ? mb_substr(trim((string) $value), 0, $maxLength, 'UTF-8') : $default;
    }
}

if (!function_exists('theme_editor_request_method')) {
    function theme_editor_request_method(): string
    {
        return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    }
}

if (!function_exists('theme_editor_default_locale')) {
    /** Sprache der Adressen ohne Präfix; im Core fest Deutsch. */
    function theme_editor_default_locale(): string
    {
        return 'de';
    }
}

if (!function_exists('theme_editor_split_order')) {
    /**
     * Zerlegt eine gespeicherte Reihenfolge an ihren Trennern in Listen.
     *
     * @param list<string> $dividers
     * @return list<list<string>>
     */
    function theme_editor_split_order(string $order, array $dividers = []): array
    {
        $lists = [[]];
        foreach (preg_split('/[\s,;|]+/', $order, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $item) {
            if (in_array($item, $dividers, true)) {
                $lists[] = [];
            } else {
                $lists[array_key_last($lists)][] = $item;
            }
        }

        return array_pad($lists, count($dividers) + 1, []);
    }
}

if (!function_exists('theme_editor_order')) {
    /**
     * Sichtbare Einträge eines Reihenfolge-Feldes. Neue Einträge, die eine gespeicherte Reihenfolge noch nicht kennt, folgen am Ende.
     *
     * @return list<string>
     */
    function theme_editor_order(string $group, string $key): array
    {
        $field = theme_editor_field($group, $key);
        $options = array_map('strval', array_keys(is_array($field['options'] ?? null) ? $field['options'] : []));
        $default = (string) ($field['default'] ?? '');
        $known = static fn(string $order): array => array_map(
            static fn(array $list): array => array_values(array_unique(array_intersect($list, $options))),
            theme_editor_split_order($order, ['hidden'])
        );

        [$visible, $hidden] = $known((string) theme_editor_value($group, $key, $default));
        foreach (array_diff($known($default)[0], $visible, $hidden) as $new) {
            $visible[] = $new;
        }

        return array_values(array_diff($visible, ['hidden']));
    }
}

if (!function_exists('theme_editor_field')) {
    /**
     * Angaben eines Feldes aus theme.json.
     *
     * @return array<string, mixed>
     */
    function theme_editor_field(string $group, string $key): array
    {
        static $options = null;
        if ($options === null) {
            $data = json_decode((string) file_get_contents(dirname(__DIR__) . '/theme.json'), true);
            $options = is_array($data['customization'] ?? null) ? $data['customization'] : [];
        }
        $field = $options[$group]['settings'][$key] ?? null;

        return is_array($field) ? $field : [];
    }
}

if (!function_exists('theme_editor_has_own_english')) {
    /**
     * Ob für ein Feld ohne eigenen englischen Text `default_en` gilt statt des deutschen Werts. Mit `default_en_strict`
     * nur, solange der deutsche Text unverändert ist: So blieb es in Themes, die das vor dem neuen Editor so hielten.
     *
     * @param array<string, mixed> $field
     */
    function theme_editor_has_own_english(array $field, mixed $value): bool
    {
        return trim((string) ($field['default_en'] ?? '')) !== ''
            && is_scalar($value) && trim((string) $value) !== ''
            && (empty($field['default_en_strict']) || (string) $value === (string) ($field['default'] ?? ''));
    }
}

if (!function_exists('theme_editor_value')) {
    /**
     * Gültiger Wert in einer Sprache, mit dem Entwurf der Vorschau darüber.
     *
     * Deutsch: gespeicherter Wert, sonst Vorgabe. Andere Sprachen: eigener englischer Wert, sonst `default_en` aus
     * theme.json, sonst der deutsche Wert. Ein geleertes deutsches Feld bleibt auch in den anderen Sprachen leer.
     */
    function theme_editor_value(string $group, string $key, mixed $default = null, string $locale = 'de'): mixed
    {
        $customizer = \CMS\Services\ThemeCustomizer::instance();
        $field = theme_editor_field($group, $key);
        $draft = theme_editor_preview_values()[$group] ?? [];
        $read = static fn(string $name, mixed $fallback): mixed => array_key_exists($name, $draft)
            ? ($draft[$name] ?? $fallback)
            : $customizer->get($group, $name, $fallback);

        $value = $read($key, $field['default'] ?? $default);
        if ($locale === theme_editor_default_locale() || !empty($field['global'])) {
            return $value;
        }

        if (filter_var($read('__locale_en__set__' . $key, '0'), FILTER_VALIDATE_BOOLEAN)) {
            return $read('__locale_en__' . $key, $value);
        }

        return theme_editor_has_own_english($field, $value) ? (string) $field['default_en'] : $value;
    }
}

if (!function_exists('theme_editor_tracking_hosts')) {
    /**
     * Gültige CSP-Quellen aus dem Customizer-Feld „Freigegebene Tracking-Hosts“ (eine je Zeile).
     * Erlaubt nur https-Origins, optional mit Wildcard-Subdomain und Port – keine Pfade oder Schlüsselwörter.
     *
     * @return list<string>
     */
    function theme_editor_tracking_hosts(string $raw): array
    {
        $hosts = [];
        foreach (preg_split('/[\s,]+/', strtolower($raw), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $candidate) {
            $candidate = rtrim($candidate, '/');
            if (preg_match('#^https://(?:\*\.)?[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+(?::\d{1,5})?$#', $candidate) === 1) {
                $hosts[$candidate] = true;
            }
        }

        return array_keys($hosts);
    }
}

if (!function_exists('theme_editor_preview_store')) {
    /**
     * @param list<array{0: string, 1: string, 2: string|null}> $steps
     */
    function theme_editor_preview_store(array $steps): string
    {
        $values = [];
        foreach ($steps as [$category, $key, $value]) {
            $values[$category][$key] = $value;
        }

        $previous = $_SESSION[THEME_EDITOR_PREVIEW_SESSION_KEY]['token'] ?? '';
        $token = is_string($previous) && $previous !== '' ? $previous : bin2hex(random_bytes(16));
        $_SESSION[THEME_EDITOR_PREVIEW_SESSION_KEY] = ['token' => $token, 'values' => $values, 'expires' => time() + THEME_EDITOR_PREVIEW_TTL];

        return $token;
    }
}

if (!function_exists('theme_editor_preview_values')) {
    /**
     * Entwurf der laufenden Vorschau-Anfrage; null außerhalb der Vorschau.
     *
     * @return array<string, array<string, string|null>>|null
     */
    function theme_editor_preview_values(): ?array
    {
        static $values = false;
        if ($values !== false) {
            return $values;
        }

        $token = $_GET['theme_preview'] ?? null;
        $draft = $_SESSION[THEME_EDITOR_PREVIEW_SESSION_KEY] ?? null;
        if (!is_string($token) || !is_array($draft)
            || !is_string($draft['token'] ?? null) || !hash_equals($draft['token'], $token)
            || (int) ($draft['expires'] ?? 0) < time()
        ) {
            return $values = null;
        }

        try {
            $isAdmin = \CMS\Auth::instance()->isAdmin();
        } catch (\Throwable) {
            $isAdmin = false;
        }

        return $values = $isAdmin && is_array($draft['values'] ?? null) ? $draft['values'] : null;
    }
}

if (!function_exists('theme_editor_preview_send_headers')) {
    /**
     * Der Core verbietet das Einbetten der Website grundsätzlich. Für die Vorschau-Anfrage gilt „nur dieselbe Website“:
     * Der Token steht nur in der Sitzung der angemeldeten Person, eine fremde Seite kann diese Ausnahme nicht auslösen.
     */
    function theme_editor_preview_send_headers(): void
    {
        if (headers_sent() || theme_editor_preview_values() === null) {
            return;
        }

        header_register_callback(static function (): void {
            header('X-Frame-Options: SAMEORIGIN', true);
            header('Cache-Control: private, no-store', true);
            foreach (headers_list() as $header) {
                if (preg_match('/^(Content-Security-Policy(?:-Report-Only)?):\s*(.+)$/i', $header, $match) === 1) {
                    header($match[1] . ': ' . str_replace("frame-ancestors 'none'", "frame-ancestors 'self'", $match[2]), true);
                }
            }
        });
    }
}
