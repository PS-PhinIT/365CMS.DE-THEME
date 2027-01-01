<?php
declare(strict_types=1);

/**
 * Rundschau – Footer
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

// Der Core rendert den Footer in ThemeManager::render(); doppelte Einbindung verhindern.
if (defined('CMS_THEME_FOOTER_RENDERED')) {
    return;
}
define('CMS_THEME_FOOTER_RENDERED', true);

$siteTitle = rundschau_site_title();
$tagline = rundschau_text('footer', 'footer_tagline');
$copyright = strtr(rundschau_text('footer', 'footer_copyright', '© {year} {site_title}'), [
    '{year}' => date('Y'),
    '{site_title}' => $siteTitle,
]);
$ressorts = rundschau_flag('footer', 'show_ressorts', true)
    ? array_values(array_filter(rundschau_categories(), static fn(array $c): bool => $c['parent_id'] === 0 && $c['total'] > 0))
    : [];
?>
</main>

<footer class="rs-footer">
    <div class="rs-container rs-footer__grid">
        <div class="rs-footer__brand">
            <a class="rs-footer__name" href="<?php echo rundschau_e(rundschau_url('/')); ?>" rel="home"><?php echo rundschau_e($siteTitle); ?></a>
            <?php if ($tagline !== '') : ?>
                <p><?php echo rundschau_e($tagline); ?></p>
            <?php endif; ?>
            <a class="rs-footer__rss" href="<?php echo rundschau_e(rundschau_url('/feed')); ?>"><?php echo rundschau_icon('rss'); ?><span><?php echo theme_v4_e(theme_v4_t('RSS-Feed abonnieren', 'Subscribe to RSS feed')); ?></span></a>
        </div>

        <?php if ($ressorts !== []) : ?>
            <nav class="rs-footer__col" aria-label="<?php echo theme_v4_e(theme_v4_t('Ressorts (Fußbereich)', 'Sections (footer)')); ?>">
                <h2 class="rs-footer__title"><?php echo theme_v4_e(theme_v4_copy('footer_sections_heading', 'Ressorts', 'Sections')); ?></h2>
                <ul class="rs-footer__list">
                    <?php foreach (array_slice($ressorts, 0, 10) as $ressort) : ?>
                        <li><a href="<?php echo rundschau_e($ressort['url']); ?>"><?php echo rundschau_e($ressort['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>

        <?php
        // Fallback-Spalten zeigen nur vorhandene Ziele (rundschau_default_menu → theme_v4_filter_links); leere Spalten entfallen.
        ob_start();
        $rsHasFooterNav = rundschau_nav_menu('footer-nav', 'rs-footer__list', rundschau_default_menu('footer-nav'));
        $rsFooterNav = (string) ob_get_clean();
        ob_start();
        $rsHasLegalNav = rundschau_nav_menu('footer-legal', 'rs-footer__legal', rundschau_default_menu('footer-legal'));
        $rsLegalNav = (string) ob_get_clean();
        ?>
        <?php if ($rsHasFooterNav) : ?>
            <nav class="rs-footer__col" aria-label="<?php echo theme_v4_e(theme_v4_t('Footer-Navigation', 'Footer navigation')); ?>">
                <h2 class="rs-footer__title"><?php echo theme_v4_e(theme_v4_copy('footer_menu_heading', 'Service', 'Service')); ?></h2>
                <?php echo $rsFooterNav; // rundschau_nav_menu(): escapte Menüliste ?>
            </nav>
        <?php endif; ?>
    </div>

    <div class="rs-footer__bottom">
        <div class="rs-container rs-footer__bottom-inner">
            <p><?php echo rundschau_e($copyright); ?></p>
            <?php if ($rsHasLegalNav) : ?>
                <nav aria-label="<?php echo theme_v4_e(theme_v4_t('Rechtliche Links', 'Legal links')); ?>">
                    <?php echo $rsLegalNav; // rundschau_nav_menu(): escapte Menüliste ?>
                </nav>
            <?php endif; ?>
            <a class="rs-footer__top" href="#main-content"><?php echo rundschau_icon('up'); ?><span><?php echo theme_v4_e(theme_v4_t('Nach oben', 'Back to top')); ?></span></a>
        </div>
    </div>
</footer>

<?php
// before_footer (Theme-Scripts) und body_end (Cookie-Consent, Web-Vitals, PhotoSwipe)
// laufen pro Request nur einmal – der Core löst sie ebenfalls aus.
\CMS\Hooks::doAction('before_footer');
\CMS\Hooks::doAction('body_end');
?>
</body>
</html>
