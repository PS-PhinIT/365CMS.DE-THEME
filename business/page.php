<?php
declare(strict_types=1);

/**
 * Business Theme – Generische Seite
 *
 * @package IT_Business_Theme
 * @var array $page
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

if (empty($page) || !is_array($page)) {
    if (!headers_sent()) {
        http_response_code(404);
    }
    require __DIR__ . '/404.php'; // Header/Footer rendert der Core bereits
    return;
}

// Auch Core-Module rendern über page.php (Downloads, Feeds: `id` 0, `content_updated_at`, sonst keine Felder).
$pageTitle   = (string) ($page['title']      ?? '');
$pageContent = (string) ($page['content']    ?? '');
$updatedAt   = theme_v4_flag('pages', 'show_updated', true) ? theme_v4_updated_at($page) : '';
$isModule    = (int) ($page['id'] ?? 0) === 0;
?>

<?php if (!empty($page['hide_title']) && trim($pageTitle) !== '') : ?>
<h1 class="theme-v4-sr-only"><?php echo theme_v4_e($pageTitle); ?></h1>
<?php else : ?>
<section class="biz-page-hero">
    <div class="biz-container">
        <h1><?php echo htmlspecialchars(trim($pageTitle) !== '' ? $pageTitle : (string) \CMS\ThemeManager::instance()->getSiteTitle(), ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php
        if (trim($updatedAt) !== '') :
            $ts = strtotime($updatedAt);
            if ($ts !== false) :
                ?>
                <p><?php echo htmlspecialchars(theme_v4_t('Zuletzt aktualisiert:', 'Last updated:', $contentLocale ?? null), ENT_QUOTES, 'UTF-8'); ?> <?php echo htmlspecialchars(date('d.m.Y', $ts), ENT_QUOTES, 'UTF-8'); ?></p>
            <?php
            endif;
        endif;
        ?>
    </div>
</section>
<?php endif; ?>

<div class="biz-page-content">
    <div class="biz-container">
        <?php echo theme_v4_page_intro($page, ['description', 'image']); // nach „Seiten“ im Theme-Editor, maskiert ?>
        <?php if (trim($pageContent) !== '' || theme_v4_locked_notice((array) $page) !== '') : ?>
            <div class="biz-prose<?php echo $isModule ? ' biz-prose--module' : ''; ?>" data-photoswipe>
                <?php
                // Vom Core gerendertes und bereinigtes HTML (Editor.js, Downloads, Feeds, Formulare) unverändert
                // ausgeben; der frühere Theme-Filter entfernte u. a. <picture>, <form>, <button>, <svg> und style.
                echo theme_v4_content($page, $pageContent);
                ?>
            </div>
        <?php else : ?>
            <p class="biz-prose-empty"><?php echo theme_v4_e(theme_v4_t('Diese Seite hat noch keinen Inhalt.', 'This page has no content yet.', theme_v4_locale($contentLocale ?? null))); ?></p>
        <?php endif; ?>
    </div>
</div>
