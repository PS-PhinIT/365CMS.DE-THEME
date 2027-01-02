<?php
/**
 * PTC Theme – Blog-Übersicht
 *
 * Vom Router bereitgestellte Variablen:
 *   $posts        – array of stdObjects (Beiträge der aktuellen Seite)
 *   $total        – int, Gesamtanzahl
 *   $currentPage  – int, aktuelle Seite
 *   $totalPages   – int, Gesamtzahl Seiten
 *   $perPage      – int, Beiträge pro Seite
 *
 * @package PTC_Theme
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

/* ─── Standardwerte ─── */
// Kit 1.3.0: Überschrift, Beschreibung und Übersichten (/kategorie, /tag, /autoren, /sitemap) aus dem Datenvertrag des Cores.
$listing     = theme_v4_listing(get_defined_vars());
$listingHtml = theme_v4_listing_index(get_defined_vars());
$pagination  = theme_v4_pagination(get_defined_vars(), 'ptc-blog-pagination__btn');
$posts       = theme_v4_localize_posts(isset($posts) && is_array($posts) ? $posts : [], $contentLocale ?? null);
$total       = $total       ?? 0;
$siteUrl     = ptc_site_url();

/* ─── Customizer-Einstellungen ─── */
$blogLayout      = ptc_customizer_get('blog', 'blog_layout',              'grid');
$blogColumns     = ptc_customizer_get('blog', 'blog_columns',             '3');
$showSidebar     = ptc_customizer_get('blog', 'blog_show_sidebar',        '1');
$showFeatured    = ptc_customizer_get('blog', 'blog_show_featured_image', '1');
$showExcerpt     = ptc_customizer_get('blog', 'blog_show_excerpt',        '1');
$showDate        = ptc_customizer_get('blog', 'blog_show_date',           '1');
$showAuthor      = ptc_customizer_get('blog', 'blog_show_author',         '1');
$showCategory    = ptc_customizer_get('blog', 'blog_show_category',       '1');
$heroTitle       = ptc_customizer_get('blog', 'blog_hero_title',          'Unser Blog');
$heroSubtitle    = ptc_customizer_get('blog', 'blog_hero_subtitle',       'Aktuelle Beiträge, Einblicke und Neuigkeiten');

/* ─── Archiv-Kontext ─── */
// Kategorie-, Schlagwort- und Autorenarchive sowie die Übersichten rendern über index.php → blog.php.
$isArchive      = !in_array($listing['kind'], ['', 'blog'], true);
$archiveRead    = static fn(mixed $source, string $key): string =>
    (string) (is_array($source) ? ($source[$key] ?? '') : (is_object($source) ? ($source->{$key} ?? '') : ''));
$activeCategory = $listing['kind'] === 'category' ? $archiveRead($category ?? null, 'slug') : '';
$activeTag      = $listing['kind'] === 'tag' ? $archiveRead($tag ?? null, 'slug') : '';

$pageTitle = $isArchive ? $listing['title'] : (string) $heroTitle;
if ($listing['kind'] === 'category') {
    $pageTitle = theme_v4_t('Kategorie', 'Category') . ': ' . $pageTitle;
} elseif ($listing['kind'] === 'tag') {
    $pageTitle = theme_v4_t('Schlagwort', 'Tag') . ': ' . $pageTitle;
}
if ($isArchive) {
    $heroSubtitle = $listing['description'];
}

/* ─── Sidebar-Daten ─── */
// Kategorien und Schlagwörter aus den gecachten Core-Übersichten: nur Einträge mit veröffentlichten Beiträgen in der
// Seitensprache (leere Kategorien liefern 404), mit den echten Slugs. Bisher las die Seitenleiste 500 Tag-Listen je
// Aufruf, verlinkte Namen statt Slugs und brach bei rein numerischen Schlagwörtern mit einem TypeError ab.
$categories = [];
$tagCloud   = [];
if ($showSidebar) {
    $categories = theme_v4_category_items($contentLocale ?? null, 15);
    $tagCloud   = ptc_tag_cloud($contentLocale ?? null, 20);
}

$gridClass = $blogLayout === 'list'
    ? 'ptc-blog-grid ptc-blog-grid--list'
    : 'ptc-blog-grid ptc-blog-grid--cols-' . ((int) $blogColumns);
?>

<!-- ── Blog Hero ── -->
<section class="ptc-blog-hero">
    <div class="ptc-container">
        <h1><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if ((string) $heroSubtitle !== '') : ?>
            <p><?php echo htmlspecialchars($heroSubtitle, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <div class="ptc-blog-hero__meta">
            <?php if ($listingHtml === '') : ?><span><?php echo (int) $total; ?> <?php echo theme_v4_e((int) $total === 1 ? theme_v4_t('Beitrag', 'post') : theme_v4_t('Beiträge', 'posts')); ?></span><?php endif; ?>
            <?php if ($isArchive) : ?>
                <?php if ($listingHtml === '') : ?><span aria-hidden="true">·</span><?php endif; ?>
                <a href="<?php echo theme_v4_e(theme_v4_localized_url('/blog')); ?>"><?php echo theme_v4_e(theme_v4_t('Alle anzeigen', 'Show all')); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ── Blog Content ── -->
<div class="ptc-blog-content">
    <div class="ptc-container">
        <div class="ptc-blog-layout<?php echo $showSidebar ? ' ptc-blog-layout--with-sidebar' : ''; ?>">

            <!-- Posts -->
            <div class="ptc-blog-posts">
                <?php if ($listingHtml !== '') : ?>
                    <?php echo $listingHtml; // maskiert ?>
                    <?php echo $pagination; // Übersichten blättern ab 18 Einträgen, maskiert ?>
                <?php elseif ($posts !== []) : ?>
                    <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
                    <?php if ($archivePosts !== '') : ?>
                    <?php echo $archivePosts; // maskiert ?>
                    <?php else : ?>
                    <div class="<?php echo $gridClass; ?>">
                        <?php foreach ($posts as $post) :
                            $p         = (array) $post;
                            $pTitle    = htmlspecialchars((string) ($p['title'] ?? 'Beitrag'), ENT_QUOTES, 'UTF-8');
                            $pExcerpt  = htmlspecialchars(theme_v4_list_excerpt($p, 160), ENT_QUOTES, 'UTF-8');
                            $pDate     = ptc_format_date($p['published_at'] ?? '');
                            $pCat      = htmlspecialchars((string) ($p['category_name'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $pCatSlug  = (string) ($p['category_slug'] ?? '');
                            $pImage    = ptc_safe_url((string) ($p['featured_image'] ?? ''));
                            $pUrl      = htmlspecialchars(theme_post_url($post), ENT_QUOTES, 'UTF-8');
                            $pAuthor   = htmlspecialchars((string) ($p['author_name'] ?? theme_v4_t('Redaktion', 'Editorial team')), ENT_QUOTES, 'UTF-8');
                            $pTags     = theme_v4_post_tags($p) /* Slugs des Cores statt Namen */;
                            $hasImage  = $showFeatured && $pImage !== '' && !str_starts_with($pImage, '#');
                        ?>
                        <article class="ptc-blog-card<?php echo $hasImage ? ' ptc-blog-card--has-image' : ''; ?>">
                            <?php if ($hasImage) : ?>
                            <a href="<?php echo $pUrl; ?>" class="ptc-blog-card__image" tabindex="-1" aria-hidden="true">
                                <?php echo theme_v4_img($pImage, '', ['item' => $post, 'sizes' => '(max-width: 768px) 100vw, 400px']); ?>
                            </a>
                            <?php endif; ?>
                            <div class="ptc-blog-card__body">
                                <?php theme_v4_card('title'); // Reihenfolge: Theme-Editor, Übersichten ?>
                                <?php echo theme_v4_sponsored($post); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                                <h2 class="ptc-blog-card__title">
                                    <a href="<?php echo $pUrl; ?>"><?php echo $pTitle; ?></a>
                                </h2>
                                <?php theme_v4_card('terms'); ?>
                                <div class="ptc-blog-card__tags-row">
                                    <?php if ($showCategory && $pCat !== '' && $pCatSlug !== '') : ?>
                                        <a href="<?php echo htmlspecialchars(ptc_archive_url('category', $pCatSlug), ENT_QUOTES, 'UTF-8'); ?>"
                                           class="ptc-blog-card__category"><?php echo $pCat; ?></a>
                                    <?php endif; ?>
                                    <?php foreach ($pTags as $pTag) :
                                        $tEsc = htmlspecialchars($pTag['name'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                        <a href="<?php echo htmlspecialchars($pTag['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                           class="ptc-blog-card__tag"><?php echo $tEsc; ?></a>
                                    <?php endforeach; ?>
                                </div>
                                <?php theme_v4_card('excerpt'); ?>
                                <?php if ($showExcerpt && $pExcerpt) : ?>
                                    <p class="ptc-blog-card__excerpt"><?php echo $pExcerpt; ?></p>
                                <?php endif; ?>
                                <?php theme_v4_card('meta'); ?>
                                <div class="ptc-blog-card__footer">
                                    <?php if ($showAuthor) : ?>
                                        <span class="ptc-blog-card__author"><span aria-hidden="true">👤</span> <?php echo $pAuthor; ?></span>
                                    <?php endif; ?>
                                    <?php if ($showDate && $pDate) : ?>
                                        <span class="ptc-blog-card__date"><span aria-hidden="true">📅</span> <?php echo htmlspecialchars($pDate, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php theme_v4_card(null); ?>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Paginierung -->
                    <?php echo $pagination; // maskiert ?>

                <?php else : ?>
                    <!-- Empty State -->
                    <div class="ptc-blog-empty">
                        <p class="ptc-empty-icon" aria-hidden="true">📭</p>
                        <p><strong><?php echo theme_v4_e(theme_v4_copy('blog_empty', 'Keine Artikel gefunden', 'No articles found')); ?></strong></p>
                        <?php if ($isArchive) : ?>
                            <p><?php echo theme_v4_e(theme_v4_copy('blog_empty_archive', 'Für diese Auswahl gibt es noch keine Beiträge.', 'There are no posts for this selection yet.')); ?></p>
                            <a href="<?php echo htmlspecialchars($siteUrl, ENT_QUOTES, 'UTF-8'); ?>/blog"
                               class="btn-ptc btn-ptc-primary ptc-section-cta--spaced"><?php echo theme_v4_e(theme_v4_t('Alle Artikel anzeigen', 'Show all articles')); ?></a>
                        <?php else : ?>
                            <p><?php echo theme_v4_e(theme_v4_copy('blog_empty_text', 'Die ersten Artikel erscheinen hier, sobald sie veröffentlicht werden.', 'The first articles will appear here once they are published.')); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <?php if ($showSidebar) : ?>
            <aside class="ptc-blog-sidebar" aria-label="Blog Sidebar">

                <!-- Suche -->
                <div class="ptc-blog-sidebar__widget">
                    <h2 class="ptc-blog-sidebar__title" id="ptc-sidebar-search-title"><span aria-hidden="true">🔍</span> <?php echo theme_v4_e(theme_v4_copy('sidebar_search_heading', 'Suche', 'Search')); ?></h2>
                    <form action="<?php echo theme_v4_e(theme_v4_localized_url('/search')); ?>" method="GET" role="search" aria-labelledby="ptc-sidebar-search-title">
                        <div class="ptc-blog-sidebar__search">
                            <input type="search" name="q" placeholder="<?php echo theme_v4_e(theme_v4_t('Artikel suchen …', 'Search articles …')); ?>" autocomplete="off" aria-label="<?php echo theme_v4_e(theme_v4_t('Suchbegriff', 'Search term')); ?>"
                                   value="<?php echo htmlspecialchars(is_string($_GET['q'] ?? null) ? $_GET['q'] : '', ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" aria-label="<?php echo theme_v4_e(theme_v4_t('Suchen', 'Search')); ?>"><span aria-hidden="true">🔍</span></button>
                        </div>
                    </form>
                </div>

                <!-- Kategorien -->
                <?php if (!empty($categories)) : ?>
                <div class="ptc-blog-sidebar__widget">
                    <h2 class="ptc-blog-sidebar__title"><span aria-hidden="true">📂</span> <?php echo theme_v4_e(theme_v4_copy('sidebar_categories_heading', 'Kategorien', 'Categories')); ?></h2>
                    <ul class="ptc-blog-sidebar__list">
                        <?php foreach ($categories as $cat) :
                            $cName  = htmlspecialchars($cat['label'], ENT_QUOTES, 'UTF-8');
                            $cSlug  = $cat['slug'];
                            $cCount = $cat['count'];
                            $isActive = ($activeCategory !== '' && $activeCategory === $cSlug);
                        ?>
                        <li<?php echo $isActive ? ' class="active"' : ''; ?>>
                            <a href="<?php echo htmlspecialchars($cat['url'], ENT_QUOTES, 'UTF-8'); ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                <?php echo $cName; ?>
                                <span class="ptc-blog-sidebar__count"><?php echo $cCount; ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Tags -->
                <?php if (!empty($tagCloud)) : ?>
                <div class="ptc-blog-sidebar__widget">
                    <h2 class="ptc-blog-sidebar__title"><span aria-hidden="true">🏷️</span> <?php echo theme_v4_e(theme_v4_copy('sidebar_tags_heading', 'Tags', 'Tags')); ?></h2>
                    <div class="ptc-blog-sidebar__tags">
                        <?php foreach ($tagCloud as $cloudTag) :
                            $tEsc    = htmlspecialchars($cloudTag['label'], ENT_QUOTES, 'UTF-8');
                            $isActive = ($activeTag !== '' && $activeTag === $cloudTag['slug']);
                        ?>
                        <a href="<?php echo htmlspecialchars($cloudTag['url'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="ptc-tag<?php echo $isActive ? ' ptc-tag--active' : ''; ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>><?php echo $tEsc; ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </aside>
            <?php endif; ?>

        </div>
    </div>
</div>
