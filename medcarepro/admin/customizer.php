<?php
/**
 * Theme-Editor (Admin-Fragment)
 *
 * CMS/admin/theme-editor.php bindet diese Datei zwischen Kopf und Fuß der Administration ein und hat Rechte und
 * CSRF-Token bereits geprüft. Aktionen kommen per fetch und antworten mit JSON; ohne JavaScript speichert das Formular
 * direkt.
 *
 * Der Editor ist in allen Public Themes identisch (siehe DOC/THEME-EDITOR-RICHTLINIE.md). Je Theme unterscheiden sich nur
 * `theme.json` und `admin/customizer-schema.php`.
 *
 * @package Theme_Editor
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use CMS\Auth;
use CMS\Security;
use CMS\Services\ThemeCustomizer;
use CMS\ThemeManager;

defined('THEME_EDITOR_DIR') || define('THEME_EDITOR_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR);
defined('THEME_EDITOR_URL') || define('THEME_EDITOR_URL', rtrim(ThemeManager::instance()->getThemeUrl(), '/') . '/');

if (!Auth::instance()->isAdmin()) {
    return;
}

// Beim Upload per FTP kann kurz eine Datei fehlen. Der Editor meldet das, statt die Administration abzubrechen.
foreach (['includes/customizer-runtime.php', 'admin/customizer-config-builder.php', 'admin/customizer-request-handler.php', 'admin/customizer-values.php', 'admin/customizer-storage.php', 'admin/customizer-field-renderer.php', 'admin/customizer-schema.php', 'admin/customizer-view.php', 'admin/customizer-tools.php'] as $requiredFile) {
    if (!is_file(THEME_EDITOR_DIR . $requiredFile)) {
        echo '<div class="alert alert-warning" role="alert">Dem Theme fehlt die Datei ' . htmlspecialchars($requiredFile, ENT_QUOTES, 'UTF-8') . '. Bitte das Theme vollständig hochladen und die Seite neu laden.</div>';

        return;
    }
}

require_once THEME_EDITOR_DIR . 'includes/customizer-runtime.php';
require_once THEME_EDITOR_DIR . 'admin/customizer-config-builder.php';
require_once THEME_EDITOR_DIR . 'admin/customizer-request-handler.php';
require_once THEME_EDITOR_DIR . 'admin/customizer-field-renderer.php';

$customizer = ThemeCustomizer::instance();
$customizer->setTheme(ThemeManager::instance()->getActiveThemeSlug());

// Felder kommen aus theme.json; das Schema ordnet sie den Bereichen zu.
$schema = require THEME_EDITOR_DIR . 'admin/customizer-schema.php';
$config = theme_editor_build_base_config($customizer);
// Inhaltssprache, die gerade bearbeitet wird. Die Oberfläche selbst ist wie die übrige Administration deutsch.
$editorLocale = strtolower(theme_editor_input_string($_GET, 'editor_lang', '', 10));
if (!in_array($editorLocale, ['de', 'en'], true)) {
    $editorLocale = theme_editor_default_locale();
}

$postResult = null;
if (theme_editor_request_method() === 'POST') {
    $postResult = theme_editor_handle_post($config, $customizer, $editorLocale);

    if (theme_editor_input_string($_POST, 'ajax', '', 1) === '1') {
        // Der Kopf der Administration steht schon im Ausgabepuffer und gehört nicht in die Antwort.
        while (ob_get_level() > 0 && ob_end_clean()) {
            continue;
        }
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8', true);
            header('Cache-Control: private, no-store', true);
        }
        echo json_encode($postResult + [
            'csrfToken' => Security::instance()->generateToken('admin_theme_editor'),
            'history' => theme_editor_history_view($config, theme_editor_stored($customizer)),
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
}

$stored = theme_editor_stored($customizer);

$sections = theme_editor_sections($schema, $config);
$requestedSection = theme_editor_input_string($_GET, 'section', theme_editor_input_string($_GET, 'tab', '', 80), 80);
$requestedSection = $schema['aliases'][$requestedSection] ?? $requestedSection;
$activeSection = isset($sections[$requestedSection]) ? $requestedSection : (string) array_key_first($sections);

require THEME_EDITOR_DIR . 'admin/customizer-view.php';
