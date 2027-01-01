<?php
declare(strict_types=1);

/**
 * Feder – Fallback-Template
 *
 * Greift für Templates ohne eigene Datei (z. B. „authors“, „sitemap“). Mit $posts
 * (Archive) wird das Archiv-Template genutzt, sonst eine Übersicht der neuesten Texte.
 *
 * @package Feder_Theme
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
    <header class="fdr-archive-head fdr-measure">
        <p class="fdr-kicker"><?php echo feder_e(feder_t('Übersicht', 'Overview')); ?></p>
        <h1 class="fdr-archive-head__title"><?php echo feder_e($listing['title']); ?></h1>
    </header>
    <div class="fdr-archive fdr-measure"><?php echo theme_v4_listing_index(get_defined_vars()); ?></div>
    <?php
    return;
}

$recent = feder_get_posts(['limit' => 10]);
$topics = feder_get_categories();
?>

<header class="fdr-archive-head fdr-measure">
    <p class="fdr-kicker"><?php echo feder_e(feder_t('Übersicht', 'Overview')); ?></p>
    <h1 class="fdr-archive-head__title"><?php echo feder_e(feder_site_title()); ?></h1>
    <?php if (feder_site_description() !== '') : ?>
        <p class="fdr-archive-head__text"><?php echo feder_e(feder_site_description()); ?></p>
    <?php endif; ?>
</header>

<section class="fdr-archive fdr-measure" aria-label="<?php echo feder_e(feder_t('Inhalte', 'Content')); ?>">
    <?php if ($recent !== []) : ?>
        <h2 class="fdr-section-title"><?php echo feder_e(feder_t('Neueste Texte', 'Latest posts')); ?></h2>
        <ul class="fdr-simplelist">
            <?php foreach ($recent as $item) : ?>
                <li>
                    <?php echo theme_v4_sponsored($item); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <a href="<?php echo feder_e(feder_post_link($item)); ?>"><?php echo feder_e((string) ($item->title ?? '')); ?></a>
                    <time datetime="<?php echo feder_e(feder_format_date($item->published_at ?? $item->created_at ?? '', 'iso')); ?>"><?php echo feder_e(feder_format_date($item->published_at ?? $item->created_at ?? '', 'short')); ?></time>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($topics !== []) : ?>
        <h2 class="fdr-section-title"><?php echo feder_e(feder_t('Themen', 'Topics')); ?></h2>
        <ul class="fdr-chips">
            <?php foreach ($topics as $topic) : ?>
                <li><a class="fdr-chip" href="<?php echo feder_e($topic['url']); ?>"><?php echo feder_e($topic['name']); ?><span class="fdr-chip__count"><?php echo (int) $topic['count']; ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($recent === [] && $topics === []) : ?>
        <p class="fdr-empty"><?php echo feder_e(feder_t('Hier gibt es noch keine Inhalte.', 'There is no content here yet.')); ?></p>
    <?php endif; ?>
</section>
