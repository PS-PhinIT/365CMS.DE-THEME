<?php
/**
 * Suchergebnisse – MedCare Pro Theme
 *
 * Erwartet: $results (array), $query (string), $total (int), $currentPage (int), $totalPages (int)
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


$safe    = static fn(mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

// Suchbegriff des Cores zuerst; `?q[]=…` (Array) ergab „Array to string conversion“ und den Begriff „Array“.
$rawQuery = trim(is_string($query ?? null) ? $query : (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
$query    = strip_tags($rawQuery);
$query    = function_exists('mb_substr') ? mb_substr($query, 0, 120) : substr($query, 0, 120);
$queryEsc = $safe($query);

$searchUrl  = $safe(theme_v4_localized_url('/search'));
// Suchlimit des Cores (HTTP 429): Hinweis zeigen statt „Kein Ergebnis gefunden“.
$notice     = theme_v4_search_notice(get_defined_vars());
$doctorsUrl = theme_v4_link_available(theme_route_url('doctors')) ? $safe(theme_route_url('doctors')) : ''; // nur, wenn /aerzte existiert

// Nur Pfade, Anker, http(s), mailto:, tel: – die bisherige Prüfung ließ fremde Schemata wie `data://` durch.
$normalizeResultUrl = static fn(mixed $value, string $fallback): string
    => htmlspecialchars(mc_safe_url((string) $value, $fallback), ENT_QUOTES, 'UTF-8');

// Der Core übergibt die Treffer ($results, Arrays mit _type/slug/title/meta_description).
$results    = isset($results) && is_array($results) ? $results : [];
$total      = (int) ($total ?? count($results));
?>
<main id="main" class="mc-main mc-search-page" role="main">
    <div class="mc-container">

        <div class="mc-card mc-search-form-card">
            <form role="search" method="get" action="<?php echo $searchUrl; ?>" class="mc-search-form" aria-label="<?php echo theme_v4_e(theme_v4_t('Suche', 'Search')); ?>">
                <label for="search-input" class="mc-visually-hidden"><?php echo theme_v4_e(theme_v4_t('Suchbegriff eingeben', 'Enter a search term')); ?></label>
                <input id="search-input"
                       type="search"
                       name="q"
                       value="<?php echo $queryEsc; ?>"
                       placeholder="<?php echo theme_v4_e(theme_v4_copy('search_placeholder', 'Arzt, Fachgebiet, Diagnose …', 'Doctor, specialty, diagnosis …')); ?>"
                       class="mc-input mc-search-form__input"
                       maxlength="120"<?php echo $query === '' ? ' autofocus' : ''; ?>>
                <button type="submit" class="mc-btn mc-btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                         focusable="false" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <?php echo theme_v4_e(theme_v4_copy('search_button', 'Suchen', 'Search')); ?>
                </button>
            </form>
        </div>

        <?php if ($query !== '') : ?>
        <h1 id="search-results-heading" class="mc-search-results__heading">
            <?php echo theme_v4_e(theme_v4_t('Suchergebnisse für', 'Search results for')) . "\n"; ?>
            <em class="mc-search-results__term">&ldquo;<?php echo $queryEsc; ?>&rdquo;</em>
            <?php if (($total ?? 0) > 0) : ?>
                <span class="mc-search-results__count">(<?php echo (int) $total; ?> <?php echo theme_v4_e(theme_v4_t('Treffer', (int) $total === 1 ? 'result' : 'results')); ?>)</span>
            <?php endif; ?>
        </h1>

        <?php if ($notice !== '') : ?>
        <p class="theme-v4-notice" role="status"><?php echo $safe($notice); ?></p>
        <?php elseif (!empty($results)) : ?>
        <div class="mc-search-results__list" aria-live="polite">
            <?php foreach ($results as $r) :
                $r = is_array($r) ? (object) $r : $r;
                $fallbackUrl = mc_href('/' . rawurlencode((string) ($r->slug ?? $r->id ?? '')));
                $url     = $normalizeResultUrl(theme_search_result_url($r), $fallbackUrl);
                $title   = $safe(theme_v4_result_title($r));
                $excerpt = $safe(theme_v4_result_excerpt($r));
                $type    = (string) ($r->_type ?? $r->type ?? '');
                $label   = $type === 'doctor' ? theme_v4_t('Arzt', 'Doctor') : theme_v4_result_label($r);
                $date    = mc_format_date((string) ($r->published_at ?? $r->created_at ?? ''));
                $imgUrl  = $safe(mc_media_url($r->thumbnail_url ?? ''));
            ?>
            <article class="mc-search-result">
                <?php if ($imgUrl !== '') : ?>
                <img src="<?php echo $imgUrl; ?>" alt="" class="mc-search-result__avatar" width="56" height="56" loading="lazy" decoding="async">
                <?php else : ?>
                <div class="mc-search-result__avatar mc-search-result__avatar--placeholder" aria-hidden="true">
                    <?php echo ($type === 'doctor') ? '👨‍⚕' : '📄'; ?>
                </div>
                <?php endif; ?>
                <div class="mc-search-result__body">
                    <h2 class="mc-search-result__name">
                        <a href="<?php echo $url; ?>"><?php echo $title; ?></a>
                    </h2>
                    <?php if ($excerpt !== '') : ?>
                    <p class="mc-search-result__excerpt"><?php echo $excerpt; ?></p>
                    <?php endif; ?>
                    <div class="mc-search-result__meta">
                        <?php if ($label !== '') : ?>
                        <span class="mc-specialty-badge"><?php echo $safe($label); ?></span>
                        <?php endif; ?>
                        <?php if ($date !== '') : ?>
                        <span class="mc-search-result__date"><?php echo $safe($date); ?></span>
                        <?php endif; ?>
                        <a href="<?php echo $url; ?>" class="mc-btn mc-btn-outline mc-btn-sm mc-search-result__action">
                            <?php echo theme_v4_e(theme_v4_t('Anzeigen →', 'Show →')); ?>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <?php else : ?>
        <div class="mc-card mc-empty-state">
            <div class="mc-empty-state__icon" aria-hidden="true">🔍</div>
            <h2 class="mc-empty-state__title"><?php echo theme_v4_e(theme_v4_copy('search_empty_title', 'Kein Ergebnis gefunden', 'No results found')); ?></h2>
            <p class="mc-empty-state__text">
                <?php echo str_replace('{query}', '<strong>' . $queryEsc . '</strong>', theme_v4_e(theme_v4_copy('search_empty', 'Zu {query} wurde nichts gefunden. Bitte versuchen Sie andere Suchbegriffe oder durchsuchen Sie direkt unsere Ärzteliste.', 'Nothing found for {query}. Please try other search terms or browse our list of doctors.'))); ?>
            </p>
            <?php if ($doctorsUrl !== '') : ?><a href="<?php echo $doctorsUrl; ?>" class="mc-btn mc-btn-primary mc-empty-state__action"><?php echo theme_v4_e(theme_v4_t('Arzt suchen', 'Find a doctor')); ?></a><?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else : ?>
        <div class="mc-section-header">
            <h1 id="search-results-heading" class="mc-search-results__heading">
                <span class="mc-search-results__title-eyebrow"><?php echo theme_v4_e(theme_v4_t('Arzt & Ratgeber-Suche', 'Search doctors and guide')); ?></span>
            </h1>
            <p><?php echo theme_v4_e(theme_v4_copy('search_intro', 'Geben Sie einen Suchbegriff ein, um Ärzte, Fachgebiete oder Gesundheitsartikel zu finden.', 'Enter a search term to find doctors, specialties or health articles.')); ?></p>
        </div>
        <?php endif; ?>

    </div>
</main>
