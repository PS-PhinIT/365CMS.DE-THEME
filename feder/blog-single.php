<?php
declare(strict_types=1);

/**
 * Feder – Beitrag
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $post (Objekt: title, content = gerendertes,
 * sanitiertes HTML, excerpt, published_at, updated_at, author_id, author_name,
 * category_id, category_name, category_slug, featured_image, tags, tag_items).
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

$post = isset($post) && is_array($post) ? (object) $post : ($post ?? null);
if (!is_object($post)) {
    require __DIR__ . '/404.php';
    return;
}

$title = trim((string) ($post->title ?? ''));
$content = (string) ($post->content ?? '');
$excerpt = feder_excerpt($post, 320, false);
$published = (string) ($post->published_at ?? $post->created_at ?? '');
$updated = (string) ($post->content_updated_at ?? $post->updated_at ?? '');
$showUpdated = $updated !== '' && $published !== '' && strtotime($updated) !== false && strtotime($published) !== false
    && strtotime($updated) - strtotime($published) > 86400;
$authorName = trim((string) ($post->author_name ?? ''));
$authorUrl = feder_author_url((int) ($post->author_id ?? 0));
$categoryName = trim((string) ($post->category_name ?? ''));
$categorySlug = trim((string) ($post->category_slug ?? ''));
// Angaben nach „Beiträge“ im Theme-Editor
$image = theme_v4_flag('posts', 'show_image', true) ? feder_media_url($post->featured_image ?? '') : '';
$tags = theme_v4_flag('posts', 'show_terms', true) ? feder_post_tags($post) : [];
$showAuthor = theme_v4_flag('posts', 'show_author', true) && $authorName !== '';
$showDate = theme_v4_flag('posts', 'show_date', true);
$permalink = feder_post_link($post);

$showReadingTime = feder_flag('feder_article', 'show_reading_time', true);
$showShare = feder_flag('feder_article', 'show_share', true);
$showAuthorBox = feder_flag('feder_article', 'show_author_box', true);
$showNav = feder_flag('feder_article', 'show_post_navigation', true);
$showRelated = feder_flag('feder_article', 'show_related', true);
$dropcap = feder_flag('typography', 'enable_dropcap', true);

$adjacent = $showNav ? feder_adjacent_posts($post) : ['prev' => null, 'next' => null];
$related = $showRelated ? feder_related_posts($post, 3) : [];

$boxName = feder_text('feder_author', 'author_name') ?: ($authorName !== '' ? $authorName : feder_site_title());
$boxBio = feder_text('feder_author', 'author_bio');
$boxImage = feder_media_url(feder_text('feder_author', 'author_image'));
$boxUrl = feder_safe_url(feder_text('feder_author', 'author_url', '/ueber-uns'));
if ($authorName !== '' && strcasecmp($boxName, $authorName) !== 0) {
    // Gastbeitrag: nicht die hinterlegte Person (Name, Bild, Kurzvita) unter fremde Texte setzen.
    [$boxName, $boxBio, $boxImage, $boxUrl] = [$authorName, '', '', $authorUrl];
}

$shareLinks = theme_v4_share_links($title, $permalink);
?>

<article class="fdr-article" aria-labelledby="fdr-article-title">
    <header class="fdr-article__header fdr-measure">
        <?php if ($categoryName !== '') : ?>
            <p class="fdr-kicker"><a href="<?php echo feder_e(feder_archive_url('category', $categorySlug)); ?>"><?php echo feder_e($categoryName); ?></a></p>
        <?php endif; ?>
        <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
        <h1 class="fdr-article__title" id="fdr-article-title"><?php echo feder_e($title); ?></h1>
        <?php if ($excerpt !== '') : ?>
            <p class="fdr-article__dek"><?php echo feder_e($excerpt); ?></p>
        <?php endif; ?>
        <div class="fdr-byline">
            <?php if ($showAuthor || $authorName === '') : ?>
            <span class="fdr-byline__avatar" aria-hidden="true"><?php echo feder_e(feder_initials($authorName !== '' ? $authorName : feder_site_title())); ?></span>
            <?php endif; ?>
            <p class="fdr-byline__text">
                <?php if ($showAuthor) : ?>
                    <span><?php echo feder_e(feder_t('von', 'by')); ?> <?php if ($authorUrl !== '') : ?><a href="<?php echo feder_e($authorUrl); ?>" rel="author"><?php echo feder_e($authorName); ?></a><?php else : ?><?php echo feder_e($authorName); ?><?php endif; ?></span>
                <?php endif; ?>
                <span class="fdr-byline__meta">
                    <?php if ($showDate) : ?><time datetime="<?php echo feder_e(feder_format_date($published, 'iso')); ?>"><?php echo feder_e(feder_format_date($published)); ?></time><?php endif; ?>

                    <?php if ($showDate && $showUpdated) : ?>
                        <span class="fdr-dot" aria-hidden="true">·</span><span><?php echo feder_e(feder_t('aktualisiert am', 'updated on')); ?> <time datetime="<?php echo feder_e(feder_format_date($updated, 'iso')); ?>"><?php echo feder_e(feder_format_date($updated)); ?></time></span>
                    <?php endif; ?>
                    <?php if ($showReadingTime) : ?>
                        <?php if ($showDate) : ?><span class="fdr-dot" aria-hidden="true">·</span><?php endif; ?><span><?php echo feder_e(sprintf(feder_t('%d Min. Lesezeit', '%d min read'), feder_reading_time($content))); ?></span>
                    <?php endif; ?>
                </span>
            </p>
        </div>
    </header>

    <?php if ($image !== '') : ?>
        <figure class="fdr-article__media fdr-wide">
            <?php echo feder_img($image, $title, ['lcp' => true, 'item' => $post, 'sizes' => '(max-width: 1160px) 100vw, 1120px'], 1600, 900); ?>
        </figure>
    <?php endif; ?>

    <?php $sponsoredNotice = theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
    <?php if ($sponsoredNotice !== '') : ?><div class="fdr-measure"><?php echo $sponsoredNotice; ?></div><?php endif; ?>
    <div class="fdr-prose entry-content fdr-measure<?php echo $dropcap ? ' fdr-prose--dropcap' : ''; ?>" data-photoswipe data-fdr-article-body>
        <?php echo theme_v4_content($post, $content); ?>
    </div>

    <footer class="fdr-article__footer fdr-measure">
        <?php theme_v4_box('terms'); // Reihenfolge: Theme-Editor, Beiträge ?>
        <?php if ($tags !== []) : ?>
            <ul class="fdr-tags" aria-label="<?php echo feder_e(feder_t('Schlagwörter', 'Tags')); ?>">
                <?php foreach ($tags as $tagItem) : ?>
                    <li><a class="fdr-chip fdr-chip--small" href="<?php echo feder_e($tagItem['url']); ?>">#<?php echo feder_e($tagItem['name']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php theme_v4_box('share'); ?>
        <?php if ($showShare && $shareLinks !== []) : ?>
            <div class="fdr-share">
                <p class="fdr-share__label"><?php echo feder_icon('share'); ?><span><?php echo feder_e(feder_t('Teilen', 'Share')); ?></span></p>
                <ul class="fdr-share__list">
                    <?php foreach ($shareLinks as $share) : ?>
                        <?php if ($share['id'] === 'link') : ?>
                            <li><button type="button" class="fdr-share__button" data-fdr-copy="<?php echo feder_e($permalink); ?>" data-fdr-copy-done="<?php echo feder_e(feder_t('Link kopiert', 'Link copied')); ?>" data-fdr-copy-failed="<?php echo feder_e(feder_t('Kopieren nicht möglich', 'Copying not possible')); ?>"><?php echo feder_icon('link'); ?><span data-fdr-copy-label><?php echo feder_e(feder_t('Link kopieren', 'Copy link')); ?></span></button></li>
                        <?php elseif ($share['url'] !== '') : ?>
                            <li><a class="fdr-share__button" href="<?php echo feder_e($share['url']); ?>"<?php echo str_starts_with($share['url'], 'http') ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo feder_icon($share['id']) ?: theme_v4_share_icon($share['id']); ?><span class="fdr-visually-hidden"><?php echo feder_e($share['label']); ?></span></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php theme_v4_box('author'); ?>
        <?php if ($showAuthorBox) : ?>
            <aside class="fdr-authorbox" aria-label="<?php echo feder_e(feder_t('Über die Autorin / den Autor', 'About the author')); ?>">
                <div class="fdr-authorbox__portrait" aria-hidden="true">
                    <?php if ($boxImage !== '') : ?>
                        <img src="<?php echo feder_e($boxImage); ?>" alt="" width="72" height="72" loading="lazy" decoding="async">
                    <?php else : ?>
                        <span><?php echo feder_e(feder_initials($boxName)); ?></span>
                    <?php endif; ?>
                </div>
                <div class="fdr-authorbox__body">
                    <p class="fdr-authorbox__name"><?php echo feder_e($boxName); ?></p>
                    <?php if ($boxBio !== '') : ?>
                        <p class="fdr-authorbox__bio"><?php echo feder_e($boxBio); ?></p>
                    <?php endif; ?>
                    <?php if ($boxUrl !== '' && theme_v4_link_available(feder_url($boxUrl))) : ?>
                        <a class="fdr-link-arrow" href="<?php echo feder_e(feder_url($boxUrl)); ?>"><?php echo feder_e(feder_t('Mehr über mich', 'More about me')); ?><?php echo feder_icon('arrow'); ?></a>
                    <?php endif; ?>
                </div>
            </aside>
        <?php endif; ?>

        <?php theme_v4_box('nav'); ?>
        <?php if ($adjacent['prev'] !== null || $adjacent['next'] !== null) : ?>
            <nav class="fdr-postnav" aria-label="<?php echo feder_e(feder_t('Weitere Beiträge', 'More posts')); ?>">
                <?php if ($adjacent['prev'] !== null) : ?>
                    <a class="fdr-postnav__link fdr-postnav__link--prev" href="<?php echo feder_e(feder_post_link($adjacent['prev'])); ?>" rel="prev">
                        <span class="fdr-postnav__label"><?php echo feder_icon('arrow-left'); ?><?php echo feder_e(feder_t('Älterer Text', 'Older post')); ?></span>
                        <span class="fdr-postnav__title"><?php echo feder_e((string) ($adjacent['prev']->title ?? '')); ?></span>
                    </a>
                <?php endif; ?>
                <?php if ($adjacent['next'] !== null) : ?>
                    <a class="fdr-postnav__link fdr-postnav__link--next" href="<?php echo feder_e(feder_post_link($adjacent['next'])); ?>" rel="next">
                        <span class="fdr-postnav__label"><?php echo feder_e(feder_t('Neuerer Text', 'Newer post')); ?><?php echo feder_icon('arrow'); ?></span>
                        <span class="fdr-postnav__title"><?php echo feder_e((string) ($adjacent['next']->title ?? '')); ?></span>
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
        <?php theme_v4_box('comments'); ?>
        <?php echo theme_v4_comments($post, theme_v4_flag('feder_article', 'show_comments')); // Kommentare, maskiert ?>
        <?php theme_v4_box(null); ?>
    </footer>
</article>

<?php if ($related !== []) : ?>
    <section class="fdr-related fdr-wide" aria-labelledby="fdr-related-title">
        <h2 class="fdr-section-title" id="fdr-related-title"><?php echo feder_e(feder_text_t('feder_article', 'related_heading', 'Weiterlesen', 'Keep reading')); ?></h2>
        <ul class="fdr-related__grid">
            <?php foreach ($related as $item) :
                $itemUrl = feder_post_link($item);
                $itemImage = feder_media_url($item->featured_image ?? '');
                ?>
                <li>
                    <article class="fdr-teaser">
                        <a class="fdr-teaser__media<?php echo $itemImage === '' ? ' fdr-teaser__media--empty' : ''; ?>" href="<?php echo feder_e($itemUrl); ?>" tabindex="-1" aria-hidden="true">
                            <?php if ($itemImage !== '') : ?>
                                <?php echo feder_img($itemImage, '', ['item' => $item], 400, 250); ?>
                            <?php else : ?>
                                <span><?php echo feder_e(feder_initials((string) ($item->title ?? ''))); ?></span>
                            <?php endif; ?>
                        </a>
                        <p class="fdr-meta"><time datetime="<?php echo feder_e(feder_format_date($item->published_at ?? $item->created_at ?? '', 'iso')); ?>"><?php echo feder_e(feder_format_date($item->published_at ?? $item->created_at ?? '')); ?></time></p>
                        <?php echo theme_v4_sponsored($item); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                        <h3 class="fdr-teaser__title"><a href="<?php echo feder_e($itemUrl); ?>"><?php echo feder_e((string) ($item->title ?? '')); ?></a></h3>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
