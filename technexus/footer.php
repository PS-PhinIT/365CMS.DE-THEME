<?php
/**
 * TechNexus Theme – Footer Template
 *
 * @package TechNexus_Theme
 */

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

$tnTitle    = tn_site_title();
$tnTitleEsc = tn_html_attr($tnTitle);
$tnIsLogged = theme_is_logged_in();

$footerText = (string) tn_get_setting(
    'footer',
    'footer_text',
    'Die führende Plattform für IT-Experten, Tech-Teams und Softwarehäuser.'
);
$showTechLinks = filter_var(
    tn_get_setting('footer', 'show_tech_links', true),
    FILTER_VALIDATE_BOOLEAN
);
$copyrightTemplate = (string) tn_get_setting(
    'footer',
    'copyright_text',
    '&copy; {year} {site_title}. Alle Rechte vorbehalten.'
);

// Copyright-Vorlage aus dem Customizer: Entities wie &copy; bleiben erhalten, Markup wird escaped.
$copyrightText = str_replace(
    ['{year}', '{site_title}'],
    [gmdate('Y'), $tnTitleEsc],
    htmlspecialchars($copyrightTemplate, ENT_QUOTES, 'UTF-8', false)
);

// Standardlinks: nur Ziele, die als Route oder veröffentlichte Seite existieren (365CMS 4.0.0).
// /it-experts, /companies, /events und /jobs sind Plugin-/Theme-Ziele ohne Core-Route.
$tnNetworkLinks = theme_v4_filter_links([
    ['label' => theme_v4_t('IT-Experten', 'IT experts'), 'url' => theme_route_url('experts')],
    ['label' => theme_v4_t('Tech-Unternehmen', 'Tech companies'), 'url' => theme_route_url('companies')],
    ['label' => theme_v4_t('Tech Events', 'Tech events'), 'url' => theme_route_url('events')],
    ['label' => theme_v4_t('IT Jobs', 'IT jobs'), 'url' => theme_route_url('jobs')],
    // 365CMS 4.2.0: Community-Forum nur bei aktivem Modul (sonst leer und herausgefiltert).
    theme_v4_community_link(null, 'Community-Forum', 'Community forum') ?? ['label' => 'Community', 'url' => ''],
    ['label' => 'Downloads', 'url' => theme_route_url('downloads')],
    ['label' => theme_v4_t('Wissensdatenbank', 'Knowledge base'), 'url' => theme_route_url('kb')],
    ['label' => 'Newsletter', 'url' => theme_route_url('newsletter')],
    ['label' => theme_v4_t('Kontakt', 'Contact'), 'url' => theme_route_url('contact')],
]);
ob_start();
theme_nav_menu('footer-nav');
$tnFooterNav = (string) ob_get_clean();
?>
    </div><!-- #content .site-content -->

    <footer id="colophon" class="site-footer">

        <div class="footer-content-band">
            <div class="footer-container">
                <div class="footer-widgets">

                    <div class="footer-widget">
                        <h2 class="footer-widget-title"><?php echo $tnTitleEsc; ?></h2>
                        <p><?php echo nl2br(tn_html_attr($footerText)); ?></p>
                    </div>

                    <?php if ($showTechLinks) : ?>
                    <?php if ($tnNetworkLinks !== []) : ?>
                    <nav class="footer-widget" aria-label="<?php echo theme_v4_e(theme_v4_copy('footer_network_heading', 'Netzwerk', 'Network')); ?>">
                        <h2 class="footer-widget-title"><?php echo theme_v4_e(theme_v4_copy('footer_network_heading', 'Netzwerk', 'Network')); ?></h2>
                        <ul>
                            <?php foreach ($tnNetworkLinks as $tnLink) : ?>
                            <li><a href="<?php echo tn_html_attr($tnLink['url']); ?>"><?php echo tn_html_attr($tnLink['label']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>

                    <nav class="footer-widget" aria-label="<?php echo theme_v4_e(theme_v4_copy('footer_members_heading', 'Mitglieder', 'Members')); ?>">
                        <h2 class="footer-widget-title"><?php echo theme_v4_e(theme_v4_copy('footer_members_heading', 'Mitglieder', 'Members')); ?></h2>
                        <ul>
                            <?php if ($tnIsLogged) : ?>
                                <li><a href="<?php echo tn_html_attr(theme_route_url('member')); ?>"><?php echo theme_v4_e(theme_v4_t('Mein Dashboard', 'My dashboard')); ?></a></li>
                                <li><a href="<?php echo tn_html_attr(theme_route_url('member/profile')); ?>"><?php echo theme_v4_e(theme_v4_t('Mein Profil', 'My profile')); ?></a></li>
                                <?php // Abmelden als CSRF-geschütztes POST-Formular (vorher GET-Link mit Token in der URL). ?>
                                <li><?php echo theme_v4_logout_form(theme_v4_t('Abmelden', 'Sign out'), 'theme-v4-link-button tn-footer-logout'); ?></li>
                            <?php else : ?>
                                <li><a href="<?php echo tn_html_attr(theme_route_url('login')); ?>"><?php echo theme_v4_e(theme_v4_t('Anmelden', 'Sign in')); ?></a></li>
                                <?php if (theme_v4_registration_enabled()) : ?>
                                <li><a href="<?php echo tn_html_attr(theme_route_url('register')); ?>"><?php echo theme_v4_e(theme_v4_t('Registrieren', 'Sign up')); ?></a></li>
                                <?php endif; ?>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    <?php if (trim($tnFooterNav) !== '') : ?>
                    <nav class="footer-widget" aria-label="<?php echo theme_v4_e(theme_v4_t('Footer-Navigation', 'Footer navigation')); ?>">
                        <?php echo $tnFooterNav; // theme_nav_menu(): escaped ?>
                    </nav>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-container footer-bottom-inner">
                <p class="footer-copyright"><?php echo $copyrightText; ?></p>
                <?php
                ob_start();
                theme_nav_menu('footer-legal');
                $tnLegalNav = (string) ob_get_clean();
                if (trim($tnLegalNav) !== '') : ?>
                    <nav class="footer-legal-nav" aria-label="<?php echo theme_v4_e(theme_v4_t('Rechtliche Links', 'Legal links')); ?>">
                        <?php echo $tnLegalNav; // theme_nav_menu(): escaped ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>

    </footer>

</div><!-- #page -->

<?php
// before_footer (Theme-Scripts) und body_end (Core-Cookie-Consent, Web-Vitals, PhotoSwipe)
// laufen pro Request nur einmal – der Core löst sie ebenfalls aus.
\CMS\Hooks::doAction('before_footer');
\CMS\Hooks::doAction('body_end');
?>
</body>
</html>
