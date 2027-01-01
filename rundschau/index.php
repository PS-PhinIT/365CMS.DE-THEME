<?php
declare(strict_types=1);

/**
 * Rundschau – Fallback-Template
 *
 * Greift für Templates ohne eigene Datei (z. B. „authors“, „sitemap“). Mit $posts
 * (Archive) wird das Archiv-Template genutzt, sonst eine kompakte Nachrichtenübersicht.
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

if (isset($posts) && is_array($posts)) {
    require __DIR__ . '/blog.php';
    return;
}

// `/autoren` und `/sitemap`: Der Core übergibt keine Daten; Liste und Seitenübersicht kommen aus dem Kit.
$listing = theme_v4_listing(get_defined_vars());
if (in_array($listing['kind'], ['authors', 'sitemap'], true)) {
    ?>
    <header class="rs-pagehead">
        <div class="rs-container">
            <p class="rs-pagehead__kicker"><?php echo rundschau_e(theme_v4_t('Übersicht', 'Overview')); ?></p>
            <h1 class="rs-pagehead__title"><?php echo rundschau_e($listing['title']); ?></h1>
        </div>
    </header>
    <div class="rs-container"><?php echo theme_v4_listing_index(get_defined_vars()); ?></div>
    <?php
    return;
}

$latest = rundschau_get_posts(['limit' => 12]);
$ressorts = array_values(array_filter(rundschau_categories(), static fn(array $c): bool => $c['total'] > 0));
?>

<header class="rs-pagehead">
    <div class="rs-container">
        <p class="rs-pagehead__kicker"><?php echo theme_v4_e(theme_v4_t('Übersicht', 'Overview')); ?></p>
        <h1 class="rs-pagehead__title"><?php echo rundschau_e(rundschau_site_title()); ?></h1>
        <?php if (rundschau_site_description() !== '') : ?>
            <p class="rs-pagehead__text"><?php echo rundschau_e(rundschau_site_description()); ?></p>
        <?php endif; ?>
    </div>
</header>

<div class="rs-container rs-layout rs-layout--sidebar">
    <div class="rs-layout__main">
        <h2 class="rs-section-title"><span><?php echo theme_v4_e(theme_v4_t('Neueste Meldungen', 'Latest news')); ?></span></h2>
        <?php if ($latest === []) : ?>
            <p class="rs-empty"><?php echo theme_v4_e(theme_v4_t('Noch keine Meldungen vorhanden.', 'No news yet.')); ?></p>
        <?php else : ?>
            <ol class="rs-timeline rs-timeline--wide">
                <?php foreach ($latest as $item) :
                    $date = (string) ($item->published_at ?? $item->created_at ?? '');
                    ?>
                    <li class="rs-timeline__item">
                        <time datetime="<?php echo rundschau_e(rundschau_format_date($date, 'iso')); ?>"><?php echo rundschau_e(rundschau_time_label($date)); ?></time>
                        <div>
                            <?php echo rundschau_kicker($item, 'rs-kicker rs-kicker--small'); ?>
                            <?php echo theme_v4_sponsored($item); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                            <a class="rs-timeline__link" href="<?php echo rundschau_e(rundschau_post_link($item)); ?>"><?php echo rundschau_e((string) ($item->title ?? '')); ?></a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>
    <aside class="rs-layout__aside" aria-label="<?php echo theme_v4_e(theme_v4_t('Ressorts', 'Sections')); ?>">
        <?php if ($ressorts !== []) : ?>
            <section class="rs-box" aria-labelledby="rs-index-ressorts">
                <h2 class="rs-box__title" id="rs-index-ressorts"><?php echo theme_v4_e(theme_v4_t('Ressorts', 'Sections')); ?></h2>
                <ul class="rs-ressortlist">
                    <?php foreach ($ressorts as $ressort) : ?>
                        <li class="<?php echo rundschau_e(rundschau_ressort_class($ressort['slug'])); ?>"><a href="<?php echo rundschau_e($ressort['url']); ?>"><span><?php echo rundschau_e($ressort['name']); ?></span><span class="rs-ressortlist__count"><?php echo (int) $ressort['total']; ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </aside>
</div>
