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
        <p class="ptc-hero-overline">Suche</p>
        <?php if ($query !== ''): ?>
            <h1>Ergebnisse für „<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>"</h1>
            <?php if ($notice === '') : ?><p><?php echo $count; ?> Ergebnis<?php echo $count !== 1 ? 'se' : ''; ?> gefunden</p><?php endif; ?>
        <?php else: ?>
            <h1>Suche</h1>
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
                   placeholder="Suche nach Seiten, Themen…"
                   value="<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>"
                   aria-label="Suchbegriff">
            <button type="submit" class="btn-ptc btn-ptc-primary">Suchen</button>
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
                    <p><strong>Keine Ergebnisse für „<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>" gefunden.</strong></p>
                    <p class="ptc-text-muted">Versuche andere Suchbegriffe oder weniger Wörter.</p>
                <?php else: ?>
                    <p><strong>Gib einen Suchbegriff ein, um loszulegen.</strong></p>
                <?php endif; ?>
                <a href="<?php echo htmlspecialchars($siteUrl, ENT_QUOTES, 'UTF-8'); ?>/"
                   class="btn-ptc btn-ptc-ghost ptc-section-cta--spaced">
                    ← Zur Startseite
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
