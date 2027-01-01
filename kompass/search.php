<?php
declare(strict_types=1);

/**
 * Kompass – Suche
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter::renderSearch): $results (Arrays mit _type,
 * _type_label, slug, title, meta_description …) und $query.
 *
 * Ohne Treffer: Suchtipps, „Häufig gesucht“, Themenbereiche und Schnellzugriffe.
 *
 * @package Kompass_Theme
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
$terms = $count === 0 ? kompass_popular_terms() : [];
$topics = $count === 0 ? kompass_categories() : [];
$quickLinks = $count === 0 ? kompass_quick_links() : [];
?>

<header class="kp-pagehead kp-pagehead--search">
    <div class="kp-container">
        <nav class="kp-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
            <ol>
                <li><a href="<?php echo kompass_e(kompass_url('/')); ?>"><?php echo theme_v4_e(theme_v4_t('Start', 'Home')); ?></a></li>
                <li><span aria-current="page"><?php echo theme_v4_e(theme_v4_t('Suche', 'Search')); ?></span></li>
            </ol>
        </nav>
        <h1 class="kp-pagehead__title"><?php echo theme_v4_e($searchQuery !== '' ? theme_v4_t('Suchergebnisse', 'Search results') : theme_v4_copy('search_title', 'Suche', 'Search')); ?></h1>
        <?php kompass_search_form('kp-search-page', $searchQuery, 'page'); ?>
        <?php if ($searchQuery !== '') : ?>
            <p class="kp-search__summary">
                <strong><?php echo $count; ?> <?php echo theme_v4_e(theme_v4_t('Treffer', $count === 1 ? 'result' : 'results')); ?></strong> <?php echo theme_v4_t('für', 'for'); ?> „<?php echo kompass_e($searchQuery); ?>“
            </p>
        <?php endif; ?>
    </div>
</header>

<div class="kp-container kp-archive kp-archive--sidebar">
    <div class="kp-archive__main">
        <?php if ($results !== []) : ?>
            <ol class="kp-results">
                <?php foreach ($results as $result) :
                    $result = is_object($result) ? get_object_vars($result) : $result;
                    if (!is_array($result)) {
                        continue;
                    }
                    $url = kompass_safe_url(theme_search_result_url($result), kompass_url('/'));
                    $resultTitle = theme_v4_result_title($result);
                    $text = kompass_excerpt($result, 240, false);
                    $type = theme_v4_result_label($result);
                    $date = kompass_format_date((string) ($result['published_at'] ?? ''));
                    ?>
                    <li class="kp-results__item">
                        <p class="kp-results__meta">
                            <?php if ($type !== '') : ?><span class="kp-badge"><?php echo kompass_e($type); ?></span><?php endif; ?>
                            <?php if ($date !== '') : ?><span><?php echo kompass_e($date); ?></span><?php endif; ?>
                        </p>
                        <h2 class="kp-results__title"><a href="<?php echo kompass_e($url); ?>"><?php echo kompass_e($resultTitle !== '' ? $resultTitle : $url); ?></a></h2>
                        <?php if ($text !== '') : ?>
                            <p class="kp-results__text"><?php echo kompass_e($text); ?></p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php elseif ($searchNotice !== '') : ?>
            <p class="theme-v4-notice" role="status"><?php echo kompass_e($searchNotice); ?></p>
        <?php elseif ($searchQuery !== '') : ?>
            <div class="kp-empty kp-empty--box">
                <h2 class="kp-empty__title"><?php echo kompass_icon('info'); ?><?php echo kompass_e(str_replace('{query}', $searchQuery, theme_v4_copy('search_empty', 'Zu „{query}“ wurde nichts gefunden.', 'Nothing found for “{query}”.'))); ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('search_tips_title', 'So finden Sie trotzdem, was Sie suchen:', 'How to find what you are looking for:')); ?></p>
                <ul>
                    <?php foreach (array_filter(array_map('trim', explode("\n", theme_v4_copy('search_tips', 'Prüfen Sie die Schreibweise.
Verwenden Sie allgemeinere oder weniger Suchbegriffe.
Probieren Sie ein anderes Wort mit gleicher Bedeutung (z. B. „Formular“ statt „Vordruck“).
Stöbern Sie in den Themenbereichen oder fragen Sie uns direkt.', 'Check the spelling.
Use fewer or more general search terms.
Try another word with the same meaning.
Browse the topics or ask us directly.')))) as $tip) : ?>
                        <li><?php echo kompass_e($tip); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else : ?>
            <p class="kp-search__hint"><?php echo theme_v4_e(theme_v4_copy('search_intro', 'Geben Sie einen Suchbegriff ein – zum Beispiel ein Anliegen, ein Formular oder eine Frage.', 'Enter a search term, for example a request, a form or a question.')); ?></p>
        <?php endif; ?>

        <?php if ($terms !== []) : ?>
            <section class="kp-subtopics" aria-labelledby="kp-search-terms">
                <h2 class="kp-subtopics__title" id="kp-search-terms"><?php echo theme_v4_e(theme_v4_t('Häufig gesucht', 'Popular searches')); ?></h2>
                <ul class="kp-chips">
                    <?php foreach ($terms as $term) : ?>
                        <li><a class="kp-chip" href="<?php echo kompass_e(kompass_search_url($term)); ?>"><?php echo kompass_e($term); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($quickLinks !== []) : ?>
            <section class="kp-subtopics" aria-labelledby="kp-search-quick">
                <h2 class="kp-subtopics__title" id="kp-search-quick"><?php echo theme_v4_e(theme_v4_t('Schnellzugriff', 'Quick access')); ?></h2>
                <ul class="kp-quick kp-quick--compact">
                    <?php foreach ($quickLinks as $link) : ?>
                        <li>
                            <a class="kp-quick__link" href="<?php echo kompass_e($link['url']); ?>">
                                <span class="kp-quick__icon"><?php echo kompass_icon($link['icon']); ?></span>
                                <span class="kp-quick__label"><?php echo kompass_e($link['label']); ?></span>
                                <?php echo kompass_icon('chevron', 'kp-icon kp-quick__chevron'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>

    <aside class="kp-archive__aside" aria-label="<?php echo theme_v4_e(theme_v4_t('Weitere Orientierung', 'More ways to find information')); ?>">
        <?php if ($topics !== []) : ?>
            <?php kompass_topic_nav(); ?>
        <?php endif; ?>
        <?php kompass_help_card(); ?>
    </aside>
</div>
