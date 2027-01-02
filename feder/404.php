<?php
declare(strict_types=1);

/**
 * Feder – Seite nicht gefunden (404)
 *
 * @package Feder_Theme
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
$suggestTitle = theme_v4_copy('notfound_latest', 'Zuletzt erschienen', 'Recently published');
$errorPage = [
    'code' => 404,
    'eyebrow' => theme_v4_copy('notfound_eyebrow', 'Seite nicht gefunden', 'Page not found'),
    'title' => theme_v4_copy('notfound_title', 'Diese Seite ist wohl zwischen den Zeilen verloren gegangen.', 'This page seems to have gone missing between the lines.'),
    'text' => [theme_v4_copy('notfound_text', 'Vielleicht wurde der Text verschoben oder die Adresse hat sich geändert. Die Suche oder einer der neuesten Beiträge helfen weiter.', 'The text may have been moved or the address has changed. The search or one of the latest posts may help.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<section class="fdr-notfound fdr-measure" aria-labelledby="fdr-notfound-title">
    <p class="fdr-notfound__code" aria-hidden="true">404</p>
    <p class="fdr-kicker"><?php echo feder_e($errorPage['eyebrow']); ?></p>
    <h1 class="fdr-archive-head__title" id="fdr-notfound-title"><?php echo feder_e($errorPage['title']); ?></h1>
    <p class="fdr-archive-head__text"><?php echo feder_e($errorPage['text'][0]); ?></p>
    <?php feder_search_form('fdr-search-404', '', 'fdr-searchform--large'); ?>

    <p><a class="fdr-button" href="<?php echo feder_e(feder_url('/')); ?>"><?php echo feder_e($errorPage['links'][0]['label']); ?></a></p>
    <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
</section>
