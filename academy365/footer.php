<?php
declare(strict_types=1);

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

$safe = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$acLocale = theme_v4_locale($contentLocale ?? null);
// Englische Beschriftungen der Standardspalten (die Ziele bleiben die Standardrouten).
$acFooterEn = [
    'Für Lernende' => 'For learners', 'Alle Kurse' => 'All courses', 'Kategorien' => 'Categories', 'Zertifikate' => 'Certificates',
    'Wissensdatenbank' => 'Knowledge base', 'Für Tutoren' => 'For tutors', 'Tutor werden' => 'Become a tutor',
    'Tutor-Leitfaden' => 'Tutor guide', 'FAQ Tutoren' => 'Tutor FAQ', 'Unternehmen' => 'Business', 'Business-Plan' => 'Business plan',
    'Partner werden' => 'Become a partner', 'Plattform' => 'Platform', 'Über uns' => 'About us', 'Kontakt' => 'Contact',
    'Barrierefreiheit' => 'Accessibility',
];
$acFooterT = static fn(string $de): string => $acLocale === 'en' ? ($acFooterEn[$de] ?? $de) : $de;
$copyrightText = theme_v4_setting('footer', 'copyright_text', '');
$footerText = theme_v4_setting('footer', 'footer_text', 'Lernen ohne Grenzen. Starte noch heute.');
$siteTitle     = \CMS\ThemeManager::instance()->getSiteTitle();
$siteUrl       = rtrim(academy365_safe_url((string) SITE_URL, '/'), '/');
$siteUrl       = $siteUrl !== '' ? $siteUrl : '/';
$year          = date('Y');
$copyrightLine = str_replace(
    ['{year}', '{site_title}'],
    [$year, $siteTitle],
    html_entity_decode((string) $copyrightText, ENT_QUOTES | ENT_HTML5, 'UTF-8') // Standardwert enthält &copy;, ausgegeben wird escaped
);
?>
</div><!-- #content .ac-site-content -->
<footer id="colophon" class="ac-site-footer">
    <div class="ac-footer-inner ac-container">
        <div class="ac-footer-brand">
            <a href="<?php echo $safe($siteUrl); ?>" class="ac-footer-logo">
                <span aria-hidden="true">🎓</span><?php echo $safe($siteTitle); ?>
            </a>
            <p class="ac-footer-tagline"><?php echo $safe((string) $footerText); ?></p>
        </div>
        <?php
        // Standardspalten: nur Ziele verlinken, die als Route oder veröffentlichte Seite existieren (365CMS 4.0.0).
        $acFooterHeadings = [ // Überschriften: Theme-Editor, Footer
            'Für Lernende' => theme_v4_copy('footer_learners_heading', 'Für Lernende', 'For learners'),
            'Für Tutoren' => theme_v4_copy('footer_tutors_heading', 'Für Tutoren', 'For tutors'),
            'Unternehmen' => theme_v4_copy('footer_business_heading', 'Unternehmen', 'Business'),
            'Plattform' => theme_v4_copy('footer_platform_heading', 'Plattform', 'Platform'),
        ];
        $acFooterColumns = [
            'Für Lernende' => [
                ['label' => 'Alle Kurse', 'url' => $siteUrl . '/courses'],
                ['label' => 'Kategorien', 'url' => $siteUrl . '/categories'],
                ['label' => 'Zertifikate', 'url' => $siteUrl . '/certificates'],
                ['label' => 'Wissensdatenbank', 'url' => $siteUrl . '/kb'],
                ['label' => 'Downloads', 'url' => $siteUrl . '/downloads'],
            ],
            'Für Tutoren' => [
                ['label' => 'Tutor werden', 'url' => $siteUrl . '/tutor-register'],
                ['label' => 'Tutor-Leitfaden', 'url' => $siteUrl . '/tutor-guide'],
                ['label' => 'FAQ Tutoren', 'url' => $siteUrl . '/tutor-faq'],
            ],
            'Unternehmen' => [
                ['label' => 'Business-Plan', 'url' => $siteUrl . '/business'],
                ['label' => 'Enterprise', 'url' => $siteUrl . '/enterprise'],
                ['label' => 'Partner werden', 'url' => $siteUrl . '/partner'],
            ],
            'Plattform' => [
                ['label' => 'Über uns', 'url' => $siteUrl . '/about'],
                ['label' => 'Blog', 'url' => $siteUrl . '/blog'],
                ['label' => 'Newsletter', 'url' => $siteUrl . '/newsletter'],
                // 365CMS 4.2.0: Community nur bei aktivem Modul (sonst leer und herausgefiltert).
                theme_v4_community_link() ?? ['label' => 'Community', 'url' => ''],
                ['label' => 'Kontakt', 'url' => $siteUrl . '/contact'],
                ['label' => 'Barrierefreiheit', 'url' => $siteUrl . '/barrierefreiheit'],
            ],
        ];
        ?>
        <nav class="ac-footer-nav" aria-label="<?php echo $safe(theme_v4_t('Fußzeilen-Navigation', 'Footer navigation', $acLocale)); ?>">
            <?php foreach ($acFooterColumns as $acColumnTitle => $acColumnLinks) :
                $acColumnTitle = $acFooterHeadings[$acColumnTitle] ?? $acColumnTitle;
                $acColumnLinks = theme_v4_filter_links($acColumnLinks);
                if ($acColumnLinks === []) {
                    continue;
                } ?>
            <div class="ac-footer-col">
                <h2 class="ac-footer-heading"><?php echo $safe((string) $acColumnTitle); ?></h2>
                <ul>
                    <?php foreach ($acColumnLinks as $acLink) : ?>
                    <li><a href="<?php echo $safe(academy365_safe_url($acLink['url'], $siteUrl)); ?>"><?php echo $safe($acFooterT($acLink['label'])); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="ac-footer-bottom">
        <div class="ac-container">
            <p>
                <?php if ($copyrightText && trim($copyrightText) !== '') : ?>
                    <?php echo $safe($copyrightLine); ?>
                <?php else : ?>
                    &copy; <?php echo $year; ?> <?php echo $safe($siteTitle); ?>. <?php echo $safe(theme_v4_t('Alle Rechte vorbehalten.', 'All rights reserved.', $acLocale)); ?>
                <?php endif; ?>
            </p>
            <?php theme_nav_menu('footer-nav'); // „Fußzeilen-Navigation“ war registriert, wurde aber nie ausgegeben ?>
            <?php theme_nav_menu('footer-legal'); ?>
        </div>
    </div>
</footer><!-- #colophon -->
</div><!-- #page .ac-page-wrapper -->
<?php
// before_footer (Theme-Scripts) und body_end (Core-Cookie-Consent, Web-Vitals, PhotoSwipe)
// laufen pro Request nur einmal – der Core löst sie ebenfalls aus.
\CMS\Hooks::doAction('before_footer');
\CMS\Hooks::doAction('body_end');
?>
</body>
</html>
