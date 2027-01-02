<?php
declare(strict_types=1);

/**
 * Rundschau – Statische Seite
 *
 * Datenvertrag (365CMS 4.0): $page (Array; content = gerendertes, sanitiertes HTML). Downloads und Feeds
 * rendert der Core ebenfalls hierüber ($page['id'] = 0, ohne Datum/Bild/Beschreibung) – alle Felder optional.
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

if (!isset($page) || !is_array($page)) {
    require __DIR__ . '/404.php';
    return;
}

$title = trim((string) ($page['title'] ?? ''));
// Angaben nach „Seiten“ im Theme-Editor; Ansichten der Core-Module (id 0) bleiben unverändert.
$isListed = static fn(string $key): bool => (int) ($page['id'] ?? 0) < 1 || theme_v4_flag('pages', $key, true);
$content = (string) ($page['content'] ?? '');
$lead = $isListed('show_description') ? trim((string) ($page['meta_description'] ?? $page['excerpt'] ?? '')) : '';
$hideTitle = !empty($page['hide_title']);
$image = $isListed('show_image') ? rundschau_media_url($page['featured_image'] ?? '') : '';
$updated = $isListed('show_updated') ? ((string) ($page['content_updated_at'] ?? $page['updated_at'] ?? '')) : '';
?>

<article class="rs-container rs-layout rs-layout--narrow rs-page"<?php echo $title !== '' ? ' aria-label="' . rundschau_e($title) . '"' : ''; ?>>
    <div class="rs-layout__main">
        <nav class="rs-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
            <ol>
                <li><a href="<?php echo rundschau_e(rundschau_url('/')); ?>"><?php echo theme_v4_e(theme_v4_t('Startseite', 'Home')); ?></a></li>
                <li><span aria-current="page"><?php echo rundschau_e($title); ?></span></li>
            </ol>
        </nav>

        <?php if ($hideTitle) : ?>
            <h1 class="rs-visually-hidden"><?php echo rundschau_e($title); ?></h1>
        <?php else : ?>
            <header class="rs-article__head">
                <h1 class="rs-article__title"><?php echo rundschau_e($title); ?></h1>
                <?php if ($lead !== '') : ?>
                    <p class="rs-article__teaser"><?php echo rundschau_e($lead); ?></p>
                <?php endif; ?>
                <?php if (rundschau_format_date($updated) !== '') : ?>
                    <p class="rs-meta"><?php echo theme_v4_e(theme_v4_t('Stand:', 'As of:')); ?> <time datetime="<?php echo rundschau_e(rundschau_format_date($updated, 'iso')); ?>"><?php echo rundschau_e(rundschau_format_date($updated)); ?></time></p>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <?php if ($image !== '') : ?>
            <figure class="rs-article__media">
                <?php echo theme_v4_img($image, $title, ['width' => 1200, 'height' => 675, 'lcp' => true, 'item' => $page]); // LCP-Bild mit Fokus-Punkt ?>
            </figure>
        <?php endif; ?>

        <div class="rs-prose entry-content" data-photoswipe>
            <?php if (trim($content) !== '' || theme_v4_locked_notice((array) $page) !== '') : ?>
                <?php echo theme_v4_content($page, $content); // vom Core gerendertes, sanitiertes HTML – unverändert ?>
            <?php else : ?>
                <p class="rs-empty"><?php echo theme_v4_e(theme_v4_t('Diese Seite hat noch keinen Inhalt.', 'This page has no content yet.')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</article>
