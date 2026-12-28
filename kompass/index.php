<?php
declare(strict_types=1);

/**
 * Kompass – Fallback-Template
 *
 * Greift für Templates ohne eigene Datei (z. B. „authors“, „sitemap“). Mit $posts
 * (Archive) wird das Archiv-Template genutzt, sonst eine Seitenübersicht aus Themen,
 * Schnellzugriffen und aktuellen Informationen.
 *
 * @package Kompass_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (isset($posts) && is_array($posts)) {
    require __DIR__ . '/blog.php';
    return;
}

// `/autoren` und `/sitemap`: Der Core übergibt keine Daten; Liste und Seitenübersicht kommen aus dem Kit.
$listing = theme_v4_listing(get_defined_vars());
if (in_array($listing['kind'], ['authors', 'sitemap'], true)) {
    ?>
    <header class="kp-pagehead">
        <div class="kp-container">
            <h1 class="kp-pagehead__title"><?php echo kompass_e($listing['title']); ?></h1>
        </div>
    </header>
    <div class="kp-container kp-sitemap"><?php echo theme_v4_listing_index(get_defined_vars()); ?></div>
    <?php
    return;
}

$topics = kompass_categories();
$quickLinks = kompass_quick_links();
$recent = kompass_get_posts(['limit' => 8]);
$title = 'Übersicht';
?>

<header class="kp-pagehead">
    <div class="kp-container">
        <nav class="kp-breadcrumb" aria-label="Brotkrumen">
            <ol>
                <li><a href="<?php echo kompass_e(kompass_url('/')); ?>">Start</a></li>
                <li><span aria-current="page"><?php echo kompass_e($title); ?></span></li>
            </ol>
        </nav>
        <h1 class="kp-pagehead__title"><?php echo kompass_e($title); ?></h1>
        <?php if (kompass_site_description() !== '') : ?>
            <p class="kp-pagehead__lead"><?php echo kompass_e(kompass_site_description()); ?></p>
        <?php endif; ?>
    </div>
</header>

<div class="kp-container kp-sitemap">
    <?php if ($topics !== []) : ?>
        <section aria-labelledby="kp-sitemap-topics">
            <h2 class="kp-section__title" id="kp-sitemap-topics">Themenbereiche</h2>
            <ul class="kp-sitemap__list">
                <?php foreach ($topics as $topic) : ?>
                    <li>
                        <a href="<?php echo kompass_e($topic['url']); ?>"><?php echo kompass_e($topic['name']); ?></a>
                        <?php if ($topic['children'] !== []) : ?>
                            <ul>
                                <?php foreach ($topic['children'] as $child) : ?>
                                    <li><a href="<?php echo kompass_e($child['url']); ?>"><?php echo kompass_e($child['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <li><a href="<?php echo kompass_e(kompass_archive_url('tag')); ?>">Themen A–Z</a></li>
            </ul>
        </section>
    <?php endif; ?>

    <?php if ($quickLinks !== []) : ?>
        <section aria-labelledby="kp-sitemap-quick">
            <h2 class="kp-section__title" id="kp-sitemap-quick">Schnellzugriff</h2>
            <ul class="kp-sitemap__list">
                <?php foreach ($quickLinks as $link) : ?>
                    <li><a href="<?php echo kompass_e($link['url']); ?>"><?php echo kompass_e($link['label']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if ($recent !== []) : ?>
        <section aria-labelledby="kp-sitemap-recent">
            <h2 class="kp-section__title" id="kp-sitemap-recent">Aktuelle Informationen</h2>
            <ul class="kp-sitemap__list">
                <?php foreach ($recent as $item) : ?>
                    <li><?php echo theme_v4_sponsored($item); ?><a href="<?php echo kompass_e(kompass_post_link($item)); ?>"><?php echo kompass_e((string) ($item->title ?? '')); ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?php echo kompass_e(theme_v4_localized_url('/blog')); ?>">Alle Meldungen</a></li>
            </ul>
        </section>
    <?php endif; ?>
</div>
