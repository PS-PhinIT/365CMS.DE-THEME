<?php
declare(strict_types=1);

/**
 * Beitrags-Detailseite
 *
 * Datenvertrag (365CMS 4.x, ThemeRouter): $post (Objekt: title, content = bereits gerendertes, sanitiertes HTML, published_at, author_name, category_name, featured_image).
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
$safeUrl = static function (string $url, string $fallback = '') use ($siteUrl): string {
    $url = trim($url);
    if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url) === 1) {
        return $fallback;
    }
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        return $siteUrl . $url;
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) ? $url : $fallback;
};
$formatDate = static function (mixed $value): string {
    $ts = is_string($value) && $value !== '' ? strtotime($value) : false;

    return $ts !== false ? date('d.m.Y', $ts) : '';
};

$post = isset($post) && is_array($post) ? (object) $post : ($post ?? null);
$blogUrl = theme_v4_localized_url('/blog');

$postTitle   = is_object($post) ? trim((string) ($post->title ?? '')) : '';
$postContent = is_object($post) ? (string) ($post->content ?? '') : '';
$postDate    = is_object($post) ? $formatDate($post->published_at ?? $post->created_at ?? '') : '';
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
<main id="main" class="site-main tn-section">
    <div class="container container--narrow">
        <?php if (is_object($post)) : ?>
            <article class="page-content tech-card tn-prose-card">
                <?php if ($postTitle !== '') : ?>
                    <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <h1 class="page-title"><?php echo $safe($postTitle); ?></h1>
                <?php endif; ?>
                <?php if ($metaParts !== []) : ?>
                    <p class="cms-post-meta"><?php echo $safe(implode(' · ', $metaParts)); ?></p>
                <?php endif; ?>
                <?php if ($postImage !== '') : ?>
                    <figure class="cms-post-image"><?php echo theme_v4_img($postImage, $postTitle, ['lcp' => true, 'item' => $post, 'sizes' => '(max-width: 832px) 100vw, 832px']); ?></figure>
                <?php endif; ?>
                <?php echo theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                <?php if (trim($postContent) !== '' || theme_v4_locked_notice((array) $post) !== '') : ?>
                    <div class="page-body prose" data-photoswipe>
                        <?php echo theme_v4_content($post, $postContent); ?>
                    </div>
                <?php endif; ?>
                <?php theme_v4_box('terms'); // Reihenfolge: Theme-Editor, Beiträge ?>
                <?php echo theme_v4_flag('posts', 'show_terms', true) ? theme_v4_post_terms($post) : ''; // Kategorie und Schlagwörter, maskiert ?>
                <?php theme_v4_box('share'); ?>
                <?php echo theme_v4_share($post); // maskiert ?>
                <?php theme_v4_box('back'); ?>
                <?php if (theme_v4_flag('posts', 'show_back', true)) : ?>
                    <p><a href="<?php echo $safe($blogUrl); ?>" class="btn btn-outline"><span aria-hidden="true">←</span> <?php echo $safe(theme_v4_t('Alle Beiträge', 'All posts')); ?></a></p>
                <?php endif; ?>
                <?php theme_v4_box('related'); ?>
                <?php echo theme_v4_related($post); // maskiert ?>
                <?php theme_v4_box('comments'); ?>
                <?php echo theme_v4_comments($post, theme_v4_flag('article', 'show_comments')); // Kommentare, maskiert ?>
                <?php theme_v4_box(null); ?>
            </article>
        <?php else : ?>
            <div class="tech-card tech-card--placeholder">
                <p><?php echo $safe(theme_v4_t('Beitrag nicht gefunden.', 'Post not found.')); ?></p>
                <a href="<?php echo $safe($siteUrl . '/'); ?>" class="btn btn-primary"><?php echo $safe(theme_v4_t('Zur Startseite', 'Back to home')); ?></a>
            </div>
        <?php endif; ?>
    </div>
</main>
