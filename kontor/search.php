<?php
declare(strict_types=1);

/**
 * Kontor – Suche
 *
 * Datenvertrag (365CMS 3.4, ThemeRouter::renderSearch): $results (Arrays mit _type,
 * _type_label, slug, title, meta_description …) und $query.
 *
 * @package Kontor_Theme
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
$services = $count === 0 ? kontor_services() : [];
?>

<header class="kt-pagehero">
    <div class="kt-container">
        <p class="kt-eyebrow"><?php echo theme_v4_e(theme_v4_copy('search_eyebrow', 'Suche', 'Search')); ?></p>
        <h1 class="kt-pagehero__title">
            <?php if ($searchQuery !== '') : ?>
                <?php echo $count; ?> <?php echo theme_v4_e($count === 1 ? theme_v4_t('Ergebnis für', 'result for') : theme_v4_t('Ergebnisse für', 'results for')); ?> „<?php echo kontor_e($searchQuery); ?>“
            <?php else : ?>
                <?php echo theme_v4_e(theme_v4_copy('search_title', 'Wonach suchen Sie?', 'What are you looking for?')); ?>
            <?php endif; ?>
        </h1>
        <div class="kt-pagehero__search">
            <?php kontor_search_form('kt-search-page', $searchQuery); ?>
        </div>
    </div>
</header>

<div class="kt-container kt-content kt-content--sidebar">
    <div class="kt-content__main">
        <?php if ($results !== []) : ?>
            <ol class="kt-results">
                <?php foreach ($results as $result) :
                    $result = is_object($result) ? get_object_vars($result) : $result;
                    if (!is_array($result)) {
                        continue;
                    }
                    $url = kontor_safe_url(theme_search_result_url($result), kontor_url('/'));
                    $resultTitle = theme_v4_result_title($result);
                    $text = kontor_excerpt($result, 220, false);
                    $type = theme_v4_result_label($result);
                    ?>
                    <li class="kt-results__item">
                        <?php if ($type !== '') : ?><span class="kt-tag"><?php echo kontor_e($type); ?></span><?php endif; ?>
                        <h2 class="kt-results__title"><a href="<?php echo kontor_e($url); ?>"><?php echo kontor_e($resultTitle !== '' ? $resultTitle : $url); ?></a></h2>
                        <?php if ($text !== '') : ?>
                            <p><?php echo kontor_e($text); ?></p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php elseif ($searchNotice !== '') : ?>
            <p class="theme-v4-notice" role="status"><?php echo kontor_e($searchNotice); ?></p>
        <?php elseif ($searchQuery !== '') : ?>
            <div class="kt-empty">
                <p><?php echo kontor_e(str_replace('{query}', $searchQuery, theme_v4_copy('search_empty', 'Zu „{query}“ haben wir nichts gefunden. Vielleicht hilft Ihnen einer unserer Leistungsbereiche weiter – oder Sie fragen uns direkt.', 'We found nothing for “{query}”. One of our services may help, or ask us directly.'))); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($services !== []) : ?>
            <h2 class="kt-subheading"><?php echo theme_v4_e(theme_v4_copy('search_services', 'Unsere Leistungen', 'Our services')); ?></h2>
            <ul class="kt-services kt-services--compact">
                <?php foreach ($services as $service) : ?>
                    <li class="kt-service">
                        <span class="kt-service__icon"><?php echo kontor_icon($service['icon']); ?></span>
                        <h3 class="kt-service__title"><a href="<?php echo kontor_e(kontor_url($service['url'] !== '' ? $service['url'] : '/#leistungen')); ?>"><?php echo kontor_e($service['title']); ?></a></h3>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="kt-content__aside">
        <?php kontor_contact_card(); ?>
    </div>
</div>
