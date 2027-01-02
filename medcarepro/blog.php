<?php
/**
 * Blog-Übersicht – MedCare Pro Theme
 *
 * Erwartet optional: $posts (array), $total (int), $currentPage (int), $totalPages (int)
 *
 * @package MedCarePro_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


$safe       = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$blogUrl    = $safe(theme_route_url('blog'));
// Kit 1.3.0: Überschrift, Beschreibung und Übersichten (/kategorie, /tag, /autoren, /sitemap) aus dem Datenvertrag des Cores.
$listing     = theme_v4_listing(get_defined_vars());
$listingHtml = theme_v4_listing_index(get_defined_vars());
$pagination  = theme_v4_pagination(get_defined_vars(), 'mc-btn mc-btn-outline mc-btn-sm');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
?>
<main id="main" class="mc-main mc-blog-archive" role="main">
    <div class="mc-section mc-section--blog">
        <div class="mc-container">

            <div class="mc-section-header mc-blog-header">
                <?php if (!in_array($listing['kind'], ['', 'blog'], true)) : ?>
                <h1 id="blog-heading" class="mc-blog-title">
                    <span class="mc-blog-title-line"><?php echo $safe(($listing['kind'] === 'tag' ? '#' : '') . $listing['title']); ?></span>
                </h1>
                <?php if ($listing['description'] !== '') : ?><p><?php echo $safe($listing['description']); ?></p><?php endif; ?>
                <?php else : ?>
                <h1 id="blog-heading" class="mc-blog-title">
                    <span class="mc-blog-title-eyebrow"><?php echo theme_v4_e(theme_v4_copy('blog_eyebrow', 'Gesundheitsratgeber', 'Health guide')); ?></span>
                    <span class="mc-blog-title-line"><?php echo theme_v4_e(theme_v4_copy('blog_title', 'Medizinische Informationen & Praxistipps', 'Medical information & practical tips')); ?></span>
                </h1>
                <p><?php echo theme_v4_e(theme_v4_copy('blog_text', 'Beiträge von zertifizierten Experten – kuratiert für Patienten und Praxisteams.', 'Articles for patients and practice teams.')); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($listingHtml !== '') : ?>
            <?php echo $listingHtml; // maskiert ?>
            <?php elseif ($posts !== []) : ?>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <div class="mc-grid mc-grid--blog">
                <?php foreach ($posts as $p) :
                    $p        = is_array($p) ? (object) $p : $p;
                    $url      = $safe(theme_post_url($p));
                    $title    = $safe((string) ($p->title ?? ''));
                    $excerpt  = $safe(theme_v4_list_excerpt($p, 220));
                    $rawDate  = (string) ($p->published_at ?? $p->created_at ?? '');
                    $date     = mc_format_date($rawDate);
                    $dateIso  = mc_format_date($rawDate, 'Y-m-d');
                    $author   = $safe((string) ($p->author_name ?? ''));
                    $category = $safe((string) ($p->category_name ?? ''));
                    $imgRaw   = mc_media_url($p->thumbnail_url ?? $p->featured_image ?? '');
                    $postId   = (int) ($p->id ?? 0);
                ?>
                <article class="mc-card mc-post-card" aria-labelledby="post-<?php echo $postId; ?>">
                    <?php if ($imgRaw !== '') : ?>
                    <a href="<?php echo $url; ?>" class="mc-post-card__media" tabindex="-1" aria-hidden="true">
                        <?php echo theme_v4_img($imgRaw, '', ['class' => 'mc-post-card__img', 'item' => $p]); // lazy, width/height, Fokus-Punkt ?>
                    </a>
                    <?php endif; ?>

                    <div class="mc-post-card__body">
                        <?php theme_v4_card('terms'); // Reihenfolge: Theme-Editor, Übersichten ?>
                        <?php if ($category !== '') : ?>
                        <span class="mc-specialty-badge mc-post-card__category"><?php echo $category; ?></span>
                        <?php endif; ?>

                        <?php theme_v4_card('title'); ?>
                        <?php echo theme_v4_sponsored($p); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                        <h2 id="post-<?php echo $postId; ?>" class="mc-post-card__title">
                            <a href="<?php echo $url; ?>"><?php echo $title; ?></a>
                        </h2>
                        <?php theme_v4_card('excerpt'); ?>
                        <?php if ($excerpt !== '') : ?>
                        <p class="mc-post-card__excerpt"><?php echo $excerpt; ?></p>
                        <?php endif; ?>

                        <?php theme_v4_card('meta'); ?>
                        <footer class="mc-post-card__meta">
                            <?php if ($author !== '') : ?><span class="mc-post-card__author"><?php echo $author; ?></span><?php endif; ?>
                            <?php if ($date !== '') : ?><time class="mc-post-card__date" datetime="<?php echo $safe($dateIso); ?>"><?php echo $safe($date); ?></time><?php endif; ?>
                            <a href="<?php echo $url; ?>" class="mc-btn mc-btn-outline mc-btn-sm mc-post-card__more">
                                <?php echo theme_v4_e(theme_v4_copy('blog_more', 'Weiterlesen', 'Read more')); ?>
                            </a>
                        </footer>
                        <?php theme_v4_card(null); ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div><!-- /.mc-grid -->
            <?php endif; ?>

            <?php else : ?>
            <div class="mc-card mc-empty-state">
                <div class="mc-empty-state__icon" aria-hidden="true">📋</div>
                <h2 class="mc-empty-state__title"><?php echo theme_v4_e(theme_v4_t('Noch keine Beiträge', 'No posts yet')); ?></h2>
                <p class="mc-empty-state__text"><?php echo theme_v4_e(theme_v4_t('Bald erscheinen hier medizinische Fachartikel und Gesundheitstipps.', 'Medical articles and health tips will appear here soon.')); ?></p>
            </div>
            <?php endif; ?>

            <?php echo $pagination; // maskiert ?>

        </div>
    </div>
</main>
