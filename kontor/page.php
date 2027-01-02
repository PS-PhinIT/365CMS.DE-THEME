<?php
declare(strict_types=1);

/**
 * Kontor – Statische Seite (z. B. Über uns, Leistungen, Kontakt, Impressum)
 *
 * Datenvertrag (365CMS 4.0): $page (Array; content = gerendertes, sanitiertes HTML). Der Core rendert auch
 * Downloads und den Feed-Aggregator über diese Vorlage – dann mit `$page['id'] = 0` und ggf. ohne Titel.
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
$image = $isListed('show_image') ? kontor_media_url($page['featured_image'] ?? '') : '';
$slug = strtolower(trim((string) ($page['slug'] ?? '')));
$isLegal = in_array($slug, ['impressum', 'datenschutz', 'datenschutzerklaerung', 'agb', 'imprint', 'privacy'], true);
// Core-Module (Downloads, Feeds) bringen eigene Navigation mit – dort keine Kontaktkarte daneben.
$isModule = (int) ($page['id'] ?? 0) <= 0;
$showSidebar = kontor_flag('layout', 'page_sidebar', true) && !$isLegal && !$isModule;
?>

<?php if ($title !== '' && !$hideTitle) : ?>
    <header class="kt-pagehero">
        <div class="kt-container">
            <nav class="kt-breadcrumb" aria-label="<?php echo theme_v4_e(theme_v4_t('Brotkrumen', 'Breadcrumb')); ?>">
                <ol>
                    <li><a href="<?php echo kontor_e(kontor_url('/')); ?>"><?php echo theme_v4_e(theme_v4_t('Start', 'Home')); ?></a></li>
                    <li><span aria-current="page"><?php echo kontor_e($title); ?></span></li>
                </ol>
            </nav>
            <h1 class="kt-pagehero__title"><?php echo kontor_e($title); ?></h1>
            <?php if ($lead !== '') : ?>
                <p class="kt-pagehero__text"><?php echo kontor_e($lead); ?></p>
            <?php endif; ?>
            <?php echo theme_v4_page_intro($page, ['updated']); // nach „Seiten“ im Theme-Editor, maskiert ?>
        </div>
    </header>
<?php elseif ($title !== '') : ?>
    <h1 class="kt-visually-hidden"><?php echo kontor_e($title); ?></h1>
<?php endif; ?>

<div class="kt-container kt-content<?php echo $showSidebar ? ' kt-content--sidebar' : ' kt-content--narrow'; ?>">
    <article class="kt-content__main"<?php echo $title !== '' ? ' aria-label="' . kontor_e($title) . '"' : ''; ?>>
        <?php if ($image !== '') : ?>
            <figure class="kt-content__media">
                <?php echo kontor_img($image, $title, ['lcp' => true, 'item' => $page], 1200, 675); ?>
            </figure>
        <?php endif; ?>
        <div class="kt-prose entry-content" data-photoswipe>
            <?php if (trim($content) !== '' || theme_v4_locked_notice((array) $page) !== '') : ?>
                <?php echo theme_v4_content($page, $content); // Vom Core gerendertes und sanitiertes HTML (Editor.js, Downloads, Feeds) ?>
            <?php else : ?>
                <p class="kt-empty"><?php echo theme_v4_e(theme_v4_t('Diese Seite hat noch keinen Inhalt.', 'This page has no content yet.')); ?></p>
            <?php endif; ?>
        </div>
    </article>

    <?php if ($showSidebar) : ?>
        <div class="kt-content__aside">
            <div class="kt-sticky">
                <?php kontor_contact_card(); ?>
            </div>
        </div>
    <?php endif; ?>
</div>
