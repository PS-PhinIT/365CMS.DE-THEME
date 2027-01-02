<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$safe     = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$siteUrl  = rtrim(buildbase_safe_url((string) SITE_URL, '/'), '/');
$siteUrl  = $siteUrl !== '' ? $siteUrl : '/';
$bbLocale = theme_v4_locale($contentLocale ?? null);

// Standard-CTAs nur zu vorhandenen Zielen (Seite „handwerker“ ist optional, Suche ist eine Core-Route).
$bbNotFoundLinks = theme_v4_filter_links([
    ['label' => theme_v4_t('Handwerker finden', 'Find craftspeople', $bbLocale), 'url' => rtrim($siteUrl, '/') . '/handwerker'],
    ['label' => theme_v4_t('Suche öffnen', 'Open search', $bbLocale), 'url' => theme_v4_localized_url('/search')],
]);

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [theme_v4_copy('notfound_text', 'Die gesuchte Seite existiert nicht oder wurde verschoben.', 'The requested page does not exist or has been moved.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...$bbNotFoundLinks,
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>
<main id="main" class="bb-main bb-page-section" role="main">
    <div class="bb-container bb-container--narrow">
    <div class="bb-card bb-error-card">
        <p class="bb-error-code" aria-hidden="true">404</p>
        <h1 class="bb-error-title"><?php echo $safe($errorPage['title']); ?></h1>
        <p class="bb-error-text"><?php echo $safe($errorPage['text'][0]); ?></p>
        <div class="bb-error-actions">
            <a href="<?php echo $safe($siteUrl); ?>" class="bb-btn bb-btn-primary"><?php echo $safe($errorPage['links'][0]['label']); ?></a>
            <?php foreach ($bbNotFoundLinks as $bbLink) : ?>
            <a href="<?php echo $safe(buildbase_safe_url($bbLink['url'], $siteUrl)); ?>" class="bb-btn bb-btn-outline"><?php echo $safe($bbLink['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
    </div>
</main>
