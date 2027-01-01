<?php
/**
 * TechNexus Theme – Home / Startseite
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

$heroBadge     = (string) tn_get_setting('tech_hero', 'hero_badge', 'IT-Expert Plattform');
$heroHeadline  = (string) tn_get_setting('tech_hero', 'hero_headline', 'Vernetze IT-Experten. Skaliere dein Team.');
$heroSubline   = (string) tn_get_setting('tech_hero', 'hero_subline', '');
$heroCta       = (string) tn_get_setting('tech_hero', 'hero_cta_label', 'Experten entdecken');
$heroCtaUrl    = tn_href((string) tn_get_setting('tech_hero', 'hero_cta_url', '/it-experts'));
// /it-experts kommt aus einem Plugin: Ziele ohne Route/Seite nicht verlinken (365CMS 4.0.0).
$heroCtaUrl    = theme_v4_link_available($heroCtaUrl) ? $heroCtaUrl : '';
$heroSecCta    = (string) tn_get_setting('tech_hero', 'hero_secondary_cta_label', 'Profil anlegen');
$heroSecCtaUrl = (string) tn_get_setting('tech_hero', 'hero_secondary_cta_url', '/register');
$heroSecCtaUrl = $heroSecCtaUrl === '/register' ? theme_route_url('register') : tn_href($heroSecCtaUrl);
$heroSecCtaUrl = theme_v4_link_available($heroSecCtaUrl) ? $heroSecCtaUrl : '';
$expertsUrl    = theme_v4_link_available(theme_route_url('experts')) ? theme_route_url('experts') : '';
$showStats     = filter_var(tn_get_setting('tech_hero', 'show_stats_bar', true), FILTER_VALIDATE_BOOLEAN);

// Die Standardzahlen sind erfunden: Sie tragen den Zusatz „Beispiel“, bis eigene Werte gepflegt sind. Leere Werte entfallen.
$heroStats = [];
foreach ($showStats ? ['experts' => ['500+', 'IT-Experten'], 'companies' => ['120+', 'Tech-Firmen'], 'projects' => ['300+', 'Projekte']] : [] as $statKey => [$statDefault, $statLabel]) {
    $statValue = trim((string) tn_get_setting('tech_hero', 'stat_' . $statKey . '_value', $statDefault));
    if ($statValue !== '') {
        $heroStats[] = ['value' => $statValue, 'label' => (string) tn_get_setting('tech_hero', 'stat_' . $statKey . '_label', $statLabel), 'demo' => $statValue === $statDefault];
    }
}

$expertTitle = (string) tn_get_setting('tech_content', 'experts_section_title', 'Top IT-Experten');
$expertSubT  = (string) tn_get_setting('tech_content', 'experts_section_subtitle', '');
$ctaTitle    = (string) tn_get_setting('tech_content', 'cta_section_title', 'Bereit für das nächste Projekt?');
$ctaText     = (string) tn_get_setting('tech_content', 'cta_section_text', '');
$ctaRegLabel = (string) tn_get_setting('tech_content', 'register_cta_label', 'Jetzt kostenlos registrieren');

$isLoggedIn = theme_is_logged_in();

// Feature-Raster der Core-Landing-Page (LandingPageService, 365CMS 4.0.0: Felder icon/title/description).
try {
    $landingSvc = \CMS\Services\LandingPageService::getInstance();
    $lpHeader   = $landingSvc->getHeader();
    $lpFeatures = $landingSvc->getFeatures();
} catch (\Throwable) {
    $lpHeader   = [];
    $lpFeatures = [];
}
?>

<main id="main" class="site-main">

    <section class="home-hero" aria-label="Hero">
        <div class="home-hero__mesh" aria-hidden="true"></div>
        <div class="container home-hero__inner">
            <?php if ($heroBadge !== '') : ?>
                <p class="hero-badge"><?php echo tn_html_attr($heroBadge); ?></p>
            <?php endif; ?>

            <h1><?php echo tn_safe_headline($heroHeadline); ?></h1>

            <?php if ($heroSubline !== '') : ?>
                <p class="home-hero__lead"><?php echo tn_html_attr($heroSubline); ?></p>
            <?php endif; ?>

            <div class="hero-cta-group">
                <?php if ($heroCtaUrl !== '' && $heroCta !== '') : ?>
                <a href="<?php echo tn_html_attr($heroCtaUrl); ?>" class="btn btn-primary">
                    <?php echo tn_html_attr($heroCta); ?>
                </a>
                <?php endif; ?>
                <?php if (!$isLoggedIn && $heroSecCtaUrl !== '' && $heroSecCta !== '') : ?>
                    <a href="<?php echo tn_html_attr($heroSecCtaUrl); ?>" class="btn btn-outline">
                        <?php echo tn_html_attr($heroSecCta); ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($heroStats !== []) : ?>
                <div class="hero-stats" role="group" aria-label="<?php echo theme_v4_e(theme_v4_t('Plattform-Statistiken', 'Platform statistics')); ?>">
                    <?php foreach ($heroStats as $heroStat) : ?>
                        <div class="hero-stat">
                            <span class="hero-stat-number"><?php echo tn_html_attr($heroStat['value']); ?></span>
                            <span class="hero-stat-label"><?php echo tn_html_attr($heroStat['label']); ?><?php if ($heroStat['demo']) : ?><span class="theme-v4-demo-chip"><?php echo tn_html_attr(theme_v4_t('Beispiel', 'Example')); ?></span><?php endif; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php theme_v4_section('features'); // Reihenfolge: Theme-Editor, Startseite ?>
    <?php if (!empty($lpFeatures)) : ?>
        <section class="home-features tn-section tn-section--muted" aria-label="<?php echo theme_v4_e(theme_v4_t('Funktionen', 'Features')); ?>">
            <div class="container">
                <div class="section-header">
                    <?php
                    // Der LandingPageService liefert keinen Abschnittstitel – ohne h2 folgten die h3 der Karten direkt auf h1.
                    $featTitle = trim((string) ($lpHeader['features_title'] ?? ''));
                    $featTitle = $featTitle !== '' ? $featTitle : 'Funktionen der Plattform';
                    $featSub   = (string) ($lpHeader['features_subtitle'] ?? '');
                    ?>
                        <h2><?php echo tn_html_attr($featTitle); ?></h2>
                    <?php if ($featSub !== '') : ?>
                        <p><?php echo tn_html_attr($featSub); ?></p>
                    <?php endif; ?>
                </div>
                <div class="tech-grid">
                    <?php foreach ($lpFeatures as $feat) :
                        $fTitle = (string) ($feat['title'] ?? '');
                        $fText  = (string) ($feat['description'] ?? $feat['text'] ?? '');
                        $fIcon  = (string) ($feat['icon']  ?? '');
                        if ($fTitle === '' && $fText === '') {
                            continue;
                        }
                    ?>
                        <article class="tech-card">
                            <?php if ($fIcon !== '') : ?>
                                <div class="feature-icon" aria-hidden="true"><?php echo tn_html_attr($fIcon); ?></div>
                            <?php endif; ?>
                            <?php if ($fTitle !== '') : ?>
                                <h3><?php echo tn_html_attr($fTitle); ?></h3>
                            <?php endif; ?>
                            <?php if ($fText !== '') : ?>
                                <p class="tech-card__meta"><?php echo tn_html_attr($fText); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php theme_v4_section('experts'); ?>
    <?php // Ohne Experten-Verzeichnis (Plugin-Route /it-experts) bliebe der Abschnitt leer. ?>
    <?php if ($expertsUrl !== '') : ?>
    <section class="home-experts tn-section" aria-label="<?php echo theme_v4_e(theme_v4_t('Experten', 'Experts')); ?>">
        <div class="container">
            <div class="section-header">
                <h2><?php echo tn_html_attr($expertTitle); ?></h2>
                <?php if ($expertSubT !== '') : ?>
                    <p><?php echo tn_html_attr($expertSubT); ?></p>
                <?php endif; ?>
            </div>
            <div class="tech-grid">
                <div class="tech-card tech-card--placeholder">
                    <p class="tech-card__meta">
                        <a href="<?php echo tn_html_attr($expertsUrl); ?>" class="btn btn-primary">
                            <?php echo theme_v4_e(theme_v4_t('Alle IT-Experten anzeigen', 'Show all IT experts')); ?>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php theme_v4_section('cta'); ?>
    <?php if (!$isLoggedIn && theme_v4_registration_enabled()) : ?>
        <section class="cta-section tn-section" aria-label="<?php echo theme_v4_e(theme_v4_t('Registrierung', 'Sign-up')); ?>">
            <div class="container cta-section__inner">
                <h2><?php echo tn_html_attr($ctaTitle); ?></h2>
                <?php if ($ctaText !== '') : ?>
                    <p><?php echo tn_html_attr($ctaText); ?></p>
                <?php endif; ?>
                <a href="<?php echo tn_html_attr(theme_route_url('register')); ?>" class="btn btn-outline">
                    <?php echo tn_html_attr($ctaRegLabel); ?>
                </a>
            </div>
        </section>
    <?php endif; ?>

    <?php theme_v4_section(null); ?>
</main>
