<?php
declare(strict_types=1);

/**
 * Kompass – Archiv (Aktuelles, Thema, Schlagwort, Autor:in, Themenbereiche, Themen A–Z)
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter): $posts (Objekte), $currentPage, $totalPages,
 * optional $total, $category / $tag (Arrays), $author (Array), $query,
 * $isOverview + $overviewItems (Kategorie-/Schlagwort-Übersicht).
 *
 * @package Kompass_Theme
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

$isAuthor = isset($author) && is_array($author);
$isCategory = !$isAuthor && isset($category) && is_array($category);
$isTag = !$isAuthor && !$isCategory && isset($tag) && is_array($tag);

$title = kompass_text('kp_home', 'latest_heading', 'Aktuelle Informationen');
$description = theme_v4_copy('blog_text', 'Neuigkeiten, Hinweise und Änderungen im Überblick.', 'News, notices and changes at a glance.');
$eyebrow = '';
$icon = 'calendar';
$activeSlug = '';
$crumbs = [];
$topicContext = ['parent' => null, 'children' => []];

if ($isAuthor) {
    $eyebrow = theme_v4_t('Autor:in', 'Author');
    $title = trim((string) ($author['display_name'] ?? theme_v4_t('Autor:in', 'Author')));
    $description = trim((string) ($author['bio'] ?? ''));
    $icon = 'people';
    $crumbs[] = ['label' => theme_v4_t('Aktuelles', 'News'), 'url' => theme_v4_localized_url('/blog')];
} elseif ($isCategory && $isOverview) {
    $title = theme_v4_copy('topics_title', 'Themenbereiche', 'Topics');
    $description = trim((string) ($category['description'] ?? '')) ?: theme_v4_copy('topics_text', 'Alle Themen im Überblick.', 'All topics at a glance.');
    $icon = 'compass';
} elseif ($isCategory) {
    $eyebrow = theme_v4_t('Thema', 'Topic');
    $activeSlug = trim((string) ($category['slug'] ?? ''));
    $title = trim((string) ($category['name'] ?? theme_v4_t('Thema', 'Topic')));
    $description = trim((string) ($category['description'] ?? ''));
    $icon = kompass_topic_icon($activeSlug);
    $topicContext = kompass_topic_context($activeSlug);
    $crumbs[] = ['label' => theme_v4_t('Themen', 'Topics'), 'url' => kompass_archive_url('category')];
    if ($topicContext['parent'] !== null) {
        $crumbs[] = ['label' => $topicContext['parent']['name'], 'url' => $topicContext['parent']['url']];
    }
} elseif ($isTag && $isOverview) {
    $title = theme_v4_copy('tags_title', 'Themen A–Z', 'Topics A–Z');
    $description = theme_v4_copy('tags_text', 'Alle Stichwörter alphabetisch geordnet – vom Antrag bis zur Zuständigkeit.', 'All keywords in alphabetical order.');
    $icon = 'document';
} elseif ($isTag) {
    $eyebrow = 'Stichwort';
    $title = trim((string) ($tag['name'] ?? ''));
    $description = trim((string) ($tag['description'] ?? ''));
    $icon = 'document';
    $crumbs[] = ['label' => theme_v4_t('Themen A–Z', 'Topics A–Z'), 'url' => kompass_archive_url('tag')];
}

$filterable = ($isCategory || $isTag) && !$isOverview;
$formAction = (string) (parse_url(theme_v4_site_url(theme_v4_request_path()), PHP_URL_PATH) ?? '/'); // normalisiert statt REQUEST_URI
$showSidebar = !$isOverview;

$topics = [];
$azGroups = [];
if ($isOverview && $isCategory) {
    $topics = kompass_categories();
}
if ($isOverview && ($isTag || ($isCategory && $topics === []))) {
    $azGroups = kompass_alpha_groups($overviewItems);
}
?>

<header class="kp-pagehead">
    <div class="kp-container">
        <nav class="kp-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
            <ol>
                <li><a href="<?php echo kompass_e(kompass_url('/')); ?>"><?php echo theme_v4_e(theme_v4_t('Start', 'Home')); ?></a></li>
                <?php foreach ($crumbs as $crumb) : ?>
                    <li><a href="<?php echo kompass_e($crumb['url']); ?>"><?php echo kompass_e($crumb['label']); ?></a></li>
                <?php endforeach; ?>
                <li><span aria-current="page"><?php echo kompass_e($title); ?></span></li>
            </ol>
        </nav>
        <div class="kp-pagehead__row">
            <span class="kp-pagehead__icon"><?php echo kompass_icon($icon); ?></span>
            <div>
                <?php if ($eyebrow !== '') : ?>
                    <p class="kp-eyebrow"><?php echo kompass_e($eyebrow); ?></p>
                <?php endif; ?>
                <h1 class="kp-pagehead__title"><?php echo kompass_e($title); ?></h1>
                <?php if ($description !== '') : ?>
                    <p class="kp-pagehead__lead"><?php echo kompass_e($description); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($filterable) : ?>
            <form class="kp-searchform kp-searchform--filter" method="get" action="<?php echo kompass_e($formAction); ?>" role="search">
                <label for="kp-archive-q" class="kp-searchform__label"><?php echo theme_v4_e(sprintf(theme_v4_t('In „%s“ suchen', 'Search in “%s”'), $title)); ?></label>
                <div class="kp-searchform__row">
                    <input id="kp-archive-q" type="search" name="q" value="<?php echo kompass_e($archiveQuery); ?>" maxlength="120" autocomplete="off">
                    <button type="submit" class="kp-button kp-button--primary"><?php echo kompass_icon('search'); ?><span><?php echo theme_v4_e(theme_v4_t('Filtern', 'Filter')); ?></span></button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</header>

<div class="kp-container kp-archive<?php echo $showSidebar ? ' kp-archive--sidebar' : ''; ?>">
    <div class="kp-archive__main">
        <?php if ($topicContext['children'] !== []) : ?>
            <section class="kp-subtopics" aria-labelledby="kp-subtopics-title">
                <h2 class="kp-subtopics__title" id="kp-subtopics-title"><?php echo theme_v4_e(theme_v4_t('Unterthemen', 'Subtopics')); ?></h2>
                <ul class="kp-chips">
                    <?php foreach ($topicContext['children'] as $child) : ?>
                        <li><a class="kp-chip" href="<?php echo kompass_e($child['url']); ?>"><?php echo kompass_e($child['name']); ?> <span class="kp-chip__count">(<?php echo (int) $child['count']; ?>)</span></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($isOverview && $topics !== []) : ?>
            <ul class="kp-topics">
                <?php foreach ($topics as $topic) : ?>
                    <li class="kp-topic">
                        <span class="kp-topic__icon"><?php echo kompass_icon(kompass_topic_icon($topic['slug'])); ?></span>
                        <h2 class="kp-topic__title"><a href="<?php echo kompass_e($topic['url']); ?>"><?php echo kompass_e($topic['name']); ?></a></h2>
                        <?php if ($topic['description'] !== '') : ?>
                            <p class="kp-topic__text"><?php echo kompass_e($topic['description']); ?></p>
                        <?php endif; ?>
                        <?php if ($topic['children'] !== []) : ?>
                            <ul class="kp-topic__children" aria-label="<?php echo theme_v4_e(theme_v4_t('Unterthemen von', 'Subtopics of') . ' ' . $topic['name']); ?>">
                                <?php foreach ($topic['children'] as $child) : ?>
                                    <li><a href="<?php echo kompass_e($child['url']); ?>"><?php echo kompass_e($child['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <p class="kp-topic__count"><?php echo (int) $topic['count']; ?> <?php echo $topic['count'] === 1 ? theme_v4_t('Beitrag', 'post') : theme_v4_t('Beiträge', 'posts'); ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php elseif ($isOverview) : ?>
            <?php if ($azGroups === []) : ?>
                <p class="kp-empty"><?php echo theme_v4_e(theme_v4_t('Noch keine Einträge vorhanden.', 'No entries yet.')); ?></p>
            <?php else : ?>
                <nav class="kp-az__nav" aria-label="<?php echo theme_v4_e(theme_v4_t('Sprung zu Buchstabe', 'Jump to letter')); ?>">
                    <ul>
                        <?php foreach (array_merge(range('A', 'Z'), ['#']) as $letter) : ?>
                            <?php if (isset($azGroups[$letter])) : ?>
                                <li><a href="#kp-az-<?php echo $letter === '#' ? 'other' : $letter; ?>"><?php echo kompass_e($letter); ?></a></li>
                            <?php elseif ($letter !== '#') : ?>
                                <li><span class="kp-az__empty" aria-hidden="true"><?php echo kompass_e($letter); ?></span></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <div class="kp-az">
                    <?php foreach ($azGroups as $letter => $items) :
                        $anchor = 'kp-az-' . ($letter === '#' ? 'other' : $letter);
                        ?>
                        <section class="kp-az__group" aria-labelledby="<?php echo kompass_e($anchor); ?>">
                            <h2 class="kp-az__letter" id="<?php echo kompass_e($anchor); ?>"><?php echo kompass_e($letter === '#' ? '0–9' : $letter); ?></h2>
                            <ul class="kp-az__list">
                                <?php foreach ($items as $item) :
                                    $url = kompass_safe_url((string) ($item['url'] ?? ''), '');
                                    if ($url === '') {
                                        continue;
                                    }
                                    $count = (int) ($item['count'] ?? 0);
                                    ?>
                                    <li><a href="<?php echo kompass_e(kompass_url($url)); ?>"><?php echo kompass_e((string) ($item['title'] ?? '')); ?></a> <span class="kp-az__count"><?php echo $count; ?> <?php echo $count === 1 ? theme_v4_t('Beitrag', 'post') : theme_v4_t('Beiträge', 'posts'); ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php elseif ($posts === []) : ?>
            <div class="kp-empty">
                <p><?php echo $archiveQuery !== '' ? theme_v4_e(sprintf(theme_v4_t('Zu „%s“ gibt es hier keine Einträge.', 'There are no entries for “%s” here.'), $archiveQuery)) : theme_v4_e(theme_v4_copy('blog_empty', 'Hier sind noch keine Informationen veröffentlicht.', 'No information has been published here yet.')); ?></p>
                <a class="kp-more" href="<?php echo kompass_e(theme_v4_localized_url('/blog')); ?>"><span><?php echo theme_v4_e(theme_v4_t('Alle aktuellen Informationen', 'All current information')); ?></span><?php echo kompass_icon('arrow'); ?></a>
            </div>
        <?php else : ?>
            <p class="kp-archive__count">
                <?php echo (int) $total; ?> <?php echo $total === 1 ? theme_v4_t('Eintrag', 'entry') : theme_v4_t('Einträge', 'entries'); ?><?php if ($archiveQuery !== '') : ?> <?php echo theme_v4_e(sprintf(theme_v4_t('zu „%s“', 'for “%s”'), $archiveQuery)); ?><?php endif; ?><?php if ($totalPages > 1) : ?> <?php echo theme_v4_e(theme_v4_t('· Seite', '· page')); ?> <?php echo $currentPage; ?> <?php echo theme_v4_e(theme_v4_t('von', 'of')); ?> <?php echo $totalPages; ?><?php endif; ?>
            </p>
            <?php $archivePosts = theme_v4_archive_posts($posts); // Darstellung aus dem Theme-Editor ?>
            <?php if ($archivePosts !== '') : ?>
            <?php echo $archivePosts; // maskiert ?>
            <?php else : ?>
            <ul class="kp-newslist kp-newslist--archive">
                <?php foreach ($posts as $item) :
                    $item = is_array($item) ? (object) $item : $item;
                    if (is_object($item)) {
                        kompass_news_item($item, 'h2', true, true);
                    }
                endforeach; ?>
            </ul>
            <?php endif; ?>
        <?php endif; ?>

        <?php // Die Themenübersicht zeigt immer alle Themen; Blättern führte auf dieselbe Seite. ?>
        <?php kompass_pagination($currentPage, $isOverview && $topics !== [] ? 1 : $totalPages); ?>
    </div>

    <?php if ($showSidebar) : ?>
        <aside class="kp-archive__aside" aria-label="<?php echo theme_v4_e(theme_v4_t('Weitere Orientierung', 'More ways to find information')); ?>">
            <?php kompass_topic_nav($activeSlug); ?>
            <?php kompass_help_card(); ?>
        </aside>
    <?php endif; ?>
</div>
