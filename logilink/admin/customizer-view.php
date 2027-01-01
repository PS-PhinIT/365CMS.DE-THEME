<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

use CMS\Security;

/**
 * Oberfläche des Theme-Editors.
 *
 * Alle Seiten stehen im selben Formular: Suche, Wechsel und Speichern funktionieren über alle Bereiche hinweg.
 *
 * @var array<string, mixed> $schema
 * @var array<string, array<string, mixed>> $config
 * @var array<string, array<string, mixed>> $sections
 * @var array<string, array<string, string>> $stored
 * @var string $activeSection
 * @var \CMS\Services\ThemeCustomizer $customizer
 * @var string $editorLocale
 * @var array<string, mixed>|null $postResult
 */
$esc = static fn(mixed $text): string => htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
$assetUrl = static function (string $path): string {
    $file = THEME_EDITOR_DIR . $path;

    return THEME_EDITOR_URL . $path . '?v=' . rawurlencode((string) (is_file($file) ? filemtime($file) : 0));
};
$defaultLocale = theme_editor_get_default_content_locale();
$isTranslation = $editorLocale !== $defaultLocale;
$localeNames = ['de' => 'Deutsch', 'en' => 'Englisch'];
$previewPages = theme_editor_preview_pages($editorLocale);

$states = [];
$selectedPosts = [];
foreach ($config as $category => $categoryConfig) {
    foreach ($categoryConfig['sections'] as $key => $field) {
        $states[$category . '.' . $key] = $state = theme_editor_field_state($stored, $category, $key, $field, $editorLocale);
        if (($field['type'] ?? '') === 'post_picker') {
            $selectedPosts[] = (int) $state['value'];
        }
    }
}

$renderField = static function (string $id, array $strip = []) use ($config, $states, $schema): void {
    [$category, $key] = explode('.', $id, 2);
    $field = $config[$category]['sections'][$key];
    theme_editor_render_field($category, $key, $field, $states[$id]['value'], $states[$id] + [
        'strip' => $strip,
        'translatable' => in_array($field['type'] ?? 'text', ['text', 'textarea'], true) && empty($field['allow_raw']) && empty($field['global']),
        'against' => $schema['contrast'][$id] ?? '',
    ]);
};
$renderToggle = static function (string $id, string $title) use ($config, $states, $esc): void {
    [$category, $key] = explode('.', $id, 2);
    $state = $states[$id];
    $name = 'fields[' . $category . '][' . $key . ']';
    $label = (string) $config[$category]['sections'][$key]['label'];
    ?>
    <span class="te-editor__toggle" data-field="<?php echo $esc($id); ?>" data-type="checkbox" data-saved="<?php echo $esc($state['value']); ?>" data-base="<?php echo $esc($state['base']); ?>" data-origin="<?php echo $esc($state['origin']); ?>" data-search="<?php echo $esc(mb_strtolower($label . ' ' . $title . ' ' . $key, 'UTF-8')); ?>">
        <button type="button" class="te-editor__reset" data-field-reset hidden></button>
        <input type="hidden" name="<?php echo $esc($name); ?>" value="0">
        <span class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" role="switch" name="<?php echo $esc($name); ?>" value="1" data-input data-group-toggle aria-label="<?php echo $esc($label); ?>"<?php echo $state['value'] === '1' ? ' checked' : ''; ?>></span>
    </span>
    <?php
};

$editorConfig = [
    'locale' => $editorLocale,
    'translation' => $isTranslation,
    'baseLocaleName' => $localeNames[$defaultLocale],
    'csrfToken' => Security::instance()->generateToken('admin_theme_editor'),
    'pages' => $previewPages,
    'posts' => theme_editor_get_post_picker_rows($selectedPosts),
    'presets' => $schema['presets'],
    'fonts' => (object) theme_editor_local_fonts($schema['fontAliases'] ?? []),
    'history' => theme_editor_history_view($config, $stored),
    'siteUrl' => rtrim((string) SITE_URL, '/'),
    'theme' => $customizer->getTheme(),
    'swatches' => $schema['swatches'] ?? [],
    'colorVars' => (object) ($schema['colorVars'] ?? []),
    'systemFonts' => $schema['systemFonts'] ?? ['system'],
];
// Menüpunkt je Seite; der Name des Menüpunkts steht in der Suche vor dem Titel der Seite.
$sectionMenu = [];
foreach ($schema['menu'] as $menuPages) {
    foreach ($menuPages as $menuId => $menuPage) {
        foreach (array_keys($menuPage['sections']) as $sectionId) {
            $sectionMenu[$sectionId] = count($menuPage['sections']) > 1 ? [$menuId, $menuPage['title']] : [$menuId];
        }
    }
}
$activeMenu = $sectionMenu[$activeSection][0];
$editorUrl = static fn(string $section, string $locale): string => '/admin/theme-editor?section=' . rawurlencode($section) . '&editor_lang=' . $locale;
?>
<link rel="stylesheet" href="<?php echo $esc($assetUrl('css/customizer-admin.css')); ?>">
<div class="te-editor" id="te-editor">
    <div class="te-editor__bar">
        <div class="te-editor__heading">
            <h1 class="te-editor__title">Theme-Editor</h1>
            <p class="te-editor__status" id="te-editor-status" role="status">Alles gespeichert</p>
        </div>
        <div class="te-editor__locales" role="group" aria-label="Inhaltssprache">
            <?php foreach ($localeNames as $code => $localeName): ?>
            <a href="<?php echo $esc($editorUrl($activeSection, $code)); ?>" data-locale-link="<?php echo $esc($code); ?>"<?php echo $code === $editorLocale ? ' aria-current="true"' : ''; ?>><?php echo $esc($localeName); ?></a>
            <?php endforeach; ?>
        </div>
        <div class="te-editor__actions">
            <button type="button" class="btn" id="te-preview-toggle" aria-expanded="false" aria-controls="px-drawer">Vorschau</button>
            <button type="button" class="btn" id="te-discard" disabled>Verwerfen</button>
            <button type="submit" class="btn btn-primary" id="te-save" form="customizer-form">Speichern</button>
        </div>
    </div>

    <?php if ($postResult !== null && ($postResult['message'] ?? '') !== ''): ?>
    <div class="alert alert-<?php echo !empty($postResult['ok']) ? 'success' : 'danger'; ?>" role="alert"><?php echo $esc($postResult['message']); ?></div>
    <?php endif; ?>
    <div class="te-editor__message" id="te-editor-message" role="alert" hidden></div>

    <div class="te-editor__layout">
        <nav class="te-editor__nav" aria-label="Bereiche des Theme-Editors">
            <div class="te-editor__search">
                <input type="search" class="form-control" id="te-search" placeholder="Einstellung suchen" aria-label="Einstellung suchen" autocomplete="off">
                <div class="te-editor__filters">
                    <button type="button" class="te-editor__filter" data-filter="changed" aria-pressed="false">Angepasst</button>
                    <?php if ($isTranslation): ?><button type="button" class="te-editor__filter" data-filter="translatable" aria-pressed="false">Nur Texte</button><?php endif; ?>
                </div>
            </div>
            <label class="visually-hidden" for="te-section-select">Bereich</label>
            <select class="form-select te-editor__section-select" id="te-section-select">
                <?php foreach ($schema['menu'] as $areaTitle => $menuPages): ?>
                <optgroup label="<?php echo $esc($areaTitle); ?>">
                    <?php foreach ($menuPages as $menuId => $menuPage): ?>
                    <option value="<?php echo $esc($menuId); ?>" data-section-target="<?php echo $esc(array_key_first($menuPage['sections'])); ?>"<?php echo $menuId === $activeMenu ? ' selected' : ''; ?>><?php echo $esc($menuPage['title']); ?></option>
                    <?php endforeach; ?>
                </optgroup>
                <?php endforeach; ?>
            </select>
            <?php foreach ($schema['menu'] as $areaTitle => $menuPages): ?>
            <div class="te-editor__area">
                <h2 class="te-editor__area-title"><?php echo $esc($areaTitle); ?></h2>
                <ul>
                    <?php foreach ($menuPages as $menuId => $menuPage): $menuTarget = (string) array_key_first($menuPage['sections']); ?>
                    <li><a href="<?php echo $esc($editorUrl($menuTarget, $editorLocale)); ?>" data-menu-link="<?php echo $esc($menuId); ?>" data-section-jump="<?php echo $esc($menuTarget); ?>"<?php echo $menuId === $activeMenu ? ' aria-current="page"' : ''; ?>><span><?php echo $esc($menuPage['title']); ?></span><span class="te-editor__count" data-count hidden></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </nav>

        <div class="te-editor__main">
            <p class="te-editor__empty" id="te-editor-empty" hidden>Keine Einstellung gefunden.</p>
            <?php foreach ($schema['menu'] as $menuPages): foreach ($menuPages as $menuId => $menuPage): if (count($menuPage['sections']) < 2) { continue; } ?>
            <?php if (!empty($menuPage['select'])): ?>
            <form method="get" action="/admin/theme-editor" class="te-editor__picker" data-switcher="<?php echo $esc($menuId); ?>"<?php echo $menuId === $activeMenu ? '' : ' hidden'; ?>>
                <input type="hidden" name="editor_lang" value="<?php echo $esc($editorLocale); ?>">
                <label for="<?php echo $esc('te-picker-' . $menuId); ?>"><?php echo $esc($menuPage['label'] ?? $menuPage['title']); ?></label>
                <select class="form-select" name="section" id="<?php echo $esc('te-picker-' . $menuId); ?>" data-section-picker>
                    <?php foreach ($menuPage['sections'] as $sectionId => $sectionTitle): ?>
                    <option value="<?php echo $esc($sectionId); ?>" data-title="<?php echo $esc($sectionTitle); ?>"<?php echo $sectionId === $activeSection ? ' selected' : ''; ?>><?php echo $esc($sectionTitle); ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn">Öffnen</button></noscript>
            </form>
            <?php else: ?>
            <nav class="te-editor__tabs" aria-label="<?php echo $esc($menuPage['title']); ?>" data-switcher="<?php echo $esc($menuId); ?>"<?php echo $menuId === $activeMenu ? '' : ' hidden'; ?>>
                <?php foreach ($menuPage['sections'] as $sectionId => $sectionTitle): ?>
                <a href="<?php echo $esc($editorUrl($sectionId, $editorLocale)); ?>" data-section-link="<?php echo $esc($sectionId); ?>"<?php echo $sectionId === $activeSection ? ' aria-current="page"' : ''; ?>><?php echo $esc($sectionTitle); ?><span class="te-editor__count" data-count hidden></span></a>
                <?php endforeach; ?>
            </nav>
            <?php endif; ?>
            <?php endforeach; endforeach; ?>
            <form method="post" id="customizer-form" class="te-editor__form" action="<?php echo $esc($editorUrl($activeSection, $editorLocale)); ?>" novalidate>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="csrf_token" value="<?php echo $esc($editorConfig['csrfToken']); ?>">
                <?php
                // Einrückungen zwischen den Elementen machen sonst einen großen Teil der Seite aus.
                ob_start(static fn(string $html): string => preg_replace('/>\s*\n\s*<(?!\/textarea)/', ">\n<", $html) ?? $html);
                ?>
                <?php foreach ($sections as $sectionId => $section): ?>
                <section class="te-editor__section" data-section="<?php echo $esc($sectionId); ?>" data-menu="<?php echo $esc($sectionMenu[$sectionId][0]); ?>" data-preview="<?php echo $esc($section['preview'] ?? ''); ?>" aria-labelledby="<?php echo $esc('section-' . $sectionId); ?>"<?php echo $sectionId === $activeSection ? '' : ' hidden'; ?>>
                    <?php // Ohne JavaScript schickt das Formular nur den offenen Bereich: Alle zusammen überschreiten `max_input_vars` von PHP. ?>
                    <fieldset class="te-editor__fieldset" data-section-fields<?php echo $sectionId === $activeSection ? '' : ' disabled'; ?>>
                    <header class="te-editor__section-head">
                        <h2 id="<?php echo $esc('section-' . $sectionId); ?>" tabindex="-1"><?php if (isset($sectionMenu[$sectionId][1])): ?><span class="te-editor__crumb"><?php echo $esc($sectionMenu[$sectionId][1]); ?> → </span><?php endif; ?><span data-section-title><?php echo $esc($section['title']); ?></span></h2>
                        <p><?php echo $esc($section['description']); ?></p>
                    </header>

                    <?php if (isset($section['overview'])): ?>
                    <div class="card te-editor__overview" data-static>
                        <?php foreach ($section['overview'] as $fieldId => [$overviewTitle, $targetSection]): ?>
                        <div class="te-editor__overview-row">
                            <span class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" role="switch" data-mirror="<?php echo $esc($fieldId); ?>" id="<?php echo $esc('mirror-' . $targetSection . '-' . strtr($fieldId, '.', '-')); ?>"<?php echo $states[$fieldId]['value'] === '1' ? ' checked' : ''; ?>></span>
                            <label for="<?php echo $esc('mirror-' . $targetSection . '-' . strtr($fieldId, '.', '-')); ?>"><?php echo $esc($overviewTitle); ?></label>
                            <a href="<?php echo $esc($editorUrl($targetSection, $editorLocale)); ?>" data-section-jump="<?php echo $esc($targetSection); ?>">Bearbeiten<span class="visually-hidden">: <?php echo $esc($overviewTitle); ?></span></a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (($section['widget'] ?? '') === 'presets'): ?>
                    <div class="te-editor__presets" role="group" aria-label="Farbpaletten" data-static>
                        <?php foreach ($schema['presets'] as $presetId => $preset): ?>
                        <button type="button" class="te-editor__preset" data-preset="<?php echo $esc($presetId); ?>"><span class="te-editor__preset-swatches" aria-hidden="true"><i></i><i></i><i></i><i></i></span><?php echo $esc($preset['label']); ?></button>
                        <?php endforeach; ?>
                    </div>
                    <?php elseif (($section['widget'] ?? '') === 'menus'): ?>
                    <div class="card" data-static><div class="card-body te-editor__note">
                        <p>Die Einträge von Hauptnavigation und Footer bearbeitest du unter <a href="/admin/menu-editor">Menüs</a> in der Administration, auch in weiteren Sprachen.</p>
                    </div></div>
                    <?php elseif (($section['widget'] ?? '') === 'code'): ?>
                    <div class="card" data-static><div class="card-body te-editor__note">
                        <p>Der Code gilt nach dem Speichern sofort für alle Besucher und läuft ohne Prüfung der Cookie-Einwilligung.</p>
                        <ul>
                            <li>Inline-Skripte und Style-Blöcke bekommen den CSP-Nonce automatisch.</li>
                            <li>Externe Dienste brauchen eine Freigabe unter „Externe Dienste“.</li>
                            <li>Inline-Eventhandler, eval und HTTP-Quellen bleiben blockiert.</li>
                        </ul>
                    </div></div>
                    <?php elseif (($section['widget'] ?? '') === 'tools'): ?>
                    <?php require THEME_EDITOR_DIR . 'admin/customizer-tools.php'; ?>
                    <?php endif; ?>

                    <?php foreach ($section['groups'] as $group): if (($group['locale'] ?? $editorLocale) !== $editorLocale) { continue; } ?>
                    <div class="card te-editor__group" data-group>
                        <div class="te-editor__group-head">
                            <div>
                                <h3><?php echo $esc($group['title']); ?></h3>
                                <?php if (isset($group['description'])): ?><p><?php echo $esc($group['description']); ?></p><?php endif; ?>
                            </div>
                            <?php if (isset($group['toggle'])) { $renderToggle($group['toggle'], $group['title']); } ?>
                        </div>
                        <?php if ($group['fields'] !== []): ?>
                        <div class="te-editor__fields" data-group-body<?php echo isset($group['toggle']) && $states[$group['toggle']]['value'] !== '1' ? ' hidden' : ''; ?>>
                            <?php foreach ($group['fields'] as $fieldId) { $renderField($fieldId, $group['strip'] ?? []); } ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    </fieldset>
                </section>
                <?php endforeach; ?>
                <?php ob_end_flush(); ?>
                <input type="hidden" name="complete" value="1">
            </form>
        </div>

        <aside class="te-editor__preview" id="px-drawer" aria-label="Vorschau" hidden>
            <div class="te-editor__preview-bar">
                <label class="visually-hidden" for="px-page">Seite in der Vorschau</label>
                <select class="form-select form-select-sm" id="px-page">
                    <?php foreach ($previewPages as $pageId => $page): ?>
                    <option value="<?php echo $esc($pageId); ?>"><?php echo $esc($page['label']); ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="btn-group btn-group-sm" role="group" aria-label="Breite der Vorschau">
                    <button type="button" class="btn" data-device="1280" aria-pressed="true">Desktop</button>
                    <button type="button" class="btn" data-device="820" aria-pressed="false">Tablet</button>
                    <button type="button" class="btn" data-device="390" aria-pressed="false">Mobil</button>
                </div>
                <a class="btn btn-sm" id="px-open" href="<?php echo $esc($previewPages['/']['url']); ?>" target="_blank" rel="noopener">Im neuen Tab</a>
                <button type="button" class="btn btn-sm btn-ghost-secondary" id="px-close" aria-label="Vorschau schließen">✕</button>
            </div>
            <p class="te-editor__preview-note" id="px-note" hidden></p>
            <div class="te-editor__viewport" id="px-viewport"><iframe id="px-iframe" title="Vorschau der Website"></iframe></div>
        </aside>
    </div>
</div>

<dialog class="te-editor__dialog" id="te-customizer-confirm" aria-labelledby="te-confirm-title">
    <h2 id="te-confirm-title"></h2>
    <p id="te-customizer-confirm-message"></p>
    <ul id="te-confirm-list" hidden></ul>
    <label class="form-check" id="te-confirm-ack" hidden><input type="checkbox" class="form-check-input"> <span class="form-check-label">Ich habe den Code geprüft und vertraue der Quelle.</span></label>
    <div class="te-editor__dialog-actions">
        <button type="button" class="btn" data-confirm-cancel>Abbrechen</button>
        <button type="button" class="btn btn-primary" data-confirm-accept>Bestätigen</button>
    </div>
</dialog>

<div class="modal modal-blur fade" id="settingsMediaPickerModal" tabindex="-1" aria-hidden="true" aria-labelledby="te-media-title">
    <div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title h3" id="te-media-title" data-media-picker-title>Bild auswählen</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
        </div>
        <div class="modal-body" data-media-picker-modal data-api-url="/api/media" data-csrf-token="<?php echo $esc(Security::instance()->generateToken('editorjs_media')); ?>">
            <div class="row g-2 align-items-center mb-3">
                <div class="col-md-8"><input type="search" class="form-control" aria-label="Bilder filtern" placeholder="Bilder filtern" data-media-picker-search></div>
                <div class="col-md-4 text-secondary small" data-media-picker-status aria-live="polite"></div>
            </div>
            <div class="row row-cards g-3" data-media-picker-grid></div>
        </div>
    </div></div>
</div>

<script type="application/json" id="te-customizer-config"><?php echo json_encode($editorConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>
<?php if (function_exists('cms_asset_url')): ?>
<script src="<?php echo $esc(cms_asset_url('js/admin-media-integrations.js')); ?>" defer></script>
<?php endif; ?>
<script src="<?php echo $esc($assetUrl('js/customizer-admin.js')); ?>" defer></script>
