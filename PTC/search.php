<?php
/**
 * PTC Theme – Suchergebnisse
 *
 * Erhält:
 *   $results - Array von Suchergebnissen (Seiten-Objekte)
 *   $query   - Suchbegriff (string)
 *
 * @package PTC_Theme
 * @var array  $results
 * @var string $query
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$results  = isset($results) && is_array($results) ? $results : [];
$query    = is_string($query ?? null) ? trim(strip_tags($query)) : '';
$siteUrl  = ptc_site_url();
$count    = count($results);
// Suchlimit des Cores (HTTP 429): Hinweis zeigen statt „0 Ergebnisse“.
$notice   = theme_v4_search_notice(get_defined_vars());
?>

<!-- Page Hero -->
<section class="ptc-page-hero">
    <div class="ptc-container">
        <p class="ptc-hero-overline"><?php echo theme_v4_e(theme_v4_t('Suche', 'Search')); ?></p>
        <?php if ($query !== ''): ?>
            <h1><?php echo theme_v4_e(theme_v4_t('Ergebnisse für', 'Results for')); ?> „<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>"</h1>
            <?php if ($notice === '') : ?><p><?php echo theme_v4_e($count . ' ' . ($count === 1 ? theme_v4_t('Ergebnis gefunden', 'result found') : theme_v4_t('Ergebnisse gefunden', 'results found'))); ?></p><?php endif; ?>
        <?php else: ?>
            <h1><?php echo theme_v4_e(theme_v4_copy('search_title', 'Suche', 'Search')); ?></h1>
        <?php endif; ?>
    </div>
</section>

<section class="ptc-page-content">
    <div class="ptc-container ptc-search-wrap">

        <!-- Suchformular -->
        <form class="ptc-search-form" action="<?php echo theme_v4_e(theme_v4_localized_url('/search')); ?>" method="GET" role="search">
            <input class="ptc-form-control ptc-search-input"
                   type="search"
                   name="q"
                   placeholder="<?php echo theme_v4_e(theme_v4_copy('search_placeholder', 'Suche nach Seiten, Themen…', 'Search pages, topics…')); ?>"
                   value="<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>"
                   aria-label="<?php echo theme_v4_e(theme_v4_t('Suchbegriff', 'Search term')); ?>">
            <button type="submit" class="btn-ptc btn-ptc-primary"><?php echo theme_v4_e(theme_v4_copy('search_button', 'Suchen', 'Search')); ?></button>
        </form>

        <!-- Ergebnisse -->
        <?php if ($notice !== ''): ?>
            <p class="theme-v4-notice" role="status"><?php echo theme_v4_e($notice); ?></p>
        <?php elseif ($count > 0): ?>
            <div class="ptc-search-results">
                <?php foreach ($results as $result):
                    $resultTitle = theme_v4_result_title($result);
                    $resultType  = (string) (is_array($result) ? ($result['_type'] ?? 'page') : ($result->_type ?? 'page'));
                    $resultLabel = theme_v4_result_label($result); // Bezeichnung des Cores bzw. des Plugins
                    $resultUrl   = htmlspecialchars(theme_search_result_url($result), ENT_QUOTES, 'UTF-8');
                    $excerpt     = theme_v4_result_excerpt($result, 200); // Klartext, nie rohes Editor.js-JSON
                ?>
                    <article class="ptc-search-item">
                        <h2 class="ptc-search-title">
                            <a href="<?php echo $resultUrl; ?>">
                                <?php echo htmlspecialchars($resultTitle, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                            <?php if ($resultLabel !== ''): ?>
                            <span class="ptc-search-badge ptc-search-badge--<?php echo htmlspecialchars($resultType, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($resultLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            <?php endif; ?>
                        </h2>
                        <?php if ($excerpt !== ''): ?>
                            <p class="ptc-search-excerpt"><?php echo htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                        <p class="ptc-search-url">
                            <a href="<?php echo $resultUrl; ?>"><?php echo $resultUrl; ?></a>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="ptc-empty-state">
                <p class="ptc-empty-icon" aria-hidden="true">🔍</p>
                <?php if ($query !== ''): ?>
                    <p><strong><?php echo theme_v4_e(theme_v4_t('Keine Ergebnisse für', 'No results for')); ?> „<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>"<?php echo theme_v4_t(' gefunden.', '.'); ?></strong></p>
                    <p class="ptc-text-muted"><?php echo theme_v4_e(theme_v4_copy('search_empty', 'Versuche andere Suchbegriffe oder weniger Wörter.', 'Try different or fewer search terms.')); ?></p>
                <?php else: ?>
                    <p><strong><?php echo theme_v4_e(theme_v4_copy('search_intro', 'Gib einen Suchbegriff ein, um loszulegen.', 'Enter a search term to get started.')); ?></strong></p>
                <?php endif; ?>
                <a href="<?php echo htmlspecialchars($siteUrl, ENT_QUOTES, 'UTF-8'); ?>/"
                   class="btn-ptc btn-ptc-ghost ptc-section-cta--spaced">
                    ← <?php echo theme_v4_e(theme_v4_t('Zur Startseite', 'Back to home')); ?>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
