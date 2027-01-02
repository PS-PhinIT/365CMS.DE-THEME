<?php
declare(strict_types=1);

/**
 * Theme-Editor: Jede Einstellung steht genau einmal auf einer Seite, gespeichert wird nur die Abweichung von der Vorgabe,
 * und Export, Import und Verlauf stellen denselben Stand wieder her. Der Test gilt für alle Public Themes und sucht sich
 * passende Felder aus theme.json.
 *
 * Aufruf: php DOC/tools/theme-editor-tests/customizer-editor.php [theme]   (ohne Angabe: alle Themes)
 */

namespace CMS {
    final class Auth
    {
        public static function instance(): self
        {
            return new self();
        }

        public function isAdmin(): bool
        {
            return $GLOBALS['isAdmin'];
        }

        public static function getCurrentUser(): object
        {
            return (object) ['id' => 1, 'username' => 'login', 'display_name' => 'Testperson'];
        }
    }

    final class Security
    {
        public static function instance(): self
        {
            return new self();
        }

        public function verifyPersistentToken(string $token, string $action): bool
        {
            return $token === 'gültig' && $action === 'admin_theme_editor';
        }
    }

    final class AuditLogger
    {
        public const CAT_THEME = 'theme';
        public const CAT_SECURITY = 'security';

        public static function instance(): self
        {
            return new self();
        }

        public function log(mixed ...$arguments): void
        {
            $GLOBALS['auditLog'][] = $arguments;
        }
    }

    final class Database
    {
        public static function instance(): self
        {
            return new self();
        }

        public function getPrefix(): string
        {
            return 'cms_';
        }

        public function execute(string $sql, array $params = []): object
        {
            return new class () {
                public function fetchAll(int $mode): array
                {
                    $rows = [];
                    foreach ($GLOBALS['stored'] as $category => $values) {
                        foreach ($values as $key => $value) {
                            $rows[] = ['setting_category' => $category, 'setting_key' => $key, 'setting_value' => $value];
                        }
                    }

                    return $rows;
                }
            };
        }
    }
}

namespace CMS\Services {
    final class ThemeCustomizer
    {
        public static function instance(): self
        {
            return new self();
        }

        public function getTheme(): string
        {
            return 'theme';
        }

        public function getCustomizationOptions(): array
        {
            return json_decode((string) file_get_contents(ABSPATH . 'theme.json'), true, 512, JSON_THROW_ON_ERROR)['customization'];
        }

        public function set(string $category, string $key, mixed $value): bool
        {
            $GLOBALS['stored'][$category][$key] = (string) $value;

            return true;
        }

        public function reset(string $category, string $key): bool
        {
            unset($GLOBALS['stored'][$category][$key]);

            return true;
        }

        public function get(string $category, string $key, mixed $default = null): mixed
        {
            return $GLOBALS['stored'][$category][$key] ?? $default;
        }
    }
}

namespace {
    if (PHP_SAPI !== 'cli') {
        http_response_code(404);
        exit;
    }

    $themesRoot = dirname(__DIR__, 3);
    if (!isset($argv[1])) {
        $failed = 0;
        foreach (glob($themesRoot . '/*/theme.json') ?: [] as $manifest) {
            passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . escapeshellarg(basename(dirname($manifest))), $code);
            $failed += $code === 0 ? 0 : 1;
        }
        exit($failed === 0 ? 0 : 1);
    }
    $themeDirectory = $themesRoot . DIRECTORY_SEPARATOR . basename($argv[1]);
    define('ABSPATH', $themeDirectory . DIRECTORY_SEPARATOR);
    define('THEME_EDITOR_DIR', ABSPATH);
    define('THEME_EDITOR_URL', 'https://example.test/themes/theme/');
    define('SITE_URL', 'https://example.test');

    $stored = [];
    $auditLog = [];
    $isAdmin = true;
    $_SESSION = [];

    require ABSPATH . 'includes/customizer-runtime.php';
    require ABSPATH . 'includes/customizer-styles.php';
    require ABSPATH . 'admin/customizer-config-builder.php';
    require ABSPATH . 'admin/customizer-request-handler.php';

    function check(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    /** @return array<string, mixed> */
    function editor_post(array $post, string $locale = 'de'): array
    {
        global $config, $customizer;
        $_POST = $post + ['csrf_token' => 'gültig', 'ajax' => '1'];

        return theme_editor_handle_post($config, $customizer, $locale);
    }

    function visible(): array
    {
        $values = array_filter(array_diff_key($GLOBALS['stored'], ['__editor' => 1]));
        ksort($values);
        array_walk($values, static fn(array &$category): bool => ksort($category));

        return $values;
    }

    $customizer = new \CMS\Services\ThemeCustomizer();
    $schema = require ABSPATH . 'admin/customizer-schema.php';
    $config = theme_editor_build_base_config($customizer);

    /** Erstes Feld, das eine Bedingung erfüllt: [kategorie, feld, angaben]. */
    $find = static function (callable $matches) use ($config): array {
        foreach ($config as $category => $categoryConfig) {
            foreach ($categoryConfig['sections'] as $key => $field) {
                if ($matches($field, $category, $key)) {
                    return [$category, $key, $field];
                }
            }
        }
        throw new RuntimeException('Kein passendes Feld in theme.json');
    };

    // Navigation
    $menuPages = array_merge(...array_values($schema['menu']));
    $menuSections = array_merge(...array_values(array_map(static fn(array $page): array => array_keys($page['sections']), $menuPages)));
    check(count($menuPages) === array_sum(array_map('count', $schema['menu'])), 'Menüpunkt doppelt vergeben');
    check(array_keys($schema['menu']) === ['Design', 'Website', 'Inhalte', 'Technik'], 'Vier Bereiche in fester Reihenfolge');
    check(count($menuPages) <= 18, 'Die Navigation bleibt kurz: Neue Seiten gehören in einen vorhandenen Menüpunkt.');
    foreach ($menuPages as $id => $page) {
        check(count($page['sections']) <= 7 || !empty($page['select']), 'Mehr als sieben Reiter brauchen eine Auswahlliste: ' . $id);
    }
    check(count($menuSections) === count(array_unique($menuSections)) && array_diff($menuSections, array_keys($schema['sections'])) === [] && array_diff(array_keys($schema['sections']), $menuSections) === [], 'Jede Seite steht genau einmal in der Navigation');

    // Abdeckung
    $placed = [];
    foreach (theme_editor_sections($schema, $config) as $id => $section) {
        check(trim((string) ($section['title'] ?? '')) !== '' && trim((string) ($section['description'] ?? '')) !== '', 'Seite ohne Titel oder Beschreibung: ' . $id);
        foreach ($section['groups'] as $group) {
            check($group['fields'] !== [] || isset($group['toggle']), 'Leere Gruppe: ' . $id . ' / ' . $group['title']);
            $placed = array_merge($placed, $group['fields'], isset($group['toggle']) ? [$group['toggle']] : []);
        }
        foreach ($section['overview'] ?? [] as $field => [$title, $target]) {
            [$category, $key] = explode('.', $field);
            check(isset($config[$category]['sections'][$key], $schema['sections'][$target]), 'Übersicht verweist ins Leere: ' . $field);
        }
    }
    foreach ($schema['sections'] as $id => $section) {
        foreach ($section['groups'] as $group) {
            foreach (array_merge($group['fields'], isset($group['toggle']) ? [$group['toggle']] : []) as $pattern) {
                check(str_ends_with($pattern, '*') || in_array($pattern, $placed, true) && isset($config[strstr($pattern, '.', true)]['sections'][substr(strstr($pattern, '.'), 1)]), 'Unbekanntes Feld auf Seite ' . $id . ': ' . $pattern);
            }
        }
    }
    $all = [];
    foreach ($config as $category => $categoryConfig) {
        foreach ($categoryConfig['sections'] as $key => $field) {
            $all[] = $category . '.' . $key;
            check(trim((string) ($field['label'] ?? '')) !== '', 'Ohne Beschriftung: ' . $category . '.' . $key);
            check($field['type'] !== 'select' || ($field['options'] ?? []) !== [], 'Auswahl ohne Optionen: ' . $category . '.' . $key);
            $default = theme_editor_field_default($field);
            check(theme_editor_validate_value($field['type'], $default, $field) === ['value' => $default, 'error' => ''], 'Vorgabe ist selbst nicht speicherbar: ' . $category . '.' . $key);
            foreach ($field['zones']['switches'] ?? [] as $switch) {
                check(isset($config[strstr($switch, '.', true)]['sections'][substr(strstr($switch, '.'), 1)]), 'Reihenfolge verweist auf unbekannten Schalter: ' . $switch);
            }
        }
    }
    check(array_diff($all, $placed) === [], 'Ohne Platz im Editor: ' . implode(', ', array_diff($all, $placed)));
    check(count($placed) === count(array_unique($placed)), 'Mehrfach im Editor: ' . implode(', ', array_diff_assoc($placed, array_unique($placed))));
    foreach ($schema['aliases'] as $alias => $target) {
        check(isset($schema['sections'][$target]), 'Altes Lesezeichen führt ins Leere: ' . $alias);
    }
    foreach ($schema['contrast'] as $text => $background) {
        check(in_array($text, $all, true) && in_array($background, $all, true), 'Kontrastpaar mit unbekannter Farbe: ' . $text);
    }
    check(count($schema['presets']) >= 4 && $schema['presets']['default']['colors'] === [], 'Vorgabe und mindestens drei Farbpaletten');
    check(count($schema['swatches']) === 4 && array_diff($schema['swatches'], $all) === [], 'Vier bekannte Farben als Muster der Paletten');
    foreach ($schema['presets'] as $id => $preset) {
        foreach ($preset['colors'] as $key => $color) {
            check(in_array($key, $all, true) && preg_match('/^#[0-9a-f]{6}$/', $color) === 1, 'Palette ' . $id . ' setzt unbekannte Farbe ' . $key);
        }
    }

    // Was im Editor steht, muss im Theme auch gelesen werden; Texte haben im Template dieselbe Vorgabe wie in theme.json.
    $source = '';
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ABSPATH, FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->getExtension() === 'php' && preg_match('#/(?:admin|tests)/#', $file->getPathname()) !== 1) {
            $source .= file_get_contents($file->getPathname());
        }
    }
    preg_match_all("/theme_v4_copy\(\s*'([a-z0-9_]+)',\s*'((?:[^'\\\\]|\\\\.)*)',\s*'((?:[^'\\\\]|\\\\.)*)'/", $source, $copies, PREG_SET_ORDER);
    // Die gemeinsame Box „Ähnliche Beiträge“ braucht ihren Text nur in Themes, die sie ausgeben.
    $usesRelated = str_contains((string) file_get_contents(ABSPATH . 'blog-single.php'), 'theme_v4_related(');
    $copies = array_values(array_filter($copies, static fn(array $copy): bool => $usesRelated || $copy[1] !== 'related_heading' || isset($config['texts']['sections']['related_heading'])));
    foreach ($copies as [, $key, $de, $en]) {
        $field = $config['texts']['sections'][$key] ?? [];
        check(($field['default'] ?? null) === stripslashes($de) && ($field['default_en'] ?? null) === stripslashes($en), 'Text in Template und theme.json weicht ab: ' . $key);
    }
    check(array_diff(array_keys($config['texts']['sections'] ?? []), array_column($copies, 1)) === [], 'Text ohne Ausgabe im Theme: ' . implode(', ', array_diff(array_keys($config['texts']['sections'] ?? []), array_column($copies, 1))));
    foreach ($schema['colorVars'] as $key => $variable) {
        check(in_array($key, $all, true) && str_contains($source, $variable), 'Vorschau setzt unbekannte CSS-Variable ' . $variable);
    }

    // Speichern: nur Abweichungen, fehlende Felder bleiben unberührt, Fehler speichern nichts
    $save = static fn(array $fields, string $locale = 'de', array $extra = []): array => editor_post(['action' => 'save', 'fields' => $fields] + $extra, $locale);
    [$colorA, $colorB] = array_keys($config['colors']['sections']);
    check($save(['colors' => [$colorA => $config['colors']['sections'][$colorA]['default']]])['ok'] && visible() === [], 'Die Vorgabe darf keine Zeile anlegen');
    check($save(['colors' => [$colorA => '#ABCDEF']])['ok'], 'Speichern');
    check(visible() === ['colors' => [$colorA => '#abcdef']], 'Nur das geänderte Feld wird gespeichert');
    [$numberGroup, $numberKey] = $find(static fn(array $field, string $category): bool => $category !== 'colors' && $field['type'] === 'number' && isset($field['max']) && $field['max'] < 9999);
    $result = $save(['colors' => [$colorA => 'blau', $colorB => '#111111'], $numberGroup => [$numberKey => '9999']]);
    check(!$result['ok'] && count($result['errors']) === 2 && isset($result['errors']['colors.' . $colorA], $result['errors'][$numberGroup . '.' . $numberKey]), 'Ungültige Werte müssen je Feld gemeldet werden');
    check(visible() === ['colors' => [$colorA => '#abcdef']], 'Bei Fehlern darf nichts gespeichert werden');
    check(theme_editor_validate_value('color', '#AbC', [])['value'] === '#aabbcc', 'Kurze Farbwerte werden ausgeschrieben');

    // Zweite Sprache
    [$group, $key, $field] = $find(static fn(array $field): bool => $field['type'] === 'text' && !isset($field['default_en']) && empty($field['global']) && empty($field['pattern']));
    $save([$group => [$key => 'Ein Titel']]);
    $state = static fn(string $locale): array => theme_editor_field_state($GLOBALS['stored'], $group, $key, $field, $locale);
    check($state('en') === ['value' => 'Ein Titel', 'base' => 'Ein Titel', 'origin' => 'inherited'], 'Englisch übernimmt den deutschen Wert');
    check(theme_editor_value($group, $key, '', 'en') === 'Ein Titel', 'Die Website ebenso');
    $save([$group => [$key => 'A title']], 'en');
    check($state('en')['value'] === 'A title' && $state('de')['value'] === 'Ein Titel', 'Sprachen sind getrennt');
    check(theme_editor_value($group, $key, '', 'en') === 'A title', 'Die Website zeigt den englischen Text');

    // Texte mit englischer Vorgabe übernehmen den deutschen Text nicht; ein geleertes Feld bleibt auch auf Englisch leer.
    [$group, $key, $field] = $find(static fn(array $field): bool => trim((string) ($field['default_en'] ?? '')) !== '' && empty($field['default_en_strict']));
    $save([$group => [$key => 'Nichts da']]);
    $state = static fn(string $locale): array => theme_editor_field_state($GLOBALS['stored'], $group, $key, $field, $locale);
    check($state('de')['value'] === 'Nichts da', 'Deutscher Text wird gespeichert');
    check($state('en') === ['value' => $field['default_en'], 'base' => $field['default_en'], 'origin' => 'default', 'ownDefault' => true], 'Englisch zeigt die englische Vorgabe');
    check(theme_editor_value($group, $key, '', 'en') === $field['default_en'], 'Die Website ebenso');
    $save([$group => [$key => 'Nothing here']], 'en');
    check($state('en')['value'] === 'Nothing here' && $state('en')['base'] === $field['default_en'], 'Eigener englischer Text');
    editor_post(['action' => 'save', 'reset' => [$group . '.' . $key]], 'en');
    check($state('en')['value'] === $field['default_en'], 'Zurücksetzen führt zur englischen Vorgabe');
    $save([$group => [$key => '']]);
    check($state('en')['value'] === '' && theme_editor_value($group, $key, '', 'en') === '', 'Geleert gilt in beiden Sprachen');
    editor_post(['action' => 'save', 'reset' => [$group . '.' . $key]]);

    // Ohne JavaScript: Fehlt das Kennzeichen am Ende des Formulars, hat PHP es gekürzt.
    $before = visible();
    $result = editor_post(['action' => 'save', 'ajax' => '0', 'fields' => ['colors' => [$colorA => '#010203']]]);
    check(!$result['ok'] && str_contains($result['message'], 'gekürzt') && visible() === $before, 'Gekürztes Formular wird gemeldet und nicht gespeichert');

    // CSRF, eigener Code
    check(!editor_post(['action' => 'reset_all', 'csrf_token' => 'falsch'])['ok'], 'Ohne gültiges Token keine Aktion');
    foreach (['de', 'en'] as $locale) {
        check(($save(['advanced' => ['custom_head_code' => '<script>1</script>']], $locale)['needsAck'] ?? false) === true, 'Eigener Code braucht eine Bestätigung (' . $locale . ')');
    }
    $isAdmin = false;
    check(!$save(['advanced' => ['custom_css' => 'a{}']], 'de', ['advanced_code_acknowledged' => '1'])['ok'], 'Code nur für Administratoren');
    $isAdmin = true;
    $auditLog = [];
    check($save(['advanced' => ['custom_css' => 'a > b{}']], 'de', ['advanced_code_acknowledged' => '1'])['ok'] && count($auditLog) === 1, 'Bestätigter Code wird gespeichert und protokolliert');

    // Export → Zurücksetzen → Import, Verlauf
    $before = visible();
    $export = editor_post(['action' => 'export'])['export'];
    check(editor_post(['action' => 'reset_all'])['ok'] && visible() === [], 'Zurücksetzen löscht alle Abweichungen');
    $plan = theme_editor_import_steps($config, $export['customizations'], []);
    check(theme_editor_raw_code_changes([], $plan['steps']) !== [], 'Importierter Code wird erkannt');
    check($plan['skipped'] === 0 && theme_editor_apply_steps($customizer, [], $plan['steps'], 'Import') && visible() === $before, 'Import stellt den Export vollständig wieder her');
    $foreign = theme_editor_import_steps($config, ['advanced' => ['__locale_en__custom_head_code' => 'x', '__locale_en__set__custom_head_code' => '1', 'unbekannt' => '1'], '__editor' => ['history' => '[]']], []);
    check($foreign['skipped'] === 2 && theme_editor_raw_code_changes([], $foreign['steps']) !== [], 'Unbekanntes übergehen, übersetzten Code erkennen');
    check(theme_editor_decode_import($customizer, '{"theme":"anderes","customizations":{"a":{}}}')['error'] !== '', 'Exporte anderer Themes ablehnen');

    $GLOBALS['stored'] = [];
    $save(['colors' => [$colorA => '#111111']]);
    $first = visible();
    $save(['colors' => [$colorA => '#222222', $colorB => '#333333']]);
    $save(['colors' => [$colorA => '#444444']]);
    $history = theme_editor_history($GLOBALS['stored']);
    check(count($history) === 3 && editor_post(['action' => 'restore', 'history_id' => $history[1]['id']])['ok'] && visible() === $first, 'Verlauf nimmt den gewählten und alle neueren Schritte zurück');

    // Vorschau: Entwurf nur in der Sitzung, ohne Skripte
    $result = editor_post(['action' => 'preview', 'fields' => ['colors' => [$colorA => '#555555'], 'advanced' => ['custom_head_code' => '<script>1</script>', 'custom_css' => 'b{}']]]);
    $draft = $_SESSION[THEME_EDITOR_PREVIEW_SESSION_KEY];
    check($draft['token'] === $result['token'] && count($draft['values']) === 2 && $draft['values']['colors'] === [$colorA => '#555555'] && $draft['values']['advanced'] === ['custom_css' => 'b{}'], 'Entwurf enthält Änderungen, aber keine Skripte');
    check(visible() === $first, 'Die Vorschau speichert nichts');
    check(theme_editor_preview_values() === null, 'Ohne Token gilt der Entwurf nicht');

    // Hosts, CSS, Ziele und erlaubte Elemente
    if (isset($config['advanced']['sections']['tracking_csp_hosts'])) {
        $hosts = static fn(string $value): array => theme_editor_validate_value('textarea', $value, $config['advanced']['sections']['tracking_csp_hosts']);
        check($hosts("https://Matomo.example.de\nhttps://*.example.org")['value'] === "https://matomo.example.de\nhttps://*.example.org", 'Gültige Hosts');
        foreach (["'unsafe-inline'", 'http://example.org', 'https://example.org/pfad', 'https://a.de; script-src *'] as $host) {
            check($hosts($host)['error'] !== '', 'Ungültiger Host: ' . $host);
        }
    }
    check(theme_editor_validate_value('textarea', '<style>a{}</style>', $config['advanced']['sections']['custom_css'])['value'] === 'a{}', 'CSS ohne style-Element');
    $link = static fn(string $value): string => theme_editor_validate_value('url', $value, ['label' => 'Ziel'])['error'];
    foreach (['/#faq', '#faq', '/blog', 'https://example.org/a?b=1', 'mailto:a@example.org', ''] as $url) {
        check($link($url) === '', 'Gültiges Ziel: ' . $url);
    }
    foreach (['javascript:alert(1)', 'data:text/html,x', '//example.org'] as $url) {
        check($link($url) !== '', 'Ungültiges Ziel: ' . $url);
    }
    check(theme_editor_validate_value('text', 'A <span class="hl" onclick="x()">B</span><script>1</script>', ['allow_tags' => '<span>'])['value'] === 'A <span class="hl">B</span>1', 'Erlaubte Elemente behalten nur die Klasse');

    // Reihenfolge: ausgeblendet hinter dem Trenner, Unbekanntes entfällt, neue Einträge erscheinen
    if (isset($config['home']['sections']['section_order'])) {
        $ids = array_values(array_diff(array_map('strval', array_keys($config['home']['sections']['section_order']['options'])), ['hidden']));
        $last = end($ids);
        $GLOBALS['stored'] = ['home' => ['section_order' => $last . ' unbekannt ' . $last . ' hidden ' . $ids[0]]];
        $order = theme_editor_order('home', 'section_order');
        check($order[0] === $last && !in_array($ids[0], $order, true) && count($order) === count($ids) - 1, 'Startseite: ' . implode(' ', $order));
        foreach ($ids as $id) {
            check(str_contains($source, "theme_v4_section('" . $id . "')"), 'Abschnitt fehlt in home.php: ' . $id);
        }
    }

    // Karten und Boxen: Jeder Eintrag steht in der Vorlage, jede Vorlage kennt nur Einträge aus theme.json
    require_once ABSPATH . 'includes/cms-v4-compat.php';
    require_once ABSPATH . 'includes/cms-v4-content.php';
    $templates = preg_replace('#function theme_v4_(?:card|box)\(.*?\n    }#s', '', $source);
    foreach (['card' => 'card_order', 'box' => 'box_order'] as $helper => $key) {
        $ids = array_diff(array_map('strval', array_keys($config['posts']['sections'][$key]['options'])), ['hidden']);
        preg_match_all("/theme_v4_" . $helper . "\('([a-z]+)'\)/", $templates, $found);
        $used = array_values(array_unique($found[1]));
        check(array_diff($ids, $used) === [] && array_diff($used, $ids) === [], 'posts.' . $key . ' und Vorlage weichen ab: ' . implode(' ', array_merge(array_diff($ids, $used), array_diff($used, $ids))));
        check(substr_count($templates, 'theme_v4_' . $helper . '(null)') === 1, 'theme_v4_' . $helper . '(null) fehlt oder steht doppelt');
    }
    // Vorlagen: Jede Auswahl im Theme-Editor kennt auch das PHP, und jede hat eine eigene Gestaltung
    $templateSource = (string) file_get_contents(ABSPATH . 'includes/cms-v4-templates.php');
    $templateCss = (string) file_get_contents(ABSPATH . 'css/cms-v4.css');
    foreach ([
        ['notfound', 'layout', '.theme-v4-errorpage--', "theme_v4_template('notfound', 'layout', ["],
        ['notfound', 'posts_layout', '.theme-v4-posts--', "theme_v4_template('notfound', 'posts_layout', ["],
        ['posts', 'archive_layout', '.theme-v4-posts--', "theme_v4_template('posts', 'archive_layout', ["],
        ['syspages', 'locked_style', '.cms-access-notice--', "theme_v4_template('syspages', 'locked_style', ["],
        ['syspages', 'cookies_list', '.theme-v4-core--', "\$class('cookies_list', '', ["],
        ['syspages', 'upload_layout', '.theme-v4-core--form-', "\$class('upload_layout', 'form-', ["],
        ['syspages', 'upload_drop', '.theme-v4-core--drop-', "\$class('upload_drop', 'drop-', ["],
    ] as [$group, $key, $prefix, $call]) {
        $options = array_values(array_filter(array_map('strval', array_keys($config[$group]['sections'][$key]['options']))));
        $start = strpos($templateSource, $call);
        check($start !== false, 'Vorlage wird nicht gelesen: ' . $group . '.' . $key);
        preg_match_all("/'([a-z]+)'/", (string) strtok(substr($templateSource, $start + strlen($call)), ']'), $known);
        check(array_diff($options, $known[1]) === [] && array_diff($known[1], $options) === [], 'Auswahl und PHP weichen ab: ' . $group . '.' . $key);
        foreach (array_diff($options, ['grid']) as $option) {
            check(str_contains($templateCss, $prefix . $option), 'Vorlage ohne Gestaltung: ' . $group . '.' . $key . ' ' . $option);
        }
    }
    $GLOBALS['stored'] = ['notfound' => ['layout' => 'split'], 'syspages' => ['cookies_list' => 'cards', 'upload_layout' => '"><script>']];
    $errorPage = ['code' => 404, 'title' => '<b>', 'text' => ['a & b', ''], 'links' => [['label' => 'Start', 'url' => '/?a=1&b=2']]];
    theme_v4_frame('<main>', '</main>');
    ob_start();
    $rendered = theme_v4_error_page($errorPage);
    $errorHtml = (string) ob_get_clean();
    check($rendered && str_starts_with($errorHtml, '<main><section class="theme-v4-errorpage theme-v4-errorpage--split">') && str_ends_with($errorHtml, '</section></main>'), 'Fehlerseite steht im Rahmen der Seiten');
    check(str_contains($errorHtml, '&lt;b&gt;') && str_contains($errorHtml, 'a &amp; b') && str_contains($errorHtml, '/?a=1&amp;b=2') && !str_contains($errorHtml, '<b>'), 'Angaben der Fehlerseite werden maskiert');
    check(theme_v4_content(['id' => 1], '<div class="cms-cookie-page">x</div>') === '<div class="theme-v4-core theme-v4-core--cards"><div class="cms-cookie-page">x</div></div>', 'Cookies und Dienste erhält die Vorlage');
    check(theme_v4_content(null, '<div class="cms-upload">x</div>') === '<div class="theme-v4-core"><div class="cms-upload">x</div></div>', 'Unbekannte Vorlagen werden verworfen');
    check(theme_v4_content(['id' => 1], '<p>Text</p>') === '<p>Text</p>', 'Andere Inhalte bleiben unverändert');
    $GLOBALS['stored'] = [];
    check(!theme_v4_error_page($errorPage), 'Ohne Auswahl gilt die Gestaltung des Themes');
    foreach (['404.php' => ['theme_v4_error_page(', 'theme_v4_notfound_posts('], 'error.php' => ['theme_v4_error_page('], 'page.php' => ['theme_v4_content('], 'blog-single.php' => ['theme_v4_content('], 'functions.php' => ['theme_v4_frame(']] as $file => $calls) {
        foreach ($calls as $call) {
            check(str_contains((string) file_get_contents(ABSPATH . $file), $call), $file . ' ruft ' . $call . ') nicht auf');
        }
    }

    // Breite des Inhalts: volle Breite in der Vorgabe, schmalere Textspalte als Auswahl
    $themeCss = (string) file_get_contents(ABSPATH . 'style.css');
    check(($config['layout']['sections']['page_width']['default'] ?? null) === '' && isset($config['layout']['sections']['page_width']['options']['text']), 'layout.page_width fehlt');
    check(str_contains($themeCss, 'var(--tv4-page-width, ') && preg_match('/--tv4-text-width: [^;]+;/', $themeCss) === 1, 'style.css folgt layout.page_width nicht');

    // Karten innerhalb eines Abschnitts der Startseite: zwei Reihenfolgen gleichzeitig, Ausgeblendetes fehlt
    $GLOBALS['stored'] = ['posts' => ['card_order' => 'excerpt title hidden ' . implode(' ', array_diff(array_keys($config['posts']['sections']['card_order']['options']), ['excerpt', 'title', 'hidden']))]];
    ob_start();
    theme_v4_section('test');
    foreach (['A', 'B'] as $card) {
        foreach (['title', 'excerpt', 'meta', 'terms'] as $id) {
            theme_v4_card($id);
            echo $card, $id, ' ';
        }
        theme_v4_card(null);
    }
    theme_v4_section(null);
    $cards = trim((string) ob_get_clean());
    $known = array_map('strval', array_keys($config['posts']['sections']['card_order']['options']));
    $rest = static fn(string $card): string => implode('', array_map(static fn(string $id): string => ' ' . $card . $id, array_diff(['meta', 'terms'], $known)));
    check($cards === 'Aexcerpt Atitle' . $rest('A') . ' Bexcerpt Btitle' . $rest('B'), 'Reihenfolge in den Karten: ' . $cards);
    $GLOBALS['stored'] = ['posts' => ['share_targets' => 'x mail hidden linkedin', 'card_ratio' => '4-3']];
    check(array_column(theme_v4_share_links('A & B', 'https://example.org/a?b=1'), 'id') === ['x', 'mail', ...array_diff(theme_editor_order('posts', 'share_targets'), ['x', 'mail'])], 'Ziele zum Teilen in der gewählten Reihenfolge');
    check(str_contains(theme_v4_share_links('A & B', 'https://example.org/a?b=1')[0]['url'], 'text=A%20%26%20B&url=https%3A%2F%2Fexample.org%2Fa%3Fb%3D1'), 'Titel und Adresse werden beim Teilen maskiert');
    check(str_contains(theme_editor_card_css('.y'), 'aspect-ratio:4/3'), 'Bildformat erreicht das CSS');

    // Inhaltsstile: ohne Anpassung keine Ausgabe
    $GLOBALS['stored'] = [];
    check(theme_editor_content_css('.x') . theme_editor_card_css('.y') === '', 'Ohne Anpassung kein zusätzliches CSS');
    $GLOBALS['stored'] = ['content' => ['link_color' => '#123456', 'table_striped' => '1', 'quote_color' => 'red;}']];
    check(str_contains(theme_editor_content_css('.x'), 'color:#123456') && !str_contains(theme_editor_content_css('.x'), 'red'), 'Nur gültige Farben erreichen das CSS');

    echo 'OK: ' . count($all) . " Einstellungen, Speichern, Sprachen, Code-Schutz, Export/Import, Verlauf und Vorschau\n";
}
