<?php
declare(strict_types=1);

/**
 * Kompass – Seite nicht gefunden (404)
 *
 * @package Kompass_Theme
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

$quickLinks = kompass_quick_links();

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'eyebrow' => theme_v4_copy('notfound_eyebrow', 'Fehler 404', 'Error 404'),
    'title' => theme_v4_copy('notfound_title', 'Diese Seite wurde nicht gefunden.', 'This page was not found.'),
    'text' => [theme_v4_copy('notfound_text', 'Die Adresse ist möglicherweise veraltet oder falsch geschrieben. Nutzen Sie die Suche oder einen der Einstiege unten.', 'The address may be outdated or misspelled. Use the search or one of the links below.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ['label' => theme_v4_copy('notfound_topics', 'Alle Themen', 'All topics'), 'url' => kompass_archive_url('category')],
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<header class="kp-pagehead">
    <div class="kp-container">
    <div class="kp-notfound">
        <span class="kp-notfound__icon"><?php echo kompass_icon('compass'); ?></span>
        <p class="kp-eyebrow"><?php echo theme_v4_e($errorPage['eyebrow']); ?></p>
        <h1 class="kp-pagehead__title"><?php echo theme_v4_e($errorPage['title']); ?></h1>
        <p class="kp-pagehead__lead"><?php echo theme_v4_e($errorPage['text'][0]); ?></p>
        <?php kompass_search_form('kp-search-404', '', 'page'); ?>
        <p class="kp-notfound__actions">
            <a class="kp-button kp-button--primary" href="<?php echo kompass_e(kompass_url('/')); ?>"><?php echo kompass_icon('home'); ?><span><?php echo theme_v4_e($errorPage['links'][0]['label']); ?></span></a>
            <a class="kp-button kp-button--ghost" href="<?php echo kompass_e(kompass_archive_url('category')); ?>"><span><?php echo theme_v4_e(theme_v4_copy('notfound_topics', 'Alle Themen', 'All topics')); ?></span></a>
        </p>
    </div>
    </div>
</header>

<div class="kp-container"><div class="kp-measure"><?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?></div></div>

<?php if ($quickLinks !== []) : ?>
    <section class="kp-section" aria-labelledby="kp-404-quick">
        <div class="kp-container"><div class="kp-measure">
            <h2 class="kp-section__title" id="kp-404-quick"><?php echo theme_v4_e(theme_v4_copy('notfound_quick', 'Häufig genutzt', 'Frequently used')); ?></h2>
            <ul class="kp-quick">
                <?php foreach ($quickLinks as $link) : ?>
                    <li>
                        <a class="kp-quick__link" href="<?php echo kompass_e($link['url']); ?>">
                            <span class="kp-quick__icon"><?php echo kompass_icon($link['icon']); ?></span>
                            <span class="kp-quick__label"><?php echo kompass_e($link['label']); ?></span>
                            <?php echo kompass_icon('chevron', 'kp-icon kp-quick__chevron'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div></div>
    </section>
<?php endif; ?>

<div class="kp-section kp-section--service">
    <div class="kp-container"><div class="kp-measure">
        <?php kompass_service_box('h2'); ?>
    </div></div>
</div>
