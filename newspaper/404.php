<?php
/**
 * CMS Newspaper Theme – 404 Error Page
 *
 * @package CmsNewspaper_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

http_response_code(404);

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'eyebrow' => theme_v4_copy('notfound_eyebrow', 'Fehler 404', 'Error 404'),
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [
        theme_v4_copy('notfound_heading', 'Diese Ausgabe steht nicht im Archiv.', 'This issue is not in the archive.'),
        theme_v4_copy('notfound_text', 'Die angeforderte Seite existiert nicht oder wurde verschoben.', 'The requested page does not exist or has been moved.'),
        theme_v4_copy('notfound_hint', 'Möglicherweise wurde der Artikel umbenannt, archiviert oder es liegt ein Tippfehler in der URL vor. Nutzen Sie die Themen-Schnellnavigation oder kehren Sie zur Startseite zurück.', 'The article may have been renamed or archived, or the URL contains a typo. Use the topic navigation or return to the home page.'),
    ],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<section class="news-page-hero" aria-label="<?php echo theme_v4_e(theme_v4_t('Fehler 404', 'Error 404')); ?>">
    <div class="news-container">
        <span class="news-kicker"><?php echo theme_v4_e($errorPage['eyebrow']); ?></span>
        <h1><?php echo theme_v4_e($errorPage['title']); ?></h1>
        <p><?php echo theme_v4_e($errorPage['text'][1]); ?></p>
    </div>
</section>

<div class="news-page-content">
    <div class="news-container">
        <div class="news-error-wrap">
            <div class="news-error-code" aria-hidden="true">404</div>
            <h2 class="news-error-title"><?php echo theme_v4_e($errorPage['text'][0]); ?></h2>
            <p class="news-error-text">
                <?php echo theme_v4_e($errorPage['text'][2]); ?>
            </p>
            <div class="news-error-actions">
                <a href="<?php echo $safe(news_href('/')); ?>" class="news-btn news-btn-primary"><?php echo theme_v4_e($errorPage['links'][0]['label']); ?></a>
                <a href="<?php echo $safe(theme_route_url('search')); ?>" class="news-btn news-btn-ghost"><?php echo theme_v4_e(theme_v4_t('Artikel suchen', 'Search articles')); ?></a>
            </div>
        </div>
        <div class="news-measure"><?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?></div>
    </div>
</div>
