<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

// Fallback-Template (z. B. Blog, Kategorie, Schlagwort): Der Core übergibt $posts (Objekte)
// sowie $currentPage/$totalPages; bei Archiven zusätzlich $category bzw. $tag.
// Kit 1.3.0: Überschrift, Beschreibung und Übersichten (/kategorie, /tag, /autoren, /sitemap) aus dem Datenvertrag des Cores.
$listing     = theme_v4_listing(get_defined_vars());
$listingHtml = theme_v4_listing_index(get_defined_vars());
$pagination  = theme_v4_pagination(get_defined_vars(), 'ac-btn ac-btn-ghost');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$safe        = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$acLocale    = theme_v4_locale($contentLocale ?? null);
$t           = static fn(string $de, string $en): string => theme_v4_t($de, $en, $acLocale);
$siteUrl     = academy365_safe_url(rtrim((string) SITE_URL, '/') . '/', '/');
$archiveTitle = $listing['title'] !== '' ? ($listing['kind'] === 'tag' ? '#' : '') . $listing['title'] : theme_v4_copy('blog_title', 'Beiträge', 'Posts');
?>
<main id="main" class="ac-main-content ac-archive-content" role="main">
    <div class="ac-container">
        <header class="ac-archive-header">
            <h1 class="ac-archive-title"><?php echo $safe($archiveTitle); ?></h1>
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
            <div class="ac-courses-grid">
                <?php foreach ($posts as $post) :
                    $post      = is_array($post) ? (object) $post : $post;
                    $postUrl   = academy365_safe_url(theme_post_url($post), $siteUrl);
                    $postTitle = (string) ($post->title ?? '');
                    $excerpt   = theme_v4_list_excerpt($post, 220);
                ?>
                    <article class="ac-card">
                        <div class="ac-card-thumb"><?php echo theme_v4_flag('posts', 'show_card_image') ? theme_v4_card_image($post) : ''; // maskiert ?></div>
                        <div class="ac-card-body">
                            <?php theme_v4_card('title'); // Reihenfolge: Theme-Editor, Übersichten ?>
                            <?php echo theme_v4_sponsored($post); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                            <h2 class="ac-card-title">
                                <a href="<?php echo $safe($postUrl); ?>"><?php echo $safe($postTitle); ?></a>
                            </h2>
                            <?php theme_v4_card('excerpt'); ?>
                            <?php if ($excerpt !== '') : ?>
                                <div class="ac-card-excerpt"><?php echo $safe($excerpt); ?></div>
                            <?php endif; ?>
                            <?php theme_v4_card('more'); ?>
                            <a href="<?php echo $safe($postUrl); ?>" class="ac-btn ac-btn-secondary ac-btn-sm"><?php echo $safe(theme_v4_copy('blog_more', 'Weiterlesen', 'Read more')); ?></a>
                            <?php theme_v4_card('meta'); ?>
                            <?php echo theme_v4_card_meta($post); // maskiert ?>
                            <?php theme_v4_card(null); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php echo $pagination; // maskiert ?>
        <?php else : ?>
            <div class="ac-empty-state">
                <span class="ac-empty-emoji" aria-hidden="true">📚</span>
                <p><?php echo $safe(theme_v4_copy('blog_empty', 'Noch keine Beiträge vorhanden.', 'No posts yet.')); ?></p>
                <a href="<?php echo $safe($siteUrl); ?>" class="ac-btn ac-btn-primary"><?php echo $safe($t('Zurück zur Startseite', 'Back to home')); ?></a>
            </div>
        <?php endif; ?>
    </div>
</main>
