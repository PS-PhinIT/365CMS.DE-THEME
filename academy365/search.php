<?php
declare(strict_types=1);

/**
 * Suche
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $results (Arrays: _type, _type_label, slug, title, meta_description), $query (string).
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$safe    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$siteUrl = rtrim((string) SITE_URL, '/');
$acLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $acLocale);
$safeUrl = static fn(string $url, string $fallback = ''): string => academy365_safe_url($url, $fallback);

$results   = isset($results) && is_array($results) ? $results : [];
$query     = trim(strip_tags((string) ($query ?? '')));
$query     = function_exists('mb_substr') ? mb_substr($query, 0, 120) : substr($query, 0, 120);
$searchUrl = theme_v4_localized_url('/search');
// Suchlimit des Cores (HTTP 429): Hinweis zeigen statt „Keine Treffer“.
$notice    = theme_v4_search_notice(get_defined_vars());
?>
<main id="main" class="ac-main-content ac-page-content" role="main">
    <div class="ac-container">
        <?php if ($query !== '') : ?>
            <h1><?php echo $safe($t('Suchergebnisse für', 'Search results for')); ?> „<?php echo $safe($query); ?>“<?php if ($results !== []) : ?> (<?php echo count($results); ?>)<?php endif; ?></h1>
        <?php else : ?>
            <h1><?php echo $safe(theme_v4_copy('search_title', 'Suche', 'Search')); ?></h1>
        <?php endif; ?>
        <form role="search" method="get" action="<?php echo $safe($searchUrl); ?>" class="ac-search-form">
            <label for="cms-search-q" class="cms-visually-hidden"><?php echo $safe($t('Suchbegriff', 'Search term')); ?></label>
            <input id="cms-search-q" type="search" name="q" value="<?php echo $safe($query); ?>" placeholder="<?php echo $safe(theme_v4_copy('search_placeholder', 'Suchbegriff eingeben …', 'Enter a search term …')); ?>" class="ac-search-input" maxlength="120">
            <button type="submit" class="ac-btn ac-btn-primary"><?php echo $safe(theme_v4_copy('search_button', 'Suchen', 'Search')); ?></button>
        </form>
        <?php if ($notice !== '') : ?>
            <p class="theme-v4-notice" role="status"><?php echo $safe($notice); ?></p>
        <?php elseif ($results !== []) : ?>
        <div class="ac-courses-grid">
            <?php foreach ($results as $item) :
                $item      = is_array($item) ? (object) $item : $item;
                $itemUrl   = $safeUrl(theme_search_result_url($item), $siteUrl . '/');
                $itemTitle = theme_v4_result_title($item);
                $itemText  = theme_v4_result_excerpt($item);
                $itemMeta  = theme_v4_result_label($item);
            ?>
                <article class="ac-card">
                    <?php if ($itemMeta !== '') : ?>
                        <p class="ac-muted"><?php echo $safe($itemMeta); ?></p>
                    <?php endif; ?>
                    <h2 class="ac-card-title"><a href="<?php echo $safe($itemUrl); ?>"><?php echo $safe($itemTitle); ?></a></h2>
                    <?php if ($itemText !== '') : ?>
                        <p class="ac-card-excerpt"><?php echo $safe($itemText); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <?php elseif ($query !== '') : ?>
            <p class="ac-empty-state"><?php echo $safe(theme_v4_copy('search_empty', 'Keine Treffer. Bitte versuchen Sie einen anderen Suchbegriff.', 'No results. Please try a different search term.')); ?></p>
        <?php endif; ?>
    </div>
</main>
