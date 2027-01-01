<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use CMS\Auth;
use CMS\Database;
use CMS\Services\ThemeCustomizer;

/**
 * Lesen und Schreiben der Theme-Einstellungen.
 *
 * Gespeichert wird nur, was von der Vorgabe abweicht: In der Standardsprache unter dem Feldnamen, in der zweiten Sprache
 * unter `__locale_xx__<feld>` mit `__locale_xx__set__<feld>` = 1. Ohne Eintrag gilt die Vorgabe aus theme.json, in der
 * zweiten Sprache der Wert der Standardsprache.
 *
 * Eine Änderung ist eine Liste von Schritten `[kategorie, schlüssel, wert|null]`; null löscht den Eintrag. Speichern,
 * Import, Wiederherstellen und Vorschau benutzen dieselben Schritte.
 */
const THEME_EDITOR_HISTORY_CATEGORY = '__editor';
const THEME_EDITOR_HISTORY_LIMIT = 20;

/**
 * Gespeicherte globale Werte mit einer Abfrage.
 *
 * @return array<string, array<string, string>>
 */
function theme_editor_stored(ThemeCustomizer $customizer): array
{
    $db = Database::instance();
    $rows = $db->execute(
        "SELECT setting_category, setting_key, setting_value
         FROM {$db->getPrefix()}theme_customizations
         WHERE theme_slug = ? AND user_id IS NULL
         ORDER BY updated_at DESC, id DESC",
        [$customizer->getTheme()]
    )->fetchAll(\PDO::FETCH_ASSOC);

    $stored = [];
    foreach (is_array($rows) ? $rows : [] as $row) {
        $stored[(string) $row['setting_category']][(string) $row['setting_key']] ??= (string) $row['setting_value'];
    }

    return $stored;
}

function theme_editor_get_default_content_locale(): string
{
    return theme_editor_default_locale();
}

function theme_editor_get_locale_value_key(string $locale, string $fieldKey): string
{
    return '__locale_' . $locale . '__' . $fieldKey;
}

function theme_editor_get_locale_state_key(string $locale, string $fieldKey): string
{
    return '__locale_' . $locale . '__set__' . $fieldKey;
}

/**
 * @return array{type: string, locale: string, fieldKey: string}|null
 */
function theme_editor_parse_locale_storage_key(string $key): ?array
{
    if (preg_match('/^__locale_(de|en)__(set__)?([a-z0-9_]+)$/i', $key, $matches) !== 1) {
        return null;
    }

    return [
        'type' => $matches[2] !== '' ? 'state' : 'value',
        'locale' => strtolower($matches[1]),
        'fieldKey' => $matches[3],
    ];
}

/**
 * Zustand eines Feldes in einer Sprache.
 *
 * `base` ist der Wert ohne eigene Einstellung (Vorgabe oder Wert der Standardsprache), `origin` sagt, woher `value` kommt:
 * `default` (Vorgabe), `custom` (hier eingestellt) oder `inherited` (aus der Standardsprache übernommen).
 *
 * @param array<string, array<string, string>> $stored
 * @param array<string, mixed> $field
 * @return array{value: string, base: string, origin: string}
 */
function theme_editor_field_state(array $stored, string $category, string $key, array $field, string $locale): array
{
    $type = (string) ($field['type'] ?? 'text');
    $clean = static function (string $value) use ($type, $field): string {
        return in_array($type, ['select', 'widget_order', 'checkbox', 'color'], true)
            ? theme_editor_validate_value($type, $value, $field)['value']
            : $value;
    };

    $default = theme_editor_field_default($field, $locale);
    $base = theme_editor_field_default($field);
    $global = isset($stored[$category][$key]) ? $clean($stored[$category][$key]) : $base;
    if ($locale === theme_editor_get_default_content_locale() || !empty($field['global'])) {
        return ['value' => $global, 'base' => $default, 'origin' => $global === $default ? 'default' : 'custom'];
    }

    // Texte mit englischer Vorgabe übernehmen den deutschen Text nicht (siehe theme_editor_value()).
    $ownDefault = $locale === 'en' && theme_editor_has_own_english($field, $global);
    $isSet = filter_var($stored[$category][theme_editor_get_locale_state_key($locale, $key)] ?? '0', FILTER_VALIDATE_BOOLEAN);
    $localized = $stored[$category][theme_editor_get_locale_value_key($locale, $key)] ?? null;
    if ($isSet && $localized !== null) {
        return ['value' => $clean($localized), 'base' => $ownDefault ? $default : $global, 'origin' => 'custom', 'ownDefault' => $ownDefault];
    }
    if ($ownDefault) {
        return ['value' => $default, 'base' => $default, 'origin' => 'default', 'ownDefault' => true];
    }

    return ['value' => $global, 'base' => $global, 'origin' => $global === $default ? 'default' : 'inherited'];
}

/**
 * Schritte, die einen Wert setzen. `null` stellt die Vorgabe bzw. den Wert der Standardsprache wieder her.
 *
 * @param array<string, array<string, string>> $stored
 * @param array<string, mixed> $field
 * @return list<array{0: string, 1: string, 2: string|null}>
 */
function theme_editor_plan_change(array $stored, string $category, string $key, array $field, ?string $value, string $locale): array
{
    $state = theme_editor_field_state($stored, $category, $key, $field, $locale);
    $isBase = $value === null || $value === $state['base'];
    if ($locale === theme_editor_get_default_content_locale() || !empty($field['global'])) {
        $steps = [[$category, $key, $isBase ? null : $value]];
    } else {
        $steps = [
            [$category, theme_editor_get_locale_value_key($locale, $key), $isBase ? null : $value],
            [$category, theme_editor_get_locale_state_key($locale, $key), $isBase ? null : '1'],
        ];
    }

    return theme_editor_effective_steps($stored, $steps);
}

/**
 * Lässt Schritte weg, die nichts ändern.
 *
 * @param array<string, array<string, string>> $stored
 * @param list<array{0: string, 1: string, 2: string|null}> $steps
 * @return list<array{0: string, 1: string, 2: string|null}>
 */
function theme_editor_effective_steps(array $stored, array $steps): array
{
    return array_values(array_filter($steps, static fn(array $step): bool => theme_editor_step_before($stored, $step) !== $step[2]));
}

/**
 * @param array<string, array<string, string>> $stored
 * @param array{0: string, 1: string, 2: string|null} $step
 */
function theme_editor_step_before(array $stored, array $step): ?string
{
    return $stored[$step[0]][$step[1]] ?? null;
}

/**
 * Führt Schritte aus und legt den vorherigen Stand im Verlauf ab.
 *
 * @param array<string, array<string, string>> $stored
 * @param list<array{0: string, 1: string, 2: string|null}> $steps
 */
function theme_editor_apply_steps(ThemeCustomizer $customizer, array $stored, array $steps, string $label): bool
{
    $steps = theme_editor_effective_steps($stored, $steps);
    if ($steps === []) {
        return true;
    }

    $changes = [];
    $ok = true;
    foreach ($steps as [$category, $key, $value]) {
        $before = theme_editor_step_before($stored, [$category, $key, $value]);
        $done = match (true) {
            $value === null => $customizer->reset($category, $key),
            default => $customizer->set($category, $key, $value),
        };
        if ($done) {
            $changes[] = [$category, $key, $before, $value];
        } else {
            $ok = false;
        }
    }

    if ($changes !== []) {
        theme_editor_history_add($customizer, $stored, $label, $changes);
    }

    return $ok;
}

/**
 * @param array<string, array<string, string>> $stored
 * @return list<array{id: string, at: int, by: string, label: string, changes: list<array{0: string, 1: string, 2: string|null, 3: string|null}>}>
 */
function theme_editor_history(array $stored): array
{
    $entries = json_decode($stored[THEME_EDITOR_HISTORY_CATEGORY]['history'] ?? '', true);

    return is_array($entries)
        ? array_values(array_filter($entries, static fn(mixed $entry): bool => is_array($entry) && is_array($entry['changes'] ?? null) && isset($entry['id'], $entry['at'], $entry['label'])))
        : [];
}

/**
 * @param array<string, array<string, string>> $stored
 * @param list<array{0: string, 1: string, 2: string|null, 3: string|null}> $changes
 */
function theme_editor_history_add(ThemeCustomizer $customizer, array $stored, string $label, array $changes): void
{
    $user = Auth::getCurrentUser();
    $entries = array_slice(array_merge([[
        'id' => bin2hex(random_bytes(6)),
        'at' => time(),
        'by' => trim((string) ($user->display_name ?? '')) ?: (string) ($user->username ?? ''),
        'label' => $label,
        'changes' => $changes,
    ]], theme_editor_history($stored)), 0, THEME_EDITOR_HISTORY_LIMIT);

    $json = (string) json_encode($entries, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    while (strlen($json) > 1048576 && count($entries) > 1) {
        array_pop($entries);
        $json = (string) json_encode($entries, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    $customizer->set(THEME_EDITOR_HISTORY_CATEGORY, 'history', $json);
}

/**
 * Schritte, die den Stand vor einem Verlaufseintrag wiederherstellen (alle neueren Einträge eingeschlossen).
 *
 * @param array<string, array<string, string>> $stored
 * @return list<array{0: string, 1: string, 2: string|null}>|null
 */
function theme_editor_history_restore_steps(array $stored, string $id): ?array
{
    $steps = [];
    foreach (theme_editor_history($stored) as $entry) {
        foreach ($entry['changes'] as [$category, $key, $before]) {
            // Der älteste Eintrag wird zuletzt gelesen und gewinnt.
            $steps[$category . "\0" . $key] = [(string) $category, (string) $key, $before];
        }
        if (hash_equals((string) $entry['id'], $id)) {
            return theme_editor_effective_steps($stored, array_values($steps));
        }
    }

    return null;
}

/**
 * Vollständiger Export: alle abweichenden Werte beider Sprachen.
 *
 * @param array<string, array<string, mixed>> $config
 * @return array{theme: string, exported_at: string, customizations: array<string, array<string, string>>}
 */
function theme_editor_export(ThemeCustomizer $customizer, array $config): array
{
    $customizations = [];
    foreach (theme_editor_stored($customizer) as $category => $values) {
        foreach ($values as $key => $value) {
            $fieldKey = theme_editor_parse_locale_storage_key($key)['fieldKey'] ?? $key;
            if (isset($config[$category]['sections'][$fieldKey])) {
                $customizations[$category][$key] = $value;
            }
        }
        if (isset($customizations[$category])) {
            ksort($customizations[$category]);
        }
    }

    ksort($customizations);

    return [
        'theme' => $customizer->getTheme(),
        'exported_at' => date('c'),
        'customizations' => $customizations,
    ];
}
