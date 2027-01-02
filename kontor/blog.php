<?php
declare(strict_types=1);

/**
 * Kontor – Beitragsarchiv „Aktuelles“ (Blog, Kategorie, Schlagwort, Autor:in, Übersichten)
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $posts (Objekte), $currentPage, $totalPages,
 * optional $total, $category / $tag (Arrays), $author (Array), $query,
 * $isOverview + $overviewItems (Kategorie-/Schlagwort-Übersicht).
 *
 * @package Kontor_Theme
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

$eyebrow = theme_v4_copy('blog_eyebrow', 'Blog', 'Blog');
$title = kontor_text('kt_news', 'news_heading', 'Aktuelles & Insights');
$title = str_replace('*', '', $title);
$description = theme_v4_copy('blog_text', 'Neuigkeiten, Praxistipps und Hintergründe aus unserer Arbeit.', 'News, practical tips and background from our work.');
$activeSlug = '';

if (isset($author) && is_array($author)) {
    $eyebrow = theme_v4_t('Autor:in', 'Author');
    $title = trim((string) ($author['display_name'] ?? theme_v4_t('Autor:in', 'Author')));
    $description = trim((string) ($author['bio'] ?? ''));
} elseif (isset($category) && is_array($category)) {
    $eyebrow = $isOverview ? theme_v4_t('Übersicht', 'Overview') : theme_v4_t('Kategorie', 'Category');
    $title = trim((string) ($category['name'] ?? theme_v4_t('Kategorie', 'Category')));
    $description = trim((string) ($category['description'] ?? ''));
    $activeSlug = trim((string) ($category['slug'] ?? ''));
} elseif (isset($tag) && is_array($tag)) {
    $eyebrow = $isOverview ? theme_v4_t('Übersicht', 'Overview') : theme_v4_t('Thema', 'Topic');
    $title = $isOverview ? trim((string) ($tag['name'] ?? theme_v4_t('Themen', 'Topics'))) : '#' . trim((string) ($tag['name'] ?? ''));
    $description = trim((string) ($tag['description'] ?? ''));
}

$categories = !$isOverview && !isset($author) ? kontor_get_categories() : [];
$formAction = (string) (parse_url(theme_v4_site_url(theme_v4_request_path()), PHP_URL_PATH) ?? '/'); // normalisiert statt REQUEST_URI
$searchable = isset($category) || isset($tag);
?>

<header class="kt-pagehero">
    <div class="kt-container">
        <nav class="kt-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
            <ol>
                <li><a href="<?php echo kontor_e(kontor_url('/')); ?>"><?php echo theme_v4_e(theme_v4_t('Start', 'Home')); ?></a></li>
                <?php if (isset($category) || isset($tag) || isset($author)) : ?>
                    <li><a href="<?php echo kontor_e(theme_v4_localized_url('/blog')); ?>"><?php echo theme_v4_e(theme_v4_t('Aktuelles', 'News')); ?></a></li>
                <?php endif; ?>
                <li><span aria-current="page"><?php echo kontor_e($title); ?></span></li>
            </ol>
        </nav>
        <p class="kt-eyebrow"><?php echo kontor_e($eyebrow); ?></p>
        <h1 class="kt-pagehero__title"><?php echo kontor_e($title); ?></h1>
        <?php if ($description !== '') : ?>
            <p class="kt-pagehero__text"><?php echo kontor_e($description); ?></p>
        <?php endif; ?>
        <?php if ($searchable) : ?>
            <form class="kt-searchform kt-searchform--inline" method="get" action="<?php echo kontor_e($formAction); ?>" role="search">
                <label for="kt-archive-q" class="kt-visually-hidden"><?php echo theme_v4_e(sprintf(theme_v4_t('In „%s“ suchen', 'Search in “%s”'), $title)); ?></label>
                <input id="kt-archive-q" type="search" name="q" value="<?php echo kontor_e($archiveQuery); ?>" placeholder="<?php echo theme_v4_e(sprintf(theme_v4_t('In „%s“ suchen …', 'Search in “%s” …'), $title)); ?>" maxlength="120">
                <button type="submit" class="kt-button kt-button--primary" aria-label="<?php echo theme_v4_e(theme_v4_t('Filtern', 'Filter')); ?>"><?php echo kontor_icon('search'); ?><span><?php echo theme_v4_e(theme_v4_t('Filtern', 'Filter')); ?></span></button>
            </form>
        <?php endif; ?>
    </div>
</header>

<div class="kt-container kt-archive">
    <?php if ($categories !== []) : ?>
        <nav class="kt-filter" aria-label="<?php echo theme_v4_e(theme_v4_t('Kategorien', 'Categories')); ?>">
            <ul>
                <li><a href="<?php echo kontor_e(theme_v4_localized_url('/blog')); ?>"<?php echo $activeSlug === '' && !isset($tag) ? ' aria-current="page"' : ''; ?>><?php echo theme_v4_e(theme_v4_t('Alle', 'All')); ?></a></li>
                <?php foreach ($categories as $item) : ?>
                    <li><a href="<?php echo kontor_e($item['url']); ?>"<?php echo $item['slug'] === $activeSlug ? ' aria-current="page"' : ''; ?>><?php echo kontor_e($item['name']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>

    <?php if ($isOverview) : ?>
        <?php if ($overviewItems === []) : ?>
            <p class="kt-empty"><?php echo theme_v4_e(theme_v4_t('Keine Einträge gefunden.', 'No entries found.')); ?></p>
        <?php else : ?>
            <ul class="kt-topics">
                <?php foreach ($overviewItems as $item) :
                    $url = kontor_safe_url((string) ($item['url'] ?? ''), '');
                    if ($url === '') {
                        continue;
                    }
                    $count = (int) ($item['count'] ?? 0);
                    ?>
                    <li>
                        <a class="kt-topic" href="<?php echo kontor_e(kontor_url($url)); ?>">
                            <span class="kt-topic__title"><?php echo kontor_e((string) ($item['title'] ?? '')); ?></span>
                            <?php if (trim((string) ($item['description'] ?? '')) !== '') : ?>
                                <span class="kt-topic__text"><?php echo kontor_e((string) $item['description']); ?></span>
                            <?php endif; ?>
                            <span class="kt-topic__count"><?php echo $count; ?> <?php echo $count === 1 ? theme_v4_t('Beitrag', 'post') : theme_v4_t('Beiträge', 'posts'); ?><?php echo kontor_icon('arrow'); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php elseif ($posts === []) : ?>
        <div class="kt-empty">
            <p><?php echo $archiveQuery !== '' ? 'Keine Beiträge zu „' . kontor_e($archiveQuery) . '“ gefunden.' : theme_v4_e(theme_v4_copy('blog_empty', 'Hier sind noch keine Beiträge erschienen.', 'No posts have been published here yet.')); ?></p>
            <a class="kt-link-arrow" href="<?php echo kontor_e(theme_v4_localized_url('/blog')); ?>"><?php echo theme_v4_e(theme_v4_t('Alle Beiträge', 'All posts')); ?><?php echo kontor_icon('arrow'); ?></a>
        </div>
    <?php else : ?>
        <p class="kt-archive__count"><?php echo (int) $total; ?> <?php echo $total === 1 ? theme_v4_t('Beitrag', 'post') : theme_v4_t('Beiträge', 'posts'); ?><?php if ($totalPages > 1) : ?> <?php echo theme_v4_e(theme_v4_t('· Seite', '· page')); ?> <?php echo $currentPage; ?> <?php echo theme_v4_e(theme_v4_t('von', 'of')); ?> <?php echo $totalPages; ?><?php endif; ?></p>
        <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
        <?php if ($archivePosts !== '') : ?>
        <?php echo $archivePosts; // maskiert ?>
        <?php else : ?>
        <div class="kt-postgrid">
            <?php foreach ($posts as $item) :
                $item = is_array($item) ? (object) $item : $item;
                if (is_object($item)) {
                    kontor_post_card($item, 'h2');
                }
            endforeach; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php kontor_pagination($currentPage, $totalPages); ?>
</div>
