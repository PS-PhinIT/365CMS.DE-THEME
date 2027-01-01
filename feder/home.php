<?php
declare(strict_types=1);

/**
 * Feder – Startseite
 *
 * Intro (Autor:in) → hervorgehobener neuester Beitrag → Beitragsliste nach Jahren
 * → Themen → Newsletter-Box. Der Router übergibt bei der Home-Route keine Daten,
 * daher werden Beiträge hier über die Theme-Helfer geladen.
 *
 * @package Feder_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$siteTitle = feder_site_title();
$authorName = feder_text('feder_author', 'author_name') ?: $siteTitle;
$authorRole = feder_text('feder_author', 'author_role');
$authorImage = feder_media_url(feder_text('feder_author', 'author_image'));
$authorUrl = feder_text('feder_author', 'author_url', '/ueber-uns');

$introKicker = feder_text_t('feder_home', 'intro_kicker', 'Willkommen im Blog', 'Welcome to the blog');
$introHeadline = feder_text('feder_home', 'intro_headline', (string) Feder_Theme::instance()->getConfig('intro_headline', '')) ?: $siteTitle;
$introText = feder_text('feder_home', 'intro_text', (string) Feder_Theme::instance()->getConfig('intro_text', ''));

$showFeatured = feder_flag('feder_home', 'show_featured', true);
$streamCount = (int) feder_css_number(feder_setting('feder_home', 'stream_count', 8), 8, 3, 20);
$showReadingTime = feder_flag('feder_article', 'show_reading_time', true);

$featured = $showFeatured ? (feder_get_posts(['limit' => 1])[0] ?? null) : null;
$stream = feder_get_posts(['limit' => $streamCount, 'exclude' => $featured !== null ? [(int) $featured->id] : []]);
$totalPosts = feder_count_posts();
$topics = feder_flag('feder_home', 'show_topics', true) ? feder_get_categories(12) : [];
$socialLinks = feder_social_links();
?>

<section class="fdr-intro fdr-measure" aria-labelledby="fdr-intro-title">
    <div class="fdr-intro__portrait" aria-hidden="true">
        <?php if ($authorImage !== '') : ?>
            <img src="<?php echo feder_e($authorImage); ?>" alt="" width="96" height="96" loading="eager" decoding="async">
        <?php else : ?>
            <span><?php echo feder_e(feder_initials($authorName)); ?></span>
        <?php endif; ?>
    </div>
    <?php if ($introKicker !== '') : ?>
        <p class="fdr-kicker"><?php echo feder_e($introKicker); ?></p>
    <?php endif; ?>
    <h1 class="fdr-intro__title" id="fdr-intro-title"><?php echo feder_e($introHeadline); ?></h1>
    <?php if ($introText !== '') : ?>
        <p class="fdr-intro__text"><?php echo nl2br(feder_e($introText), false); ?></p>
    <?php endif; ?>
    <p class="fdr-intro__byline">
        <span class="fdr-intro__author"><?php echo feder_e($authorName); ?></span>
        <?php if ($authorRole !== '') : ?><span class="fdr-dot" aria-hidden="true">·</span><span><?php echo feder_e($authorRole); ?></span><?php endif; ?>
        <?php if (feder_safe_url($authorUrl) !== '' && theme_v4_link_available(feder_url($authorUrl))) : ?>
            <span class="fdr-dot" aria-hidden="true">·</span><a href="<?php echo feder_e(feder_url($authorUrl)); ?>"><?php echo feder_e(feder_t('Mehr über mich', 'More about me')); ?></a>
        <?php endif; ?>
    </p>
    <?php if ($socialLinks !== []) : ?>
        <ul class="fdr-social fdr-social--center" aria-label="<?php echo feder_e(feder_t('Profile und Feed', 'Profiles and feed')); ?>">
            <?php foreach ($socialLinks as $link) : ?>
                <li><a href="<?php echo feder_e($link['url']); ?>"<?php echo preg_match('#^https?://#i', $link['url']) === 1 && $link['icon'] !== 'rss' ? ' target="_blank" rel="me noopener noreferrer"' : ''; ?>><?php echo feder_icon($link['icon']); ?><span class="fdr-visually-hidden"><?php echo feder_e($link['label']); ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php theme_v4_section('featured'); // Reihenfolge: Theme-Editor, Startseite ?>
<?php if ($featured !== null) :
    $featuredUrl = feder_post_link($featured);
    $featuredImage = feder_media_url($featured->featured_image ?? '');
    $featuredExcerpt = feder_excerpt($featured, 260);
    $featuredCategory = trim((string) ($featured->category_name ?? ''));
    ?>
    <section class="fdr-featured fdr-wide" aria-labelledby="fdr-featured-title">
        <article class="fdr-featured__card<?php echo $featuredImage === '' ? ' fdr-featured__card--text' : ''; ?>">
            <?php if ($featuredImage !== '') : ?>
                <a class="fdr-featured__media" href="<?php echo feder_e($featuredUrl); ?>" tabindex="-1" aria-hidden="true">
                    <?php echo feder_img($featuredImage, '', ['lcp' => true, 'item' => $featured], 960, 540); ?>
                </a>
            <?php endif; ?>
            <div class="fdr-featured__body">
                <p class="fdr-kicker">
                    <span><?php echo feder_e(feder_t('Neu', 'New')); ?></span>
                    <?php if ($featuredCategory !== '') : ?>
                        <span class="fdr-dot" aria-hidden="true">·</span>
                        <a href="<?php echo feder_e(feder_archive_url('category', (string) ($featured->category_slug ?? ''))); ?>"><?php echo feder_e($featuredCategory); ?></a>
                    <?php endif; ?>
                </p>
                <?php echo theme_v4_sponsored($featured); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                <h2 class="fdr-featured__title" id="fdr-featured-title"><a href="<?php echo feder_e($featuredUrl); ?>"><?php echo feder_e((string) ($featured->title ?? '')); ?></a></h2>
                <?php if ($featuredExcerpt !== '') : ?>
                    <p class="fdr-featured__excerpt"><?php echo feder_e($featuredExcerpt); ?></p>
                <?php endif; ?>
                <p class="fdr-meta">
                    <time datetime="<?php echo feder_e(feder_format_date($featured->published_at ?? $featured->created_at ?? '', 'iso')); ?>"><?php echo feder_e(feder_format_date($featured->published_at ?? $featured->created_at ?? '')); ?></time>
                    <?php if ($showReadingTime) : ?>
                        <span class="fdr-dot" aria-hidden="true">·</span><span><?php echo feder_e(sprintf(feder_t('%d Min. Lesezeit', '%d min read'), feder_reading_time((string) ($featured->content ?? '')))); ?></span>
                    <?php endif; ?>
                </p>
                <a class="fdr-link-arrow" href="<?php echo feder_e($featuredUrl); ?>"><?php echo feder_e(feder_t('Weiterlesen', 'Read more')); ?><?php echo feder_icon('arrow'); ?></a>
            </div>
        </article>
    </section>
<?php endif; ?>

<?php theme_v4_section('stream'); ?>
<section class="fdr-stream fdr-measure" aria-labelledby="fdr-stream-title">
    <h2 class="fdr-section-title" id="fdr-stream-title"><?php echo feder_e(feder_text_t('feder_home', 'stream_heading', 'Neueste Texte', 'Latest posts')); ?></h2>

    <?php if ($stream === [] && $featured === null) : ?>
        <p class="fdr-empty"><?php echo feder_e(feder_t('Noch keine Beiträge veröffentlicht.', 'No posts published yet.')); ?></p>
    <?php elseif ($stream !== []) : ?>
        <?php
        $currentYear = '';
        $listOpen = false;
        foreach ($stream as $item) :
            $year = feder_format_date($item->published_at ?? $item->created_at ?? '', 'year');
            if ($year !== $currentYear) :
                if ($listOpen) {
                    echo '</ol>';
                }
                $currentYear = $year;
                $listOpen = true;
                ?>
                <h3 class="fdr-year"><?php echo feder_e($year); ?></h3>
                <ol class="fdr-postlist">
            <?php endif;
            $itemUrl = feder_post_link($item);
            $itemCategory = trim((string) ($item->category_name ?? ''));
            ?>
            <li class="fdr-postlist__item">
                <article>
                    <time class="fdr-postlist__date" datetime="<?php echo feder_e(feder_format_date($item->published_at ?? $item->created_at ?? '', 'iso')); ?>"><?php echo feder_e(feder_format_date($item->published_at ?? $item->created_at ?? '', 'day')); ?></time>
                    <div class="fdr-postlist__body">
                        <?php echo theme_v4_sponsored($item); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                        <h4 class="fdr-postlist__title"><a href="<?php echo feder_e($itemUrl); ?>"><?php echo feder_e((string) ($item->title ?? '')); ?></a></h4>
                        <?php $itemExcerpt = feder_excerpt($item, 150); ?>
                        <?php if ($itemExcerpt !== '') : ?>
                            <p class="fdr-postlist__excerpt"><?php echo feder_e($itemExcerpt); ?></p>
                        <?php endif; ?>
                        <p class="fdr-meta">
                            <?php if ($itemCategory !== '') : ?>
                                <a href="<?php echo feder_e(feder_archive_url('category', (string) ($item->category_slug ?? ''))); ?>"><?php echo feder_e($itemCategory); ?></a>
                            <?php endif; ?>
                            <?php if ($showReadingTime) : ?>
                                <?php if ($itemCategory !== '') : ?><span class="fdr-dot" aria-hidden="true">·</span><?php endif; ?>
                                <span><?php echo feder_e(sprintf(feder_t('%d Min.', '%d min'), feder_reading_time((string) ($item->content ?? '')))); ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                </article>
            </li>
        <?php endforeach; ?>
        <?php if ($listOpen) : ?>
            </ol>
        <?php endif; ?>

        <?php if ($totalPosts > count($stream) + ($featured !== null ? 1 : 0)) : ?>
            <p class="fdr-stream__more"><a class="fdr-button fdr-button--ghost" href="<?php echo feder_e(theme_v4_localized_url('/blog')); ?>"><?php echo feder_e(sprintf(feder_t('Alle %d Texte ansehen', 'View all %d posts'), (int) $totalPosts)); ?><?php echo feder_icon('arrow'); ?></a></p>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php theme_v4_section('topics'); ?>
<?php if ($topics !== []) : ?>
    <section class="fdr-topics fdr-measure" aria-labelledby="fdr-topics-title">
        <h2 class="fdr-section-title" id="fdr-topics-title"><?php echo feder_e(feder_text_t('feder_home', 'topics_heading', 'Themen', 'Topics')); ?></h2>
        <ul class="fdr-chips">
            <?php foreach ($topics as $topic) : ?>
                <li><a class="fdr-chip" href="<?php echo feder_e($topic['url']); ?>"><?php echo feder_e($topic['name']); ?><span class="fdr-chip__count"><?php echo (int) $topic['count']; ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php theme_v4_section('newsletter'); ?>
<?php if (feder_flag('feder_home', 'show_newsletter', true)) :
    $boxHeading = feder_text_t('feder_home', 'newsletter_heading', 'Neue Texte per E-Mail', 'New posts by email');
    $boxText = feder_text('feder_home', 'newsletter_text');
    $boxLabel = feder_text_t('feder_home', 'newsletter_cta_label', 'Newsletter abonnieren', 'Subscribe to the newsletter');
    // Standardziel ist das Core-Modul Newsletter (/newsletter); der Button erscheint nur, wenn das Ziel existiert.
    $boxUrl = feder_safe_url(feder_text('feder_home', 'newsletter_cta_url', '/newsletter'));
    $boxUrl = $boxUrl !== '' && theme_v4_link_available(feder_url($boxUrl)) ? $boxUrl : '';
    ?>
    <aside class="fdr-note fdr-measure" aria-label="<?php echo feder_e($boxHeading); ?>">
        <h2 class="fdr-note__title"><?php echo feder_e($boxHeading); ?></h2>
        <?php if ($boxText !== '') : ?>
            <p><?php echo feder_e($boxText); ?></p>
        <?php endif; ?>
        <div class="fdr-note__actions">
            <?php if ($boxUrl !== '' && $boxLabel !== '') : ?>
                <a class="fdr-button" href="<?php echo feder_e(feder_url($boxUrl)); ?>"><?php echo feder_e($boxLabel); ?></a>
            <?php endif; ?>
            <?php if (feder_flag('feder_author', 'show_rss', true)) : ?>
                <a class="fdr-button fdr-button--ghost" href="<?php echo feder_e(feder_feed_url()); ?>"><?php echo feder_icon('rss'); ?><span>RSS-Feed</span></a>
            <?php endif; ?>
        </div>
    </aside>
<?php endif; ?>
<?php theme_v4_section(null); ?>
