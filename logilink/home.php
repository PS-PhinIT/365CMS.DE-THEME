<?php
/**
 * LogiLink Theme – Home Template
 *
 * Logistik-Hero mit Routenlinien-Visual, Status-Stepper, KPI-Cards,
 * Service-Übersicht, Kapazitäts-Buchungs-Skizze, Partner-Netzwerk
 * und Registrierungs-CTA – alle Inhalte aus dem Customizer gespeist.
 *
 * @package LogiLink_Theme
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

// Hero (logistics_hero)
$heroBadge    = (string) ll_get_setting('logistics_hero', 'hero_badge',              '🚛 Logistik-Netzwerk');
$heroHeadline = (string) ll_get_setting('logistics_hero', 'hero_headline',           'Sendungen verfolgen. Kapazitäten buchen. Netzwerk wachsen.');
$heroSubline  = (string) ll_get_setting('logistics_hero', 'hero_subline',            'Das digitale Logistik-Netzwerk für Speditionen, Kurierdienste und Lagerdienstleister.');
$heroCtaLabel = (string) ll_get_setting('logistics_hero', 'hero_cta_label',          'Kapazitäten buchen');
$heroSecLabel = (string) ll_get_setting('logistics_hero', 'hero_tracking_cta_label', 'Sendung verfolgen');

// Eckdaten: Bis 2.1.1 fest im Code und im Backend nicht änderbar. Jetzt pflegbar; leere Werte entfallen.
$heroStats = [];
// Beispielroute, Beispielsendungen, Kennzahlen und Partnerzeile sind Demo-Inhalte des Themes, keine echten Daten.
$showDemo  = filter_var(ll_get_setting('logistics_content', 'show_demo_content', true), FILTER_VALIDATE_BOOLEAN);
$demoChip  = ' <span class="ll-demo-chip">' . $safe(theme_v4_t('Beispiel', 'Example')) . '</span>';
foreach ([1 => ['4.800+', 'Sendungen / Tag'], 2 => ['220+', 'Partner'], 3 => ['98%', 'Liefertreue']] as $statNo => [$statDefault, $statLabel]) {
    $statValue = trim((string) ll_get_setting('logistics_hero', 'hero_stat_' . $statNo . '_value', $statDefault));
    if ($statValue !== '' && ($showDemo || $statValue !== $statDefault)) {
        $heroStats[] = ['value' => $statValue, 'label' => (string) ll_get_setting('logistics_hero', 'hero_stat_' . $statNo . '_label', $statLabel)];
    }
}

// Tracking-System (logistics_tracking)
$trackingTitle = (string) ll_get_setting('logistics_tracking', 'tracking_section_title', 'Sendungsverfolgung');
$statusLabels  = [
    'warehouse' => (string) ll_get_setting('logistics_tracking', 'status_label_warehouse', 'Eingelagert'),
    'picked'    => (string) ll_get_setting('logistics_tracking', 'status_label_picked',    'Kommissioniert'),
    'transit'   => (string) ll_get_setting('logistics_tracking', 'status_label_transit',   'In Zustellung'),
    'delivered' => (string) ll_get_setting('logistics_tracking', 'status_label_delivered', 'Erfolgreich zugestellt'),
    'delayed'   => (string) ll_get_setting('logistics_tracking', 'status_label_delayed',   'Verzögerung'),
    'returned'  => (string) ll_get_setting('logistics_tracking', 'status_label_returned',  'Retoure in Bearbeitung'),
];

// Content (logistics_content)
$servicesTitle    = (string) ll_get_setting('logistics_content', 'services_section_title', 'Unsere Logistik-Dienstleistungen');
$capacityTitle    = (string) ll_get_setting('logistics_content', 'capacity_booking_title', 'Kapazität buchen');
$capacityUnits    = (string) ll_get_setting('logistics_content', 'capacity_units_label',   'Paletten / Gewicht (kg) / m³');
$kpiPunctLabel    = (string) ll_get_setting('logistics_content', 'kpi_punctuality_label',  'Pünktlichkeitsrate');
$kpiEfficiencyLbl = (string) ll_get_setting('logistics_content', 'kpi_efficiency_label',   'Last-Mile-Effizienz');
$kpiDamageLabel   = (string) ll_get_setting('logistics_content', 'kpi_damage_label',       'Schadensquote');
$networkTitle     = (string) ll_get_setting('logistics_content', 'network_section_title',  'Logistik-Partner im Netzwerk');
$ctaTitle         = (string) ll_get_setting('logistics_content', 'cta_section_title',      'Werde Teil des Netzwerks');
$ctaText          = (string) ll_get_setting('logistics_content', 'cta_section_text',       'Registriere dein Logistik-Unternehmen und erhalte Zugang zu tausenden Buchungsanfragen täglich.');

// Ohne offene Registrierung entfallen Haupt-CTA und Netzwerk-Button.
$heroCtaUrl = theme_v4_registration_enabled() ? $safe(theme_route_url('register')) : '';
// /tracking ist keine Core-Route: Zweit-CTA nur, wenn es die Seite gibt.
$heroSecUrl = theme_v4_link_available(theme_route_url('tracking')) ? $safe(theme_route_url('tracking')) : '';
$regUrl     = $heroCtaUrl;
// Kapazitätsanfrage: geht mit den Angaben an das Kontaktformular des Cores (contact.php übernimmt sie).
$capacityUrl = ll_capacity_request_available() ? $safe(theme_v4_localized_url('/contact')) : '';
$isLoggedIn = theme_is_logged_in();

// Demo-Datensatz für Status-/Card-Beispiele.
$demoShipments = [
    [
        'tracking' => 'LL-2407-8821-DE',
        'origin'   => 'Hamburg',
        'dest'     => theme_v4_t('München', 'Munich'),
        'status'   => 'transit',
        'eta'      => 'ETA 18:45',
        'leg'      => 'Leg 02 / Hub Frankfurt',
    ],
    [
        'tracking' => 'LL-2407-8854-AT',
        'origin'   => theme_v4_t('Wien', 'Vienna'),
        'dest'     => 'Salzburg',
        'status'   => 'picked',
        'eta'      => theme_v4_t('ETA Morgen 09:30', 'ETA tomorrow 09:30'),
        'leg'      => theme_v4_t('Pick-up bestätigt', 'Pick-up confirmed'),
    ],
    [
        'tracking' => 'LL-2407-8867-CH',
        'origin'   => 'Zürich',
        'dest'     => 'Genève',
        'status'   => 'delivered',
        'eta'      => theme_v4_t('Geliefert 16:12', 'Delivered 16:12'),
        'leg'      => 'POD signed',
    ],
    [
        'tracking' => 'LL-2407-8901-DE',
        'origin'   => 'Berlin',
        'dest'     => theme_v4_t('Köln', 'Cologne'),
        'status'   => 'delayed',
        'eta'      => theme_v4_t('Verzug +90 min', 'Delay +90 min'),
        'leg'      => theme_v4_t('Verkehr A2', 'Traffic on A2'),
    ],
];

$services = [
    [
        'icon' => 'truck',
        'title' => theme_v4_copy('home_service_1_title', 'Stückgut & Teilladungen', 'Groupage and part loads'),
        'desc'  => theme_v4_copy('home_service_1_text', 'Direktbuchung von Stückgut bis Komplettladung – ab 1 Palette, bundesweit unter 24h.', 'Direct booking from groupage to full truckload, from 1 pallet, nationwide in under 24 hours.'),
    ],
    [
        'icon' => 'cube',
        'title' => theme_v4_copy('home_service_2_title', 'Kontraktlogistik', 'Contract logistics'),
        'desc'  => theme_v4_copy('home_service_2_text', 'Lager, Kommissionierung, Wertschöpfung. Vollintegrierte Prozesse mit Echtzeit-Status.', 'Warehousing, picking, value added. Fully integrated processes with real-time status.'),
    ],
    [
        'icon' => 'route',
        'title' => theme_v4_copy('home_service_3_title', 'Last-Mile-Delivery', 'Last-mile delivery'),
        'desc'  => theme_v4_copy('home_service_3_text', 'Hyperlokales Zustellnetz mit Live-Tracking und Empfänger-Reschedule.', 'Hyperlocal delivery network with live tracking and rescheduling by the recipient.'),
    ],
    [
        'icon' => 'globe',
        'title' => theme_v4_copy('home_service_4_title', 'International & Customs', 'International & customs'),
        'desc'  => theme_v4_copy('home_service_4_text', 'Grenzüberschreitende Sendungen mit Zollabwicklung und Multimodal-Optionen.', 'Cross-border shipments with customs clearance and multimodal options.'),
    ],
];

$serviceIcon = static function (string $key): string {
    return match ($key) {
        'truck' => '<path d="M3 6h11v8H3z" /><path d="M14 8h4l3 3v3h-7z" /><circle cx="7" cy="17" r="2" /><circle cx="17" cy="17" r="2" />',
        'cube'  => '<path d="M12 3l8 4v10l-8 4-8-4V7z"/><path d="M12 3v18M4 7l8 4 8-4" />',
        'route' => '<circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8 7c4 0 6 3 6 5s-2 5-6 5"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a13 13 0 010 18M12 3a13 13 0 000 18"/>',
        default => '<circle cx="12" cy="12" r="6"/>',
    };
};
?>
<main id="main" class="ll-main">

    <!-- ════════════════════════════════════════════════════
         Hero — operativ, route-line statt SaaS-Gradient
         ════════════════════════════════════════════════════ -->
    <section class="ll-hero" aria-label="<?php echo theme_v4_e(theme_v4_t('Übersicht', 'Overview')); ?>">
        <div class="ll-container">
            <div class="ll-hero-grid">

                <div class="ll-hero-copy">
                    <?php if ($heroBadge !== '') : ?>
                        <span class="ll-hero-badge"><?php echo $safe($heroBadge); ?></span>
                    <?php endif; ?>
                    <h1><?php echo ll_safe_headline($heroHeadline); ?></h1>
                    <?php if ($heroSubline !== '') : ?>
                        <p class="ll-hero-sub"><?php echo $safe($heroSubline); ?></p>
                    <?php endif; ?>
                    <div class="ll-cta-group">
                        <?php if ($heroCtaUrl !== '' && $heroCtaLabel !== '') : ?>
                        <a href="<?php echo $heroCtaUrl; ?>" class="ll-btn ll-btn-accent ll-btn-lg">
                            <?php echo $safe($heroCtaLabel); ?>
                        </a>
                        <?php endif; ?>
                        <?php if ($heroSecUrl !== '' && $heroSecLabel !== '') : ?>
                        <a href="<?php echo $heroSecUrl; ?>" class="ll-btn ll-btn-outline ll-btn-lg">
                            <?php echo $safe($heroSecLabel); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php if ($heroStats !== []) : ?>
                    <div class="ll-stats-row" role="group" aria-label="<?php echo theme_v4_e(theme_v4_t('Plattform-Eckdaten', 'Platform key figures')); ?>">
                        <?php foreach ($heroStats as $heroStat) : ?>
                        <div class="ll-stat">
                            <span class="ll-stat-number"><?php echo $safe($heroStat['value']); ?></span>
                            <span class="ll-stat-label"><?php echo $safe($heroStat['label']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($showDemo) : ?>
                <!-- Route-Line Visual (signaturhaftes Logistik-Element) -->
                <div class="ll-route" role="img" aria-label="<?php echo theme_v4_e(theme_v4_t('Beispielroute: Hamburg via Frankfurt nach München, aktuell im Hauptlauf.', 'Example route: Hamburg via Frankfurt to Munich, currently in main haul.')); ?>">
                    <div class="ll-route-meta">
                        <span><?php echo theme_v4_e(theme_v4_t('Route 47 · Beispiel', 'Route 47 · Example')); ?></span>
                        <span class="ll-status-pill"><?php echo $safe($statusLabels['transit']); ?></span>
                    </div>
                    <div class="ll-route-line">
                        <div class="ll-route-stop is-done">
                            <span class="ll-route-city">Hamburg</span>
                            <span class="ll-route-time">09:14 · OUT</span>
                        </div>
                        <div class="ll-route-stop is-active">
                            <span class="ll-route-city">Frankfurt</span>
                            <span class="ll-route-time">14:30 · HUB</span>
                        </div>
                        <div class="ll-route-stop is-future">
                            <span class="ll-route-city"><?php echo theme_v4_e(theme_v4_t('München', 'Munich')); ?></span>
                            <span class="ll-route-time">ETA 18:45</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php theme_v4_section('status'); // Reihenfolge: Theme-Editor, Startseite ?>
    <!-- ════════════════════════════════════════════════════
         Status-Stepper & Legende
         ════════════════════════════════════════════════════ -->
    <section class="ll-section" aria-label="<?php echo theme_v4_e(theme_v4_t('Sendungsstatus-System', 'Shipment status system')); ?>">
        <div class="ll-container">
            <div class="ll-section-header">
                <span class="ll-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_status_eyebrow', 'Status-System', 'Status system')); ?></span>
                <h2><?php echo $safe($trackingTitle); ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_status_text', 'Sechsstufiges Status-Modell – jede Stufe semantisch farbcodiert, in Tracking-IDs konsistent gespiegelt.', 'Six-stage status model: every stage is colour-coded and matched to the tracking IDs.')); ?></p>
            </div>

            <ol class="ll-stepper" aria-label="<?php echo theme_v4_e(theme_v4_t('Status-Stufen einer Sendung', 'Status stages of a shipment')); ?>">
                <li class="ll-stepper-step ll-stepper-step--warehouse">
                    <span class="ll-step-num">01</span>
                    <span class="ll-step-label"><?php echo $safe($statusLabels['warehouse']); ?></span>
                </li>
                <li class="ll-stepper-step ll-stepper-step--picked">
                    <span class="ll-step-num">02</span>
                    <span class="ll-step-label"><?php echo $safe($statusLabels['picked']); ?></span>
                </li>
                <li class="ll-stepper-step ll-stepper-step--transit">
                    <span class="ll-step-num">03</span>
                    <span class="ll-step-label"><?php echo $safe($statusLabels['transit']); ?></span>
                </li>
                <li class="ll-stepper-step ll-stepper-step--delivered">
                    <span class="ll-step-num">04</span>
                    <span class="ll-step-label"><?php echo $safe($statusLabels['delivered']); ?></span>
                </li>
                <li class="ll-stepper-step ll-stepper-step--delayed">
                    <span class="ll-step-num">05</span>
                    <span class="ll-step-label"><?php echo $safe($statusLabels['delayed']); ?></span>
                </li>
                <li class="ll-stepper-step ll-stepper-step--returned">
                    <span class="ll-step-num">06</span>
                    <span class="ll-step-label"><?php echo $safe($statusLabels['returned']); ?></span>
                </li>
            </ol>

            <div class="ll-status-legend-row" role="group" aria-label="<?php echo theme_v4_e(theme_v4_t('Status-Badge-Übersicht', 'Overview of status badges')); ?>">
                <?php foreach ($statusLabels as $key => $label) : ?>
                    <span class="ll-status-badge ll-status--<?php echo $safe($key); ?>"><?php echo $safe($label); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php theme_v4_section('shipments'); ?>
    <?php if ($showDemo) : ?>
    <!-- ════════════════════════════════════════════════════
         Demo-Sendungen — Card-Pattern (links-anchored Status)
         ════════════════════════════════════════════════════ -->
    <section class="ll-section ll-section--alt" aria-label="<?php echo theme_v4_e(theme_v4_t('Aktuelle Sendungen (Demo)', 'Current shipments (demo)')); ?>">
        <div class="ll-container">
            <div class="ll-section-header">
                <span class="ll-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_shipments_eyebrow', 'Demo', 'Demo')); ?></span>
                <h2><?php echo theme_v4_e(theme_v4_copy('home_shipments_heading', 'Sendungen im Überblick', 'Shipments at a glance')); ?><?php echo $demoChip; ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_shipments_text', 'Card-Layout für Scan-Lesbarkeit: Status links, Tracking-ID in Monospace, Route + ETA als operative Kerninfo.', 'Easy to scan: status on the left, tracking ID in monospace, route and ETA as key information.')); ?></p>
            </div>

            <div class="ll-shipment-grid">
                <?php foreach ($demoShipments as $s) : ?>
                    <article class="ll-shipment ll-shipment--<?php echo $safe($s['status']); ?> ll-reveal">
                        <div class="ll-shipment-head">
                            <span class="ll-tracking-id"><?php echo $safe($s['tracking']); ?></span>
                            <span class="ll-status-badge ll-status--<?php echo $safe($s['status']); ?>">
                                <?php echo $safe($statusLabels[$s['status']]); ?>
                            </span>
                        </div>
                        <div class="ll-shipment-route">
                            <span><?php echo $safe($s['origin']); ?></span>
                            <span class="ll-route-arrow" aria-hidden="true">→</span>
                            <span><?php echo $safe($s['dest']); ?></span>
                        </div>
                        <div class="ll-shipment-meta">
                            <span><?php echo $safe($s['leg']); ?></span>
                            <span class="ll-shipment-eta"><?php echo $safe($s['eta']); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php theme_v4_section('stats'); ?>
    <?php if ($showDemo) : ?>
    <!-- ════════════════════════════════════════════════════
         KPI Dashboard
         ════════════════════════════════════════════════════ -->
    <section class="ll-section ll-section-dark" aria-label="<?php echo theme_v4_e(theme_v4_t('Plattform-Kennzahlen', 'Platform figures')); ?>">
        <div class="ll-container">
            <div class="ll-section-header">
                <span class="ll-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_stats_eyebrow', 'Operational Metrics', 'Operational metrics')); ?></span>
                <h2><?php echo theme_v4_e(theme_v4_copy('home_stats_heading', 'Plattform-Performance', 'Platform performance')); ?><?php echo $demoChip; ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_stats_text', 'Live-Indikatoren aller verbundenen Carrier – aktualisiert je Sendungs-Event.', 'Live indicators from all connected carriers, updated with every shipment event.')); ?></p>
            </div>

            <div class="ll-kpi-grid">
                <div class="ll-kpi-card ll-reveal">
                    <div class="ll-kpi-kicker">Q3 / 2026</div>
                    <div class="ll-kpi-number">98.4%</div>
                    <div class="ll-kpi-label"><?php echo $safe($kpiPunctLabel); ?></div>
                    <div class="ll-kpi-delta ll-kpi-delta--up">▲ +0.6 pp</div>
                </div>
                <div class="ll-kpi-card ll-reveal">
                    <div class="ll-kpi-kicker">Last 30d</div>
                    <div class="ll-kpi-number">92.1%</div>
                    <div class="ll-kpi-label"><?php echo $safe($kpiEfficiencyLbl); ?></div>
                    <div class="ll-kpi-delta ll-kpi-delta--up">▲ +1.2 pp</div>
                </div>
                <div class="ll-kpi-card ll-reveal">
                    <div class="ll-kpi-kicker">Last 30d</div>
                    <div class="ll-kpi-number">0.18%</div>
                    <div class="ll-kpi-label"><?php echo $safe($kpiDamageLabel); ?></div>
                    <div class="ll-kpi-delta ll-kpi-delta--down">▼ -0.04 pp</div>
                </div>
                <div class="ll-kpi-card ll-reveal">
                    <div class="ll-kpi-kicker">Active</div>
                    <div class="ll-kpi-number">1.247</div>
                    <div class="ll-kpi-label"><?php echo theme_v4_e(theme_v4_t('Sendungen im Hauptlauf', 'Shipments in main haul')); ?></div>
                    <div class="ll-kpi-delta ll-kpi-delta--flat"><?php echo theme_v4_e(theme_v4_t('— stabil', '— stable')); ?></div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php theme_v4_section('services'); ?>
    <!-- ════════════════════════════════════════════════════
         Services
         ════════════════════════════════════════════════════ -->
    <section class="ll-section" aria-label="<?php echo theme_v4_e(theme_v4_t('Logistik-Dienstleistungen', 'Logistics services')); ?>">
        <div class="ll-container">
            <div class="ll-section-header">
                <span class="ll-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_services_eyebrow', 'Services', 'Services')); ?></span>
                <h2><?php echo $safe($servicesTitle); ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_services_text', 'Vier Kernbereiche – modular kombinierbar je Sendung, je Lane, je Kunde.', 'Four core areas that can be combined per shipment, lane and customer.')); ?></p>
            </div>

            <div class="ll-service-grid">
                <?php foreach ($services as $svc) : ?>
                    <article class="ll-service-card ll-reveal">
                        <span class="ll-service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
                                 focusable="false" aria-hidden="true">
                                <?php echo $serviceIcon((string) $svc['icon']); ?>
                            </svg>
                        </span>
                        <h3><?php echo $safe((string) $svc['title']); ?></h3>
                        <p><?php echo $safe((string) $svc['desc']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php theme_v4_section('capacity'); ?>
    <?php if ($capacityUrl !== '') : ?>
    <!-- ════════════════════════════════════════════════════
         Kapazitätsanfrage
         ════════════════════════════════════════════════════ -->
    <section class="ll-section ll-section--alt" aria-label="<?php echo theme_v4_e(theme_v4_t('Kapazität buchen', 'Book capacity')); ?>">
        <div class="ll-container">
            <div class="ll-section-header">
                <span class="ll-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_capacity_eyebrow', 'Anfrage', 'Request')); ?></span>
                <h2><?php echo $safe($capacityTitle); ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_capacity_text', 'Nenne uns Strecke, Menge und Wunschtermin. Im nächsten Schritt ergänzt du deine Kontaktdaten und sendest die Anfrage ab.', 'Tell us the route, volume and preferred date. In the next step you add your contact details and send the request.')); ?></p>
            </div>

            <?php // GET ohne Personendaten: contact.php setzt die Angaben in Betreff und Nachricht ein, gesendet wird erst dort. ?>
            <form class="ll-capacity-form ll-reveal" method="get" action="<?php echo $capacityUrl; ?>" aria-label="<?php echo theme_v4_e(theme_v4_t('Kapazitätsanfrage', 'Capacity request')); ?>">
                <div class="ll-form-field">
                    <label for="ll-cap-origin"><?php echo theme_v4_e(theme_v4_t('Von', 'From')); ?></label>
                    <input id="ll-cap-origin" type="text" name="origin" maxlength="120" placeholder="<?php echo theme_v4_e(theme_v4_t('z. B. Hamburg', 'e.g. Hamburg')); ?>" autocomplete="off">
                </div>
                <div class="ll-form-field">
                    <label for="ll-cap-dest"><?php echo theme_v4_e(theme_v4_t('Nach', 'To')); ?></label>
                    <input id="ll-cap-dest" type="text" name="dest" maxlength="120" placeholder="<?php echo theme_v4_e(theme_v4_t('z. B. München', 'e.g. Munich')); ?>" autocomplete="off">
                </div>
                <div class="ll-form-field">
                    <label for="ll-cap-units"><?php echo $safe($capacityUnits); ?></label>
                    <input id="ll-cap-units" type="text" name="units" maxlength="120" placeholder="<?php echo theme_v4_e(theme_v4_t('4 Paletten · 850 kg · 6,4 m³', '4 pallets · 850 kg · 6.4 m³')); ?>" autocomplete="off">
                </div>
                <div class="ll-form-field">
                    <label for="ll-cap-date"><?php echo theme_v4_e(theme_v4_t('Abholtermin', 'Pick-up date')); ?></label>
                    <input id="ll-cap-date" type="date" name="pickup_date">
                </div>
                <div class="ll-form-actions">
                    <button type="submit" class="ll-btn ll-btn-accent"><?php echo theme_v4_e(theme_v4_t('Anfrage starten', 'Start request')); ?></button>
                </div>
            </form>
        </div>
    </section>
    <?php endif; ?>

    <?php theme_v4_section('partners'); ?>
    <?php if ($showDemo) : ?>
    <!-- ════════════════════════════════════════════════════
         Partner Netzwerk
         ════════════════════════════════════════════════════ -->
    <section class="ll-section" aria-label="<?php echo theme_v4_e(theme_v4_t('Logistik-Partner', 'Logistics partners')); ?>">
        <div class="ll-container">
            <div class="ll-section-header">
                <span class="ll-eyebrow"><?php echo theme_v4_e(theme_v4_copy('home_partners_eyebrow', 'Network', 'Network')); ?></span>
                <h2><?php echo $safe($networkTitle), $demoChip; ?></h2>
                <p><?php echo theme_v4_e(theme_v4_copy('home_partners_text', 'Carrier, Spediteure und Lagerbetreiber – europaweit verbunden über ein gemeinsames Status-Protokoll.', 'Carriers, forwarders and warehouse operators, connected across Europe through a shared status protocol.')); ?></p>
            </div>

            <div class="ll-partner-row">
                <div class="ll-partner">DACH-Spedition</div>
                <div class="ll-partner">EU-Cargo</div>
                <div class="ll-partner">NordLog</div>
                <div class="ll-partner">SüdExpress</div>
                <div class="ll-partner">AlpenTrans</div>
                <div class="ll-partner">LastMile.eu</div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php theme_v4_section('cta'); ?>
    <!-- ════════════════════════════════════════════════════
         CTA – Registrierung
         ════════════════════════════════════════════════════ -->
    <?php if (!$isLoggedIn && $regUrl !== '' && $ctaTitle !== '') : ?>
        <section class="ll-section--network-cta" aria-label="<?php echo theme_v4_e(theme_v4_t('Registrierungsaufruf', 'Sign-up prompt')); ?>">
            <div class="ll-container">
                <h2 class="ll-network-cta-title"><?php echo $safe($ctaTitle); ?></h2>
                <?php if ($ctaText !== '') : ?>
                    <p class="ll-network-cta-text"><?php echo $safe($ctaText); ?></p>
                <?php endif; ?>
                <a href="<?php echo $regUrl; ?>" class="ll-btn ll-btn-accent ll-btn-lg ll-network-cta-button">
                    <?php echo theme_v4_e(theme_v4_t('Kostenlos registrieren', 'Sign up for free')); ?>
                </a>
            </div>
        </section>
    <?php endif; ?>

    <?php theme_v4_section(null); ?>
</main>
