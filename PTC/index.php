<?php
/**
 * PTC Theme – Index / Fallback
 *
 * @package PTC_Theme
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

// Fallback für Blog-/Kategorie-/Schlagwort-Archive: Der Core übergibt dann $posts.
// `/autoren` und `/sitemap` rendert der Core ohne eigene Daten; blog.php gibt dafür Autorenliste und Seitenübersicht aus.
if ((isset($posts) && is_array($posts)) || theme_v4_listing(get_defined_vars())['kind'] !== '') {
    require __DIR__ . '/blog.php';
    return;
}
?>

<section class="ptc-page-hero">
    <div class="ptc-container">
        <h1><?php echo theme_v4_e(theme_v4_t('Seite nicht gefunden', 'Page not found')); ?></h1>
        <p><?php echo theme_v4_e(theme_v4_t('Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The page you are looking for does not exist or has been moved.')); ?></p>
    </div>
</section>

<div class="ptc-page-content">
    <div class="ptc-container ptc-center-block">
        <p class="ptc-text-muted"><?php echo theme_v4_e(theme_v4_t('Bitte nutzen Sie die Navigation oder kehren Sie zur Startseite zurück.', 'Please use the navigation or return to the home page.')); ?></p>
        <a href="<?php echo htmlspecialchars(ptc_href('/'), ENT_QUOTES, 'UTF-8'); ?>" class="btn-ptc btn-ptc-primary"><?php echo theme_v4_e(theme_v4_t('Zur Startseite', 'Back to home')); ?></a>
    </div>
</div>
