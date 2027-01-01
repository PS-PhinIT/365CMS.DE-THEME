<?php
declare(strict_types=1);

/**
 * Rundschau – Suche
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter::renderSearch): $results (Arrays mit _type,
 * _type_label, slug, title, meta_description …) und $query.
 *
 * @package Rundschau_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$results = isset($results) && is_array($results) ? $results : [];
$searchQuery = mb_substr(trim(strip_tags((string) ($query ?? ''))), 0, 120, 'UTF-8');
$count = count($results);
$searchNotice = theme_v4_search_notice(get_defined_vars()); // z. B. Suchlimit (HTTP 429) statt „nichts gefunden“
$ressorts = array_values(array_filter(rundschau_categories(), static fn(array $c): bool => $c['parent_id'] === 0 && $c['total'] > 0));
$latest = $count === 0 ? rundschau_get_posts(['limit' => 6]) : [];
?>

<header class="rs-pagehead">
    <div class="rs-container">
        <p class="rs-pagehead__kicker"><?php echo theme_v4_e(theme_v4_copy('search_eyebrow', 'Suche', 'Search')); ?></p>
        <h1 class="rs-pagehead__title">
            <?php if ($searchQuery !== '') : ?>
                <?php echo $count; ?> <?php echo theme_v4_e(theme_v4_t('Treffer für', $count === 1 ? 'result for' : 'results for')); ?> „<?php echo rundschau_e($searchQuery); ?>“
            <?php else : ?>
                <?php echo theme_v4_e(theme_v4_copy('search_title', 'Nachrichten durchsuchen', 'Search the news')); ?>
            <?php endif; ?>
        </h1>
        <?php rundschau_search_form('rs-search-page', $searchQuery, 'rs-searchform--large'); ?>
    </div>
</header>

<div class="rs-container rs-layout rs-layout--sidebar">
    <div class="rs-layout__main">
        <?php if ($results !== []) : ?>
            <ol class="rs-results">
                <?php foreach ($results as $result) :
                    $result = is_object($result) ? get_object_vars($result) : $result;
                    if (!is_array($result)) {
                        continue;
                    }
                    $url = rundschau_safe_url(theme_search_result_url($result), rundschau_url('/'));
                    $resultTitle = theme_v4_result_title($result);
                    $text = rundschau_excerpt($result, 220, false);
                    $type = theme_v4_result_label($result);
                    $date = (string) ($result['published_at'] ?? '');
                    ?>
                    <li class="rs-results__item">
                        <p class="rs-meta">
                            <?php if ($type !== '') : ?><span class="rs-badge"><?php echo rundschau_e($type); ?></span><?php endif; ?>
                            <?php if (rundschau_format_date($date) !== '') : ?><time datetime="<?php echo rundschau_e(rundschau_format_date($date, 'iso')); ?>"><?php echo rundschau_e(rundschau_format_date($date, 'short')); ?></time><?php endif; ?>
                        </p>
                        <h2 class="rs-results__title"><a href="<?php echo rundschau_e($url); ?>"><?php echo rundschau_e($resultTitle !== '' ? $resultTitle : $url); ?></a></h2>
                        <?php if ($text !== '') : ?>
                            <p class="rs-results__text"><?php echo rundschau_e($text); ?></p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php elseif ($searchNotice !== '') : ?>
            <p class="theme-v4-notice" role="status"><?php echo rundschau_e($searchNotice); ?></p>
        <?php elseif ($searchQuery !== '') : ?>
            <div class="rs-empty">
                <p><?php echo rundschau_e(str_replace('{query}', $searchQuery, theme_v4_copy('search_empty', 'Zu „{query}“ haben wir leider nichts gefunden. Prüfen Sie die Schreibweise oder versuchen Sie einen allgemeineren Begriff.', 'We found nothing for “{query}”. Check the spelling or try a more general term.'))); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($latest !== []) : ?>
            <h2 class="rs-section-title"><span><?php echo theme_v4_e(theme_v4_copy('latest_heading', 'Neueste Meldungen', 'Latest news')); ?></span></h2>
            <div class="rs-list">
                <?php foreach ($latest as $item) : ?>
                    <?php rundschau_teaser($item, 'row', 'h3'); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="rs-layout__aside" aria-label="<?php echo theme_v4_e(theme_v4_t('Ressorts', 'Sections')); ?>">
        <?php if ($ressorts !== []) : ?>
            <section class="rs-box" aria-labelledby="rs-search-ressorts">
                <h2 class="rs-box__title" id="rs-search-ressorts"><?php echo theme_v4_e(theme_v4_t('Ressorts', 'Sections')); ?></h2>
                <ul class="rs-ressortlist">
                    <?php foreach ($ressorts as $ressort) : ?>
                        <li class="<?php echo rundschau_e(rundschau_ressort_class($ressort['slug'])); ?>"><a href="<?php echo rundschau_e($ressort['url']); ?>"><span><?php echo rundschau_e($ressort['name']); ?></span><span class="rs-ressortlist__count"><?php echo (int) $ressort['total']; ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </aside>
</div>
