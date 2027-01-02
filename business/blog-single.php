<?php
declare(strict_types=1);

/**
 * Beitrags-Detailseite
 *
 * Datenvertrag (365CMS 4.x, ThemeRouter): $post (Objekt: title, content = bereits gerendertes, sanitiertes HTML, published_at, author_name, category_name, featured_image, optional focal_x/focal_y).
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$safe    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$siteUrl = rtrim((string) SITE_URL, '/');
$bizLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $bizLocale);
$safeUrl = static fn(string $url, string $fallback = ''): string => biz_safe_url($url, $fallback);

$post = isset($post) && is_array($post) ? (object) $post : ($post ?? null);
$blogUrl = theme_v4_localized_url('/blog');

$postTitle   = is_object($post) ? trim((string) ($post->title ?? '')) : '';
$postContent = is_object($post) ? (string) ($post->content ?? '') : '';
$postDate    = is_object($post) ? biz_format_date($post->published_at ?? $post->created_at ?? '', $bizLocale) : '';
$postAuthor  = is_object($post) ? trim((string) ($post->author_name ?? '')) : '';
$postCat     = is_object($post) ? trim((string) ($post->category_name ?? '')) : '';
$postImage   = is_object($post) ? $safeUrl((string) ($post->featured_image ?? '')) : '';
// Angaben nach „Beiträge“ im Theme-Editor
$postDate    = theme_v4_flag('posts', 'show_date', true) ? $postDate : '';
$postAuthor  = theme_v4_flag('posts', 'show_author', true) ? $postAuthor : '';
$postCat     = theme_v4_flag('posts', 'show_terms', true) ? $postCat : '';
$postImage   = theme_v4_flag('posts', 'show_image', true) ? $postImage : '';
$metaParts   = array_values(array_filter([$postDate, $postAuthor, $postCat], static fn(string $v): bool => $v !== ''));
?>
<?php if (is_object($post)) : ?>
<section class="biz-page-hero">
    <div class="biz-container">
        <?php if ($postTitle !== '') : ?>
            <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
            <h1><?php echo $safe($postTitle); ?></h1>
        <?php endif; ?>
        <?php if ($metaParts !== []) : ?>
            <p><?php echo $safe(implode(' · ', $metaParts)); ?></p>
        <?php endif; ?>
    </div>
</section>

<div class="biz-page-content">
    <div class="biz-container">
        <?php if ($postImage !== '') : ?>
            <?php // LCP-Bild: width/height, fetchpriority="high" statt lazy, Fokus-Punkt (4.1.0) ?>
            <figure class="cms-post-image"><?php echo theme_v4_img($postImage, $postTitle, ['lcp' => true, 'item' => $post, 'sizes' => '(max-width: 1200px) 100vw, 1200px']); ?></figure>
        <?php endif; ?>
        <?php echo theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
        <?php if (trim($postContent) !== '' || theme_v4_locked_notice((array) $post) !== '') : ?>
            <div class="biz-prose" data-photoswipe>
                <?php echo theme_v4_content($post, $postContent); // Core-HTML unverändert (bereits bereinigt) ?>
            </div>
        <?php endif; ?>
        <?php theme_v4_box('terms'); // Reihenfolge: Theme-Editor, Beiträge ?>
        <?php echo theme_v4_flag('posts', 'show_terms', true) ? theme_v4_post_terms($post) : ''; // Kategorie und Schlagwörter, maskiert ?>
        <?php theme_v4_box('share'); ?>
        <?php echo theme_v4_share($post); // maskiert ?>
        <?php theme_v4_box('back'); ?>
        <?php if (theme_v4_flag('posts', 'show_back', true)) : ?>
            <p><a href="<?php echo $safe($blogUrl); ?>" class="btn-biz btn-biz-ghost"><span aria-hidden="true">←</span> <?php echo $safe($t('Alle Beiträge', 'All posts')); ?></a></p>
        <?php endif; ?>
        <?php theme_v4_box('related'); ?>
        <?php echo theme_v4_related($post); // maskiert ?>
        <?php theme_v4_box('comments'); ?>
        <?php echo theme_v4_comments($post, theme_v4_flag('article', 'show_comments')); // Kommentare, maskiert ?>
        <?php theme_v4_box(null); ?>
    </div>
</div>
<?php else : ?>
<div class="biz-page-content">
    <div class="biz-container">
        <h1 class="biz-error-title"><?php echo $safe($t('Beitrag nicht gefunden', 'Post not found')); ?></h1>
        <a href="<?php echo $safe($siteUrl . '/'); ?>" class="btn-biz btn-biz-primary"><?php echo $safe($t('Zur Startseite', 'Back to home')); ?></a>
    </div>
</div>
<?php endif; ?>
