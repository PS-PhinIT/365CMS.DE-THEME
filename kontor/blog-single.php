<?php
declare(strict_types=1);

/**
 * Kontor – Beitrag
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $post (Objekt: title, content = gerendertes,
 * sanitiertes HTML, excerpt, published_at, author_name, category_id, category_name,
 * category_slug, featured_image, tags, tag_items).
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

$post = isset($post) && is_array($post) ? (object) $post : ($post ?? null);
if (!is_object($post)) {
    require __DIR__ . '/404.php';
    return;
}

$title = trim((string) ($post->title ?? ''));
$content = (string) ($post->content ?? '');
$lead = kontor_excerpt($post, 320, false);
$published = (string) ($post->published_at ?? $post->created_at ?? '');
$authorName = trim((string) ($post->author_name ?? ''));
$categoryName = trim((string) ($post->category_name ?? ''));
$categorySlug = trim((string) ($post->category_slug ?? ''));
// Angaben nach „Beiträge“ im Theme-Editor
$image = theme_v4_flag('posts', 'show_image', true) ? kontor_media_url($post->featured_image ?? '') : '';
$tags = theme_v4_flag('posts', 'show_terms', true) ? kontor_post_tags($post) : [];
$showAuthor = theme_v4_flag('posts', 'show_author', true) && $authorName !== '';
$showDate = theme_v4_flag('posts', 'show_date', true);
$postId = (int) ($post->id ?? 0);
$showSidebar = kontor_flag('layout', 'page_sidebar', true);
$permalink = kontor_post_link($post);
$shareLinks = theme_v4_flag('posts', 'show_share', true) ? array_values(array_filter(theme_v4_share_links($title, $permalink), static fn(array $share): bool => $share['url'] !== '')) : [];

$related = kontor_get_posts(['limit' => 3, 'category_id' => (int) ($post->category_id ?? 0), 'exclude' => [$postId]]);
if (count($related) < 3) {
    $related = array_merge($related, kontor_get_posts(['limit' => 3 - count($related), 'exclude' => array_merge([$postId], array_map(static fn(object $p): int => (int) ($p->id ?? 0), $related))]));
}
$recent = $showSidebar ? kontor_get_posts(['limit' => 4, 'exclude' => [$postId]]) : [];
?>

<header class="kt-pagehero kt-pagehero--article">
    <div class="kt-container kt-pagehero__narrow">
        <nav class="kt-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
            <ol>
                <li><a href="<?php echo kontor_e(kontor_url('/')); ?>"><?php echo theme_v4_e(theme_v4_t('Start', 'Home')); ?></a></li>
                <li><a href="<?php echo kontor_e(theme_v4_localized_url('/blog')); ?>"><?php echo theme_v4_e(theme_v4_t('Aktuelles', 'News')); ?></a></li>
                <?php if ($categoryName !== '') : ?>
                    <li><a href="<?php echo kontor_e(kontor_archive_url('category', $categorySlug)); ?>"><?php echo kontor_e($categoryName); ?></a></li>
                <?php endif; ?>
            </ol>
        </nav>
        <?php if (theme_v4_flag('posts', 'show_terms', true) && $categoryName !== '') : ?>
            <p><a class="kt-tag kt-tag--link" href="<?php echo kontor_e(kontor_archive_url('category', $categorySlug)); ?>"><?php echo kontor_e($categoryName); ?></a></p>
        <?php endif; ?>
        <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
        <h1 class="kt-pagehero__title"><?php echo kontor_e($title); ?></h1>
        <?php if ($lead !== '') : ?>
            <p class="kt-pagehero__text"><?php echo kontor_e($lead); ?></p>
        <?php endif; ?>
        <p class="kt-article-meta">
            <?php if ($showAuthor) : ?><span class="kt-article-meta__author"><span class="kt-avatar" aria-hidden="true"><?php echo kontor_e(kontor_initials($authorName)); ?></span><?php echo kontor_e($authorName); ?></span><?php endif; ?>
            <?php if ($showDate) : ?><span><?php echo kontor_icon('clock'); ?><time datetime="<?php echo kontor_e(kontor_format_date($published, 'iso')); ?>"><?php echo kontor_e(kontor_format_date($published)); ?></time></span><?php endif; ?>

            <span><?php echo kontor_reading_time($content); ?> <?php echo theme_v4_e(theme_v4_t('Min. Lesezeit', 'min read')); ?></span>
        </p>
    </div>
</header>

<div class="kt-container kt-content<?php echo $showSidebar ? ' kt-content--sidebar' : ''; ?>">
    <article class="kt-content__main" aria-label="<?php echo kontor_e($title); ?>">
        <?php if ($image !== '') : ?>
            <figure class="kt-content__media">
                <?php echo kontor_img($image, $title, ['lcp' => true, 'item' => $post], 1200, 675); ?>
            </figure>
        <?php endif; ?>

        <?php echo theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
        <div class="kt-prose entry-content" data-photoswipe>
            <?php echo theme_v4_content($post, $content); ?>
        </div>

        <?php theme_v4_box('footer'); // Reihenfolge: Theme-Editor, Beiträge ?>
        <?php if ($tags !== [] || $shareLinks !== []) : ?>
        <footer class="kt-article-footer">
            <?php if ($tags !== []) : ?>
                <ul class="kt-tags" aria-label="<?php echo theme_v4_e(theme_v4_t('Schlagwörter', 'Tags')); ?>">
                    <?php foreach ($tags as $tagItem) : ?>
                        <li><a class="kt-tag kt-tag--link" href="<?php echo kontor_e($tagItem['url']); ?>">#<?php echo kontor_e($tagItem['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if ($shareLinks !== []) : ?>
                <p class="kt-share">
                    <span><?php echo theme_v4_e(theme_v4_copy('post_share_label', 'Beitrag teilen:', 'Share this post:')); ?></span>
                    <?php foreach ($shareLinks as $share) : ?>
                        <a href="<?php echo kontor_e($share['url']); ?>"<?php echo str_starts_with($share['url'], 'http') ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo kontor_icon($share['id']) ?: theme_v4_share_icon($share['id'], 'kt-icon'); ?><span class="kt-visually-hidden"><?php echo kontor_e($share['label']); ?></span></a>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>
        </footer>
        <?php endif; ?>
        <?php theme_v4_box('comments'); ?>
        <?php echo theme_v4_comments($post, theme_v4_flag('article', 'show_comments')); // Kommentare, maskiert ?>
        <?php theme_v4_box(null); ?>
    </article>

    <?php if ($showSidebar) : ?>
        <div class="kt-content__aside">
            <div class="kt-sticky">
                <?php kontor_contact_card(); ?>
                <?php if ($recent !== []) : ?>
                    <section class="kt-sidebox" aria-labelledby="kt-recent-title">
                        <h2 class="kt-sidebox__title" id="kt-recent-title"><?php echo theme_v4_e(theme_v4_copy('post_latest_heading', 'Neueste Beiträge', 'Latest posts')); ?></h2>
                        <ul class="kt-sidebox__list">
                            <?php foreach ($recent as $item) : ?>
                                <li>
                                    <a href="<?php echo kontor_e(kontor_post_link($item)); ?>"><?php echo kontor_e((string) ($item->title ?? '')); ?></a>
                                    <time datetime="<?php echo kontor_e(kontor_format_date($item->published_at ?? $item->created_at ?? '', 'iso')); ?>"><?php echo kontor_e(kontor_format_date($item->published_at ?? $item->created_at ?? '', 'short')); ?></time>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($related !== []) : ?>
    <section class="kt-section kt-section--sand" aria-labelledby="kt-related-title">
        <div class="kt-container">
            <header class="kt-section__head kt-section__head--row">
                <h2 class="kt-section__title" id="kt-related-title"><?php echo theme_v4_e(theme_v4_copy('post_related_heading', 'Das könnte Sie auch interessieren', 'You may also be interested in')); ?></h2>
                <a class="kt-link-arrow" href="<?php echo kontor_e(theme_v4_localized_url('/blog')); ?>"><?php echo theme_v4_e(theme_v4_t('Alle Beiträge', 'All posts')); ?><?php echo kontor_icon('arrow'); ?></a>
            </header>
            <div class="kt-postgrid">
                <?php foreach ($related as $item) : ?>
                    <?php kontor_post_card($item, 'h3'); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
