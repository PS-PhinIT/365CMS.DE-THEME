<?php
declare(strict_types=1);

/**
 * Hält den gemeinsamen Theme-Editor in allen Public Themes gleich. Vorlage ist `kontor/`.
 *
 * Aufruf: php DOC/tools/sync-theme-editor.php          kopiert die Dateien in alle Themes
 *         php DOC/tools/sync-theme-editor.php --check  meldet nur Abweichungen (Exit-Code 1)
 *
 * Eigene Dateien je Theme sind nur `theme.json` und `admin/customizer-schema.php`.
 */
const TEMPLATE = 'kontor';
const SHARED = [
    'admin/customizer.php',
    'admin/customizer-config-builder.php',
    'admin/customizer-field-renderer.php',
    'admin/customizer-request-handler.php',
    'admin/customizer-storage.php',
    'admin/customizer-tools.php',
    'admin/customizer-values.php',
    'admin/customizer-view.php',
    'css/cms-v4.css',
    'css/customizer-admin.css',
    'includes/cms-v4-compat.php',
    'includes/cms-v4-content.php',
    'includes/cms-v4-templates.php',
    'includes/customizer-runtime.php',
    'includes/customizer-styles.php',
    'js/customizer-admin.js',
];

$root = dirname(__DIR__, 2);
$check = in_array('--check', $argv, true);
$different = [];
foreach (glob($root . '/*/theme.json') ?: [] as $manifest) {
    $theme = dirname($manifest);
    foreach (SHARED as $file) {
        $source = $root . '/' . TEMPLATE . '/' . $file;
        $target = $theme . '/' . $file;
        if (is_file($target) && hash_file('sha256', $target) === hash_file('sha256', $source)) {
            continue;
        }
        $different[] = basename($theme) . '/' . $file;
        if (!$check && ((!is_dir(dirname($target)) && !mkdir(dirname($target), 0755, true)) || !copy($source, $target))) {
            fwrite(STDERR, 'Nicht kopiert: ' . $target . "\n");
            exit(1);
        }
    }
}
echo $different === [] ? "Theme-Editor in allen Themes gleich.\n" : ($check ? 'Abweichend: ' : 'Kopiert: ') . implode(', ', $different) . "\n";
exit($check && $different !== [] ? 1 : 0);
