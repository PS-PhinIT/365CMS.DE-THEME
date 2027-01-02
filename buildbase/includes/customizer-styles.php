<?php
declare(strict_types=1);

/**
 * Gestaltung der Inhalte und eigener Code aus dem Theme-Editor, in allen Public Themes identisch.
 *
 * `theme_editor_boot('.prose', '.karte__bild')` verbindet beides mit dem Theme. Ohne Anpassung entsteht keine Ausgabe; die Vorgaben stehen
 * im Stylesheet des Themes.
 *
 * @package Theme_Editor
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_editor_css_rule')) {
    /** @param array<string, string> $declarations Leere Werte entfallen. */
    function theme_editor_css_rule(string $selector, array $declarations): string
    {
        $body = '';
        foreach ($declarations as $property => $value) {
            $body .= $value !== '' ? $property . ':' . $value . ';' : '';
        }

        return $body !== '' ? $selector . '{' . $body . '}' : '';
    }
}

if (!function_exists('theme_editor_content_css')) {
    /** Links, Bilder, Zitate, Code und Tabellen im Text von Beiträgen und Seiten. `$prose` ist der Selektor des Textbereichs. */
    function theme_editor_content_css(string $prose): string
    {
        $color = static function (string $key): string {
            $value = trim((string) theme_editor_value('content', $key, ''));

            return preg_match('/^#[0-9a-f]{6}$/i', $value) === 1 ? $value : '';
        };
        $radius = static function (string $key): string {
            $value = theme_editor_value('content', $key, '');

            return is_numeric($value) ? max(0, min(40, (int) $value)) . 'px' : '';
        };
        // `:root` hebt die Regeln über das Theme und die Inhaltsstile des Cores, ohne !important.
        $root = ':root ' . $prose . ' ';
        $link = $root . 'a:not([class*="btn"],[class*="button"])';

        $css = theme_editor_css_rule($link, ['color' => $color('link_color')]);
        $css .= match ((string) theme_editor_value('content', 'link_underline', 'theme')) {
            'always' => $link . '{text-decoration:underline}',
            'hover' => $link . '{text-decoration:none}' . $link . ':is(:hover,:focus-visible){text-decoration:underline}',
            default => '',
        };
        $css .= theme_editor_css_rule($root . 'img', ['border-radius' => $radius('image_radius')]);
        $css .= theme_editor_css_rule($root . 'blockquote', ['border-color' => $color('quote_color')]);
        $css .= theme_editor_css_rule($root . 'pre', ['background' => $color('code_bg'), 'color' => $color('code_text'), 'border-radius' => $radius('code_radius')]);
        $css .= theme_editor_css_rule($root . 'pre code', ['color' => $color('code_text') !== '' ? 'inherit' : '']);
        $css .= theme_editor_css_rule($root . 'table th', ['background' => $color('table_head_bg'), 'color' => $color('table_head_text')]);
        if (filter_var(theme_editor_value('content', 'table_striped', false), FILTER_VALIDATE_BOOLEAN)) {
            $css .= $root . 'table tbody tr:nth-child(even) td{background-color:color-mix(in srgb,currentColor 5%,transparent)}';
        }

        return $css;
    }
}

if (!function_exists('theme_editor_card_css')) {
    /** Bildformat der Beitragskarten. `$media` ist der Selektor des Rahmens um das Bild, mehrere mit Komma getrennt. Steht das Bild neben dem Text, setzt das Theme `--theme-v4-card-media-align: flex-start`. */
    function theme_editor_card_css(string $media): string
    {
        $ratio = ['16-9' => '16/9', '3-2' => '3/2', '4-3' => '4/3', '1-1' => '1/1'][(string) theme_editor_value('posts', 'card_ratio', 'theme')] ?? '';

        return $ratio === '' ? '' : ':root :is(' . $media . '){flex-grow:0;flex-shrink:0;align-self:var(--theme-v4-card-media-align,auto);height:auto;min-height:0;max-height:none;aspect-ratio:' . $ratio . '}'
            . ':root :is(' . $media . ') img{width:100%;height:100%;min-height:0;aspect-ratio:' . $ratio . ';object-fit:cover}';
    }
}

if (!function_exists('theme_editor_code')) {
    /** Zusatzcode aus dem Theme-Editor; `<script>` und `<style>` bekommen die CSP-Nonce. */
    function theme_editor_code(string $key): string
    {
        $code = trim((string) theme_editor_value('advanced', $key, ''));
        $nonce = $code !== '' && function_exists('theme_csp_nonce_attr') ? trim(theme_csp_nonce_attr()) : '';

        return $nonce === '' ? $code : (string) preg_replace_callback(
            '/<(script|style)\b([^>]*)>/i',
            static fn(array $match): string => preg_match('/\snonce\s*=/i', $match[2]) === 1 ? $match[0] : '<' . $match[1] . ' ' . $nonce . $match[2] . '>',
            $code
        );
    }
}

if (!function_exists('theme_editor_allow_hosts')) {
    /** Gibt die im Editor eingetragenen HTTPS-Adressen in der Content-Security-Policy frei. */
    function theme_editor_allow_hosts(): void
    {
        $hosts = theme_editor_tracking_hosts((string) theme_editor_value('advanced', 'tracking_csp_hosts', ''));
        if ($hosts === [] || !method_exists('\\CMS\\Security', 'allowCspSources')) {
            return;
        }

        try {
            \CMS\Security::instance()->allowCspSources(['script-src' => $hosts, 'connect-src' => $hosts, 'img-src' => $hosts]);
        } catch (\Throwable) {
            // Ohne Freigabe blockiert der Browser die fremden Adressen, die Seite selbst bleibt benutzbar.
        }
    }
}

if (!function_exists('theme_editor_boot')) {
    /** Verbindet Inhaltsstile, Vorschau und, wenn das Theme die Felder hat, eigenen Code mit den Hooks des Cores. */
    function theme_editor_boot(string $prose, string $cardMedia = '.theme-v4-card-image'): void
    {
        if (theme_v4_is_member_area()) {
            return;
        }

        \CMS\Hooks::addAction('cms_before_route', 'theme_editor_preview_send_headers', 1);
        \CMS\Hooks::addAction('head', static function () use ($prose, $cardMedia): void {
            $css = theme_editor_content_css($prose) . theme_editor_card_css($cardMedia)
                . (theme_editor_value('layout', 'page_width', '') === 'text' ? ':root{--tv4-page-width:var(--tv4-text-width)}' : '');
            if ($css !== '') {
                echo '<style id="theme-editor-content"' . theme_csp_nonce_attr() . '>' . $css . '</style>' . "\n";
            }
        }, 17);

        if (theme_editor_field('advanced', 'tracking_csp_hosts') !== []) {
            \CMS\Hooks::addAction('cms_csp_prepare', 'theme_editor_allow_hosts');
            foreach (['head' => 'custom_head_code', 'body_end' => 'custom_footer_code'] as $hook => $key) {
                \CMS\Hooks::addAction($hook, static function () use ($key): void {
                    $code = theme_editor_code($key);
                    echo $code !== '' ? $code . "\n" : ''; // Nur Administratoren können diesen Code speichern; Ausgabe bewusst unverändert.
                }, 99);
            }
        }
    }
}
