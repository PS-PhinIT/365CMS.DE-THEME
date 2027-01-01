<?php
/**
 * CMS Newspaper Theme – Index / Fallback Listing
 *
 * Lightweight fallback view for routes that have no dedicated template.
 *
 * @package CmsNewspaper_Theme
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

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<section class="news-page-hero" aria-label="<?php echo theme_v4_e(theme_v4_t('Übersicht', 'Overview')); ?>">
    <div class="news-container">
        <span class="news-kicker"><?php echo theme_v4_e(theme_v4_t('Übersicht', 'Overview')); ?></span>
        <h1><?php echo theme_v4_e(theme_v4_t('Aktuelle Beiträge', 'Latest posts')); ?></h1>
        <p><?php echo theme_v4_e(theme_v4_t('Eine Übersicht aller verfügbaren Artikel und Ressourcen. Nutzen Sie die Navigation oder kehren Sie zur Startseite zurück.', 'An overview of all available articles and resources. Use the navigation or return to the home page.')); ?></p>
    </div>
</section>

<div class="news-page-content">
    <div class="news-container">
        <div class="news-prose">
            <p><?php echo theme_v4_e(theme_v4_t('Es wurden keine spezifischen Inhalte zu diesem Pfad gefunden. Beginnen Sie auf der Startseite oder verwenden Sie die Themen-Schnellnavigation, um zu einem bekannten Ressort zu wechseln.', 'No specific content was found for this path. Start on the home page or use the topic navigation to get to the sections.')); ?></p>
        </div>

        <div class="news-actions-row">
            <a href="<?php echo $safe(news_href('/')); ?>" class="news-btn news-btn-primary"><?php echo theme_v4_e(theme_v4_t('Zur Startseite', 'Back to home')); ?></a>
            <a href="<?php echo $safe(theme_route_url('archive')); ?>" class="news-btn news-btn-ghost"><?php echo theme_v4_e(theme_v4_t('Alle Beiträge', 'All posts')); ?></a>
        </div>
    </div>
</div>
