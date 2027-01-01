<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use CMS\AuditLogger;
use CMS\Auth;
use CMS\Security;
use CMS\Services\ThemeCustomizer;

require_once __DIR__ . '/customizer-values.php';
require_once __DIR__ . '/customizer-storage.php';

const THEME_EDITOR_IMPORT_MAX_BYTES = 524288;

/**
 * @return list<string>
 */
function theme_editor_get_advanced_raw_code_fields(): array
{
    return ['custom_css', 'custom_head_code', 'custom_footer_code'];
}

/**
 * @return array{empty: bool, length: int, sha256: string}
 */
function theme_editor_get_advanced_code_fingerprint(string $value): array
{
    return [
        'empty' => $value === '',
        'length' => strlen($value),
        'sha256' => substr(hash('sha256', $value), 0, 16),
    ];
}

/**
 * @param array<string, array{before: string, after: string}> $changes
 * @return array<string, array<string, mixed>>
 */
function theme_editor_summarize_advanced_code_changes(array $changes): array
{
    $summary = [];

    foreach ($changes as $fieldKey => $change) {
        $summary[$fieldKey] = [
            'before' => theme_editor_get_advanced_code_fingerprint($change['before']),
            'after' => theme_editor_get_advanced_code_fingerprint($change['after']),
        ];
    }

    return $summary;
}

/**
 * @param array<string, array{before: string, after: string}> $changes
 */
function theme_editor_log_advanced_code_event(string $action, ThemeCustomizer $customizer, array $changes, string $severity = 'warning'): void
{
    if (!class_exists(AuditLogger::class) || $changes === []) {
        return;
    }

    $fieldNames = implode(', ', array_keys($changes));
    $descriptions = [
        'save' => 'Advanced-Custom-Code aktualisiert: ' . $fieldNames,
        'import' => 'Advanced-Custom-Code aus Import übernommen: ' . $fieldNames,
        'restore' => 'Advanced-Custom-Code aus dem Verlauf wiederhergestellt: ' . $fieldNames,
        'reset' => 'Advanced-Custom-Code auf Standard zurückgesetzt: ' . $fieldNames,
        'denied' => 'Unzulässiger Advanced-Custom-Code-Versuch blockiert: ' . $fieldNames,
    ];

    AuditLogger::instance()->log(
        $action === 'denied' ? AuditLogger::CAT_SECURITY : AuditLogger::CAT_THEME,
        'theme.customizer.advanced_code.' . $action,
        $descriptions[$action] ?? ('Advanced-Custom-Code-Ereignis: ' . $fieldNames),
        'theme',
        null,
        [
            'theme' => $customizer->getTheme(),
            'fields' => array_keys($changes),
            'changes' => theme_editor_summarize_advanced_code_changes($changes),
        ],
        $severity
    );
}

/**
 * Änderungen an CSS und Skripten in einer Schrittliste, beide Sprachen eingeschlossen.
 *
 * @param array<string, array<string, string>> $stored
 * @param list<array{0: string, 1: string, 2: string|null}> $steps
 * @return array<string, array{before: string, after: string}>
 */
function theme_editor_raw_code_changes(array $stored, array $steps): array
{
    $changes = [];
    foreach ($steps as $step) {
        $parsed = theme_editor_parse_locale_storage_key($step[1]);
        if ($step[0] !== 'advanced'
            || ($parsed['type'] ?? 'value') !== 'value'
            || !in_array($parsed['fieldKey'] ?? $step[1], theme_editor_get_advanced_raw_code_fields(), true)
        ) {
            continue;
        }

        $before = (string) theme_editor_step_before($stored, $step);
        if ($before !== (string) $step[2]) {
            $changes[$step[1]] = ['before' => $before, 'after' => (string) $step[2]];
        }
    }

    return $changes;
}

/**
 * Führt Schritte aus. Neuer eigener Code braucht eine ausdrückliche Bestätigung und landet im Audit-Log; das gilt für
 * Speichern, Import und Wiederherstellen gleichermaßen.
 *
 * @param array<string, array<string, string>> $stored
 * @param list<array{0: string, 1: string, 2: string|null}> $steps
 * @return array{ok: bool, message: string, needsAck?: bool}
 */
function theme_editor_commit(ThemeCustomizer $customizer, array $stored, array $steps, string $action, string $label, string $message): array
{
    $codeChanges = theme_editor_raw_code_changes($stored, $steps);
    if ($codeChanges !== [] && !Auth::instance()->isAdmin()) {
        theme_editor_log_advanced_code_event('denied', $customizer, $codeChanges);

        return ['ok' => false, 'message' => 'Eigenen Code dürfen nur Administratoren ändern.'];
    }

    $addsCode = array_filter($codeChanges, static fn(array $change): bool => trim($change['after']) !== '') !== [];
    if ($addsCode && theme_editor_input_string($_POST, 'advanced_code_acknowledged', '', 1) !== '1') {
        return [
            'ok' => false,
            'needsAck' => true,
            'message' => 'Eigenes CSS und eigene Skripte gelten sofort für alle Besucher. Fehler oder fremder Code können die Website stören oder Besucherdaten abgreifen.',
        ];
    }

    if (!theme_editor_apply_steps($customizer, $stored, $steps, $label)) {
        return ['ok' => false, 'message' => 'Einige Einstellungen konnten nicht gespeichert werden. Details stehen im Systemprotokoll.'];
    }

    if ($codeChanges !== []) {
        theme_editor_log_advanced_code_event($action, $customizer, $codeChanges);
    }

    return ['ok' => true, 'message' => $message];
}

/**
 * Prüft die übermittelten Felder. Felder ohne Angabe bleiben unberührt, ungültige werden gemeldet und nicht gespeichert.
 *
 * @param array<string, array<string, mixed>> $config
 * @param array<string, array<string, string>> $stored
 * @return array{steps: list<array{0: string, 1: string, 2: string|null}>, errors: array<string, string>, fields: list<string>}
 */
function theme_editor_posted_changes(array $config, array $stored, string $locale): array
{
    $result = ['steps' => [], 'errors' => [], 'fields' => []];
    $posted = is_array($_POST['fields'] ?? null) ? $_POST['fields'] : [];
    $reset = array_filter(is_array($_POST['reset'] ?? null) ? $_POST['reset'] : [], 'is_string');

    foreach ($config as $category => $categoryConfig) {
        foreach ($categoryConfig['sections'] as $key => $field) {
            $id = $category . '.' . $key;
            $value = null;
            if (!in_array($id, $reset, true)) {
                if (!is_array($posted[$category] ?? null) || !array_key_exists($key, $posted[$category])) {
                    continue;
                }
                $checked = theme_editor_validate_value((string) ($field['type'] ?? 'text'), $posted[$category][$key], $field);
                if ($checked['error'] !== '') {
                    $result['errors'][$id] = $checked['error'];
                    continue;
                }
                $value = $checked['value'];
                if ($value === theme_editor_field_state($stored, $category, $key, $field, $locale)['value']) {
                    continue;
                }
            }

            $steps = theme_editor_plan_change($stored, $category, $key, $field, $value, $locale);
            if ($steps !== []) {
                array_push($result['steps'], ...$steps);
                $result['fields'][] = $id;
            }
        }
    }

    return $result;
}

/**
 * Wandelt importierte Werte in Schritte um. Unbekannte Felder werden übergangen, ungültige Werte auf den nächsten
 * gültigen gesetzt. Exporte früherer Theme-Versionen bleiben lesbar.
 *
 * @param array<string, array<string, mixed>> $config
 * @param array<string, mixed> $customizations
 * @param array<string, array<string, string>> $stored
 * @return array{steps: list<array{0: string, 1: string, 2: string|null}>, skipped: int}
 */
function theme_editor_import_steps(array $config, array $customizations, array $stored): array
{
    $defaultLocale = theme_editor_get_default_content_locale();
    $steps = [];
    $skipped = 0;

    foreach ($customizations as $category => $values) {
        $category = (string) $category;
        if (!is_array($values)) {
            continue;
        }

        foreach ($values as $rawKey => $raw) {
            $parsed = theme_editor_parse_locale_storage_key((string) $rawKey);
            if (($parsed['type'] ?? '') === 'state') {
                continue;
            }

            $locale = $parsed['locale'] ?? $defaultLocale;
            $key = $parsed['fieldKey'] ?? (string) $rawKey;
            $field = $config[$category]['sections'][$key] ?? null;
            if (!is_array($field) || ($raw !== null && !is_scalar($raw)) || ($parsed !== null && !empty($field['global']))) {
                $skipped++;
                continue;
            }

            $value = theme_editor_normalize_post_value((string) ($field['type'] ?? 'text'), $raw, $field);
            if ($parsed !== null) {
                // Übersetzungen gelten nur mit Kennzeichen; ohne sie stand im Export nur die Vorgabe.
                $isSet = filter_var($values[theme_editor_get_locale_state_key($locale, $key)] ?? '0', FILTER_VALIDATE_BOOLEAN);
                $steps[] = [$category, (string) $rawKey, $isSet ? $value : null];
                $steps[] = [$category, theme_editor_get_locale_state_key($locale, $key), $isSet ? '1' : null];
                continue;
            }

            array_push($steps, ...theme_editor_plan_change($stored, $category, $key, $field, $value, $locale));
        }
    }

    return ['steps' => theme_editor_effective_steps($stored, $steps), 'skipped' => $skipped];
}

/**
 * Liest die hochgeladene Exportdatei.
 *
 * @return array{error: string, data: array<string, mixed>}
 */
function theme_editor_read_import(ThemeCustomizer $customizer, mixed $file): array
{
    $fail = static fn(string $error): array => ['error' => $error, 'data' => []];
    if (!is_array($file) || !is_string($file['tmp_name'] ?? null) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return $fail('Die Datei konnte nicht hochgeladen werden. Bitte eine Exportdatei (.json) auswählen.');
    }

    $path = $file['tmp_name'];
    $size = is_uploaded_file($path) ? (int) filesize($path) : 0;
    if ($size <= 0 || $size > THEME_EDITOR_IMPORT_MAX_BYTES) {
        return $fail('Die Datei ist leer oder größer als 512 KB.');
    }

    return theme_editor_decode_import($customizer, (string) file_get_contents($path, false, null, 0, THEME_EDITOR_IMPORT_MAX_BYTES));
}

/**
 * @return array{error: string, data: array<string, mixed>}
 */
function theme_editor_decode_import(ThemeCustomizer $customizer, string $json): array
{
    $fail = static fn(string $error): array => ['error' => $error, 'data' => []];
    $data = json_decode($json, true, 8);
    if (!is_array($data)) {
        return $fail('Die Datei enthält kein gültiges JSON.');
    }
    if (array_diff(array_keys($data), ['theme', 'exported_at', 'customizations']) !== []) {
        return $fail('Die Datei ist kein Export des Theme-Editors.');
    }
    if (($data['theme'] ?? $customizer->getTheme()) !== $customizer->getTheme()) {
        return $fail('Die Datei gehört zu einem anderen Theme.');
    }
    if (!is_array($data['customizations'] ?? null) || $data['customizations'] === []) {
        return $fail('Die Datei enthält keine Einstellungen.');
    }

    return ['error' => '', 'data' => $data['customizations']];
}

/**
 * Lesbare Liste der betroffenen Felder für Import-Prüfung und Verlauf.
 *
 * @param array<string, array<string, mixed>> $config
 * @param array<int, array<int, string|null>> $steps
 * @return list<string>
 */
function theme_editor_step_labels(array $config, array $steps): array
{
    $labels = [];
    foreach ($steps as $step) {
        $parsed = theme_editor_parse_locale_storage_key((string) $step[1]);
        if (($parsed['type'] ?? '') === 'state') {
            continue;
        }
        $key = $parsed['fieldKey'] ?? (string) $step[1];
        $labels[] = (string) ($config[$step[0]]['title'] ?? $step[0]) . ': '
            . (string) ($config[$step[0]]['sections'][$key]['label'] ?? $key)
            . ($parsed !== null ? ' (' . strtoupper($parsed['locale']) . ')' : '');
    }

    return array_values(array_unique($labels));
}

function theme_editor_verify_csrf_token(string $token): bool
{
    // Die Section-Shell hat das Token von /admin/theme-editor bereits geprüft.
    return (function_exists('cms_admin_section_shell_was_csrf_verified') && cms_admin_section_shell_was_csrf_verified('admin_theme_editor'))
        || ($token !== '' && Security::instance()->verifyPersistentToken($token, 'admin_theme_editor'));
}

/**
 * Verarbeitet eine Aktion des Theme-Editors.
 *
 * @param array<string, array<string, mixed>> $config
 * @return array<string, mixed> `ok` und `message`, je Aktion weitere Angaben
 */
function theme_editor_handle_post(array $config, ThemeCustomizer $customizer, string $locale): array
{
    if (!theme_editor_verify_csrf_token(theme_editor_input_string($_POST, 'csrf_token', '', 128))) {
        return ['ok' => false, 'message' => 'Die Sitzung ist abgelaufen. Bitte die Seite neu laden.'];
    }

    $stored = theme_editor_stored($customizer);
    $language = $locale === 'en' ? 'Englisch' : 'Deutsch';

    switch (theme_editor_input_string($_POST, 'action', '', 40)) {
        case 'save':
            // Das Kennzeichen steht am Ende des Formulars. Fehlt es, hat PHP die Eingaben gekürzt (`max_input_vars`).
            if (theme_editor_input_string($_POST, 'ajax', '', 1) !== '1' && theme_editor_input_string($_POST, 'complete', '', 1) !== '1') {
                return ['ok' => false, 'message' => 'Der Server hat das Formular gekürzt. Es wurde nichts gespeichert. Bitte JavaScript einschalten oder die PHP-Einstellung max_input_vars erhöhen.'];
            }
            $changes = theme_editor_posted_changes($config, $stored, $locale);
            $count = count($changes['fields']);
            if ($changes['errors'] !== []) {
                return [
                    'ok' => false,
                    'message' => count($changes['errors']) === 1 ? 'Ein Feld ist ungültig. Es wurde nichts gespeichert.' : count($changes['errors']) . ' Felder sind ungültig. Es wurde nichts gespeichert.',
                    'errors' => $changes['errors'],
                ];
            }
            if ($count === 0) {
                return ['ok' => true, 'message' => 'Keine Änderungen.', 'fields' => []];
            }

            $label = $count === 1 ? '1 Einstellung geändert' : $count . ' Einstellungen geändert';

            return theme_editor_commit($customizer, $stored, $changes['steps'], 'save', $label . ' (' . $language . ')', $count === 1 ? '1 Einstellung gespeichert.' : $count . ' Einstellungen gespeichert.')
                + ['fields' => $changes['fields']];

        case 'preview':
            $changes = theme_editor_posted_changes($config, $stored, $locale);
            // Skripte laufen auch in der Vorschau erst nach dem Speichern, CSS schon vorher.
            $steps = array_values(array_filter($changes['steps'], static fn(array $step): bool => preg_match('/custom_(?:head|footer)_code$/', $step[1]) !== 1));

            return ['ok' => true, 'message' => '', 'token' => theme_editor_preview_store($steps), 'errors' => $changes['errors']];

        case 'export':
            return ['ok' => true, 'message' => 'Export erstellt.', 'export' => theme_editor_export($customizer, $config)];

        case 'import':
            $import = theme_editor_read_import($customizer, $_FILES['import_file'] ?? null);
            if ($import['error'] !== '') {
                return ['ok' => false, 'message' => $import['error']];
            }

            $plan = theme_editor_import_steps($config, $import['data'], $stored);
            $labels = theme_editor_step_labels($config, $plan['steps']);
            if ($labels === [] || theme_editor_input_string($_POST, 'dry_run', '', 1) === '1') {
                return [
                    'ok' => true,
                    'message' => $labels === [] ? 'Die Datei entspricht dem aktuellen Stand.' : '',
                    'changes' => $labels,
                    'skipped' => $plan['skipped'],
                    'code' => theme_editor_raw_code_changes($stored, $plan['steps']) !== [],
                ];
            }

            return theme_editor_commit($customizer, $stored, $plan['steps'], 'import', 'Import: ' . count($labels) . ' Einstellungen', count($labels) . ' Einstellungen importiert.');

        case 'restore':
            $steps = theme_editor_history_restore_steps($stored, theme_editor_input_string($_POST, 'history_id', '', 32));
            if ($steps === null) {
                return ['ok' => false, 'message' => 'Dieser Stand ist nicht mehr im Verlauf.'];
            }

            return theme_editor_commit($customizer, $stored, $steps, 'restore', 'Früheren Stand wiederhergestellt', 'Der frühere Stand ist wiederhergestellt.');

        case 'reset_all':
            $steps = [];
            foreach ($stored as $category => $values) {
                if (isset($config[$category])) {
                    foreach (array_keys($values) as $key) {
                        $steps[] = [$category, (string) $key, null];
                    }
                }
            }

            return theme_editor_commit($customizer, $stored, $steps, 'reset', 'Alle Einstellungen zurückgesetzt', 'Alle Einstellungen stehen wieder auf der Vorgabe.');
    }

    return ['ok' => false, 'message' => 'Unbekannte Aktion.'];
}
