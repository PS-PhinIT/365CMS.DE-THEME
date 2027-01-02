<?php
/**
 * TechNexus Theme – Index / Archiv
 *
 * @package TechNexus_Theme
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
$pagination  = theme_v4_pagination(get_defined_vars(), 'btn btn-outline');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$archiveTitle = $listing['title'] !== '' ? ($listing['kind'] === 'tag' ? '#' : '') . $listing['title'] : theme_v4_copy('blog_title', 'Beiträge', 'Posts');
?>

<main id="main" class="site-main tn-section">
    <div class="container">
        <header class="tn-page-hero">
            <h1><?php echo theme_v4_e($archiveTitle); ?></h1>
            <?php if ($listing['description'] !== '') : ?><p class="theme-v4-lead"><?php echo theme_v4_e($listing['description']); ?></p><?php endif; ?>
        </header>

        <?php if ($listingHtml !== '') : ?>
            <?php echo $listingHtml; // maskiert ?>
            <?php echo $pagination; // Übersichten blättern ab 18 Einträgen, maskiert ?>
        <?php elseif ($posts !== []) : ?>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <div class="tech-grid">
                <?php foreach ($posts as $post) :
                    $pTitle   = htmlspecialchars((string) ($post->title   ?? ''), ENT_QUOTES, 'UTF-8');
                    $pExcerpt = htmlspecialchars(theme_v4_list_excerpt($post, 220), ENT_QUOTES, 'UTF-8');
                    $pUrl     = htmlspecialchars(theme_post_url($post), ENT_QUOTES, 'UTF-8');
                    $pTs      = !empty($post->published_at ?? $post->created_at ?? '')
                        ? strtotime((string) ($post->published_at ?? $post->created_at))
                        : false;
                    $pDate    = $pTs !== false ? gmdate('d.m.Y', $pTs) : '';
                    $pIsoDate = $pTs !== false ? gmdate('Y-m-d', $pTs) : '';
                ?>
                    <article class="tech-card tn-post-card">
                        <?php theme_v4_card('meta'); // Reihenfolge: Theme-Editor, Übersichten ?>
                        <?php if ($pDate !== '') : ?>
                            <time class="tn-post-card__date" datetime="<?php echo tn_html_attr($pIsoDate); ?>">
                                <?php echo $pDate; ?>
                            </time>
                        <?php endif; ?>
                        <?php theme_v4_card('title'); ?>
                        <header>
                            <?php echo theme_v4_sponsored($post); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                            <h2 class="tn-post-card__title">
                                <a href="<?php echo $pUrl; ?>"><?php echo $pTitle; ?></a>
                            </h2>
                        </header>
                        <?php theme_v4_card('excerpt'); ?>
                        <?php if ($pExcerpt !== '') : ?>
                            <p class="tech-card__meta"><?php echo $pExcerpt; ?></p>
                        <?php endif; ?>
                        <?php theme_v4_card('more'); ?>
                        <a href="<?php echo $pUrl; ?>" class="tech-badge tn-read-more"><?php echo theme_v4_e(theme_v4_copy('blog_more', 'Weiterlesen', 'Read more')); ?><span class="tn-visually-hidden">: <?php echo $pTitle; ?></span></a>
                        <?php theme_v4_card('image'); ?>
                        <?php echo theme_v4_card_image($post); // maskiert ?>
                        <?php theme_v4_card(null); ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php echo $pagination; // maskiert ?>
        <?php else : ?>
            <div class="tech-card tech-card--placeholder">
                <p><?php echo theme_v4_e(theme_v4_copy('blog_empty', 'Noch keine Beiträge vorhanden.', 'No posts yet.')); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

