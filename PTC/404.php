<?php
/**
 * PTC Theme – 404 Fehlerseite
 *
 * @package PTC_Theme
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$ptcLocale = theme_v4_locale($contentLocale ?? null);
// Standard-CTAs nur zu vorhandenen Zielen (Kontakt ist ab 365CMS 4.0.0 eine Core-Route).
$ptcNotFoundLinks = theme_v4_filter_links([
    ['label' => theme_v4_t('Suche öffnen', 'Open search', $ptcLocale), 'url' => theme_v4_localized_url('/search')],
    ['label' => theme_v4_t('Kontakt', 'Contact', $ptcLocale), 'url' => ptc_href('/contact')],
]);

// Vorlage und Artikelvorschläge: Theme-Editor → Seiten → Fehlerseite
$suggestTitle = theme_v4_copy('notfound_posts', 'Neueste Beiträge', 'Latest posts');
$errorPage = [
    'code' => 404,
    'eyebrow' => theme_v4_copy('notfound_eyebrow', 'Fehler 404', 'Error 404'),
    'title' => theme_v4_copy('notfound_title', 'Seite nicht gefunden', 'Page not found'),
    'text' => [
        theme_v4_copy('notfound_heading', 'Die angeforderte Seite existiert nicht.', 'The requested page does not exist.'),
        theme_v4_copy('notfound_text', 'Der Link ist veraltet oder die Adresse wurde falsch eingegeben.', 'The link is outdated or the address was mistyped.'),
    ],
    'links' => [
        ['label' => theme_v4_copy('notfound_button', 'Zur Startseite', 'Back to home'), 'url' => theme_v4_localized_url('/')],
        ...$ptcNotFoundLinks,
    ],
    'search' => true,
];
if (theme_v4_error_page($errorPage, $suggestTitle)) {
    return;
}
?>

<section class="ptc-page-hero">
    <div class="ptc-container">
        <p class="ptc-hero-overline"><?php echo theme_v4_e($errorPage['eyebrow']); ?></p>
        <h1><?php echo theme_v4_e($errorPage['title']); ?></h1>
    </div>
</section>

<div class="ptc-page-content">
    <div class="ptc-container">
        <div class="ptc-prose--constrained">
        <div class="ptc-center-block">
        <p class="ptc-error-code" aria-hidden="true">404</p>
        <h2><?php echo theme_v4_e($errorPage['text'][0]); ?></h2>
        <p class="ptc-text-muted"><?php echo theme_v4_e($errorPage['text'][1]); ?></p>
        <div class="ptc-error-actions">
            <a href="<?php echo theme_v4_e(ptc_href('/')); ?>" class="btn-ptc btn-ptc-primary btn-ptc-lg"><?php echo theme_v4_e($errorPage['links'][0]['label']); ?></a>
            <?php foreach ($ptcNotFoundLinks as $ptcLink) : ?>
            <a href="<?php echo theme_v4_e($ptcLink['url']); ?>" class="btn-ptc btn-ptc-ghost btn-ptc-lg"><?php echo theme_v4_e($ptcLink['label']); ?></a>
            <?php endforeach; ?>
        </div>
        </div>
        <?php echo theme_v4_notfound_posts($suggestTitle); // maskiert ?>
        </div>
    </div>
</div>
