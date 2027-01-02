<?php
/**
 * PTC Theme – Generische Seite
 *
 * @package PTC_Theme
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
    if (!headers_sent()) {
        http_response_code(404); // der Core setzt den Status meist schon vor header.php
    }
    require __DIR__ . '/404.php'; // Header/Footer rendert der Core bereits
    return;
}

/* ─── Customizer-Einstellungen ─── */
$showTitle      = filter_var(ptc_customizer_get('blog', 'page_show_title',          '1'), FILTER_VALIDATE_BOOLEAN);
$showUpdated    = filter_var(ptc_customizer_get('blog', 'page_show_updated',        '1'), FILTER_VALIDATE_BOOLEAN);
$showFeatured   = filter_var(ptc_customizer_get('blog', 'page_show_featured_image', '1'), FILTER_VALIDATE_BOOLEAN);

// Auch Core-Module rendern über page.php (Downloads, Feeds: `id` 0, ohne `updated_at`/`featured_image`).
$pageTitle      = trim((string) ($page['title'] ?? ''));
$pageContent    = (string) ($page['content'] ?? '');
$updatedAt      = ptc_format_date(theme_v4_updated_at($page));
$featuredImage  = ptc_safe_url((string) ($page['featured_image'] ?? ''));
$isModulePage   = (int) ($page['id'] ?? 0) === 0; // Core-Modul: volle Inhaltsbreite statt Lesespalte
?>

<?php if ($showTitle && empty($page['hide_title']) && $pageTitle !== '') : ?>
<section class="ptc-page-hero">
    <div class="ptc-container">
        <h1><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php echo theme_v4_page_intro($page, ['description']); // nach „Seiten“ im Theme-Editor, maskiert ?>
        <?php if ($showUpdated && $updatedAt !== '') : ?>
            <p><?php echo theme_v4_e(theme_v4_t('Zuletzt aktualisiert:', 'Last updated:')); ?> <?php echo htmlspecialchars($updatedAt, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php elseif ($pageTitle !== '') : ?>
<h1 class="theme-v4-sr-only"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
<?php endif; ?>

<?php if ($showFeatured && $featuredImage !== '' && !str_starts_with($featuredImage, '#')) : ?>
<div class="ptc-page-featured">
    <div class="ptc-container">
        <?php echo theme_v4_img($featuredImage, $pageTitle, ['lcp' => true, 'item' => $page, 'sizes' => '(max-width: 1240px) 100vw, 1240px']); ?>
    </div>
</div>
<?php endif; ?>

<div class="ptc-page-content">
    <div class="ptc-container">
        <?php if (trim($pageContent) !== '' || theme_v4_locked_notice((array) $page) !== '') : ?>
            <div class="ptc-prose<?php echo $isModulePage ? ' ptc-prose--module' : ' ptc-prose--constrained'; ?> sun-editor-editable" data-photoswipe>
                <?php
                // Vom Core gerendertes und bereinigtes HTML (Editor.js, Downloads, Feeds, Formulare) – unverändert
                // ausgeben. Das frühere strip_tags() entfernte u. a. <picture>, <form>, <button> und <svg>.
                echo theme_v4_content($page, $pageContent);
                ?>
            </div>
        <?php else : ?>
            <p class="ptc-text-muted"><?php echo theme_v4_e(theme_v4_t('Diese Seite hat noch keinen Inhalt.', 'This page has no content yet.')); ?></p>
        <?php endif; ?>
    </div>
</div>
