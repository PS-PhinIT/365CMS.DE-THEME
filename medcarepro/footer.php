<?php
/**
 * MedCare Pro Theme – Footer Template
 *
 * @package MedCarePro_Theme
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

$mcTitle    = mc_site_title();
$mcTitleEsc = htmlspecialchars($mcTitle, ENT_QUOTES, 'UTF-8');
$mcIsLoggedIn = theme_is_logged_in();

$mcFooterText   = (string) mc_get_setting('footer',        'footer_text',          'Die Gesundheitsplattform für Ärzte und Patienten.');
$mcImprintTitle = (string) mc_get_setting('dsgvo_medical', 'imprint_doctor_title', '');
$mcCopyrightTpl = (string) mc_get_setting('footer',        'copyright_text',       '&copy; {year} {site_title}. Alle Rechte vorbehalten.');
$mcDisclaimer   = (string) mc_get_setting('footer',        'footer_disclaimer',    '');

// Copyright: Platzhalter ersetzen, dann escapen – vorhandene Entities wie &copy; bleiben erhalten
// (bisher wurde der Customizer-Text unescaped ausgegeben).
$mcCopyright = htmlspecialchars(
    str_replace(['{year}', '{site_title}'], [gmdate('Y'), $mcTitle], $mcCopyrightTpl),
    ENT_QUOTES,
    'UTF-8',
    false
);

// Standardspalten: nur Ziele, die als Route oder veröffentlichte Seite existieren (365CMS 4.0.0); leere Spalten entfallen.
$mcFooterHeadings = [ // Überschriften: Theme-Editor, Footer
    'Für Patienten' => theme_v4_copy('footer_patients_heading', 'Für Patienten', 'For patients'),
    'Für Ärzte' => theme_v4_copy('footer_doctors_heading', 'Für Ärzte', 'For doctors'),
    'Rechtliches' => theme_v4_copy('footer_legal_heading', 'Rechtliches', 'Legal'),
];
$mcFooterColumns = [
    'Für Patienten' => [
        ['label' => theme_v4_t('Arzt suchen', 'Find a doctor'),         'url' => theme_route_url('doctors')],
        ['label' => theme_v4_t('Termin buchen', 'Book an appointment'),       'url' => theme_route_url('booking')],
        ['label' => theme_v4_t('Fachgebiete', 'Specialities'),         'url' => theme_route_url('fields')],
        ['label' => theme_v4_t('Gesundheitsratgeber', 'Health guide'), 'url' => theme_route_url('blog')],
        ['label' => 'Newsletter',          'url' => mc_href('/newsletter')],
        // 365CMS 4.2.0: Community nur bei aktivem Modul (sonst leer und herausgefiltert).
        theme_v4_community_link(null, 'Patienten-Community', 'Patient community') ?? ['label' => 'Community', 'url' => ''],
        ['label' => theme_v4_t('Kontakt', 'Contact'),             'url' => mc_href('/kontakt')],
    ],
    'Für Ärzte' => array_merge(
        $mcIsLoggedIn || !mc_registration_enabled() ? [] : [['label' => theme_v4_t('Profil anlegen', 'Create a profile'), 'url' => theme_route_url('register')]],
        [['label' => theme_v4_t('Pakete & Preise', 'Plans & pricing'), 'url' => mc_href('/pricing')]],
        $mcIsLoggedIn ? [] : [['label' => theme_v4_t('Anmelden', 'Sign in'), 'url' => theme_route_url('login')]]
    ),
    'Rechtliches' => [
        ['label' => theme_v4_t('Datenschutz', 'Privacy'),       'url' => theme_route_url('privacy')],
        ['label' => theme_v4_t('Impressum', 'Legal notice'),         'url' => theme_route_url('imprint')],
        ['label' => theme_v4_t('AGB', 'Terms'),               'url' => theme_route_url('terms')],
        ['label' => theme_v4_t('Cookie-Richtlinie', 'Cookie policy'), 'url' => theme_route_url('cookies')],
    ],
];
// Im Admin gepflegte Footer-Menüs (waren registriert, wurden aber nie ausgegeben).
$mcFooterMenu = static function (string $location): string {
    ob_start();
    theme_nav_menu($location);

    return trim((string) ob_get_clean());
};
$mcFooterNavHtml   = $mcFooterMenu('footer-nav');
$mcFooterLegalHtml = $mcFooterMenu('footer-legal');
$mcLegalLinks = theme_v4_filter_links(array_slice($mcFooterColumns['Rechtliches'], 0, 3));
?>
    </div><!-- #content -->
    <footer id="mc-footer" class="mc-footer">
        <div class="mc-container">
            <div class="mc-footer-widgets">
                <div class="mc-footer-col mc-footer-col--brand">
                    <p class="mc-footer-brand"><?php echo $mcTitleEsc; ?></p>
                    <p class="mc-footer-text"><?php echo nl2br(htmlspecialchars($mcFooterText, ENT_QUOTES, 'UTF-8')); ?></p>
                    <?php if ($mcImprintTitle !== '') : ?>
                        <p class="mc-footer-imprint"><?php echo htmlspecialchars($mcImprintTitle, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                </div>
                <?php foreach ($mcFooterColumns as $mcColumnTitle => $mcColumnLinks) :
                    $mcColumnTitle = $mcFooterHeadings[$mcColumnTitle] ?? $mcColumnTitle;
                    $mcColumnLinks = theme_v4_filter_links($mcColumnLinks);
                    if ($mcColumnLinks === []) {
                        continue;
                    }
                    $mcColumnId = 'mc-footer-' . strtolower((string) preg_replace('/[^a-z0-9]+/i', '-', $mcColumnTitle));
                    ?>
                <nav class="mc-footer-col" aria-labelledby="<?php echo htmlspecialchars($mcColumnId, ENT_QUOTES, 'UTF-8'); ?>">
                    <h2 class="mc-footer-heading" id="<?php echo htmlspecialchars($mcColumnId, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($mcColumnTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
                    <ul>
                        <?php foreach ($mcColumnLinks as $mcLink) :
                            $mcLinkUrl = mc_safe_url((string) $mcLink['url']);
                            $mcLinkActive = theme_v4_is_current_path($mcLinkUrl);
                            ?>
                        <li><a href="<?php echo htmlspecialchars($mcLinkUrl, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $mcLinkActive ? ' aria-current="page"' : ''; ?>><?php echo htmlspecialchars($mcLink['label'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <?php endforeach; ?>
                <?php if ($mcFooterNavHtml !== '') : ?>
                <nav class="mc-footer-col" aria-labelledby="mc-footer-menu">
                    <h2 class="mc-footer-heading" id="mc-footer-menu"><?php echo theme_v4_e(theme_v4_copy('footer_menu_heading', 'Navigation', 'Navigation')); ?></h2>
                    <?php echo $mcFooterNavHtml; // theme_nav_menu(): alle Werte escaped ?>
                </nav>
                <?php endif; ?>
            </div>
            <?php if (trim($mcDisclaimer) !== '') : ?>
            <div class="mc-footer-disclaimer" role="note">
                <p><?php echo nl2br(htmlspecialchars($mcDisclaimer, ENT_QUOTES, 'UTF-8')); ?></p>
            </div>
            <?php endif; ?>
        </div>
        <div class="mc-footer-bottom">
            <div class="mc-container">
                <span class="mc-footer-copyright"><?php echo $mcCopyright; ?></span>
                <?php if ($mcFooterLegalHtml !== '') : ?>
                <nav class="mc-footer-legal" aria-label="<?php echo theme_v4_e(theme_v4_t('Rechtliche Links', 'Legal links')); ?>"><?php echo $mcFooterLegalHtml; // theme_nav_menu(): escaped ?></nav>
                <?php elseif ($mcLegalLinks !== []) : ?>
                <nav class="mc-footer-legal" aria-label="<?php echo theme_v4_e(theme_v4_t('Rechtliche Links', 'Legal links')); ?>">
                    <?php foreach ($mcLegalLinks as $mcLink) : ?>
                        <a href="<?php echo htmlspecialchars(mc_safe_url((string) $mcLink['url']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($mcLink['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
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
