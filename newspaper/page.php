<?php
/**
 * CMS Newspaper Theme – Generic static page (CMS Page record)
 *
 * Datenvertrag (365CMS 4.0): $page (Array; content = vom Core gerendertes, sanitiertes HTML). Downloads und
 * Feeds rendert der Core ebenfalls hierüber ($page['id'] = 0, ohne Datum/Bild) – alle Felder optional.
 *
 * @package CmsNewspaper_Theme
 * @var array $page
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

if (empty($page) || !is_array($page)) {
    require __DIR__ . '/404.php';
    return;
}

$pageTitle   = trim((string) ($page['title'] ?? ''));
$pageContent = (string) ($page['content'] ?? '');
$updatedAt   = theme_v4_flag('pages', 'show_updated', true) ? theme_v4_updated_at($page) : '';

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<?php if (!empty($page['hide_title']) && $pageTitle !== '') : ?>
<h1 class="theme-v4-sr-only"><?php echo $safe($pageTitle); ?></h1>
<?php else : ?>
<section class="news-page-hero"<?php echo $pageTitle !== '' ? ' aria-label="' . $safe($pageTitle) . '"' : ''; ?>>
    <div class="news-container">
        <span class="news-kicker"><?php echo theme_v4_e(theme_v4_t('Seite', 'Page')); ?></span>
        <?php if ($pageTitle !== '') : ?>
            <h1><?php echo $safe($pageTitle); ?></h1>
        <?php endif; ?>
        <?php
        if (trim($updatedAt) !== '') :
            $ts = strtotime($updatedAt);
            if ($ts !== false) :
                ?>
                <p><?php echo theme_v4_e(theme_v4_t('Zuletzt aktualisiert:', 'Last updated:')); ?> <?php echo $safe(date('d.m.Y', $ts)); ?></p>
            <?php
            endif;
        endif;
        ?>
    </div>
</section>
<?php endif; ?>

<div class="news-page-content">
    <div class="news-container">
        <?php echo theme_v4_page_intro($page, ['description', 'image']); // nach „Seiten“ im Theme-Editor, maskiert ?>
        <?php if (trim($pageContent) !== '' || theme_v4_locked_notice((array) $page) !== '') : ?>
            <div class="news-prose" data-photoswipe>
                <?php
                // Vom Core gerendertes, sanitiertes HTML unverändert ausgeben. Bisher filterte strip_tags() u. a.
                // <form>, <button>, <picture>, <svg> und <nav> heraus und zerlegte damit Downloads, Feeds und Formulare.
                echo theme_v4_content($page, $pageContent);
                ?>
            </div>
        <?php else : ?>
            <p class="news-prose-empty"><?php echo theme_v4_e(theme_v4_t('Diese Seite hat noch keinen Inhalt.', 'This page has no content yet.')); ?></p>
        <?php endif; ?>
    </div>
</div>
