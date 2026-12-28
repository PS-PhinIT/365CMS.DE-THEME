<?php
/**
 * Statische Seite – MedCare Pro Theme
 *
 * @package MedCarePro_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}


$safe    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$homeUrl = $safe(theme_route_url('home'));

// Der Core übergibt die Seite als Array ($page); 'content' ist bereits gerendertes, sanitiertes HTML.
$page = isset($page) && is_array($page) && $page !== [] ? (object) $page : null;
?>
<main id="main" class="mc-main mc-page" role="main">
    <div class="mc-container mc-page__container">
        <?php if (!empty($page)) : ?>
        <article class="mc-card mc-page__article">
            <?php if (!empty($page->title)) : ?>
                <h1 class="mc-page__title<?php echo !empty($page->hide_title) ? ' theme-v4-sr-only' : ''; ?>"><?php echo $safe((string) $page->title); ?></h1>
            <?php endif; ?>
            <?php if (!empty($page->content)) : ?>
                <div class="prose mc-page__content" data-photoswipe>
                    <?php echo (string) $page->content; // vom Core gerendertes, sanitiertes HTML – unverändert (auch Downloads/Feeds mit id = 0) ?>
                </div>
            <?php endif; ?>
        </article>
        <?php else : ?>
        <div class="mc-card mc-empty-state">
            <div class="mc-empty-state__icon" aria-hidden="true">📄</div>
            <h1 class="mc-empty-state__title">Seite nicht gefunden</h1>
            <p class="mc-empty-state__text">Diese Seite konnte nicht geladen werden.</p>
            <a href="<?php echo $homeUrl; ?>" class="mc-btn mc-btn-primary mc-empty-state__action">Zur Startseite</a>
        </div>
        <?php endif; ?>
    </div>
</main>
