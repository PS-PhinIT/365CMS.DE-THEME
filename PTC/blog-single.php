<?php
/**
 * PTC Theme – Einzelner Blogbeitrag
 *
 * Vom Router bereitgestellte Variable:
 *   $post – stdObject mit Post-Daten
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

if (empty($post)) {
    // Header ist bereits gesendet (der Core rendert header.php vorher) – kein Location-Header mehr möglich.
    if (!headers_sent()) {
        http_response_code(404);
    }
    require __DIR__ . '/404.php';
    return;
}
$post = is_array($post) ? (object) $post : $post;

$siteUrl = ptc_site_url();

/* ─── Customizer-Einstellungen ─── */
$showFeatured    = ptc_customizer_get('blog', 'blog_single_show_featured',     '1');
$showAuthor      = ptc_customizer_get('blog', 'blog_single_show_author',       '1');
$showDate        = ptc_customizer_get('blog', 'blog_single_show_date',         '1');
$showTags        = ptc_customizer_get('blog', 'blog_single_show_tags',         '1');
$showRelated     = ptc_customizer_get('blog', 'blog_single_show_related',      '1');
$showReadingTime = ptc_customizer_get('blog', 'blog_single_show_reading_time', '1');

/* ─── Post-Daten aufbereiten ─── */
$pTitleRaw = (string) ($post->title ?? '');
$pTitle    = htmlspecialchars($pTitleRaw, ENT_QUOTES, 'UTF-8');
$pContent  = (string) ($post->content ?? '');
$pExcerpt  = htmlspecialchars(strip_tags((string) ($post->excerpt ?? '')), ENT_QUOTES, 'UTF-8');
$pDateLong = ptc_format_date($post->published_at ?? '', 'd.m.Y');
$pDateIso  = htmlspecialchars(ptc_format_date($post->published_at ?? '', 'c'), ENT_QUOTES, 'UTF-8');
$pAuthorRaw = (string) ($post->author_name ?? theme_v4_t('Redaktion', 'Editorial team'));
$pAuthor   = htmlspecialchars($pAuthorRaw, ENT_QUOTES, 'UTF-8');
$pAuthIni  = htmlspecialchars(mb_strtoupper(mb_substr($pAuthorRaw, 0, 2)), ENT_QUOTES, 'UTF-8');
$pCat      = htmlspecialchars((string) ($post->category_name ?? ''), ENT_QUOTES, 'UTF-8');
$pCatSlug  = (string) ($post->category_slug ?? '');
$pViews    = (int) ($post->views ?? 0);
$pImage    = ptc_safe_url((string) ($post->featured_image ?? ''));
$pImage    = str_starts_with($pImage, '#') ? '' : $pImage;
$pTags     = theme_v4_post_tags($post); // Slugs des Cores: /tag/<Name> endete bei Umlauten und Leerzeichen auf 404

/* ─── Lesezeit ─── */
$wordCount = str_word_count(strip_tags($pContent));
$readMins  = max(1, (int) ceil($wordCount / 200));

/* ─── Verwandte Beiträge ─── */
$relatedPosts = [];
if ($showRelated) {
    try {
        $db     = \CMS\Database::instance();
        $prefix = $db->getPrefix();
        $catId  = (int) ($post->category_id ?? 0);
        $postId = (int) ($post->id ?? 0);
        if ($catId > 0) {
            // Ein Query mit JOIN (keine N+1-Schleife), nur öffentlich sichtbare Beiträge: Core-Filter, damit geplante
            // Beiträge (published_at in der Zukunft) nicht vorzeitig als „verwandt“ mit Titel und Auszug erscheinen.
            $stmt = $db->execute(
                "SELECT p.id, p.title, p.title_en, p.slug, p.slug_en, p.excerpt, p.excerpt_en, p.published_at, p.created_at, p.featured_image,
                        " . theme_v4_sponsored_column('p') . ", c.name AS category_name
                 FROM {$prefix}posts p
                 LEFT JOIN {$prefix}post_categories c ON c.id = p.category_id
                 WHERE p.category_id = ? AND p.id != ? AND " . (function_exists('cms_post_publication_where') ? cms_post_publication_where('p') : "p.status = 'published'") . " AND " . theme_v4_post_locale_sql('p', theme_v4_locale($contentLocale ?? null)) . "
                 ORDER BY p.published_at DESC
                 LIMIT 3",
                [$catId, $postId]
            );
            $relatedPosts = theme_v4_localize_posts($stmt->fetchAll() ?: []);
        }
    } catch (\Throwable $e) {
        // Keine verwandten Beiträge bei Fehler
    }
}
?>

<!-- ── Breadcrumb ── -->
<nav class="ptc-breadcrumb" aria-label="Breadcrumb">
    <div class="ptc-container">
        <a href="<?php echo htmlspecialchars($siteUrl, ENT_QUOTES, 'UTF-8'); ?>/"><?php echo theme_v4_e(theme_v4_t('Startseite', 'Home')); ?></a>
        <span class="ptc-breadcrumb__sep" aria-hidden="true">›</span>
        <a href="<?php echo theme_v4_e(theme_v4_localized_url('/blog')); ?>">Blog</a>
        <?php if ($pCat && $pCatSlug !== '') : ?>
            <span class="ptc-breadcrumb__sep" aria-hidden="true">›</span>
            <a href="<?php echo htmlspecialchars(ptc_archive_url('category', $pCatSlug), ENT_QUOTES, 'UTF-8'); ?>"><?php echo $pCat; ?></a>
        <?php endif; ?>
        <span class="ptc-breadcrumb__sep" aria-hidden="true">›</span>
        <span class="ptc-breadcrumb__current" aria-current="page"><?php echo $pTitle; ?></span>
    </div>
</nav>

<!-- ── Article ── -->
<article class="ptc-article ptc-prose--constrained">
    <div class="ptc-container">

        <!-- Article Header -->
        <header class="ptc-article__header">
            <?php if ($pCat && $pCatSlug !== '') : ?>
                <a href="<?php echo htmlspecialchars(ptc_archive_url('category', $pCatSlug), ENT_QUOTES, 'UTF-8'); ?>"
                   class="ptc-article__category"><?php echo $pCat; ?></a>
            <?php endif; ?>

            <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
            <h1 class="ptc-article__title"><?php echo $pTitle; ?></h1>

            <?php if ($pExcerpt) : ?>
                <p class="ptc-article__intro"><?php echo $pExcerpt; ?></p>
            <?php endif; ?>

            <div class="ptc-article__meta">
                <?php if ($showAuthor) : ?>
                    <div class="ptc-article__author">
                        <span class="ptc-article__avatar" aria-hidden="true"><?php echo $pAuthIni; ?></span>
                        <span><?php echo $pAuthor; ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($showDate && $pDateLong) : ?>
                    <time datetime="<?php echo $pDateIso; ?>"><span aria-hidden="true">📅</span> <?php echo htmlspecialchars($pDateLong, ENT_QUOTES, 'UTF-8'); ?></time>
                <?php endif; ?>
                <?php if ($showReadingTime) : ?>
                    <span><span aria-hidden="true">📖</span> <?php echo $readMins; ?> <?php echo theme_v4_e(theme_v4_t('Min. Lesezeit', 'min read')); ?></span>
                <?php endif; ?>
                <?php if ($pViews > 0) : ?>
                    <span><span aria-hidden="true">👁️</span> <?php echo number_format($pViews, 0, ',', '.'); ?> <?php echo theme_v4_e(theme_v4_t('Aufrufe', 'views')); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <!-- Featured Image -->
        <?php if ($showFeatured && $pImage) : ?>
        <figure class="ptc-article__featured">
            <?php // LCP-Bild: width/height, fetchpriority="high" statt lazy, Fokus-Punkt (4.1.0) ?>
            <?php echo theme_v4_img($pImage, $pTitleRaw, ['lcp' => true, 'item' => $post, 'sizes' => '(max-width: 900px) 100vw, 900px']); ?>
        </figure>
        <?php endif; ?>

        <!-- Article Content -->
        <?php echo theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
        <div class="ptc-article__content ptc-prose sun-editor-editable" data-photoswipe>
            <?php
            // Vom Core gerendertes und bereinigtes HTML (Editor.js inkl. <picture>, Formular- und Download-Blöcke)
            // unverändert ausgeben; das frühere strip_tags() zerstörte Blöcke mit <picture>, <form>, <button>, <svg>.
            echo theme_v4_content($post, $pContent);
            ?>
        </div>

        <!-- Boxen unter dem Text -->
        <?php theme_v4_box('terms'); // Reihenfolge: Theme-Editor, Beiträge ?>
        <?php if ($showTags && !empty($pTags)) : ?>
        <div class="ptc-article__tags">
            <span><span aria-hidden="true">🏷️</span> <?php echo theme_v4_e(theme_v4_copy('post_tags_heading', 'Tags:', 'Tags:')); ?></span>
            <?php foreach ($pTags as $tag) :
                $tEsc = htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8');
            ?>
            <a href="<?php echo htmlspecialchars($tag['url'], ENT_QUOTES, 'UTF-8'); ?>"
               class="ptc-tag"><?php echo $tEsc; ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php theme_v4_box('share'); ?>
        <?php echo theme_v4_share($post); // maskiert ?>
        <?php theme_v4_box('back'); ?>
        <?php if (theme_v4_flag('posts', 'show_back', true)) : ?>
        <div class="ptc-article__actions">
            <a href="<?php echo theme_v4_e(theme_v4_localized_url('/blog')); ?>"
               class="ptc-btn ptc-btn--outline"><?php echo theme_v4_e(theme_v4_copy('post_back_link', '← Zurück zum Blog', '← Back to the blog')); ?></a>
        </div>
        <?php endif; ?>
        <?php theme_v4_box('comments'); ?>
        <?php echo theme_v4_comments($post, theme_v4_flag('blog', 'blog_single_show_comments')); // Kommentare, maskiert ?>
        <?php theme_v4_box(null); ?>

    </div>
</article>

<!-- ── Verwandte Beiträge ── -->
<?php if ($showRelated && !empty($relatedPosts)) : ?>
<section class="ptc-related">
    <div class="ptc-container">
        <h2><span aria-hidden="true">📌</span> <?php echo theme_v4_e(theme_v4_copy('related_heading', 'Ähnliche Beiträge', 'Related posts')); ?></h2>
        <div class="ptc-related__grid">
            <?php foreach ($relatedPosts as $rel) :
                $rArr   = (array) $rel;
                $rTitle = htmlspecialchars((string) ($rArr['title'] ?? ''), ENT_QUOTES, 'UTF-8');
                $rImage = ptc_safe_url((string) ($rArr['featured_image'] ?? ''));
                $rImage = str_starts_with($rImage, '#') ? '' : $rImage;
                $rDate  = ptc_format_date($rArr['published_at'] ?? '');
                $rCat   = htmlspecialchars((string) ($rArr['category_name'] ?? ''), ENT_QUOTES, 'UTF-8');
                $rUrl   = htmlspecialchars(theme_post_url($rel), ENT_QUOTES, 'UTF-8');
                $rExcerpt = (string) ($rArr['excerpt'] ?? '');
                if (mb_strlen($rExcerpt) > 100) {
                    $rExcerpt = mb_substr($rExcerpt, 0, 97) . '…';
                }
                $rExcerpt = htmlspecialchars(strip_tags($rExcerpt), ENT_QUOTES, 'UTF-8');
            ?>
            <article class="ptc-related__card">
                <?php if ($rImage) : ?>
                <a href="<?php echo $rUrl; ?>" class="ptc-related__image" tabindex="-1" aria-hidden="true">
                    <?php echo theme_v4_img($rImage, '', ['item' => $rel]); ?>
                </a>
                <?php endif; ?>
                <div class="ptc-related__body">
                    <?php if ($rCat) : ?>
                        <span class="ptc-blog-card__category"><?php echo $rCat; ?></span>
                    <?php endif; ?>
                    <?php echo theme_v4_sponsored($rel); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <h3><a href="<?php echo $rUrl; ?>"><?php echo $rTitle; ?></a></h3>
                    <?php if ($rExcerpt) : ?>
                        <p><?php echo $rExcerpt; ?></p>
                    <?php endif; ?>
                    <?php if ($rDate) : ?>
                        <span class="ptc-related__date"><span aria-hidden="true">📅</span> <?php echo htmlspecialchars($rDate, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
