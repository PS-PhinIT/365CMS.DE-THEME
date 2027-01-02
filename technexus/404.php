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

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$tnLocale = theme_v4_locale($contentLocale ?? null);
// /it-experts kommt aus einem Plugin – der Button erscheint nur, wenn es die Route/Seite gibt.
$tnExpertsUrl = theme_v4_link_available(theme_route_url('experts')) ? theme_route_url('experts') : '';

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [theme_v4_copy('notfound_text', 'Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The page you are looking for does not exist or has been moved.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zurück zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...theme_v4_filter_links([['label' => theme_v4_t('Experten suchen', 'Search experts'), 'url' => theme_route_url('experts')]]),
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<main id="main" class="site-main error-page tn-section">
    <div class="container container--narrow">
        <div class="tech-card tn-error-card">
            <p class="tn-error-code" aria-hidden="true">404</p>
            <h1><?php echo tn_html_attr($errorPage['title']); ?></h1>
            <p class="tech-card__meta">
                <?php echo tn_html_attr($errorPage['text'][0]); ?>
            </p>
            <div class="tn-error-actions">
                <a href="<?php echo tn_html_attr(theme_route_url('home')); ?>" class="btn btn-primary"><?php echo tn_html_attr($errorPage['links'][0]['label']); ?></a>
                <a href="<?php echo tn_html_attr(theme_route_url('search')); ?>" class="btn btn-outline"><?php echo tn_html_attr(theme_v4_t('Suche öffnen', 'Open search', $tnLocale)); ?></a>
                <?php if ($tnExpertsUrl !== '') : ?>
                <a href="<?php echo tn_html_attr($tnExpertsUrl); ?>" class="btn btn-outline"><?php echo theme_v4_e(theme_v4_t('Experten suchen', 'Search experts')); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
    </div>
</main>
