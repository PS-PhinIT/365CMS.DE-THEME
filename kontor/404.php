<?php
declare(strict_types=1);

/**
 * Kontor – Seite nicht gefunden (404)
 *
 * @package Kontor_Theme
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

$services = array_slice(kontor_services(), 0, 6);

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'eyebrow' => theme_v4_copy('notfound_eyebrow', 'Seite nicht gefunden', 'Page not found'),
    'title' => theme_v4_copy('notfound_title', 'Diese Seite gibt es leider nicht.', 'Sorry, this page does not exist.'),
    'text' => [theme_v4_copy('notfound_text', 'Vielleicht wurde sie verschoben oder die Adresse ist nicht mehr aktuell. Nutzen Sie die Suche oder starten Sie auf der Startseite.', 'It may have been moved or the address is no longer valid. Use the search or start from the home page.')],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ['label' => kontor_text('header', 'header_cta_label', 'Beratung anfragen'), 'url' => kontor_url(kontor_text('header', 'header_cta_url', '/kontakt'))],
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<section class="kt-notfound">
    <div class="kt-container kt-notfound__inner">
        <p class="kt-notfound__code" aria-hidden="true">404</p>
        <p class="kt-eyebrow kt-eyebrow--light"><?php echo theme_v4_e($errorPage['eyebrow']); ?></p>
        <h1 class="kt-hero__title"><?php echo theme_v4_e($errorPage['title']); ?></h1>
        <p class="kt-hero__text"><?php echo theme_v4_e($errorPage['text'][0]); ?></p>
        <div class="kt-notfound__search"><?php kontor_search_form('kt-search-404'); ?></div>
        <div class="kt-hero__actions">
            <?php echo kontor_button($errorPage['links'][0]['label'], '/', 'accent', true); ?>
            <?php echo kontor_button(kontor_text('header', 'header_cta_label', 'Beratung anfragen'), kontor_text('header', 'header_cta_url', '/kontakt'), 'outline-light'); ?>
        </div>
    </div>
</section>

<div class="kt-container"><div class="kt-measure"><?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?></div></div>

<?php if ($services !== []) : ?>
    <section class="kt-section" aria-labelledby="kt-404-services">
        <div class="kt-container"><div class="kt-measure">
            <h2 class="kt-section__title" id="kt-404-services"><?php echo theme_v4_e(theme_v4_copy('notfound_services', 'Unsere Leistungen im Überblick', 'Our services at a glance')); ?></h2>
            <ul class="kt-services kt-services--compact">
                <?php foreach ($services as $service) : ?>
                    <li class="kt-service">
                        <span class="kt-service__icon"><?php echo kontor_icon($service['icon']); ?></span>
                        <h3 class="kt-service__title"><a href="<?php echo kontor_e(kontor_url($service['url'] !== '' ? $service['url'] : '/#leistungen')); ?>"><?php echo kontor_e($service['title']); ?></a></h3>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div></div>
    </section>
<?php endif; ?>
