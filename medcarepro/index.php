<?php
/**
 * Fallback-Listing – MedCare Pro Theme
 *
 * @package MedCarePro_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


// Archive, Autorenseiten und Übersichten nutzen die Liste aus blog.php (Karten mit Bild, Blättern, Kategorie).
if ((isset($posts) && is_array($posts)) || theme_v4_listing(get_defined_vars())['kind'] !== '') {
    require __DIR__ . '/blog.php';
    return;
}

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<main id="main" class="mc-main mc-page" role="main">
    <div class="mc-container mc-page__container">
        <h1 class="mc-page__title"><?php echo $safe(theme_v4_t('Seite nicht gefunden', 'Page not found')); ?></h1>
        <p class="mc-page__empty"><?php echo $safe(theme_v4_t('Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The page you are looking for does not exist or has been moved.')); ?></p>
        <p><a href="<?php echo $safe(theme_route_url('home')); ?>" class="mc-btn mc-btn-primary"><?php echo $safe(theme_v4_t('Zur Startseite', 'Back to home')); ?></a></p>
    </div>
</main>
