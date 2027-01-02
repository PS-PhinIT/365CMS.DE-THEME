<?php
declare(strict_types=1);

/**
 * Beitragsübersicht (Blog, Kategorie, Schlagwort)
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $posts (Objekte), $currentPage, $totalPages; bei Archiven zusätzlich $category bzw. $tag.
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

// Kit 1.3.0: Überschrift, Beschreibung und Übersichten (/kategorie, /tag, /autoren, /sitemap) aus dem Datenvertrag des Cores.
$listing     = theme_v4_listing(get_defined_vars());
$listingHtml = theme_v4_listing_index(get_defined_vars());
$pagination  = theme_v4_pagination(get_defined_vars(), 'news-btn news-btn-ghost');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$archiveTitle = $listing['title'] !== '' ? ($listing['kind'] === 'tag' ? '#' : '') . $listing['title'] : theme_v4_copy('blog_title', 'Beiträge', 'Posts');
?>
<section class="news-page-hero">
    <div class="news-container">
        <span class="news-kicker"><?php echo $safe(theme_v4_copy('blog_eyebrow', 'Übersicht', 'Overview')); ?></span>
        <h1><?php echo $safe($archiveTitle); ?></h1>
        <?php if ($listing['description'] !== '') : ?><p><?php echo $safe($listing['description']); ?></p><?php endif; ?>
    </div>
</section>

<div class="news-page-content">
    <div class="news-container">
        <?php if ($listingHtml !== '') : ?>
            <?php echo $listingHtml; // maskiert ?>
            <?php echo $pagination; // Übersichten blättern ab 18 Einträgen, maskiert ?>
        <?php elseif ($posts !== []) : ?>
        <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
        <?php if ($archivePosts !== '') : ?>
        <?php echo $archivePosts; // maskiert ?>
        <?php else : ?>
        <div class="news-grid">
            <?php foreach ($posts as $item) :
                $item    = is_array($item) ? (object) $item : $item;
                $itemUrl = $safeUrl(theme_post_url($item), $siteUrl . '/blog');
                $itemTitle = (string) ($item->title ?? '');
                $itemText  = theme_v4_list_excerpt($item, 220);
                $itemMeta  = $formatDate($item->published_at ?? $item->created_at ?? '');
            ?>
                <article class="news-card">
                    <?php theme_v4_card('meta'); // Reihenfolge: Theme-Editor, Übersichten ?>
                    <?php if ($itemMeta !== '') : ?>
                        <p class="news-meta"><?php echo $safe($itemMeta); ?></p>
                    <?php endif; ?>
                    <?php theme_v4_card('title'); ?>
                    <?php echo theme_v4_sponsored($item); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <h2 class="news-card-title"><a href="<?php echo $safe($itemUrl); ?>"><?php echo $safe($itemTitle); ?></a></h2>
                    <?php theme_v4_card('excerpt'); ?>
                    <?php if ($itemText !== '') : ?>
                        <p class="news-card-excerpt"><?php echo $safe($itemText); ?></p>
                    <?php endif; ?>
                    <?php theme_v4_card('image'); ?>
                    <?php echo theme_v4_card_image($item); // maskiert ?>
                    <?php theme_v4_card(null); ?>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php echo $pagination; // maskiert ?>
        <?php else : ?>
            <p class="news-prose-empty"><?php echo $safe(theme_v4_copy('blog_empty', 'Noch keine Beiträge vorhanden.', 'No posts yet.')); ?></p>
        <?php endif; ?>
    </div>
</div>
