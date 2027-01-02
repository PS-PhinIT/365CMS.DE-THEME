<?php
/**
 * LogiLink Theme – Index / Blog Archive
 *
 * @package LogiLink_Theme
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
$pagination  = theme_v4_pagination(get_defined_vars(), 'll-btn ll-btn-ghost');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$archiveTitle = $listing['title'] !== '' ? ($listing['kind'] === 'tag' ? '#' : '') . $listing['title'] : theme_v4_copy('blog_title', 'Beiträge', 'Posts');

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<main id="main" class="ll-main ll-prose-wrap">
    <div class="ll-container">
        <header class="ll-section-header">
            <span class="ll-eyebrow"><?php echo $safe(theme_v4_copy('blog_eyebrow', 'Übersicht', 'Overview')); ?></span>
            <h1><?php echo $safe($archiveTitle); ?></h1>
            <?php if ($listing['description'] !== '') : ?><p class="theme-v4-lead"><?php echo $safe($listing['description']); ?></p><?php endif; ?>
        </header>

        <?php if ($listingHtml !== '') : ?>
            <?php echo $listingHtml; // maskiert ?>
            <?php echo $pagination; // Übersichten blättern ab 18 Einträgen, maskiert ?>
        <?php elseif ($posts !== []) : ?>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <div class="ll-grid">
                <?php foreach ($posts as $p) :
                    $url      = theme_post_url($p);
                    $title    = (string) ($p->title   ?? '');
                    $excerpt  = theme_v4_list_excerpt($p, 220);
                ?>
                    <article class="ll-card ll-reveal">
                        <?php theme_v4_card('title'); // Reihenfolge: Theme-Editor, Übersichten ?>
                        <?php echo theme_v4_sponsored($p); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                        <h2 class="ll-card-title"><a href="<?php echo $safe($url); ?>"><?php echo $safe($title); ?></a></h2>
                        <?php theme_v4_card('excerpt'); ?>
                        <?php if ($excerpt !== '') : ?>
                            <p class="ll-card-excerpt"><?php echo $safe($excerpt); ?></p>
                        <?php endif; ?>
                        <?php theme_v4_card('meta'); ?>
                        <?php echo theme_v4_card_meta($p); // maskiert ?>
                        <?php theme_v4_card('image'); ?>
                        <?php echo theme_v4_card_image($p); // maskiert ?>
                        <?php theme_v4_card(null); ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php echo $pagination; // maskiert ?>
        <?php else : ?>
            <p class="ll-card-list-empty"><?php echo $safe(theme_v4_copy('blog_empty', 'Noch keine Beiträge vorhanden.', 'No posts yet.')); ?></p>
        <?php endif; ?>
    </div>
</main>
