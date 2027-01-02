<?php
/**
 * TechNexus Theme – Einzelseite
 *
 * @package TechNexus_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


// Der Core übergibt die Seite als Array ($page); 'content' ist bereits gerendertes, sanitiertes HTML.
$page = isset($page) && is_array($page) && $page !== [] ? (object) $page : null;
?>

<main id="main" class="site-main tn-section">
    <div class="container container--narrow">
        <?php // Downloads/Feeds rendert der Core über page.php mit $page['id'] = 0 – Inhalt auch ohne Titel ausgeben. ?>
        <?php if ($page !== null && (trim((string) ($page->title ?? '')) !== '' || trim((string) ($page->content ?? '')) !== '')) : ?>
            <article class="page-content tech-card tn-prose-card">
                <?php if (trim((string) ($page->title ?? '')) !== '') : ?>
                <h1 class="page-title<?php echo !empty($page->hide_title) ? ' theme-v4-sr-only' : ''; ?>"><?php echo tn_html_attr((string) $page->title); ?></h1>
                <?php endif; ?>
                <?php echo theme_v4_page_intro($page); // Beschreibung, Datum, Bild nach „Seiten“ im Theme-Editor, maskiert ?>

                <?php if (!empty($page->content) || theme_v4_locked_notice((array) $page) !== '') : ?>
                    <div class="page-body prose">
                        <?php echo theme_v4_content($page, (string) $page->content); ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php else : ?>
            <div class="tech-card tech-card--placeholder">
                <p><?php echo theme_v4_e(theme_v4_t('Diese Seite wurde nicht gefunden.', 'This page could not be found.')); ?></p>
                <a href="<?php echo tn_html_attr(theme_route_url('home')); ?>" class="btn btn-primary"><?php echo theme_v4_e(theme_v4_t('Zur Startseite', 'Back to home')); ?></a>
            </div>
        <?php endif; ?>
    </div>
</main>

