<?php
/**
 * PersonalFlow Theme – Home / Startseite
 *
 * @package PersonalFlow_Theme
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

// ── Hero ────────────────────────────────────────────────────────────────────
$heroBadge       = (string) pf_get_setting('hr_hero', 'hero_badge',     'HR & Recruiting Plattform');
$heroHeadline    = (string) pf_get_setting('hr_hero', 'hero_headline',  'Vom Lebenslauf zum <span class="hl">Onboarding</span> – eine Pipeline.');
$heroSubline     = (string) pf_get_setting('hr_hero', 'hero_subline',   'Strukturierte Bewerbungs-Pipelines, transparente Status-Updates, faire Match-Scores.');
$ctaSeekerLabel  = (string) pf_get_setting('hr_hero', 'cta_jobseeker_label', 'Profil anlegen');
$ctaSeekerUrl    = (string) pf_get_setting('hr_hero', 'cta_jobseeker_url',   '/register?type=candidate');
if ($ctaSeekerUrl === '/register?type=candidate') {
    // Standardziel: Registrierungsadresse aus den Core-Einstellungen, ohne Umweg über eine Weiterleitung.
    $ctaSeekerUrl = theme_v4_registration_enabled() ? theme_v4_auth_url('register') . '?type=candidate' : '';
}
$ctaEmpLabel     = (string) pf_get_setting('hr_hero', 'cta_employer_label', 'Talente finden');
$ctaEmpUrl       = (string) pf_get_setting('hr_hero', 'cta_employer_url',   '/arbeitgeber');
$heroAsideTitle  = (string) pf_get_setting('hr_hero', 'hero_aside_title',   'Aktuelle Pipeline');
$showRibbon      = filter_var(pf_get_setting('hr_hero', 'show_pipeline_ribbon', true), FILTER_VALIDATE_BOOLEAN);

// Kandidaten und Stellen sind erfundene Beispiele, ebenso die Standardwerte von Pipeline und Kennzahlen.
// Schalter aus: Beispiele entfallen, selbst gepflegte Zahlen bleiben.
$showDemo  = filter_var(pf_get_setting('hr_content', 'show_demo_content', true), FILTER_VALIDATE_BOOLEAN);
$demoChip  = ' <span class="pf-demo-chip">' . $safe(theme_v4_t('Beispiel', 'Example')) . '</span>';

// ── Pipeline Counts ─────────────────────────────────────────────────────────
$stageCountDefaults = ['applied' => 184, 'screened' => 62, 'interview' => 24, 'offer' => 8, 'hired' => 31];
$stageCounts = [];
foreach ($stageCountDefaults as $stageKey => $stageDefault) {
    $stageCounts[$stageKey] = (int) pf_get_setting('pipeline', 'stage_' . $stageKey . '_count', $stageDefault);
}
$stageLabels = [
    'applied'   => pf_stage_label('applied'),
    'screened'  => pf_stage_label('screened'),
    'interview' => pf_stage_label('interview'),
    'offer'     => pf_stage_label('offer'),
    'hired'     => pf_stage_label('hired'),
];

// ── Section Titles & KPIs ───────────────────────────────────────────────────
$talentTitle     = (string) pf_get_setting('hr_content', 'talent_section_title',    'Top-Talente, gerade verfügbar');
$talentSubtitle  = (string) pf_get_setting('hr_content', 'talent_section_subtitle', '');
$jobsTitle       = (string) pf_get_setting('hr_content', 'jobs_section_title',     'Aktuelle Stellenausschreibungen');
$jobsSubtitle    = (string) pf_get_setting('hr_content', 'jobs_section_subtitle',  '');
$salaryLabel     = (string) pf_get_setting('hr_content', 'salary_label',           'Jahresgehalt');
$remoteLabel     = (string) pf_get_setting('hr_content', 'remote_label',           'Remote möglich');
$kpiTitle        = (string) pf_get_setting('hr_content', 'kpi_section_title',      'Recruiting in Zahlen');

$kpis = [
    ['label' => pf_get_setting('hr_content', 'kpi_open_positions_label',    'Offene Stellen'),
     'value' => pf_get_setting('hr_content', 'kpi_open_positions_value',    '347')],
    ['label' => pf_get_setting('hr_content', 'kpi_avg_time_to_hire_label',  'Ø Time-to-Hire'),
     'value' => pf_get_setting('hr_content', 'kpi_avg_time_to_hire_value',  '21 Tage')],
    ['label' => pf_get_setting('hr_content', 'kpi_active_candidates_label', 'Aktive Kandidaten'),
     'value' => pf_get_setting('hr_content', 'kpi_active_candidates_value', '1.241')],
    ['label' => pf_get_setting('hr_content', 'kpi_match_rate_label',        'Match-Rate'),
     'value' => pf_get_setting('hr_content', 'kpi_match_rate_value',        '82 %')],
];

$kpiDefaults = ['347', '21 Tage', '1.241', '82 %'];
$kpisAreDemo = array_map('strval', array_column($kpis, 'value')) === $kpiDefaults;
$kpis        = array_filter(
    $kpis,
    static fn(array $kpi, int $i): bool => trim((string) $kpi['value']) !== '' && ($showDemo || (string) $kpi['value'] !== $kpiDefaults[$i]),
    ARRAY_FILTER_USE_BOTH
);

$ctaTitle      = (string) pf_get_setting('hr_content', 'cta_section_title',  'Bereit für den nächsten Schritt?');
$ctaText       = (string) pf_get_setting('hr_content', 'cta_section_text',   'Erstelle dein kostenloses Kandidaten- oder Arbeitgeber-Profil.');
$ctaRegLabel   = (string) pf_get_setting('hr_content', 'cta_register_label', 'Kostenlos registrieren');

$isLoggedIn  = theme_is_logged_in();
$registerUrl = theme_route_url('register');

// Theme-Ziele ohne Core-Route (/arbeitgeber, /kandidaten, /jobs/…) nur verlinken, wenn Seite/Route existiert.
$ctaSeekerHref  = $ctaSeekerUrl !== '' && theme_v4_link_available(pf_href($ctaSeekerUrl)) ? pf_href($ctaSeekerUrl) : '';
$ctaEmpHref     = theme_v4_link_available(pf_href($ctaEmpUrl)) ? pf_href($ctaEmpUrl) : '';
$candidatesHref = theme_v4_link_available(theme_route_url('candidates')) ? theme_route_url('candidates') : '';

// ── Demo-Daten (Static editorial placeholders) ──────────────────────────────
// Mirrored from the HR-pipeline prototype intent. Production sites swap to a
// CMS-driven data source via CandidateService / JobService once available.
$talents = [
    [
        'name'        => 'Lena Brandt',
        'role'        => 'Senior Product Designer',
        'location'    => 'Berlin',
        'stage'       => 'interview',
        'skills'      => ['Figma', 'Design Systems', 'Research'],
        'available'   => true,
        'profile_url' => '/kandidaten/lena-brandt',
    ],
    [
        'name'        => 'Tarek Aksoy',
        'role'        => theme_v4_t('DevOps Engineer · 6 J. Erfahrung', 'DevOps engineer · 6 years of experience'),
        'location'    => 'Remote (DE)',
        'stage'       => 'screened',
        'skills'      => ['Kubernetes', 'Terraform', 'Azure'],
        'available'   => false,
        'profile_url' => '/kandidaten/tarek-aksoy',
    ],
    [
        'name'        => 'Marie Schäfer',
        'role'        => theme_v4_t('Marketing-Manager B2B SaaS', 'Marketing manager B2B SaaS'),
        'location'    => theme_v4_t('München', 'Munich'),
        'stage'       => 'offer',
        'skills'      => ['Content', 'Analytics', 'HubSpot'],
        'available'   => true,
        'profile_url' => '/kandidaten/marie-schaefer',
    ],
];

$jobs = [
    [
        'title'    => theme_v4_t('Lead Backend Engineer (m/w/d)', 'Lead backend engineer (m/f/d)'),
        'company'  => 'Helio Health GmbH',
        'location' => 'Hamburg · Hybrid',
        'salary'   => '75.000 – 95.000 €',
        'remote'   => true,
        'tags'     => [theme_v4_t('Vollzeit', 'Full-time'), 'PHP 8.4', 'Senior'],
        'href'     => '/jobs/lead-backend-helio',
    ],
    [
        'title'    => 'People & Culture Specialist',
        'company'  => 'Atlas Manufacturing AG',
        'location' => theme_v4_t('Stuttgart · vor Ort', 'Stuttgart · on site'),
        'salary'   => '52.000 – 62.000 €',
        'remote'   => false,
        'tags'     => [theme_v4_t('Vollzeit', 'Full-time'), 'HR Generalist', theme_v4_t('3+ J. Erfahrung', '3+ years of experience')],
        'href'     => '/jobs/people-atlas',
    ],
    [
        'title'    => theme_v4_t('Werkstudent:in Recruiting', 'Working student, recruiting'),
        'company'  => 'NorthCode IT',
        'location' => 'Remote (EU)',
        'salary'   => '18 € / h',
        'remote'   => true,
        'tags'     => [theme_v4_t('Werkstudium', 'Student job'), theme_v4_t('20 h / Woche', '20 h / week'), 'Remote'],
        'href'     => '/jobs/werkstudent-northcode',
    ],
];
?>

<main id="main" class="pf-main">

    <!-- ── HERO ─────────────────────────────────────────────────────────── -->
    <section class="pf-hero" aria-label="<?php echo theme_v4_e(theme_v4_t('Einleitung', 'Introduction')); ?>">
        <div class="pf-container">
            <div class="pf-hero-inner<?php echo $showDemo ? '' : ' pf-hero-inner--single'; ?>">
                <div class="pf-hero-copy">
                    <?php if ($heroBadge !== '') : ?>
                        <span class="pf-hero-eyebrow">
                            <span class="pf-hero-eyebrow-dot" aria-hidden="true"></span>
                            <?php echo $safe($heroBadge); ?>
                        </span>
                    <?php endif; ?>
                    <h1><?php echo pf_safe_headline($heroHeadline); ?></h1>
                    <?php if ($heroSubline !== '') : ?>
                        <p class="pf-hero-sub"><?php echo $safe($heroSubline); ?></p>
                    <?php endif; ?>
                    <div class="pf-cta-group">
                        <?php if ($ctaSeekerHref !== '' && $ctaSeekerLabel !== '') : ?>
                        <a href="<?php echo $safe($ctaSeekerHref); ?>" class="pf-btn pf-btn-primary pf-focus-shadow">
                            <?php echo $safe($ctaSeekerLabel); ?>
                        </a>
                        <?php endif; ?>
                        <?php if ($ctaEmpHref !== '' && $ctaEmpLabel !== '') : ?>
                        <a href="<?php echo $safe($ctaEmpHref); ?>" class="pf-btn pf-btn-secondary pf-focus-shadow">
                            <?php echo $safe($ctaEmpLabel); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($showDemo) : ?>
                <div class="pf-hero-aside" role="group" aria-label="<?php echo $safe($heroAsideTitle); ?>" data-demo-content="pipeline">
                    <p class="pf-hero-aside-title"><?php echo $safe($heroAsideTitle), $demoChip; ?></p>
                    <?php foreach (array_slice($talents, 0, 2) as $candidate) : ?>
                        <?php include __DIR__ . '/partials/candidate-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($showRibbon) : ?>
                <div class="pf-pipeline-ribbon" role="group" aria-label="<?php echo theme_v4_e(theme_v4_t('Pipeline-Übersicht', 'Pipeline overview')); ?>">
                    <?php $stepNum = 1; foreach ($stageCounts as $key => $count) : ?>
                        <div class="pf-pipeline-step pf-pipeline-step--<?php echo $safe($key); ?>">
                            <span class="pf-pipeline-step-num">STAGE 0<?php echo $stepNum++; ?></span>
                            <span class="pf-pipeline-step-label"><?php echo $safe($stageLabels[$key] ?? ucfirst($key)); ?></span>
                            <?php if ($showDemo || $count !== $stageCountDefaults[$key]) : ?>
                            <span class="pf-pipeline-step-count"><?php echo $safe(number_format($count, 0, ',', '.')); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php theme_v4_section('kpis'); // Reihenfolge: Theme-Editor, Startseite ?>
    <?php if ($kpis !== []) : ?>
    <!-- ── KPI STRIP ────────────────────────────────────────────────────── -->
    <section class="pf-section" aria-label="<?php echo $safe($kpiTitle); ?>">
        <div class="pf-container">
            <div class="pf-section-header">
                <span class="pf-section-eyebrow"><?php echo theme_v4_e(theme_v4_t('Live-Metriken', 'Live metrics')); ?></span>
                <h2><?php echo $safe($kpiTitle), $kpisAreDemo ? $demoChip : ''; ?></h2>
            </div>
            <div class="pf-kpi-strip pf-kpi-strip--<?php echo count($kpis); ?>">
                <?php foreach ($kpis as $kpi) : ?>
                    <div class="pf-kpi-cell">
                        <span class="pf-kpi-value"><?php echo $safe((string) $kpi['value']); ?></span>
                        <span class="pf-kpi-label"><?php echo $safe((string) $kpi['label']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php endif; ?>
    <?php theme_v4_section('talents'); ?>
    <?php if ($showDemo) : // Beispielkandidaten und -stellen: Schalter „Beispielinhalte“ im Theme-Editor ?>
    <!-- ── TALENT POOL ─────────────────────────────────────────────────── -->
    <section class="pf-section pf-section--alt" data-demo-content="talents" aria-label="<?php echo $safe($talentTitle); ?>">
        <div class="pf-container">
            <div class="pf-section-header">
                <span class="pf-section-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_talent_eyebrow', 'Talent-Pool', 'Talent pool')); ?></span>
                <h2><?php echo $safe($talentTitle), $demoChip; ?></h2>
                <?php if ($talentSubtitle !== '') : ?>
                    <p><?php echo $safe($talentSubtitle); ?></p>
                <?php endif; ?>
            </div>
            <div class="pf-grid-3">
                <?php foreach ($talents as $candidate) : ?>
                    <?php include __DIR__ . '/partials/candidate-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <?php if ($candidatesHref !== '') : ?>
            <div class="pf-section-cta">
                <a href="<?php echo $safe($candidatesHref); ?>" class="pf-btn pf-btn-ghost pf-focus-shadow">
                    <?php echo theme_v4_e(theme_v4_t('Alle Kandidaten anzeigen', 'Show all candidates')); ?> <span aria-hidden="true">→</span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>
<?php theme_v4_section('jobs'); ?>

    <!-- ── JOB BOARD ───────────────────────────────────────────────────── -->
    <section class="pf-section pf-section--surface" data-demo-content="jobs" aria-label="<?php echo $safe($jobsTitle); ?>">
        <div class="pf-container">
            <div class="pf-section-header">
                <span class="pf-section-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_jobs_eyebrow', 'Stellenmarkt', 'Job market')); ?></span>
                <h2><?php echo $safe($jobsTitle), $demoChip; ?></h2>
                <?php if ($jobsSubtitle !== '') : ?>
                    <p><?php echo $safe($jobsSubtitle); ?></p>
                <?php endif; ?>
            </div>
            <div class="pf-grid-3">
                <?php foreach ($jobs as $job) :
                    // Demo-Stellen: Links nur, wenn die Zielseite existiert.
                    $jRaw  = pf_href((string) ($job['href'] ?? ''));
                    $jHref = theme_v4_link_available($jRaw) ? $safe($jRaw) : '';
                    ?>
                    <article class="pf-card pf-job-card pf-reveal">
                        <div class="pf-job-header">
                            <div>
                                <h3 class="pf-job-title">
                                    <?php if ($jHref !== '') : ?>
                                    <a href="<?php echo $jHref; ?>" class="pf-focus-shadow"><?php echo $safe((string) $job['title']); ?></a>
                                    <?php else : ?>
                                    <?php echo $safe((string) $job['title']); ?>
                                    <?php endif; ?>
                                </h3>
                                <div class="pf-job-company"><?php echo $safe((string) $job['company']); ?></div>
                            </div>
                            <?php if (!empty($job['remote'])) : ?>
                                <span class="pf-stage-badge pf-stage-badge--interview"><?php echo $safe($remoteLabel); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="pf-job-meta">
                            <span><?php echo $safe((string) $job['location']); ?></span>
                            <span>
                                <strong><?php echo $safe($salaryLabel); ?>:</strong>
                                <span class="pf-job-salary"><?php echo $safe((string) $job['salary']); ?></span>
                            </span>
                        </div>
                        <div class="pf-job-tags">
                            <?php foreach ((array) ($job['tags'] ?? []) as $tag) : ?>
                                <span class="pf-skill-chip"><?php echo $safe((string) $tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($jHref !== '') : ?>
                        <div class="pf-job-cta-row">
                            <a href="<?php echo $jHref; ?>" class="pf-btn pf-btn-primary pf-btn-sm pf-focus-shadow"><?php echo theme_v4_e(theme_v4_t('Details & Bewerben', 'Details & apply')); ?></a>
                            <?php // „Merken“ (GET `?action=save`) entfernt: kein Handler im Theme/Core, eine Merkfunktion per GET wäre zudem CSRF-anfällig. ?>
                        </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php endif; ?>
    <?php theme_v4_section('cta'); ?>
    <!-- ── CTA ─────────────────────────────────────────────────────────── -->
    <?php if (!$isLoggedIn && theme_v4_registration_enabled()) : ?>
        <section class="pf-cta-section" aria-label="Call to Action">
            <div class="pf-container">
                <h2><?php echo $safe($ctaTitle); ?></h2>
                <?php if ($ctaText !== '') : ?>
                    <p><?php echo $safe($ctaText); ?></p>
                <?php endif; ?>
                <a href="<?php echo $safe($registerUrl); ?>" class="pf-btn pf-btn-outline pf-focus-shadow">
                    <?php echo $safe($ctaRegLabel); ?>
                </a>
            </div>
        </section>
    <?php endif; ?>

    <?php theme_v4_section(null); ?>
</main>
