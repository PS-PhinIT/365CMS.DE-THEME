<?php
/**
 * MedCare Pro Theme – Home Template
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

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

// Hero
$heroBadge    = (string) mc_get_setting('medical_hero', 'hero_badge',               '✚ Gesundheitsplattform');
$heroHeadline = (string) mc_get_setting('medical_hero', 'hero_headline',            'Ihren Arzt einfach online finden');
$heroSubline  = (string) mc_get_setting('medical_hero', 'hero_subline',             'Ärzte, Kliniken und Fachspezialisten in Ihrer Region – schnell, sicher und kostenlos.');
$heroCta      = (string) mc_get_setting('medical_hero', 'hero_cta_label',           'Arzt suchen');
$heroCtaUrl   = (string) mc_get_setting('medical_hero', 'hero_cta_url',             '/aerzte');
$heroSecCta   = (string) mc_get_setting('medical_hero', 'hero_secondary_cta_label', 'Termin buchen');
$heroSecUrl   = (string) mc_get_setting('medical_hero', 'hero_secondary_cta_url',   '/termin');
$showStats    = filter_var(mc_get_setting('medical_hero', 'show_stats_bar', true), FILTER_VALIDATE_BOOLEAN);
$trustMode    = (string) mc_get_setting('medical_content', 'trust_section_mode', 'example');
$statNum1     = (string) mc_get_setting('medical_hero', 'stat_doctors_count',     '1.500+');
$statLbl1     = (string) mc_get_setting('medical_hero', 'stat_doctors_label',     'Ärzte & Kliniken');
$statNum2     = (string) mc_get_setting('medical_hero', 'stat_specialties_count', '40+');
$statLbl2     = (string) mc_get_setting('medical_hero', 'stat_specialties_label', 'Fachgebiete');
$statLbl3     = (string) mc_get_setting('medical_hero', 'stat_booking_label',     'Online-Termine');

// Content
$doctorsTitle = (string) mc_get_setting('medical_content', 'doctor_section_title',      'Unsere Fachärzte');
$specTitle    = (string) mc_get_setting('medical_content', 'specialties_section_title', 'Medizinische Fachbereiche');
$bookingTitle = (string) mc_get_setting('medical_content', 'booking_section_title',     'Termin vereinbaren');
$bookingText  = (string) mc_get_setting('medical_content', 'booking_intro_text',        'Online-Terminbuchung rund um die Uhr – ohne Warteschleife.');
$gkvLabel     = (string) mc_get_setting('medical_content', 'insurance_label_public',    'Kassenpatient (GKV)');
$pkvLabel     = (string) mc_get_setting('medical_content', 'insurance_label_private',   'Privatpatient (PKV)');
$emergInfo    = (string) mc_get_setting('medical_content', 'emergency_info_text',       '');
$ctaTitle     = (string) mc_get_setting('medical_content', 'cta_section_title',         'Ihr Online-Patientenportal');
$ctaText      = (string) mc_get_setting('medical_content', 'cta_section_text',          '');

$isLoggedIn = theme_is_logged_in();
// Standardziele (/aerzte, /termin, /fachgebiete, /fachgebiet/…) stellt ein Praxis-Plugin oder eine Seite bereit:
// nur verlinken, wenn Route bzw. veröffentlichte Seite existiert (365CMS 4.0.0).
$mcLinkIf   = static fn(string $url): string => theme_v4_link_available($url) ? htmlspecialchars($url, ENT_QUOTES, 'UTF-8') : '';
$doctorsUrl = $mcLinkIf(mc_href($heroCtaUrl));
$bookingUrl = $mcLinkIf(mc_href($heroSecUrl));
$fieldsUrl  = $mcLinkIf(theme_route_url('fields'));
$registerUrl= mc_registration_enabled() ? $safe(theme_route_url('register')) : '';
// Hero-Suche: Arztsuche, sonst die Core-Suche.
$searchActionUrl = $doctorsUrl !== '' ? $doctorsUrl : $safe(theme_route_url('search'));
?>
<main id="main" class="mc-main" role="main">

    <?php if (trim($emergInfo) !== '') : ?>
    <div class="mc-emergency-notice" role="note">
        <div class="mc-container mc-emergency-notice-row">
            <strong class="mc-emergency-notice-tag">
                <span aria-hidden="true">⚕</span> <?php echo theme_v4_e(theme_v4_t('Wichtiger Hinweis', 'Important note')); ?>
            </strong>
            <span><?php echo $safe($emergInfo); ?></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- ═══ Hero ═══════════════════════════════════════════════════════════ -->
    <section class="mc-hero" aria-labelledby="hero-heading">
        <div class="mc-hero-backdrop" aria-hidden="true"></div>
        <div class="mc-container mc-hero-inner">
            <?php if (trim($heroBadge) !== '') : ?>
                <div class="mc-hero-badge"><?php echo $safe($heroBadge); ?></div>
            <?php endif; ?>
            <h1 id="hero-heading" class="mc-hero-heading"><?php echo $safe($heroHeadline); ?></h1>
            <?php if (trim($heroSubline) !== '') : ?>
                <p class="mc-hero-sub"><?php echo $safe($heroSubline); ?></p>
            <?php endif; ?>

            <form class="mc-hero-search"
                  role="search"
                  method="get"
                  action="<?php echo $searchActionUrl; ?>"
                  aria-label="<?php echo theme_v4_e(theme_v4_t('Arzt suchen', 'Find a doctor')); ?>">
                <label for="hero-search-input" class="mc-visually-hidden"><?php echo theme_v4_e(theme_v4_t('Arzt, Fachgebiet oder PLZ eingeben', 'Enter doctor, speciality or postcode')); ?></label>
                <input id="hero-search-input"
                       type="search"
                       name="q"
                       placeholder="<?php echo theme_v4_e(theme_v4_t('Arzt, Fachgebiet oder PLZ …', 'Doctor, speciality or postcode …')); ?>"
                       autocomplete="off"
                       class="mc-hero-search-input">
                <button type="submit" class="mc-btn mc-btn-primary mc-hero-search-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                         focusable="false" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <?php echo $safe($heroCta); ?>
                </button>
            </form>

            <?php if ($bookingUrl !== '' || $doctorsUrl !== '') : ?>
            <div class="mc-hero-actions">
                <?php if ($bookingUrl !== '') : ?>
                <a href="<?php echo $bookingUrl; ?>" class="mc-btn mc-btn-accent mc-btn-lg">
                    <span class="mc-btn-icon" aria-hidden="true">🗓</span>
                    <?php echo $safe($heroSecCta); ?>
                </a>
                <?php endif; ?>
                <?php if ($doctorsUrl !== '') : ?>
                <a href="<?php echo $doctorsUrl; ?>" class="mc-btn mc-btn-onhero">
                    <?php echo theme_v4_e(theme_v4_t('Alle Ärzte anzeigen', 'Show all doctors')); ?>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($showStats) : ?>
            <ul class="mc-stats-row" aria-label="<?php echo theme_v4_e(theme_v4_t('Plattform-Statistiken', 'Platform statistics')); ?>">
                <?php // Die Standardzahlen sind erfunden: „Beispiel“, bis eigene Werte gepflegt sind. Leere Werte entfallen. ?>
                <?php foreach ([[$statNum1, $statLbl1, '1.500+'], [$statNum2, $statLbl2, '40+']] as [$statNum, $statLbl, $statDefault]) : ?>
                    <?php if (trim($statNum) !== '') : ?>
                <li class="mc-stat">
                    <span class="mc-stat-number"><?php echo $safe($statNum); ?></span>
                    <span class="mc-stat-label"><?php echo $safe($statLbl); ?><?php if (trim($statNum) === $statDefault) : ?><span class="theme-v4-demo-chip"><?php echo $safe(theme_v4_t('Beispiel', 'Example')); ?></span><?php endif; ?></span>
                </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <li class="mc-stat">
                    <span class="mc-stat-number">24/7</span>
                    <span class="mc-stat-label"><?php echo $safe($statLbl3); ?></span>
                </li>
            </ul>
            <?php endif; ?>
        </div>
    </section><!-- /.mc-hero -->

    <?php theme_v4_section('specialties'); // Reihenfolge: Theme-Editor, Startseite ?>
    <!-- ═══ Fachgebiete ════════════════════════════════════════════════════ -->
    <section class="mc-section mc-section--specialties" aria-labelledby="specialties-heading">
        <div class="mc-container">
            <div class="mc-section-header">
                <h2 id="specialties-heading"><?php echo $safe($specTitle); ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_specialties_text', 'Kompetente Versorgung in allen medizinischen Fachbereichen', 'Competent care in all medical specialities')); ?></p>
            </div>
            <?php
            $specialties = [
                ['slug' => 'general',     'label' => theme_v4_t('Allgemeinmedizin', 'General practice'), 'icon' => '🩺', 'url' => '/fachgebiet/allgemeinmedizin'],
                ['slug' => 'cardio',      'label' => theme_v4_t('Kardiologie', 'Cardiology'),      'icon' => '❤',  'url' => '/fachgebiet/kardiologie'],
                ['slug' => 'neuro',       'label' => theme_v4_t('Neurologie', 'Neurology'),       'icon' => '🧠', 'url' => '/fachgebiet/neurologie'],
                ['slug' => 'ortho',       'label' => theme_v4_t('Orthopädie', 'Orthopaedics'),       'icon' => '🦴', 'url' => '/fachgebiet/orthopaedie'],
                ['slug' => 'derma',       'label' => theme_v4_t('Dermatologie', 'Dermatology'),     'icon' => '🔬', 'url' => '/fachgebiet/dermatologie'],
                ['slug' => 'dental',      'label' => theme_v4_t('Zahnmedizin', 'Dentistry'),      'icon' => '🦷', 'url' => '/fachgebiet/zahnmedizin'],
                ['slug' => 'psychology',  'label' => theme_v4_t('Psychologie', 'Psychology'),      'icon' => '🧘', 'url' => '/fachgebiet/psychologie'],
                ['slug' => 'surgery',     'label' => theme_v4_t('Chirurgie', 'Surgery'),        'icon' => '🩹', 'url' => '/fachgebiet/chirurgie'],
            ];
            ?>
            <ul class="mc-specialties-grid">
                <?php foreach ($specialties as $sp) :
                    $spUrl = $mcLinkIf(mc_href((string) $sp['url']));
                    ?>
                <li class="mc-specialty">
                    <?php if ($spUrl !== '') : ?>
                    <a href="<?php echo $spUrl; ?>"
                       class="mc-specialty-card mc-specialty-card--<?php echo $safe($sp['slug']); ?>"
                       aria-label="<?php echo theme_v4_e(sprintf(theme_v4_t('Fachgebiet %s anzeigen', 'Show speciality %s'), (string) $sp['label'])); ?>">
                        <span class="mc-specialty-icon" aria-hidden="true"><?php echo $safe($sp['icon']); ?></span>
                        <span class="mc-specialty-name"><?php echo $safe($sp['label']); ?></span>
                    </a>
                    <?php else : ?>
                    <span class="mc-specialty-card mc-specialty-card--<?php echo $safe($sp['slug']); ?>">
                        <span class="mc-specialty-icon" aria-hidden="true"><?php echo $safe($sp['icon']); ?></span>
                        <span class="mc-specialty-name"><?php echo $safe($sp['label']); ?></span>
                    </span>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
                <?php if ($fieldsUrl !== '') : ?>
                <li class="mc-specialty">
                    <a href="<?php echo $fieldsUrl; ?>"
                       class="mc-specialty-card mc-specialty-card--more"
                       aria-label="<?php echo theme_v4_e(theme_v4_t('Alle Fachgebiete anzeigen', 'Show all specialities')); ?>">
                        <span class="mc-specialty-icon" aria-hidden="true">→</span>
                        <span class="mc-specialty-name"><?php echo theme_v4_e(theme_v4_t('Alle Fachgebiete', 'All specialities')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </section><!-- /.mc-specialties -->

    <?php theme_v4_section('doctors'); ?>
    <!-- ═══ Ärzte ══════════════════════════════════════════════════════════ -->
    <section class="mc-section mc-section--doctors" aria-labelledby="doctors-heading">
        <div class="mc-container">
            <div class="mc-section-header">
                <h2 id="doctors-heading"><?php echo $safe($doctorsTitle); ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_doctors_text', 'Qualifizierte Experten für Ihre Gesundheit – geprüft und zertifiziert', 'Qualified experts for your health, verified and certified')); ?></p>
            </div>
            <p class="mc-insurance-filter">
                <span class="mc-insurance-badge mc-insurance--gkv"><?php echo $safe($gkvLabel); ?></span>
                <span class="mc-insurance-badge mc-insurance--pkv"><?php echo $safe($pkvLabel); ?></span>
            </p>
            <div class="mc-doctor-cta-card">
                <div class="mc-doctor-cta-glyph" aria-hidden="true">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                         focusable="false" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4.418 3.582-8 8-8s8 3.582 8 8"/>
                    </svg>
                </div>
                <h3 class="mc-doctor-cta-title"><?php echo theme_v4_e(theme_v4_copy('home_doctors_heading', 'Alle Ärzte & Therapeuten entdecken', 'Discover all doctors and therapists')); ?></h3>
                <p class="mc-doctor-cta-lead">
                    <?php echo theme_v4_e(theme_v4_copy('home_doctors_lead', 'Finden Sie den passenden Spezialisten in Ihrer Nähe – mit Bewertungen, Öffnungszeiten und Online-Terminbuchung.', 'Find the right specialist near you, with reviews, opening hours and online booking.')); ?>
                </p>
                <?php if ($doctorsUrl !== '') : ?>
                <a href="<?php echo $doctorsUrl; ?>" class="mc-btn mc-btn-primary">
                    <?php echo theme_v4_e(theme_v4_t('Alle Ärzte anzeigen', 'Show all doctors')); ?>
                    <span aria-hidden="true">→</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </section><!-- /.mc-doctors -->

    <?php theme_v4_section('booking'); ?>
    <!-- ═══ Termin-CTA ═════════════════════════════════════════════════════ -->
    <?php if (!$isLoggedIn) : ?>
    <section class="mc-section mc-section--booking" aria-labelledby="booking-heading">
        <div class="mc-container">
            <div class="mc-booking-cta">
                <div class="mc-booking-cta__text">
                    <h2 id="booking-heading"><?php echo $safe($bookingTitle); ?></h2>
                    <?php if (trim($bookingText) !== '') : ?>
                        <p class="mc-booking-cta__lead"><?php echo $safe($bookingText); ?></p>
                    <?php endif; ?>
                    <ul class="mc-booking-features">
                        <li><span class="mc-tick" aria-hidden="true">✓</span> <?php echo theme_v4_e(theme_v4_copy('home_booking_point_1', 'Sofortige Online-Buchung – 24 Stunden, 7 Tage die Woche', 'Instant online booking, 24 hours a day, 7 days a week')); ?></li>
                        <li><span class="mc-tick" aria-hidden="true">✓</span> <?php echo theme_v4_e(theme_v4_copy('home_booking_point_2', 'Automatische Erinnerungen per E-Mail', 'Automatic reminders by email')); ?></li>
                        <li><span class="mc-tick" aria-hidden="true">✓</span> <?php echo theme_v4_e(theme_v4_copy('home_booking_point_3', 'DSGVO-konforme Datenhaltung nach § 203 StGB', 'GDPR-compliant data storage under section 203 of the German Criminal Code')); ?></li>
                        <li><span class="mc-tick" aria-hidden="true">✓</span> <?php echo theme_v4_e(theme_v4_copy('home_booking_point_4', 'Für GKV- und PKV-Patienten verfügbar', 'Available to patients with statutory and private insurance')); ?></li>
                    </ul>
                </div>
                <div class="mc-booking-cta__actions">
                    <?php if ($bookingUrl !== '') : ?>
                    <a href="<?php echo $bookingUrl; ?>" class="mc-btn mc-btn-primary mc-btn-lg">
                        <span class="mc-btn-icon" aria-hidden="true">🗓</span>
                        <?php echo theme_v4_e(theme_v4_t('Termin buchen', 'Book an appointment')); ?>
                    </a>
                    <?php endif; ?>
                    <?php if ($registerUrl !== '') : ?>
                    <a href="<?php echo $registerUrl; ?>" class="mc-btn mc-btn-outline">
                        <?php echo theme_v4_e(theme_v4_t('Als Arzt registrieren', 'Sign up as a doctor')); ?>
                    </a>
                    <?php endif; ?>
                    <p class="mc-booking-dsgvo-note">
                        <?php echo theme_v4_e(theme_v4_copy('home_booking_note', 'Ihre Daten werden gemäß DSGVO & § 203 StGB geschützt.', 'Your data is protected under the GDPR and section 203 of the German Criminal Code.')); ?>
                    </p>
                </div>
            </div>
        </div>
    </section><!-- /.mc-booking-cta -->
    <?php endif; ?>

    <?php theme_v4_section('trust'); ?>
    <!-- ═══ Trust ═════════════════════════════════════════════════════════ -->
    <?php // Aussagen wie „Geprüfte Ärzte“ kann das Theme nicht belegen: „Beispiel“, bis der Betrieb sie im Customizer bestätigt. ?>
    <?php if ($trustMode !== 'off') : ?>
    <section class="mc-section mc-section--trust" aria-labelledby="trust-heading">
        <div class="mc-container">
            <div class="mc-section-header">
                <h2 id="trust-heading"><?php echo theme_v4_e(theme_v4_copy('home_trust_heading', 'Warum MedCare Pro?', 'Why MedCare Pro?')); ?><?php if ($trustMode !== 'on') : ?><span class="theme-v4-demo-chip"><?php echo $safe(theme_v4_t('Beispiel', 'Example')); ?></span><?php endif; ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_trust_text', 'Qualität, Datenschutz und Verlässlichkeit – für Patienten und Ärzte', 'Quality, data protection and reliability for patients and doctors')); ?></p>
            </div>
            <ul class="mc-trust-grid">
                <li class="mc-trust-item">
                    <div class="mc-trust-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             focusable="false" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="9" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                    </div>
                    <h3><?php echo theme_v4_e(theme_v4_copy('home_trust_1_title', 'DSGVO & § 203 StGB', 'GDPR & medical confidentiality')); ?></h3>
                    <p><?php echo theme_v4_e(theme_v4_copy('home_trust_1_text', 'Patientendaten werden nach höchsten Datenschutzstandards verarbeitet. Keine Datenweitergabe an Dritte.', 'Patient data is processed to the highest data protection standards. No data is passed on to third parties.')); ?></p>
                </li>
                <li class="mc-trust-item">
                    <div class="mc-trust-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             focusable="false" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </div>
                    <h3><?php echo theme_v4_e(theme_v4_copy('home_trust_2_title', 'Geprüfte Ärzte', 'Verified doctors')); ?></h3>
                    <p><?php echo theme_v4_e(theme_v4_copy('home_trust_2_text', 'Jedes Arztprofil wird vor der Freischaltung auf Approbation und Qualifikation verifiziert.', 'Every doctor profile is checked for licence and qualification before it goes live.')); ?></p>
                </li>
                <li class="mc-trust-item">
                    <div class="mc-trust-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             focusable="false" aria-hidden="true">
                            <rect x="6" y="3" width="12" height="18" rx="2"/>
                            <path d="M11 18h2"/>
                        </svg>
                    </div>
                    <h3><?php echo theme_v4_e(theme_v4_copy('home_trust_3_title', 'Online-Buchung 24/7', 'Online booking 24/7')); ?></h3>
                    <p><?php echo theme_v4_e(theme_v4_copy('home_trust_3_text', 'Termin online vereinbaren – ohne Warteschleife, rund um die Uhr verfügbar.', 'Book appointments online, without waiting on hold, around the clock.')); ?></p>
                </li>
                <li class="mc-trust-item">
                    <div class="mc-trust-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             focusable="false" aria-hidden="true">
                            <path d="M12 17.3l-6.18 3.7 1.64-7.03L2 9.24l7.19-.61L12 2l2.81 6.63 7.19.61-5.46 4.73 1.64 7.03z"/>
                        </svg>
                    </div>
                    <h3><?php echo theme_v4_e(theme_v4_copy('home_trust_4_title', 'Echte Bewertungen', 'Genuine reviews')); ?></h3>
                    <p><?php echo theme_v4_e(theme_v4_copy('home_trust_4_text', 'Verifizierte Patientenbewertungen helfen, den richtigen Arzt für Ihre Bedürfnisse zu finden.', 'Verified patient reviews help you find the right doctor for your needs.')); ?></p>
                </li>
            </ul>
        </div>
    </section><!-- /.mc-trust -->
    <?php endif; ?>

    <?php theme_v4_section('cta'); ?>
    <!-- ═══ Registrierungs-CTA ═════════════════════════════════════════════ -->
    <?php if (!$isLoggedIn && trim($ctaTitle) !== '') : ?>
    <section class="mc-section mc-section--cta" aria-labelledby="cta-heading">
        <div class="mc-container mc-cta-center">
            <h2 id="cta-heading"><?php echo $safe($ctaTitle); ?></h2>
            <?php if (trim($ctaText) !== '') : ?>
                <p class="mc-cta-lead"><?php echo $safe($ctaText); ?></p>
            <?php else : ?>
                <p class="mc-cta-lead">
                    <?php echo theme_v4_e(theme_v4_copy('home_cta_fallback', 'Registrieren Sie sich und verwalten Sie Termine, Befunde und Nachrichten sicher und papierlos.', 'Sign up and manage appointments, findings and messages securely and without paper.')); ?>
                </p>
            <?php endif; ?>
            <div class="mc-cta-actions">
                <?php if ($registerUrl !== '') : ?>
                <a href="<?php echo $registerUrl; ?>" class="mc-btn mc-btn-primary mc-btn-lg">
                    <?php echo theme_v4_e(theme_v4_t('Jetzt kostenlos registrieren', 'Sign up for free now')); ?>
                </a>
                <?php endif; ?>
                <?php if ($doctorsUrl !== '') : ?>
                <a href="<?php echo $doctorsUrl; ?>" class="mc-btn mc-btn-outline">
                    <?php echo theme_v4_e(theme_v4_t('Arzt suchen', 'Find a doctor')); ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </section><!-- /.mc-cta-section -->
    <?php endif; ?>

    <?php theme_v4_section(null); ?>
</main><!-- #main -->
