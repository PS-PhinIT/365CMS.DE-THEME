<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


// Der Core übergibt die Beiträge ($posts, Objekte) samt Pagination-Daten an das Template; Kategorie- und
// Schlagwort-Archive zusätzlich `$category` bzw. `$tag` (Name, Slug).
// Kit 1.3.0: Überschrift, Beschreibung und Übersichten (/kategorie, /tag, /autoren, /sitemap) aus dem Datenvertrag des Cores.
$listing     = theme_v4_listing(get_defined_vars());
$listingHtml = theme_v4_listing_index(get_defined_vars());
$pagination  = theme_v4_pagination(get_defined_vars(), 'bb-btn bb-btn-outline');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$safe  = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$bbLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $bbLocale);
$siteUrl = buildbase_safe_url((string) SITE_URL, '/');

$bbPrefix = ['category' => $t('Kategorie', 'Category') . ': ', 'tag' => $t('Schlagwort', 'Tag') . ': '][$listing['kind']] ?? '';
$bbTitle  = $listing['title'] !== '' ? $bbPrefix . $listing['title'] : theme_v4_copy('blog_title', 'Beiträge', 'Posts');
?>
<main id="main" class="bb-main bb-page-section" role="main">
    <div class="bb-container">
        <h1 class="bb-page-title"><?php echo $safe($bbTitle); ?></h1>
        <?php if ($listing['description'] !== '') : ?><p class="theme-v4-lead"><?php echo $safe($listing['description']); ?></p><?php endif; ?>

        <?php if ($listingHtml !== '') : ?>
            <?php echo $listingHtml; // maskiert ?>
            <?php echo $pagination; // Übersichten blättern ab 18 Einträgen, maskiert ?>
        <?php elseif ($posts !== []) : ?>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <div class="bb-grid">
                <?php foreach ($posts as $post) :
                    $postObj   = is_array($post) ? (object) $post : $post;
                    $postUrl   = buildbase_safe_url(theme_post_url($post), $siteUrl);
                    $postTitle = isset($postObj->title)   ? (string) $postObj->title   : '';
                    $excerpt   = theme_v4_list_excerpt($postObj, 220);
                ?>
                    <article class="bb-card">
                        <?php theme_v4_card('title'); // Reihenfolge: Theme-Editor, Übersichten ?>
                        <?php echo theme_v4_sponsored($postObj); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                        <h2 class="bb-post-title">
                            <a href="<?php echo $safe($postUrl); ?>"><?php echo $safe($postTitle); ?></a>
                        </h2>
                        <?php theme_v4_card('excerpt'); ?>
                        <?php if ($excerpt !== '') : ?>
                            <p class="bb-post-excerpt"><?php echo $safe($excerpt); ?></p>
                        <?php endif; ?>
                        <?php theme_v4_card('meta'); ?>
                        <?php echo theme_v4_card_meta($postObj); // maskiert ?>
                        <?php theme_v4_card('image'); ?>
                        <?php echo theme_v4_card_image($postObj); // maskiert ?>
                        <?php theme_v4_card(null); ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php echo $pagination; // maskiert ?>
        <?php else : ?>
            <p class="bb-empty"><?php echo $safe(theme_v4_copy('blog_empty', 'Noch keine Beiträge.', 'No posts yet.')); ?></p>
        <?php endif; ?>
    </div>
</main>
