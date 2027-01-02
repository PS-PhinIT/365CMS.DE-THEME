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
$bbLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $bbLocale);
$safeUrl = static fn(string $url, string $fallback = ''): string => buildbase_safe_url($url, $fallback);

$post = isset($post) && is_array($post) ? (object) $post : ($post ?? null);
$blogUrl = theme_v4_localized_url('/blog');

$postTitle   = is_object($post) ? trim((string) ($post->title ?? '')) : '';
$postContent = is_object($post) ? (string) ($post->content ?? '') : '';
$postDate    = is_object($post) ? buildbase_format_date($post->published_at ?? $post->created_at ?? '', $bbLocale) : '';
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
<main id="main" class="bb-main bb-page-section" role="main">
    <div class="bb-container bb-container--narrow">
        <?php if (is_object($post)) : ?>
            <article class="bb-card bb-page-article">
                <?php if ($postTitle !== '') : ?>
                    <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <h1 class="bb-page-title"><?php echo $safe($postTitle); ?></h1>
                <?php endif; ?>
                <?php if ($metaParts !== []) : ?>
                    <p class="cms-post-meta"><?php echo $safe(implode(' · ', $metaParts)); ?></p>
                <?php endif; ?>
                <?php if ($postImage !== '') : ?>
                    <?php // LCP-Bild: width/height, fetchpriority="high" statt lazy, Fokus-Punkt (4.1.0) ?>
                    <figure class="cms-post-image"><?php echo theme_v4_img($postImage, $postTitle, ['lcp' => true, 'item' => $post, 'sizes' => '(max-width: 860px) 100vw, 860px']); ?></figure>
                <?php endif; ?>
                <?php echo theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                <?php if (trim($postContent) !== '' || theme_v4_locked_notice((array) $post) !== '') : ?>
                    <div class="prose" data-photoswipe>
                        <?php echo theme_v4_content($post, $postContent); // Core-HTML unverändert (bereits bereinigt) ?>
                    </div>
                <?php endif; ?>
                <?php theme_v4_box('terms'); // Reihenfolge: Theme-Editor, Beiträge ?>
                <?php echo theme_v4_flag('posts', 'show_terms', true) ? theme_v4_post_terms($post) : ''; // Kategorie und Schlagwörter, maskiert ?>
                <?php theme_v4_box('share'); ?>
                <?php echo theme_v4_share($post); // maskiert ?>
                <?php theme_v4_box('back'); ?>
                <?php if (theme_v4_flag('posts', 'show_back', true)) : ?>
                    <p><a href="<?php echo $safe($blogUrl); ?>" class="bb-btn bb-btn-outline"><span aria-hidden="true">←</span> <?php echo $safe($t('Alle Beiträge', 'All posts')); ?></a></p>
                <?php endif; ?>
                <?php theme_v4_box('related'); ?>
                <?php echo theme_v4_related($post); // maskiert ?>
                <?php theme_v4_box('comments'); ?>
                <?php echo theme_v4_comments($post, theme_v4_flag('article', 'show_comments')); // Kommentare, maskiert ?>
                <?php theme_v4_box(null); ?>
            </article>
        <?php else : ?>
            <div class="bb-empty">
                <h1 class="bb-page-title"><?php echo $safe($t('Beitrag nicht gefunden', 'Post not found')); ?></h1>
                <a href="<?php echo $safe($siteUrl . '/'); ?>" class="bb-btn bb-btn-primary"><?php echo $safe($t('Zur Startseite', 'Back to home')); ?></a>
            </div>
        <?php endif; ?>
    </div>
</main>
