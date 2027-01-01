<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Auswählbare Beiträge: die 500 neuesten und zusätzlich alle bereits ausgewählten.
 *
 * @param list<int> $selected
 * @return list<array{id: int, title: string}>
 */
function theme_editor_get_post_picker_rows(array $selected = []): array
{
    try {
        $db = \CMS\Database::instance();
        $columns = "SELECT id, title, status, published_at FROM {$db->getPrefix()}posts";
        $rows = $db->get_results(
            $columns . " WHERE status IN ('published', 'private', 'draft')
             ORDER BY FIELD(status, 'published', 'private', 'draft'), COALESCE(published_at, created_at) DESC, id DESC
             LIMIT 500"
        ) ?: [];
        $selected = array_diff(array_filter(array_map('intval', $selected)), array_map(static fn(object|array $row): int => (int) ((array) $row)['id'], $rows));
        if ($selected !== []) {
            $rows = array_merge($rows, $db->get_results($columns . ' WHERE id IN (' . implode(',', $selected) . ')') ?: []);
        }
    } catch (\Throwable) {
        return [];
    }

    $now = date('Y-m-d H:i:s');

    return array_map(static function (object|array $row) use ($now): array {
        $post = (array) $row;
        $id = (int) $post['id'];
        $status = match ((string) $post['status']) {
            'published' => (string) ($post['published_at'] ?? '') > $now ? 'geplant' : '',
            'private' => 'privat',
            'draft' => 'Entwurf',
            default => 'nicht veröffentlicht',
        };

        return ['id' => $id, 'title' => (trim((string) $post['title']) ?: 'Beitrag #' . $id) . ($status !== '' ? ' (' . $status . ')' : '')];
    }, array_values($rows));
}

/**
 * Rendert ein Feld des Theme-Editors.
 *
 * `$state` stammt aus theme_editor_field_state(); ohne Angabe gilt der Wert als Vorgabe. Das JavaScript erkennt
 * Änderungen am Vergleich mit `data-saved`.
 *
 * @param array<string, mixed> $field
 * @param array{base?: string, origin?: string, strip?: list<string>, translatable?: bool, against?: string} $state
 */
function theme_editor_render_field(string $tab, string $fieldKey, array $field, mixed $value, array $state = []): void
{
    $esc = static fn(mixed $text): string => htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    $type = (string) ($field['type'] ?? 'text');
    $current = is_bool($value) ? ($value ? '1' : '0') : (string) $value;
    $default = theme_editor_field_default($field);
    $origin = $state['origin'] ?? 'default';
    $fullLabel = (string) ($field['label'] ?? $fieldKey);
    // Die Gruppe nennt schon, worum es geht; im Feld genügt der Rest des Namens.
    $label = $fullLabel;
    foreach ((array) ($state['strip'] ?? []) as $strip) {
        if (str_starts_with($label, $strip) && strlen($label) > strlen($strip)) {
            $label = substr($label, strlen($strip));
            $label = mb_strtoupper(mb_substr($label, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($label, 1, null, 'UTF-8');
            break;
        }
    }
    $label = str_replace(' (absolut oder relativ)', '', $label);
    $unit = $type === 'number' && str_ends_with($label, ' (px)') ? 'px' : '';
    $label = $unit !== '' ? substr($label, 0, -5) : $label;
    $description = (string) ($field['description'] ?? '');
    $id = 'f_' . $tab . '_' . $fieldKey;
    $name = 'fields[' . $tab . '][' . $fieldKey . ']';
    $describedBy = trim(($description !== '' ? $id . '_help ' : '') . $id . '_error');
    $columns = is_array($field['columns'] ?? null) ? $field['columns'] : [];
    $isWide = in_array($type, ['textarea', 'widget_order'], true);
    $isMedia = !empty($field['media']);
    // Gruppen-Elemente (Zeilen, Reihenfolge) haben kein einzelnes Eingabefeld für ein <label for>.
    $labelTag = $type === 'widget_order' || $columns !== [] ? 'span' : 'label';

    if ($type === 'select') {
        $options = is_array($field['options'] ?? null) ? $field['options'] : [];
        // Ohne Treffer würde der Browser die erste Option vorwählen und beim Speichern übernehmen.
        $current = theme_editor_resolve_select_value($current, $options) ?? theme_editor_resolve_select_value($default, $options) ?? $current;
    } elseif ($type === 'widget_order') {
        $current = theme_editor_normalize_order($current, $field);
    }
    $base = (string) ($state['base'] ?? $default);
    ?>
    <div class="te-editor__field<?php echo $isWide ? ' te-editor__field--wide' : ''; ?>"
         data-field="<?php echo $esc($tab . '.' . $fieldKey); ?>" data-type="<?php echo $esc($type); ?>"
         data-saved="<?php echo $esc($current); ?>"<?php echo $base === $current ? '' : ' data-base="' . $esc($base) . '"'; ?> data-origin="<?php echo $esc($origin); ?>"
         data-search="<?php echo $esc(mb_strtolower($fullLabel . ' ' . $description . ' ' . $fieldKey, 'UTF-8')); ?>"
         <?php echo !empty($state['translatable']) ? 'data-translatable' : ''; ?><?php echo !empty($state['ownDefault']) ? ' data-own-default' : ''; ?><?php echo !empty($field['when']) ? ' data-when="' . $esc(json_encode($field['when'])) . '"' : ''; ?>>
        <div class="te-editor__field-head">
            <<?php echo $labelTag; ?> class="te-editor__label" id="<?php echo $esc($id); ?>_label"<?php echo $labelTag === 'label' ? ' for="' . $esc($id) . '"' : ''; ?>><?php echo $esc($label); ?></<?php echo $labelTag; ?>>
            <button type="button" class="te-editor__reset" data-field-reset hidden></button>
        </div>
        <div class="te-editor__control">
        <?php if ($type === 'checkbox'): ?>
            <input type="hidden" name="<?php echo $esc($name); ?>" value="0">
            <span class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" role="switch" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" value="1" data-input aria-describedby="<?php echo $esc($describedBy); ?>"<?php echo filter_var($current, FILTER_VALIDATE_BOOLEAN) ? ' checked' : ''; ?>></span>

        <?php elseif ($type === 'color'): ?>
            <?php $swatch = preg_match('/^#(?:[0-9a-f]{6}|[0-9a-f]{3})/i', $current, $match) === 1 ? $match[0] : '#000000'; ?>
            <span class="te-editor__color">
                <input type="color" class="te-editor__swatch" value="<?php echo $esc(strlen($swatch) === 4 ? preg_replace('/([0-9a-f])/i', '$1$1', $swatch) : $swatch); ?>" data-color-picker aria-label="<?php echo $esc('Farbe wählen: ' . $label); ?>">
                <input type="text" class="form-control te-editor__hex" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" value="<?php echo $esc($current); ?>" maxlength="9" spellcheck="false" autocomplete="off"<?php echo (string) ($field['default'] ?? '') === '' ? ' placeholder="wie Theme"' : ''; ?> data-input aria-describedby="<?php echo $esc($describedBy); ?>">
                <?php if (!empty($state['against'])): ?><span class="te-editor__contrast" data-contrast-against="<?php echo $esc($state['against']); ?>"></span><?php endif; ?>
            </span>

        <?php elseif ($type === 'select'): ?>
            <select class="form-select" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" data-input aria-describedby="<?php echo $esc($describedBy); ?>">
                <?php foreach ($options as $optionValue => $optionLabel): ?>
                <option value="<?php echo $esc($optionValue); ?>"<?php echo $current === (string) $optionValue ? ' selected' : ''; ?>><?php echo $esc($optionLabel); ?></option>
                <?php endforeach; ?>
            </select>

        <?php elseif ($type === 'post_picker'): ?>
            <?php // Die Beitragsliste steht einmal in der Seitenkonfiguration; das JavaScript füllt alle Auswahlfelder daraus. ?>
            <select class="form-select" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" data-input data-post-picker aria-describedby="<?php echo $esc($describedBy); ?>">
                <option value="">Kein Beitrag</option>
                <?php if ($current !== ''): ?><option value="<?php echo $esc($current); ?>" selected>Beitrag #<?php echo $esc($current); ?></option><?php endif; ?>
            </select>

        <?php elseif ($type === 'number'): ?>
            <?php $isRange = isset($field['min'], $field['max']) && empty($field['allowed_values']); ?>
            <span class="te-editor__number">
                <?php if ($isRange): ?><input type="range" class="form-range" min="<?php echo $esc($field['min']); ?>" max="<?php echo $esc($field['max']); ?>" step="<?php echo $esc($field['step'] ?? 1); ?>" value="<?php echo $esc($current); ?>" data-range tabindex="-1" aria-hidden="true"><?php endif; ?>
                <input type="number"<?php echo (string) ($field['default'] ?? '') === '' ? ' placeholder="auto"' : ''; ?> class="form-control" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" value="<?php echo $esc($current); ?>"
                       step="<?php echo $esc($field['step'] ?? 'any'); ?>"<?php echo isset($field['min']) ? ' min="' . $esc($field['min']) . '"' : ''; ?><?php echo isset($field['max']) ? ' max="' . $esc($field['max']) . '"' : ''; ?> data-input aria-describedby="<?php echo $esc($describedBy); ?>">
                <?php if ($unit !== ''): ?><span class="te-editor__unit"><?php echo $esc($unit); ?></span><?php endif; ?>
            </span>

        <?php elseif ($type === 'widget_order'): ?>
            <input type="hidden" name="<?php echo $esc($name); ?>" value="<?php echo $esc($current); ?>" data-input>
            <?php
            // Mit `zones` verteilen Trenner die Einträge auf mehrere Listen, zwischen denen sie wechseln können.
            $zones = is_array($field['zones'] ?? null) ? $field['zones'] : [];
            $dividers = array_map('strval', $zones['dividers'] ?? []);
            $lists = theme_editor_split_order($current, $dividers);
            ?>
            <div<?php echo $dividers !== [] ? ' class="te-editor__zones" data-order-dividers="' . $esc(implode(' ', $dividers)) . '"' : ''; ?>>
            <?php foreach ($lists as $listIndex => $list): $zoneLabel = (string) ($zones['labels'][$listIndex] ?? ''); ?>
            <div class="te-editor__zone">
            <?php if ($zoneLabel !== ''): ?><p class="te-editor__zone-title" id="<?php echo $esc($id . '_zone' . $listIndex); ?>"><?php echo $esc($zoneLabel); ?></p><?php endif; ?>
            <ol class="te-editor__order" data-order aria-labelledby="<?php echo $esc($id . ($zoneLabel !== '' ? '_zone' . $listIndex : '_label')); ?>">
                <?php foreach ($list as $item): $itemLabel = (string) ($field['options'][$item] ?? $item); $allowed = $zones['fixed'][$item] ?? array_keys($lists); ?>
                <li class="te-editor__order-item" data-order-item="<?php echo $esc($item); ?>"<?php echo $dividers !== [] ? ' data-order-zones="' . $esc(implode(' ', $allowed)) . '"' : ''; ?><?php echo isset($zones['switches'][$item]) ? ' data-order-switch="' . $esc($zones['switches'][$item]) . '"' : ''; ?> draggable="true">
                    <span class="te-editor__order-label"><?php echo $esc($itemLabel); ?></span>
                    <?php if ($dividers !== [] && count($allowed) > 1): ?><button type="button" class="btn btn-sm btn-ghost-secondary" data-order-swap aria-label="<?php echo $esc($itemLabel . ' in die ' . (count($lists) > 2 ? 'nächste' : 'andere') . ' Liste verschieben'); ?>" title="In die <?php echo count($lists) > 2 ? 'nächste' : 'andere'; ?> Liste verschieben">Wechseln</button><?php endif; ?>
                    <button type="button" class="btn btn-sm btn-ghost-secondary" data-order-move="-1" aria-label="<?php echo $esc($itemLabel . ' nach oben'); ?>">↑</button>
                    <button type="button" class="btn btn-sm btn-ghost-secondary" data-order-move="1" aria-label="<?php echo $esc($itemLabel . ' nach unten'); ?>">↓</button>
                </li>
                <?php endforeach; ?>
            </ol>
            </div>
            <?php endforeach; ?>
            </div>

        <?php elseif ($columns !== []): ?>
            <?php // Ohne JavaScript bleibt das Textfeld mit einem Eintrag je Zeile benutzbar. ?>
            <textarea class="form-control font-monospace" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" rows="6" spellcheck="false" data-input
                      aria-labelledby="<?php echo $esc($id); ?>_label" aria-describedby="<?php echo $esc($describedBy); ?>"
                      data-rows="<?php echo $esc(json_encode($columns, JSON_UNESCAPED_UNICODE)); ?>"><?php echo $esc($current); ?></textarea>

        <?php elseif ($type === 'textarea'): ?>
            <textarea class="form-control<?php echo !empty($field['allow_raw']) ? ' font-monospace' : ''; ?>" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" rows="<?php echo !empty($field['allow_raw']) ? 10 : 3; ?>"<?php echo !empty($field['allow_raw']) ? ' spellcheck="false"' : ''; ?> data-input aria-describedby="<?php echo $esc($describedBy); ?>"><?php echo $esc($current); ?></textarea>

        <?php else: ?>
            <?php if ($isMedia): ?><span class="te-editor__media"><img class="te-editor__thumb" alt="" data-media-thumb hidden><?php endif; ?>
            <input type="text" class="form-control" id="<?php echo $esc($id); ?>" name="<?php echo $esc($name); ?>" value="<?php echo $esc($current); ?>"<?php echo $type === 'url' ? ' inputmode="url" spellcheck="false" placeholder="' . ($isMedia ? '/uploads/…' : 'https://…, /pfad oder #anker') . '"' : ''; ?> data-input aria-describedby="<?php echo $esc($describedBy); ?>">
            <?php if ($isMedia): ?><button type="button" class="btn" data-open-media-picker data-target-input="<?php echo $esc($id); ?>" data-picker-title="<?php echo $esc($label); ?>">Mediathek</button></span><?php endif; ?>
        <?php endif; ?>
        </div>
        <?php if ($description !== ''): ?><p class="te-editor__help" id="<?php echo $esc($id); ?>_help"><?php echo $esc($description); ?></p><?php endif; ?>
        <p class="te-editor__error" id="<?php echo $esc($id); ?>_error" data-error role="alert"></p>
    </div>
    <?php
}
