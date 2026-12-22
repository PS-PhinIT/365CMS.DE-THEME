<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

?>
<main id="main" class="ac-main-content" role="main">
<?php
$safe = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$acLocale = theme_v4_locale($contentLocale ?? null);
$t = static fn(string $de, string $en): string => theme_v4_t($de, $en, $acLocale);
$safeHeadline = static function (string $value): string {
    // Zeilenumbrüche aus dem Customizer und der Standardwert mit `<br>` werden zu <br>; alles andere bleibt Text.
    $value = preg_replace('#<br\s*/?>#i', "\n", trim($value)) ?? '';

    return preg_replace('/\r\n|\r|\n/', '<br>', htmlspecialchars($value, ENT_QUOTES, 'UTF-8')) ?? '';
};
$slugify = static function (string $value): string {
    $slug = theme_v4_slug($value);

    return $slug !== '' ? $slug : 'kurs';
};
// Kurs-/Dozenten-Routen bringt Academy365 nicht mit: nur verlinken, was als Route oder Seite existiert.
$linkIf = static fn (string $url): string => theme_v4_link_available($url) ? $url : '';
$buildUrl = static function (string $path) : string {
    $url = rtrim((string) SITE_URL, '/') . '/' . ltrim($path, '/');

    return academy365_safe_url($url, rtrim((string) SITE_URL, '/') . '/');
};
$routeUrl = static function (string $route, string $fallbackPath) use ($buildUrl): string {
    if (function_exists('theme_route_url')) {
        return theme_route_url($route, [], [], $buildUrl($fallbackPath));
    }
    return academy365_safe_url($buildUrl($fallbackPath), $buildUrl($fallbackPath));
};
$coursesUrl  = $linkIf($routeUrl('courses',  'courses'));
$registerUrl = theme_v4_registration_enabled() ? $routeUrl('register', 'cms-register') : ''; // leer blendet die Buttons aus
$tutorsUrl   = $linkIf($routeUrl('tutors',   'tutors'));
try {
    $c = \CMS\Services\ThemeCustomizer::instance();
    // --- learning_hero ---
    $heroBadge       = $c->get('learning_hero', 'hero_badge',             'Die #1 Lernplattform');
    $heroHeadline    = $c->get('learning_hero', 'hero_headline',          'Lerne neue Skills.<br>Starte deine Karriere.');
    $heroSubline     = $c->get('learning_hero', 'hero_subline',           'Tausende Kurse von echten Experten – jederzeit und überall verfügbar.');
    $heroCta         = $c->get('learning_hero', 'hero_cta_courses',         'Kurskatalog entdecken');
    $heroCtaUrl      = $coursesUrl;
    $heroSecCta      = $c->get('learning_hero', 'hero_cta_start', 'Kostenlos starten');
    $heroSecCtaUrl   = $registerUrl;
    $coursesLabel    = $c->get('learning_hero', 'hero_stat_courses',  '2.400+ Kurse');
    $studentsLabel   = $c->get('learning_hero', 'hero_stat_students', '185.000 Lernende');
    $tutorsLabel     = $c->get('learning_hero', 'hero_stat_tutors',   '620 Dozenten');
    // --- learning_courses ---
    $coursesSectionTitle = $c->get('learning_courses', 'featured_courses_title', 'Empfohlene Kurse');
    $labelFree       = $c->get('learning_courses', 'free_label',   'Kostenlos');
    $labelCert       = $c->get('learning_courses', 'certificate_label',   'Mit Zertifikat');
    $labelNew        = $c->get('learning_courses', 'new_badge_label',    'Neu');
    $labelBest       = $c->get('learning_courses', 'bestseller_label',   'Bestseller');
    $showRating      = filter_var($c->get('learning_courses', 'show_course_rating', true), FILTER_VALIDATE_BOOLEAN);
    $showParticipants= filter_var($c->get('learning_courses', 'show_participant_count', true), FILTER_VALIDATE_BOOLEAN);
    $showDuration    = filter_var($c->get('learning_courses', 'show_duration', true), FILTER_VALIDATE_BOOLEAN);
    $showProgress    = filter_var($c->get('layout', 'show_progress_bars', true), FILTER_VALIDATE_BOOLEAN);
    $enableGami      = filter_var($c->get('advanced', 'enable_gamification', false), FILTER_VALIDATE_BOOLEAN);
    $showDemoCourses = filter_var($c->get('learning_courses', 'show_demo_courses', true), FILTER_VALIDATE_BOOLEAN);
    $showDemoTutors  = filter_var($c->get('learning_content', 'show_demo_tutors', true), FILTER_VALIDATE_BOOLEAN);
    // --- learning_content ---
    $tutorTitle      = $c->get('learning_content', 'tutors_section_title', 'Unsere Experten-Dozenten');
    $tutorSubline    = 'Unsere Dozenten verbinden Praxiswissen mit didaktischer Erfahrung.';
    $subscriptionCta = $c->get('learning_content', 'cta_section_title', 'Starte Deine Weiterbildung heute');
    $subscriptionSub = $c->get('learning_content', 'cta_section_text', 'Registriere Dich kostenlos und starte mit ausgewählten Kursen.');
    $subscriptionBtn = $c->get('learning_content', 'subscription_cta_label', 'Premium 7 Tage gratis testen');
    $subscriptionUrl = $registerUrl;
} catch (\Throwable $e) {
    $heroBadge = ''; $heroHeadline = 'Lerne neue Skills.<br>Starte deine Karriere.';
    // Ohne Customizer: neutrale Texte, keine erfundenen Kennzahlen oder Superlative.
    $heroSubline = 'Lerne von erfahrenen Expertinnen und Experten.'; $heroCta = 'Kurse entdecken';
    $heroCtaUrl = $coursesUrl; $heroSecCta = 'Kostenlos starten'; $heroSecCtaUrl = $registerUrl;
    $coursesLabel = ''; $studentsLabel = ''; $tutorsLabel = '';
    $coursesSectionTitle = 'Beliebte Kurse'; $labelFree = 'Kostenlos'; $labelCert = 'Zertifikat';
    $labelNew = 'Neu'; $labelBest = 'Bestseller';
    $showRating = true; $showParticipants = true; $showDuration = true; $showProgress = false; $enableGami = false;
    $showDemoCourses = true; $showDemoTutors = true;
    $tutorTitle = 'Unsere Dozentinnen und Dozenten'; $tutorSubline = '';
    $subscriptionCta = 'Starte deine Weiterbildung heute'; $subscriptionSub = '';
    $subscriptionBtn = 'Kostenlos starten'; $subscriptionUrl = $registerUrl;
}
?>

<!-- HERO -->
<section class="ac-hero" aria-label="<?php echo $safe($t('Startseiten-Hero', 'Home hero')); ?>">
    <div class="ac-hero-content">
        <?php if ($heroBadge && trim($heroBadge) !== '') : ?>
            <span class="ac-hero-badge"><?php echo $safe($heroBadge); ?></span>
        <?php endif; ?>
            <h1 class="ac-hero-headline"><?php echo $safeHeadline((string) $heroHeadline); ?></h1>
        <?php if ($heroSubline && trim($heroSubline) !== '') : ?>
            <p class="ac-hero-subline"><?php echo $safe($heroSubline); ?></p>
        <?php endif; ?>
        <div class="ac-hero-ctas">
            <?php if ($heroCtaUrl !== '') : ?>
            <a href="<?php echo $safe($heroCtaUrl); ?>" class="ac-btn ac-btn-primary ac-btn-lg"><?php echo $safe($heroCta); ?></a>
            <?php endif; ?>
            <?php if ($heroSecCta && trim($heroSecCta) !== '' && $heroSecCtaUrl !== '') : ?>
                <a href="<?php echo $safe($heroSecCtaUrl); ?>" class="ac-btn ac-btn-outline-light"><?php echo $safe($heroSecCta); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <?php $heroStats = array_values(array_filter([$coursesLabel, $studentsLabel, $tutorsLabel], static fn($v): bool => is_string($v) && trim($v) !== '')); ?>
    <?php if ($heroStats !== []) : // leere Leiste (mit Beschriftung für Screenreader) entfällt ?>
    <div class="ac-hero-stats" aria-label="<?php echo $safe($t('Plattform-Statistiken', 'Platform statistics')); ?>">
        <?php foreach ($heroStats as $stat) : ?>
            <div class="ac-stat-item"><?php echo $safe($stat); ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<!-- COURSES -->
<?php if ($showDemoCourses) : // Beispielkarten mit erfundenen Werten: Schalter „Beispielkurse anzeigen“ im Customizer ?>
<section class="ac-section ac-courses-section" aria-labelledby="courses-heading" data-demo-content="courses">
    <div class="ac-container">
        <div class="ac-section-head">
            <h2 id="courses-heading"><?php echo $safe($coursesSectionTitle); ?> <span class="ac-demo-chip"><?php echo $safe($t('Beispiel', 'Example')); ?></span></h2>
            <?php if ($coursesUrl !== '') : ?>
            <a href="<?php echo $safe($coursesUrl); ?>" class="ac-link-arrow"><?php echo $safe($t('Alle Kurse', 'All courses')); ?> →</a>
            <?php endif; ?>
        </div>
        <?php if ($enableGami) : ?>
            <div class="ac-gami-hint">
                <span class="ac-xp-badge">XP</span>
                <?php echo $safe($t('Sammle Punkte und schalte Abzeichen frei, je mehr du lernst!', 'Earn points and unlock badges the more you learn!')); ?>
            </div>
        <?php endif; ?>
        <!-- Course cards rendered by CMS course loop -->
        <div class="ac-courses-grid">
            <?php
            // Placeholder course cards — replace with real CMS loop
            $sampleCourses = [
                ['title'=>'PHP für Einsteiger','category'=>'tech','badge'=>'new',   'level'=>'Anfänger', 'duration'=>'8h','rating'=>4.7,'participants'=>1230,'progress'=>40],
                ['title'=>'UX Design Grundlagen','category'=>'design','badge'=>'bestseller','level'=>'Alle', 'duration'=>'12h','rating'=>4.9,'participants'=>3400,'progress'=>0],
                ['title'=>'Agiles Projektmanagement','category'=>'business','badge'=>'cert','level'=>'Fortgeschritten','duration'=>'6h','rating'=>4.6,'participants'=>890,'progress'=>0],
                ['title'=>'Business English','category'=>'language','badge'=>'free','level'=>'Mittelstufe','duration'=>'5h','rating'=>4.5,'participants'=>2100,'progress'=>75],
            ];
            foreach ($sampleCourses as $course) :
                $badgeClass = 'ac-badge--' . $course['badge'];
                $badgeLabel = match($course['badge']) {
                    'free'       => $labelFree,
                    'cert'       => $labelCert,
                    'new'        => $labelNew,
                    'bestseller' => $labelBest,
                    default      => '',
                };
            ?>
            <article class="ac-card ac-cat--<?php echo $safe($course['category']); ?>">
                <div class="ac-card-thumb">
                    <?php if ($badgeLabel !== '') : ?>
                        <span class="ac-badge <?php echo $safe($badgeClass); ?>"><?php echo $safe($badgeLabel); ?></span>
                    <?php endif; ?>
                </div>
                <div class="ac-card-body">
                    <span class="ac-card-level"><?php echo $safe($course['level']); ?></span>
                    <h3 class="ac-card-title"><?php echo $safe($course['title']); ?></h3>
                    <div class="ac-card-meta">
                        <?php if ($showDuration && $course['duration']) : ?>
                            <span>⏱ <?php echo $safe($course['duration']); ?></span>
                        <?php endif; ?>
                        <?php if ($showRating) : ?>
                            <span class="ac-rating" title="<?php echo $safe((string)$course['rating']); ?> / 5">
                                <span class="ac-rating-stars" data-rating="<?php echo $safe((string)$course['rating']); ?>" aria-hidden="true"></span>
                                <?php echo $safe((string)$course['rating']); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($showParticipants) : ?>
                            <span>👥 <?php echo number_format((int) $course['participants'], 0, ',', '.'); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($showProgress && $course['progress'] > 0) : ?>
                        <div class="ac-progress" role="progressbar" aria-label="<?php echo $safe($t('Kursfortschritt', 'Course progress')); ?>" aria-valuenow="<?php echo (int) $course['progress']; ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="ac-progress-bar" data-progress="<?php echo (int) $course['progress']; ?>"></div>
                        </div>
                        <small><?php echo (int) $course['progress']; ?>% <?php echo $safe($t('abgeschlossen', 'completed')); ?></small>
                    <?php endif; ?>
                    <?php $courseUrl = $linkIf($buildUrl('courses/' . $slugify((string) $course['title']))); ?>
                    <?php if ($courseUrl !== '') : ?>
                    <a href="<?php echo $safe($courseUrl); ?>" class="ac-btn ac-btn-secondary ac-btn-sm ac-mt-1"><?php echo $safe($t('Zum Kurs', 'View course')); ?></a>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php endif; // $showDemoCourses ?>

<!-- TUTORS -->
<?php if ($showDemoTutors) : // Platzhalter-Dozenten: Schalter „Beispiel-Dozenten anzeigen“ im Customizer ?>
<section class="ac-section ac-tutors-section ac-bg-light" aria-labelledby="tutors-heading" data-demo-content="tutors">
    <div class="ac-container">
        <div class="ac-section-head">
            <h2 id="tutors-heading"><?php echo $safe($tutorTitle); ?> <span class="ac-demo-chip"><?php echo $safe($t('Beispiel', 'Example')); ?></span></h2>
            <?php if ($tutorSubline && trim($tutorSubline) !== '') : ?>
                <p class="ac-section-subline"><?php echo $safe($tutorSubline); ?></p>
            <?php endif; ?>
        </div>
        <!-- Tutor cards rendered by CMS loop -->
        <div class="ac-tutors-grid">
            <?php for ($i = 0; $i < 4; $i++) : ?>
            <div class="ac-tutor-card ac-card">
                <div class="ac-tutor-avatar"><span aria-hidden="true">👩‍🏫</span></div>
                <div class="ac-card-body">
                    <h3 class="ac-card-title"><?php echo $safe($t('Dozent', 'Tutor')); ?> <?php echo $i + 1; ?></h3>
                    <p class="ac-muted"><?php echo $safe($t('Experte für IT & Entwicklung', 'Expert in IT & development')); ?></p>
                    <?php if ($showRating) : ?>
                        <div class="ac-rating" aria-label="<?php echo $safe($t('Bewertung', 'Rating')); ?>">
                            <span class="ac-rating-stars" data-rating="4.8" aria-hidden="true"></span>
                            4.8
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <?php if ($tutorsUrl !== '') : ?>
        <div class="ac-section-cta-row">
            <a href="<?php echo $safe($tutorsUrl); ?>" class="ac-btn ac-btn-secondary"><?php echo $safe($t('Alle Dozenten', 'All tutors')); ?> →</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php endif; // $showDemoTutors ?>

<!-- SUBSCRIPTION CTA -->
<section class="ac-cta-section" aria-labelledby="cta-heading">
    <div class="ac-container ac-cta-section-inner">
        <?php if ($enableGami) : ?>
            <span class="ac-xp-badge ac-mb-1">PRO</span>
        <?php endif; ?>
        <h2 id="cta-heading"><?php echo $safe($subscriptionCta); ?></h2>
        <?php if ($subscriptionSub && trim($subscriptionSub) !== '') : ?>
            <p class="ac-hero-subline ac-hero-subline--on-dark"><?php echo $safe($subscriptionSub); ?></p>
        <?php endif; ?>
        <?php if ($subscriptionUrl !== '') : ?>
        <a href="<?php echo $safe($subscriptionUrl); ?>" class="ac-btn ac-btn-accent ac-btn-lg"><?php echo $safe($subscriptionBtn); ?></a>
        <?php endif; ?>
    </div>
</section>

</main>
