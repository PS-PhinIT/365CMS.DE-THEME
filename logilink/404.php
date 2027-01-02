<?php
/**
 * LogiLink Theme – 404 Template
 *
 * @package LogiLink_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$llLocale  = theme_v4_locale($contentLocale ?? null);
$homeUrl   = htmlspecialchars(theme_route_url('home'),     ENT_QUOTES, 'UTF-8');
$searchUrl = htmlspecialchars(theme_route_url('search'),   ENT_QUOTES, 'UTF-8');
// /tracking ist keine Core-Route – der Button erscheint nur, wenn es die Seite gibt.
$trackUrl  = theme_v4_link_available(theme_route_url('tracking'))
    ? htmlspecialchars(theme_route_url('tracking'), ENT_QUOTES, 'UTF-8')
    : '';

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [theme_v4_copy('notfound_text', 'Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The page you are looking for does not exist or has been moved.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...theme_v4_filter_links([['label' => theme_v4_t('Sendung verfolgen', 'Track shipment'), 'url' => theme_route_url('tracking')]]),
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>
<main id="main" class="ll-main ll-prose-wrap">
    <div class="ll-container">
        <div class="ll-card ll-error-card">
            <p class="ll-error-code" aria-hidden="true">404</p>
            <h1><?php echo theme_v4_e($errorPage['title']); ?></h1>
            <p><?php echo theme_v4_e($errorPage['text'][0]); ?></p>
            <div class="ll-error-actions">
                <a href="<?php echo $homeUrl; ?>"  class="ll-btn ll-btn-primary"><?php echo theme_v4_e($errorPage['links'][0]['label']); ?></a>
                <a href="<?php echo $searchUrl; ?>" class="ll-btn ll-btn-ghost"><?php echo theme_v4_e(theme_v4_t('Suche öffnen', 'Open search', $llLocale)); ?></a>
                <?php if ($trackUrl !== '') : ?>
                <a href="<?php echo $trackUrl; ?>" class="ll-btn ll-btn-accent"><?php echo theme_v4_e(theme_v4_t('Sendung verfolgen', 'Track shipment')); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
    </div>
</main>
