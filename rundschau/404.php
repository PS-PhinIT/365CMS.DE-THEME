<?php
declare(strict_types=1);

/**
 * Rundschau – Seite nicht gefunden (404)
 *
 * @package Rundschau_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

if (!headers_sent()) {
    http_response_code(404);
}

$latest = rundschau_get_posts(['limit' => 4, 'with_content' => true]);
?>

<header class="rs-pagehead rs-pagehead--error">
    <div class="rs-container">
        <p class="rs-pagehead__kicker"><?php echo theme_v4_e(theme_v4_copy('notfound_eyebrow', 'Fehler 404', 'Error 404')); ?></p>
        <h1 class="rs-pagehead__title"><?php echo theme_v4_e(theme_v4_copy('notfound_title', 'Diese Meldung gibt es nicht (mehr).', 'This story does not exist (any more).')); ?></h1>
        <p class="rs-pagehead__text"><?php echo theme_v4_e(theme_v4_copy('notfound_text', 'Der Link ist veraltet oder die Seite wurde verschoben. Suchen Sie nach einem Stichwort oder lesen Sie die neuesten Nachrichten.', 'The link is outdated or the page has been moved. Search for a keyword or read the latest news.')); ?></p>
        <?php rundschau_search_form('rs-search-404', '', 'rs-searchform--large'); ?>
    </div>
</header>

<div class="rs-container">
    <?php if ($latest !== []) : ?>
        <h2 class="rs-section-title"><span><?php echo theme_v4_e(theme_v4_copy('latest_heading', 'Neueste Meldungen', 'Latest news')); ?></span></h2>
        <div class="rs-grid rs-grid--4">
            <?php foreach ($latest as $item) : ?>
                <?php rundschau_teaser($item, 'card', 'h3'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <p class="rs-center"><a class="rs-button" href="<?php echo rundschau_e(rundschau_url('/')); ?>"><?php echo theme_v4_e(theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home')); ?></a></p>
</div>
