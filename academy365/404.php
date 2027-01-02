<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

http_response_code(404);
$siteUrl = rtrim(academy365_safe_url((string) SITE_URL, '/'), '/');
$siteUrl = $siteUrl !== '' ? $siteUrl : '/';
$safe = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$acLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $acLocale);
$notFoundCta     = theme_v4_copy('notfound_courses', 'Kurse entdecken', 'Explore courses');

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [theme_v4_copy('notfound_text', 'Diese Seite existiert leider nicht. Entdecke stattdessen unsere Kurse!', 'This page does not exist. Explore our courses instead!')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...theme_v4_filter_links([['label' => $notFoundCta, 'url' => $siteUrl . '/courses']]),
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>
<main id="main" class="ac-main-content ac-page-content" role="main">
    <div class="ac-container">
    <div class="ac-error-page">
        <div class="ac-error-code" aria-hidden="true">404</div>
        <span class="ac-error-emoji" aria-hidden="true">🎓</span>
        <h1><?php echo $safe($errorPage['title']); ?></h1>
        <p class="ac-muted"><?php echo $safe($errorPage['text'][0]); ?></p>
        <div class="ac-error-actions">
            <?php if (theme_v4_link_available($siteUrl . '/courses')) : ?>
            <a href="<?php echo $safe(academy365_safe_url($siteUrl . '/courses', $siteUrl)); ?>" class="ac-btn ac-btn-primary"><?php echo $safe($notFoundCta); ?></a>
            <?php endif; ?>
            <a href="<?php echo $safe(academy365_safe_url(theme_route_url('search'), $siteUrl)); ?>" class="ac-btn ac-btn-ghost"><?php echo $safe($t('Suche öffnen', 'Open search')); ?></a>
            <a href="<?php echo $safe($siteUrl); ?>" class="ac-btn ac-btn-ghost"><?php echo $safe($errorPage['links'][0]['label']); ?></a>
        </div>
    </div>
    <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
    </div>
</main>
