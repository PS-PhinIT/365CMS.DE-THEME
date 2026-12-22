<?php
/**
 * PTC Theme – Index / Fallback
 *
 * @package PTC_Theme
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// Fallback für Blog-/Kategorie-/Schlagwort-Archive: Der Core übergibt dann $posts.
// `/autoren` und `/sitemap` rendert der Core ohne eigene Daten; blog.php gibt dafür Autorenliste und Seitenübersicht aus.
if ((isset($posts) && is_array($posts)) || theme_v4_listing(get_defined_vars())['kind'] !== '') {
    require __DIR__ . '/blog.php';
    return;
}
?>

<section class="ptc-page-hero">
    <div class="ptc-container">
        <h1>Seite nicht gefunden</h1>
        <p>Die gesuchte Seite existiert nicht oder wurde verschoben.</p>
    </div>
</section>

<div class="ptc-page-content">
    <div class="ptc-container ptc-center-block">
        <p class="ptc-text-muted">Bitte nutzen Sie die Navigation oder kehren Sie zur Startseite zurück.</p>
        <a href="<?php echo htmlspecialchars(ptc_href('/'), ENT_QUOTES, 'UTF-8'); ?>" class="btn-ptc btn-ptc-primary">Zur Startseite</a>
    </div>
</div>
