<?php
/**
 * CMS Newspaper Theme – Front Page
 *
 * Editorial broadsheet stack:
 *   Hero (Repo-Card) → Breaking Stack → Info-Box-Grid → Archive Grid → Feed-Grid
 *
 * @package CmsNewspaper_Theme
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

$heroKicker   = (string) news_config('hero_kicker',   '[ V5.0 DEPLOYED ]');
$heroHeadline = (string) news_config('hero_headline', 'PhinIT Script-Repository');
$heroLead     = (string) news_config('hero_lead',     'Holen Sie sich 150+ validierte, code-signierte PowerShell-Module für Ihre Microsoft 365 Administration. Open-Source und Enterprise-Ready.');
$heroCtaLabel = (string) news_config('hero_cta_label','Open GitHub');
$heroCtaUrl   = (string) news_config('hero_cta_url',  'https://github.com/phinit-de');
if (trim($heroHeadline) === '') {
    $heroHeadline = news_site_title(); // Die Seite braucht eine h1
}

$breakingHeading  = (string) news_config('breaking_heading',  'Breaking Intelligence');
$archiveHeading   = (string) news_config('archive_heading',   'Deep-Dive Archiv');
$feedLeftHeading  = (string) news_config('feed_left_heading', 'Borns IT-Blog Feed');
$feedRightHeading = (string) news_config('feed_right_heading','Heise IT-News');

$infoLeftHeading  = (string) news_config('info_left_heading',  'Admin Playbooks');
$infoLeftText     = (string) news_config('info_left_text',     'Exklusive Tutorials für die tägliche Administration Ihrer Microsoft 365 Umgebung. Von Teams Policies bis SharePoint Architekturen.');
$infoLeftLabel    = (string) news_config('info_left_cta_label','Playbooks durchsuchen');
$infoLeftUrl      = (string) news_config('info_left_cta_url',  '/playbooks');

$infoRightHeading = (string) news_config('info_right_heading', 'DSGVO & Compliance');
$infoRightText    = (string) news_config('info_right_text',    'Konfigurations-Checklisten und rechtliche Best Practices für Purview, das Security Center und Datenschutz-Beauftragte.');
$infoRightLabel   = (string) news_config('info_right_cta_label','Compliance Hub öffnen');
$infoRightUrl     = (string) news_config('info_right_cta_url', '/compliance');

$showBreakingLive = filter_var(
    news_get_setting('news_content', 'show_breaking_label', true),
    FILTER_VALIDATE_BOOLEAN
);

// Lokales Platzhalterbild (keine Drittanbieter-Requests; CSP img-src 'self').
$newsPlaceholderImg = theme_v4_theme_url(__DIR__) . '/images/placeholder.svg';

/**
 * Static editorial placeholders – mirror the broadsheet layout of the
 * original `newspaper.html` prototype. These are intentionally inline
 * (not from DB) so the theme works out-of-the-box for marketing pages.
 * Editors can later swap to a CMS-driven article source if available.
 */
$breaking = [
    [
        'badge'    => 'Security',
        'badge_q'  => false,
        'title'    => theme_v4_t('Multi-Tenant Apps: Zugriff jetzt granular einschränken', 'Multi-tenant apps: restrict access in detail'),
        'lead'     => theme_v4_t('Ein technischer Leitfaden zur Implementierung von Tenant-Einschränkungen für Drittanbieter-Applikationen in Entra ID.', 'A technical guide to tenant restrictions for third-party applications in Entra ID.'),
        'date'     => '23. Feb 2026',
        'read'     => '8 ' . theme_v4_t('Min Lesezeit', 'min read'),
        'href'     => '/artikel/multi-tenant-apps-entra-id',
        'img'      => $newsPlaceholderImg,
    ],
    [
        'badge'    => 'PowerShell',
        'badge_q'  => false,
        'title'    => theme_v4_t('Graph API: User Lifecycle Automatisierung v2.4', 'Graph API: user lifecycle automation v2.4'),
        'lead'     => theme_v4_t('Vollautomatisches Onboarding inklusive Lizenzzuweisung, Teams-Mitgliedschaft und Willkommens-Mails über das neue Modul.', 'Fully automated onboarding including licences, Teams membership and welcome emails with the new module.'),
        'date'     => '21. Feb 2026',
        'read'     => '12 ' . theme_v4_t('Min Lesezeit', 'min read'),
        'href'     => '/artikel/graph-api-user-lifecycle-v24',
        'img'      => $newsPlaceholderImg,
    ],
    [
        'badge'    => 'Compliance',
        'badge_q'  => true,
        'title'    => theme_v4_t('Purview | DLP Custom Dialoge im neuen Outlook Client', 'Purview | DLP custom dialogs in the new Outlook client'),
        'lead'     => theme_v4_t('Verhindern Sie Datenabfluss durch kontextsensitive Benutzerführung. Ein Blueprint für starke DLP-Policies.', 'Prevent data leaks with context-sensitive user guidance. A blueprint for strong DLP policies.'),
        'date'     => '18. Feb 2026',
        'read'     => '6 ' . theme_v4_t('Min Lesezeit', 'min read'),
        'href'     => '/artikel/purview-dlp-custom-dialoge',
        'img'      => $newsPlaceholderImg,
    ],
    [
        'badge'    => 'Exchange',
        'badge_q'  => false,
        'title'    => theme_v4_t('Endgültiger Zeitplan: EWS-Abschaltung Mai 2027', 'Final schedule: EWS shutdown in May 2027'),
        'lead'     => theme_v4_t('Microsoft hat die Deadline für SOAP fixiert. Erfahren Sie, welche Legacy-Systeme Sie jetzt zwingend umstellen müssen.', 'Microsoft has fixed the deadline for SOAP. Find out which legacy systems you have to migrate now.'),
        'date'     => '15. Feb 2026',
        'read'     => '10 ' . theme_v4_t('Min Lesezeit', 'min read'),
        'href'     => '/artikel/ews-abschaltung-mai-2027',
        'img'      => $newsPlaceholderImg,
    ],
];

$archive = [
    [
        'badge' => 'Intune',
        'title' => theme_v4_t('App Protection Policies für iOS & Android konfigurieren', 'Configure app protection policies for iOS and Android'),
        'date'  => '12. Feb 2026',
        'kind'  => 'Guide',
        'href'  => '/artikel/intune-app-protection',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Identity',
        'title' => theme_v4_t('Defender for Identity: Sensor-Setup in hybriden Umgebungen', 'Defender for Identity: sensor setup in hybrid environments'),
        'date'  => '08. Feb 2026',
        'kind'  => 'Tutorial',
        'href'  => '/artikel/defender-identity-sensor',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Azure',
        'title' => theme_v4_t('Entra ID Connect Health Monitoring und Alerting', 'Entra ID Connect Health monitoring and alerting'),
        'date'  => '05. Feb 2026',
        'kind'  => 'Docs',
        'href'  => '/artikel/entra-connect-health',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Teams',
        'title' => theme_v4_t('Teams Governance: Externe Gäste automatisch bereinigen', 'Teams governance: clean up external guests automatically'),
        'date'  => '01. Feb 2026',
        'kind'  => 'Script',
        'href'  => '/artikel/teams-governance-gaeste',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Hardening',
        'title' => theme_v4_t('M365 Tenant Hardening: Die Security Baseline 2026', 'M365 tenant hardening: the 2026 security baseline'),
        'date'  => '28. Jan 2026',
        'kind'  => theme_v4_t('Checkliste', 'Checklist'),
        'href'  => '/artikel/m365-hardening-baseline-2026',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Migration',
        'title' => theme_v4_t('Modern Auth in Exchange Server 2019 erzwingen', 'Enforce modern auth in Exchange Server 2019'),
        'date'  => '22. Jan 2026',
        'kind'  => 'Guide',
        'href'  => '/artikel/modern-auth-exchange-2019',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Purview',
        'title' => theme_v4_t('eDiscovery Premium: Analyse von Terabyte-Datensätzen', 'eDiscovery Premium: analysing terabytes of data'),
        'date'  => '15. Jan 2026',
        'kind'  => 'Deep Dive',
        'href'  => '/artikel/ediscovery-premium-tb',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Graph',
        'title' => theme_v4_t('App-Permissions-Audit: Risikoreiche Apps finden (.ps1)', 'App permissions audit: find high-risk apps (.ps1)'),
        'date'  => '10. Jan 2026',
        'kind'  => 'Script',
        'href'  => '/artikel/app-permissions-audit',
        'img'   => $newsPlaceholderImg,
    ],
    [
        'badge' => 'Storage',
        'title' => theme_v4_t('OneDrive Sync Security: Datenabfluss auf privaten PCs stoppen', 'OneDrive sync security: stop data leaks on private PCs'),
        'date'  => '02. Jan 2026',
        'kind'  => 'Tutorial',
        'href'  => '/artikel/onedrive-sync-security',
        'img'   => $newsPlaceholderImg,
    ],
];

// Echte Beiträge statt der Demo-Artikel, sobald welche veröffentlicht sind (offen seit dem 4.0-Audit):
// eine Abfrage, nur veröffentlichte Beiträge, ohne den vollen Inhalt (Lesezeit aus der Länge geschätzt).
$newsPosts = [];
try {
    $newsDb     = \CMS\Database::instance();
    $newsPrefix = $newsDb->getPrefix();
    $newsPosts  = $newsDb->get_results(
        "SELECT p.id, p.title, p.title_en, p.slug, p.slug_en, p.excerpt, p.excerpt_en, p.meta_description, p.featured_image, p.published_at,
                p.created_at, CHAR_LENGTH(p.content) AS content_length, " . theme_v4_sponsored_column('p') . ", c.name AS category_name
         FROM {$newsPrefix}posts p
         LEFT JOIN {$newsPrefix}post_categories c ON c.id = p.category_id
         WHERE " . theme_v4_posts_where_sql('p') . "
         ORDER BY " . theme_v4_post_sort_sql('p') . " DESC, p.id DESC
         LIMIT 12",
        []
    ) ?: [];
} catch (\Throwable) {
    $newsPosts = [];
}
if (is_array($newsPosts) && $newsPosts !== []) {
    $newsMonths = [1 => 'Jan', 'Feb', 'Mär', 'Apr', 'Mai', 'Jun', 'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Dez'];
    $newsMap = static function (object $post) use ($newsMonths, $newsPlaceholderImg): array {
        $ts      = strtotime((string) ($post->published_at ?? $post->created_at ?? '')) ?: 0;
        $minutes = max(1, (int) round(((int) ($post->content_length ?? 0)) / 6.5 / 200));
        $image   = trim((string) ($post->featured_image ?? ''));

        return [
            'badge' => trim((string) ($post->category_name ?? '')),
            'title' => trim((string) ($post->title ?? '')),
            'lead'  => theme_v4_excerpt($post, 220, false),
            'date'  => $ts > 0 && theme_v4_locale() === 'en' ? date('M j, Y', $ts) : ($ts > 0 ? date('d', $ts) . '. ' . $newsMonths[(int) date('n', $ts)] . ' ' . date('Y', $ts) : ''),
            'read'  => $minutes . ' ' . theme_v4_t('Min Lesezeit', 'min read'),
            'kind'  => theme_v4_t('Artikel', 'Article'),
            'href'  => theme_post_url($post),
            'img'   => $image !== '' ? $image : $newsPlaceholderImg,
            'sponsored' => theme_v4_sponsored($post), // fertiges HTML des Cores
        ];
    };
    $newsItems = array_map($newsMap, theme_v4_localize_posts($newsPosts));
    $breaking  = array_slice($newsItems, 0, 3);
    $archive   = array_slice($newsItems, 3);
}

$feedLeft = [
    ['title' => 'Windows Notepad: CVE-2026-20841 patched',         'date' => '23.02.', 'href' => '#'],
    ['title' => theme_v4_t('Microsoft Edge: Passwort-Änderungen im Sommer', 'Microsoft Edge: password changes in summer'),   'date' => '22.02.', 'href' => '#'],
    ['title' => theme_v4_t('Google beendet Gmailify für externe Konten', 'Google ends Gmailify for external accounts'),      'date' => '21.02.', 'href' => '#'],
];

$feedRight = [
    ['title' => 'Linux: Torvalds startet Kernel 7.0 Entwicklung',           'date' => '23.02.', 'href' => '#'],
    ['title' => 'KI-Update: GitHub Copilot Security Trends',                'date' => '23.02.', 'href' => '#'],
    ['title' => 'BSI warnt vor massiven Cloud-Infrastruktur-Angriffen',     'date' => '22.02.', 'href' => '#'],
];
?>

<div class="news-page">

    <!-- ██ HERO / REPO-CARD ██████████████████████████████████████████████ -->
    <section class="news-hero-card" aria-label="<?php echo $safe($heroHeadline); ?>">
        <div class="news-hero-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" focusable="false"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
        </div>
        <div class="news-hero-body">
            <?php if ($heroKicker !== '') : ?><span class="news-kicker"><?php echo $safe($heroKicker); ?></span><?php endif; ?>
            <h1 class="news-hero-title"><?php echo $safe($heroHeadline); ?></h1>
            <?php if ($heroLead !== '') : ?><p class="news-hero-lead"><?php echo $safe($heroLead); ?></p><?php endif; ?>
        </div>
        <?php if ($heroCtaLabel !== '' && $heroCtaUrl !== '') : ?>
        <a href="<?php echo $safe(news_href($heroCtaUrl)); ?>"
           class="news-btn news-btn-on-dark"
           <?php if (str_starts_with($heroCtaUrl, 'http')) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>>
            <?php echo $safe($heroCtaLabel); ?>
        </a>
        <?php endif; ?>
    </section>

    <?php theme_v4_section('breaking'); // Reihenfolge: Theme-Editor, Startseite ?>
    <!-- ██ BREAKING STACK ████████████████████████████████████████████████ -->
    <h2 class="news-section-hdr">
        <?php echo $safe($breakingHeading); ?>
        <?php if ($showBreakingLive) : ?>
            <span class="live-dot" aria-label="<?php echo theme_v4_e(theme_v4_t('Live-Inhalte', 'Live content')); ?>">Live</span>
        <?php endif; ?>
    </h2>

    <div class="news-stack">
        <?php foreach ($breaking as $newsIndex => $item) :
            $img      = (string) ($item['img']   ?? '');
            $title    = (string) ($item['title'] ?? '');
            $lead     = (string) ($item['lead']  ?? '');
            $date     = (string) ($item['date']  ?? '');
            $read     = (string) ($item['read']  ?? '');
            $badge    = (string) ($item['badge'] ?? '');
            $badgeQ   = !empty($item['badge_q']);
            $href     = news_href((string) ($item['href'] ?? '#'));
            // Echte Beiträge immer verlinken; Demo-Artikel nur, wenn das Ziel existiert.
            $tag      = $newsPosts !== [] || theme_v4_link_available($href) ? 'a' : 'div';
            ?>
            <<?php echo $tag; ?><?php echo $tag === 'a' ? ' href="' . $safe($href) . '"' : ''; ?> class="news-list-card news-reveal">
                <div class="news-list-img">
                    <?php if ($badge !== '') : ?>
                        <span class="news-badge<?php echo $badgeQ ? ' is-quiet' : ''; ?>"><?php echo $safe($badge); ?></span>
                    <?php endif; ?>
                    <?php if ($img !== '') : ?>
                        <?php echo theme_v4_img($img, '', ['width' => 400, 'height' => 250, 'item' => $item, 'lcp' => $newsIndex === 0]); ?>
                    <?php endif; ?>
                </div>
                <div class="news-list-body">
                    <?php echo (string) ($item['sponsored'] ?? ''); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <h3 class="news-list-title"><?php echo $safe($title); ?></h3>
                    <p><?php echo $safe($lead); ?></p>
                    <div class="news-meta">
                        <span class="news-meta-date"><?php echo $safe(mb_strtoupper($date, 'UTF-8')); ?></span>
                        <span class="news-meta-sep" aria-hidden="true"></span>
                        <span><?php echo $safe(mb_strtoupper($read, 'UTF-8')); ?></span>
                    </div>
                </div>
            </<?php echo $tag; ?>>
        <?php endforeach; ?>
    </div>

    <?php theme_v4_section('info'); ?>
    <!-- ██ INFO-BOXEN (2-Spalter) ████████████████████████████████████████ -->
    <div class="news-info-grid">
        <div class="news-info-box news-reveal">
            <h3>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                </svg>
                <?php echo $safe($infoLeftHeading); ?>
            </h3>
            <?php if ($infoLeftText !== '') : ?><p><?php echo $safe($infoLeftText); ?></p><?php endif; ?>
            <?php if ($infoLeftLabel !== '' && $infoLeftUrl !== '' && theme_v4_link_available(news_href($infoLeftUrl))) : ?>
            <a href="<?php echo $safe(news_href($infoLeftUrl)); ?>" class="news-info-link">
                <?php echo $safe($infoLeftLabel); ?> →
            </a>
            <?php endif; ?>
        </div>
        <div class="news-info-box is-accent news-reveal">
            <h3>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <?php echo $safe($infoRightHeading); ?>
            </h3>
            <?php if ($infoRightText !== '') : ?><p><?php echo $safe($infoRightText); ?></p><?php endif; ?>
            <?php if ($infoRightLabel !== '' && $infoRightUrl !== '' && theme_v4_link_available(news_href($infoRightUrl))) : ?>
            <a href="<?php echo $safe(news_href($infoRightUrl)); ?>" class="news-info-link">
                <?php echo $safe($infoRightLabel); ?> →
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php theme_v4_section('archive'); ?>
    <!-- ██ ARCHIVE GRID (Broadsheet 3-col) ███████████████████████████████ -->
    <?php if ($archive !== []) : ?>
    <h2 class="news-section-hdr"><?php echo $safe($archiveHeading); ?></h2>

    <div class="news-grid">
        <?php foreach ($archive as $tile) :
            $tImg   = (string) ($tile['img']   ?? '');
            $tTitle = (string) ($tile['title'] ?? '');
            $tDate  = (string) ($tile['date']  ?? '');
            $tKind  = (string) ($tile['kind']  ?? '');
            $tBadge = (string) ($tile['badge'] ?? '');
            $tHref  = news_href((string) ($tile['href'] ?? '#'));
            $tTag   = $newsPosts !== [] || theme_v4_link_available($tHref) ? 'a' : 'div';
            ?>
            <<?php echo $tTag; ?><?php echo $tTag === 'a' ? ' href="' . $safe($tHref) . '"' : ''; ?> class="news-tile news-reveal">
                <div class="news-tile-img">
                    <?php if ($tBadge !== '') : ?>
                        <span class="news-badge is-quiet"><?php echo $safe($tBadge); ?></span>
                    <?php endif; ?>
                    <?php if ($tImg !== '') : ?>
                        <?php echo theme_v4_img($tImg, '', ['width' => 400, 'height' => 250, 'item' => $tile]); ?>
                    <?php endif; ?>
                </div>
                <div class="news-tile-body">
                    <?php echo (string) ($tile['sponsored'] ?? ''); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                    <h3 class="news-tile-title"><?php echo $safe($tTitle); ?></h3>
                    <div class="news-tile-meta">
                        <span><?php echo $safe($tDate); ?></span>
                        <span><?php echo $safe(mb_strtoupper($tKind, 'UTF-8')); ?></span>
                    </div>
                </div>
            </<?php echo $tTag; ?>>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php theme_v4_section('feeds'); ?>
    <!-- ██ FEED-GRID (Externe RSS-Highlights) ████████████████████████████ -->
    <?php // Statische Demo-Schlagzeilen fremder Medien nur ohne eigene Beiträge (Demo-Modus) zeigen. ?>
    <?php if ($newsPosts === []) : ?>
    <div class="news-feed-grid">

        <div>
            <h2 class="news-section-hdr"><?php echo $safe($feedLeftHeading); ?></h2>
            <div class="news-feed-box">
                <?php foreach ($feedLeft as $row) :
                    $fHref = trim((string) ($row['href'] ?? ''));
                    $fTag  = $fHref !== '' && $fHref !== '#' && theme_v4_link_available(news_href($fHref)) ? 'a' : 'div';
                    ?>
                    <<?php echo $fTag; ?><?php echo $fTag === 'a' ? ' href="' . $safe(news_href($fHref)) . '"' : ''; ?> class="news-feed-item">
                        <span class="news-feed-title"><?php echo $safe((string) ($row['title'] ?? '')); ?></span>
                        <span class="news-feed-date"><?php echo $safe((string) ($row['date'] ?? '')); ?></span>
                    </<?php echo $fTag; ?>>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <h2 class="news-section-hdr"><?php echo $safe($feedRightHeading); ?></h2>
            <div class="news-feed-box">
                <?php foreach ($feedRight as $row) :
                    $fHref = trim((string) ($row['href'] ?? ''));
                    $fTag  = $fHref !== '' && $fHref !== '#' && theme_v4_link_available(news_href($fHref)) ? 'a' : 'div';
                    ?>
                    <<?php echo $fTag; ?><?php echo $fTag === 'a' ? ' href="' . $safe(news_href($fHref)) . '"' : ''; ?> class="news-feed-item">
                        <span class="news-feed-title"><?php echo $safe((string) ($row['title'] ?? '')); ?></span>
                        <span class="news-feed-date"><?php echo $safe((string) ($row['date'] ?? '')); ?></span>
                    </<?php echo $fTag; ?>>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
    <?php endif; ?>
    <?php theme_v4_section(null); ?>

</div>
