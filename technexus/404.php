<?php
/**
 * TechNexus Theme – 404 Fehlerseite
 *
 * @package TechNexus_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$tnLocale = theme_v4_locale($contentLocale ?? null);
// /it-experts kommt aus einem Plugin – der Button erscheint nur, wenn es die Route/Seite gibt.
$tnExpertsUrl = theme_v4_link_available(theme_route_url('experts')) ? theme_route_url('experts') : '';
?>

<main id="main" class="site-main error-page tn-section">
    <div class="container tn-error-layout">
        <div class="tech-card tn-error-card">
            <p class="tn-error-code" aria-hidden="true">404</p>
            <h1><?php echo tn_html_attr(theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found')); ?></h1>
            <p class="tech-card__meta">
                <?php echo tn_html_attr(theme_v4_copy('notfound_text', 'Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The page you are looking for does not exist or has been moved.')); ?>
            </p>
            <div class="tn-error-actions">
                <a href="<?php echo tn_html_attr(theme_route_url('home')); ?>" class="btn btn-primary"><?php echo tn_html_attr(theme_v4_copy('notfound_button', 'Zurück zur Startseite', 'Back to home')); ?></a>
                <a href="<?php echo tn_html_attr(theme_route_url('search')); ?>" class="btn btn-outline"><?php echo tn_html_attr(theme_v4_t('Suche öffnen', 'Open search', $tnLocale)); ?></a>
                <?php if ($tnExpertsUrl !== '') : ?>
                <a href="<?php echo tn_html_attr($tnExpertsUrl); ?>" class="btn btn-outline"><?php echo theme_v4_e(theme_v4_t('Experten suchen', 'Search experts')); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
