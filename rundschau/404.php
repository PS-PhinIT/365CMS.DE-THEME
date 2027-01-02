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

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

if (!headers_sent()) {
    http_response_code(404);
}

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('latest_heading', 'Neueste Meldungen', 'Latest news');
$errorPage = [
    'code' => 404,
    'eyebrow' => theme_v4_copy('notfound_eyebrow', 'Fehler 404', 'Error 404'),
    'title' => theme_v4_copy('notfound_title', 'Diese Meldung gibt es nicht (mehr).', 'This story does not exist (any more).'),
    'text' => [theme_v4_copy('notfound_text', 'Der Link ist veraltet oder die Seite wurde verschoben. Suchen Sie nach einem Stichwort oder lesen Sie die neuesten Nachrichten.', 'The link is outdated or the page has been moved. Search for a keyword or read the latest news.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<header class="rs-pagehead rs-pagehead--error">
    <div class="rs-container rs-pagehead__narrow">
        <p class="rs-pagehead__kicker"><?php echo theme_v4_e($errorPage['eyebrow']); ?></p>
        <h1 class="rs-pagehead__title"><?php echo theme_v4_e($errorPage['title']); ?></h1>
        <p class="rs-pagehead__text"><?php echo theme_v4_e($errorPage['text'][0]); ?></p>
        <?php rundschau_search_form('rs-search-404', '', 'rs-searchform--large'); ?>
    </div>
</header>

<div class="rs-container rs-layout rs-layout--narrow">
    <div class="rs-layout__main">
        <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
        <p class="rs-center"><a class="rs-button" href="<?php echo rundschau_e(rundschau_url('/')); ?>"><?php echo theme_v4_e($errorPage['links'][0]['label']); ?></a></p>
    </div>
</div>
