<?php
/**
 * PersonalFlow Theme – Generic Posts Listing Fallback
 *
 * @package PersonalFlow_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


// Der Core übergibt die Beiträge ($posts, Objekte) samt Pagination-Daten an das Template.
// Kit 1.3.0: Überschrift, Beschreibung und Übersichten (/kategorie, /tag, /autoren, /sitemap) aus dem Datenvertrag des Cores.
$listing     = theme_v4_listing(get_defined_vars());
$listingHtml = theme_v4_listing_index(get_defined_vars());
$pagination  = theme_v4_pagination(get_defined_vars(), 'pf-btn pf-btn-ghost');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$archiveTitle = $listing['title'] !== '' ? ($listing['kind'] === 'tag' ? '#' : '') . $listing['title'] : theme_v4_copy('blog_title', 'Beiträge', 'Posts');

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<main id="main" class="pf-main pf-page-shell">
    <div class="pf-container">
        <div class="pf-section-header">
            <span class="pf-section-eyebrow"><?php echo $safe(theme_v4_copy('blog_eyebrow', 'Magazin', 'Magazine')); ?></span>
            <h1><?php echo $safe($archiveTitle); ?></h1>
            <?php if ($listing['description'] !== '') : ?><p class="theme-v4-lead"><?php echo $safe($listing['description']); ?></p><?php endif; ?>
        </div>

        <?php if ($listingHtml !== '') : ?>
            <?php echo $listingHtml; // maskiert ?>
            <?php echo $pagination; // Übersichten blättern ab 18 Einträgen, maskiert ?>
        <?php elseif ($posts !== []) : ?>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <div class="pf-grid-3">
                <?php foreach ($posts as $post) :
                    $title   = (string) ($post->title   ?? '');
                    $excerpt = theme_v4_list_excerpt($post, 220);
                    $url     = theme_post_url($post);
                    $created = (string) ($post->published_at ?? $post->created_at ?? '');
                    $dateStr = '';
                    if ($created !== '') {
                        $ts = strtotime($created);
                        if ($ts !== false) {
                            $dateStr = gmdate('d.m.Y', $ts);
                        }
                    }
                    ?>
                    <article class="pf-card pf-reveal">
                        <?php theme_v4_card('meta'); // Reihenfolge: Theme-Editor, Übersichten ?>
                        <?php if ($dateStr !== '') : ?>
                            <div class="pf-meta-line"><?php echo $safe($dateStr); ?></div>
                        <?php endif; ?>
                        <?php theme_v4_card('title'); ?>
                        <?php echo theme_v4_sponsored($post); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                        <h2 class="pf-job-title">
                            <a href="<?php echo $safe(pf_href($url)); ?>" class="pf-focus-shadow"><?php echo $safe($title); ?></a>
                        </h2>
                        <?php theme_v4_card('excerpt'); ?>
                        <?php if ($excerpt !== '') : ?>
                            <p><?php echo $safe($excerpt); ?></p>
                        <?php endif; ?>
                        <?php theme_v4_card('image'); ?>
                        <?php echo theme_v4_card_image($post); // maskiert ?>
                        <?php theme_v4_card(null); ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php echo $pagination; // maskiert ?>
        <?php else : ?>
            <div class="pf-card pf-prose-wrap">
                <p><?php echo $safe(theme_v4_copy('blog_empty', 'Noch keine Beiträge vorhanden.', 'No posts yet.')); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>
