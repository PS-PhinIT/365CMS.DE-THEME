<?php
/**
 * 404 – MedCare Pro Theme
 *
 * @package MedCarePro_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$safe       = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$homeUrl    = $safe(theme_route_url('home'));
$searchUrl  = $safe(theme_route_url('search'));
// „Arzt suchen“ nur, wenn die Route /aerzte existiert (Plugin oder veröffentlichte Seite).
$doctorsUrl = theme_v4_link_available(theme_route_url('doctors')) ? $safe(theme_route_url('doctors')) : '';

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [theme_v4_copy('notfound_text', 'Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The page you are looking for does not exist or has been moved.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...theme_v4_filter_links([['label' => theme_v4_t('Arzt suchen', 'Find a doctor'), 'url' => theme_route_url('doctors')]]),
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>
<main id="main" class="mc-main mc-page">
    <div class="mc-container mc-page__container">
        <div class="mc-card mc-status-card">
            <p class="mc-status-code mc-status-code--info" aria-hidden="true">404</p>
            <h1 class="mc-status-title"><?php echo theme_v4_e($errorPage['title']); ?></h1>
            <p class="mc-status-text"><?php echo theme_v4_e($errorPage['text'][0]); ?></p>
            <div class="mc-status-actions">
                <a href="<?php echo $homeUrl; ?>" class="mc-btn mc-btn-primary"><?php echo theme_v4_e($errorPage['links'][0]['label']); ?></a>
                <?php if ($doctorsUrl !== '') : ?>
                <a href="<?php echo $doctorsUrl; ?>" class="mc-btn mc-btn-outline"><?php echo theme_v4_e(theme_v4_t('Arzt suchen', 'Find a doctor')); ?></a>
                <?php else : ?>
                <a href="<?php echo $searchUrl; ?>" class="mc-btn mc-btn-outline"><?php echo theme_v4_e(theme_v4_t('Suche öffnen', 'Open search')); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
    </div>
</main>
