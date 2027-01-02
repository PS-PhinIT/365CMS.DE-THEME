<?php
declare(strict_types=1);

/**
 * Rundschau – Meldungsarchiv (Alle Meldungen, Ressort, Thema, Autor:in, Übersichten)
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $posts (Objekte), $currentPage, $totalPages,
 * optional $total, $category / $tag (Arrays), $author (Array), $query,
 * $isOverview + $overviewItems (Kategorie-/Schlagwort-Übersicht).
 *
 * @package Rundschau_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$posts = isset($posts) && is_array($posts) ? theme_v4_localize_posts($posts, $contentLocale ?? null) : [];
$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));
$total = (int) ($total ?? count($posts));
$archiveQuery = isset($query) && is_string($query) ? trim($query) : '';
$isOverview = !empty($isOverview);
$overviewItems = isset($overviewItems) && is_array($overviewItems) ? $overviewItems : [];
$showSidebar = rundschau_flag('layout', 'show_sidebar', true);

$kicker = theme_v4_copy('blog_eyebrow', 'Archiv', 'Archive');
$title = theme_v4_copy('blog_title', 'Alle Meldungen', 'All news');
$description = '';
$ressortClass = '';
$searchable = false;
$crumbs = [['label' => theme_v4_t('Startseite', 'Home'), 'url' => rundschau_url('/')]];

if (isset($author) && is_array($author)) {
    $kicker = theme_v4_t('Autor:in', 'Author');
    $title = trim((string) ($author['display_name'] ?? theme_v4_t('Autor:in', 'Author')));
    $description = trim((string) ($author['bio'] ?? ''));
} elseif (isset($category) && is_array($category)) {
    $kicker = $isOverview ? theme_v4_t('Übersicht', 'Overview') : theme_v4_t('Ressort', 'Section');
    $title = trim((string) ($category['name'] ?? theme_v4_t('Ressort', 'Section')));
    $description = trim((string) ($category['description'] ?? ''));
    $ressortClass = $isOverview ? '' : rundschau_ressort_class((string) ($category['slug'] ?? ''));
    $searchable = true;
    if (!$isOverview) {
        $crumbs[] = ['label' => theme_v4_t('Ressorts', 'Sections'), 'url' => rundschau_archive_url('category')];
    }
} elseif (isset($tag) && is_array($tag)) {
    $kicker = $isOverview ? theme_v4_t('Übersicht', 'Overview') : theme_v4_t('Thema', 'Topic');
    $title = trim((string) ($tag['name'] ?? theme_v4_t('Themen', 'Topics')));
    $description = trim((string) ($tag['description'] ?? ''));
    $searchable = true;
    if (!$isOverview) {
        $crumbs[] = ['label' => theme_v4_t('Themen A–Z', 'Topics A–Z'), 'url' => rundschau_archive_url('tag')];
    }
}

$popular = $showSidebar && !$isOverview ? rundschau_popular_posts(5, rundschau_int('rs_home', 'popular_days', 30, 0, 365)) : [];
$ressorts = $showSidebar && !$isOverview ? array_values(array_filter(rundschau_categories(), static fn(array $c): bool => $c['parent_id'] === 0 && $c['total'] > 0)) : [];
$formAction = (string) (parse_url(theme_v4_site_url(theme_v4_request_path()), PHP_URL_PATH) ?? '/'); // normalisiert statt REQUEST_URI
$authorAvatar = isset($author) && is_array($author) ? rundschau_media_url($author['avatar_url'] ?? '') : '';
?>

<header class="rs-pagehead <?php echo rundschau_e($ressortClass); ?>">
    <div class="rs-container">
        <nav class="rs-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
            <ol>
                <?php foreach ($crumbs as $crumb) : ?>
                    <li><a href="<?php echo rundschau_e($crumb['url']); ?>"><?php echo rundschau_e($crumb['label']); ?></a></li>
                <?php endforeach; ?>
                <li><span aria-current="page"><?php echo rundschau_e($title); ?></span></li>
            </ol>
        </nav>
        <div class="rs-pagehead__row">
            <?php if ($authorAvatar !== '') : ?>
                <img class="rs-pagehead__avatar" src="<?php echo rundschau_e($authorAvatar); ?>" alt="" width="72" height="72" loading="lazy" decoding="async">
            <?php endif; ?>
            <div>
                <p class="rs-pagehead__kicker"><?php echo rundschau_e($kicker); ?></p>
                <h1 class="rs-pagehead__title"><?php echo rundschau_e($title); ?></h1>
                <?php if ($description !== '') : ?>
                    <p class="rs-pagehead__text"><?php echo rundschau_e($description); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="rs-pagehead__tools">
            <p class="rs-meta"><?php echo (int) $total; ?> <?php echo $isOverview ? ($total === 1 ? theme_v4_t('Eintrag', 'entry') : theme_v4_t('Einträge', 'entries')) : ($total === 1 ? theme_v4_t('Meldung', 'news item') : theme_v4_t('Meldungen', 'news items')); ?><?php if ($totalPages > 1) : ?> <?php echo theme_v4_e(theme_v4_t('· Seite', '· page')); ?> <?php echo $currentPage; ?> <?php echo theme_v4_e(theme_v4_t('von', 'of')); ?> <?php echo $totalPages; ?><?php endif; ?></p>
            <?php if ($searchable) : ?>
                <form class="rs-searchform rs-searchform--compact" method="get" action="<?php echo rundschau_e($formAction); ?>" role="search">
                    <label for="rs-archive-q" class="rs-visually-hidden"><?php echo theme_v4_e(sprintf(theme_v4_t('In „%s“ suchen', 'Search in “%s”'), $title)); ?></label>
                    <input id="rs-archive-q" type="search" name="q" value="<?php echo rundschau_e($archiveQuery); ?>" placeholder="<?php echo theme_v4_e(sprintf(theme_v4_t('In „%s“ suchen …', 'Search in “%s” …'), $title)); ?>" maxlength="120">
                    <button type="submit" class="rs-button" aria-label="<?php echo theme_v4_e(theme_v4_t('Filtern', 'Filter')); ?>"><?php echo rundschau_icon('search'); ?><span><?php echo theme_v4_e(theme_v4_t('Filtern', 'Filter')); ?></span></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="rs-container rs-layout<?php echo ($showSidebar && !$isOverview) ? ' rs-layout--sidebar' : ''; ?>">
    <div class="rs-layout__main">
        <?php if ($isOverview) : ?>
            <?php if ($overviewItems === []) : ?>
                <p class="rs-empty"><?php echo theme_v4_e(theme_v4_t('Keine Einträge gefunden.', 'No entries found.')); ?></p>
            <?php else : ?>
                <ul class="rs-overview">
                    <?php foreach ($overviewItems as $item) :
                        $url = rundschau_safe_url((string) ($item['url'] ?? ''), '');
                        if ($url === '') {
                            continue;
                        }
                        $count = (int) ($item['count'] ?? 0);
                        $isCategory = isset($category);
                        ?>
                        <li>
                            <a class="rs-overview__card <?php echo $isCategory ? rundschau_e(rundschau_ressort_class((string) ($item['slug'] ?? ''))) : ''; ?>" href="<?php echo rundschau_e(rundschau_url($url)); ?>">
                                <span class="rs-overview__title"><?php echo $isCategory ? '' : '#'; ?><?php echo rundschau_e((string) ($item['title'] ?? '')); ?></span>
                                <?php if (trim((string) ($item['description'] ?? '')) !== '') : ?>
                                    <span class="rs-overview__text"><?php echo rundschau_e((string) $item['description']); ?></span>
                                <?php endif; ?>
                                <span class="rs-overview__count"><?php echo $count; ?> <?php echo $count === 1 ? theme_v4_t('Meldung', 'news item') : theme_v4_t('Meldungen', 'news items'); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php elseif ($posts === []) : ?>
            <div class="rs-empty">
                <p><?php echo $archiveQuery !== '' ? 'Keine Meldungen zu „' . rundschau_e($archiveQuery) . '“.' : theme_v4_e(theme_v4_copy('blog_empty', 'In diesem Bereich sind noch keine Meldungen erschienen.', 'No news has been published in this section yet.')); ?></p>
                <a class="rs-more" href="<?php echo rundschau_e(theme_v4_localized_url('/blog')); ?>"><?php echo theme_v4_e(theme_v4_t('Alle Meldungen', 'All news')); ?><?php echo rundschau_icon('arrow'); ?></a>
            </div>
        <?php else : ?>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <div class="rs-list">
                <?php foreach ($posts as $index => $item) :
                    $item = is_array($item) ? (object) $item : $item;
                    if (!is_object($item)) {
                        continue;
                    }
                    rundschau_teaser($item, $index === 0 && $currentPage === 1 && $archiveQuery === '' ? 'lead' : 'row', 'h2');
                endforeach; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php rundschau_pagination($currentPage, $totalPages); ?>
    </div>

    <?php if ($showSidebar && !$isOverview) : ?>
        <aside class="rs-layout__aside" aria-label="<?php echo theme_v4_e(theme_v4_t('Seitenleiste', 'Sidebar')); ?>">
            <?php if ($popular !== []) : ?>
                <section class="rs-box rs-box--popular" aria-labelledby="rs-aside-popular">
                    <h2 class="rs-box__title" id="rs-aside-popular"><?php echo rundschau_e(rundschau_text('rs_home', 'popular_heading', 'Meistgelesen')); ?></h2>
                    <ol class="rs-popular">
                        <?php foreach ($popular as $item) : ?>
                            <li class="rs-popular__item"><?php echo theme_v4_sponsored($item); ?><a href="<?php echo rundschau_e(rundschau_post_link($item)); ?>"><?php echo rundschau_e((string) ($item->title ?? '')); ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php endif; ?>
            <?php if ($ressorts !== []) : ?>
                <section class="rs-box" aria-labelledby="rs-aside-ressorts">
                    <h2 class="rs-box__title" id="rs-aside-ressorts"><?php echo theme_v4_e(theme_v4_t('Ressorts', 'Sections')); ?></h2>
                    <ul class="rs-ressortlist">
                        <?php foreach ($ressorts as $ressort) : ?>
                            <li class="<?php echo rundschau_e(rundschau_ressort_class($ressort['slug'])); ?>"><a href="<?php echo rundschau_e($ressort['url']); ?>"><span><?php echo rundschau_e($ressort['name']); ?></span><span class="rs-ressortlist__count"><?php echo (int) $ressort['total']; ?></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>
        </aside>
    <?php endif; ?>
</div>
