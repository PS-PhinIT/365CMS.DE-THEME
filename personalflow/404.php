<?php
/**
 * PersonalFlow Theme – 404 Template
 *
 * @package PersonalFlow_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$safe     = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$pfLocale = theme_v4_locale($contentLocale ?? null);
// /jobs ist keine Core-Route – „Offene Stellen“ erscheint nur, wenn es die Seite gibt.
$pfJobsUrl = theme_v4_link_available(theme_route_url('jobs')) ? theme_route_url('jobs') : '';

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [theme_v4_copy('notfound_text', 'Diese Seite oder dieses Profil existiert nicht (mehr) oder wurde an einen anderen Pfad verschoben.', 'This page or profile no longer exists or has been moved.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...theme_v4_filter_links([['label' => theme_v4_t('Offene Stellen', 'Open positions'), 'url' => theme_route_url('jobs')]]),
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>
<main id="main" class="pf-main pf-page-shell">
    <div class="pf-container">
        <div class="pf-error-card">
            <p class="pf-error-code" aria-hidden="true">404</p>
            <h1><?php echo $safe($errorPage['title']); ?></h1>
            <p><?php echo $safe($errorPage['text'][0]); ?></p>
            <div class="pf-error-actions">
                <a href="<?php echo $safe(theme_route_url('home')); ?>" class="pf-btn pf-btn-primary"><?php echo $safe($errorPage['links'][0]['label']); ?></a>
                <a href="<?php echo $safe(theme_route_url('search')); ?>" class="pf-btn pf-btn-ghost"><?php echo $safe(theme_v4_t('Suche öffnen', 'Open search', $pfLocale)); ?></a>
                <?php if ($pfJobsUrl !== '') : ?>
                <a href="<?php echo $safe($pfJobsUrl); ?>" class="pf-btn pf-btn-ghost"><?php echo theme_v4_e(theme_v4_t('Offene Stellen', 'Open positions')); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <div class="pf-prose-wrap"><?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?></div>
    </div>
</main>
