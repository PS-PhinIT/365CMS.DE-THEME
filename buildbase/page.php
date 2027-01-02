<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


// Der Core übergibt die Seite als Array ($page); 'content' ist bereits gerendertes, sanitiertes HTML.
// Auch Core-Module rendern über page.php (Downloads, Feeds: `id` 0, ohne weitere Felder).
$page = isset($page) && is_array($page) && $page !== [] ? (object) $page : null;
$safe    = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$bbLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $bbLocale);
$siteUrl = buildbase_safe_url((string) SITE_URL, '/');
?>
<main id="main" class="bb-main bb-page-section" role="main">
    <div class="bb-container bb-container--narrow">
        <?php if (!empty($page)) : ?>
            <article class="bb-card bb-page-article">
                <?php if (!empty($page->title)) : ?>
                    <h1<?php echo !empty($page->hide_title) ? ' class="theme-v4-sr-only"' : ''; ?>><?php echo $safe((string) $page->title); ?></h1>
                <?php endif; ?>
                <?php echo theme_v4_page_intro($page); // Beschreibung, Datum, Bild nach „Seiten“ im Theme-Editor, maskiert ?>
                <?php if (!empty($page->content) || theme_v4_locked_notice((array) $page) !== '') : ?>
                    <div class="prose" data-photoswipe><?php echo theme_v4_content($page, (string) $page->content); // Core-HTML unverändert (bereits bereinigt) ?></div>
                <?php endif; ?>
            </article>
        <?php else : ?>
            <div class="bb-card bb-error-card">
                <h1 class="bb-error-title"><?php echo $safe($t('Seite nicht gefunden', 'Page not found')); ?></h1>
                <div class="bb-error-actions">
                    <a href="<?php echo $safe($siteUrl); ?>" class="bb-btn bb-btn-primary"><?php echo $safe($t('Zur Startseite', 'Back to home')); ?></a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
