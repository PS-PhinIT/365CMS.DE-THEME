<?php
/**
 * PersonalFlow Theme – Header Template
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

// Der Core rendert den Header in ThemeManager::render(); doppelte Einbindung verhindern.
if (defined('CMS_THEME_HEADER_RENDERED')) {
    return;
}
define('CMS_THEME_HEADER_RENDERED', true);

// header.php erhält die Render-Daten des Routers ($title, $page, $post, $isPreview, $contentLocale …).
$pfLocale    = theme_v4_locale($contentLocale ?? null);
$pfIsPreview = theme_v4_is_preview(get_defined_vars());

$pfTitle       = pf_site_title();
$pfTitleEsc    = htmlspecialchars($pfTitle, ENT_QUOTES, 'UTF-8');
$pfBodyCls     = pf_body_class();
$pfIsLoggedIn  = theme_is_logged_in();

$pfHomeUrl     = htmlspecialchars(theme_route_url('home'),     ENT_QUOTES, 'UTF-8');
$pfSearchUrl   = htmlspecialchars(theme_route_url('search'),   ENT_QUOTES, 'UTF-8');
$pfLoginUrl    = htmlspecialchars(theme_route_url('login'),    ENT_QUOTES, 'UTF-8');
$pfRegisterUrl = htmlspecialchars(theme_route_url('register'), ENT_QUOTES, 'UTF-8');
$pfMemberUrl   = htmlspecialchars(theme_route_url('member'),   ENT_QUOTES, 'UTF-8');

$pfLogoUrl     = theme_v4_site_logo((string) pf_get_setting('header', 'logo_url', ''));
$pfLogoDims    = $pfLogoUrl !== '' ? theme_v4_image_dimensions($pfLogoUrl) : null;
$pfShowSearch  = filter_var(pf_get_setting('header', 'show_search', true), FILTER_VALIDATE_BOOLEAN);
$pfSearchPh    = (string) pf_get_setting('header', 'search_placeholder', 'Kandidaten, Jobs oder Unternehmen suchen …');
?><!DOCTYPE html>
<html lang="<?php echo theme_v4_e($pfLocale); ?>">
<head>
    <meta charset="UTF-8">
    <?= function_exists('cms_csp_runtime_tags') ? cms_csp_runtime_tags(true) : '' ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo theme_v4_e(theme_v4_document_title($title ?? null, get_defined_vars())); ?></title>
    <?php echo theme_v4_head_tags($pfIsPreview, \CMS\ThemeManager::instance()->getSiteDescription()); ?>
    <?php echo theme_v4_favicon_tag(); ?>
    <?php \CMS\Hooks::doAction('head'); ?>
</head>
<body class="<?php echo $pfBodyCls; ?><?php echo $pfIsPreview ? ' is-preview' : ''; ?>">
<a class="pf-skip-link" href="#main"><?php echo theme_v4_e(theme_v4_t('Zum Inhalt springen', 'Skip to content', $pfLocale)); ?></a>
<?php if ($pfIsPreview) : ?>
<p class="theme-v4-preview-banner" role="status"><?php echo theme_v4_e(theme_v4_t('Vorschau – dieser Inhalt ist nicht veröffentlicht.', 'Preview – this content is not published.', $pfLocale)); ?></p>
<?php endif; ?>
<div id="page" class="pf-page-wrapper">

<header id="masthead" class="pf-site-header">
    <div class="pf-header-inner">

        <div class="pf-site-branding">
            <a href="<?php echo $pfHomeUrl; ?>" class="pf-site-logo pf-focus-shadow" rel="home"
               aria-label="<?php echo $pfTitleEsc; ?> – Startseite">
                <?php if ($pfLogoUrl !== '') : ?>
                    <img src="<?php echo htmlspecialchars($pfLogoUrl, ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo $pfTitleEsc; ?>"<?php echo $pfLogoDims !== null ? ' width="' . (int) $pfLogoDims[0] . '" height="' . (int) $pfLogoDims[1] . '"' : ''; ?>>
                <?php else : ?>
                    <span class="pf-logo-text">
                        <span class="pf-logo-mark" aria-hidden="true">P</span>
                        <span class="pf-logo-name"><?php echo $pfTitleEsc; ?></span>
                    </span>
                <?php endif; ?>
            </a>
        </div>

        <nav id="site-navigation" class="main-navigation" aria-label="<?php echo theme_v4_e(theme_v4_t('Hauptnavigation', 'Main navigation', $pfLocale)); ?>">
            <?php theme_nav_menu('primary-nav', 'desktop'); ?>
        </nav>

        <div class="pf-header-actions">
            <?php if ($pfShowSearch) : ?>
                <button id="pfSearchToggle"
                        type="button"
                        class="pf-icon-btn pf-focus-shadow"
                        aria-label="<?php echo theme_v4_e(theme_v4_t('Suche öffnen', 'Open search')); ?>"
                        aria-expanded="false"
                        aria-controls="pfSearchPanel">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" focusable="false" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                </button>
            <?php endif; ?>

            <?php if ($pfIsLoggedIn) : ?>
                <a href="<?php echo $pfMemberUrl; ?>" class="pf-btn pf-btn-primary pf-focus-shadow"><?php echo theme_v4_e(theme_v4_t('Mein Bereich', 'My account')); ?></a>
            <?php else : ?>
                <a href="<?php echo $pfLoginUrl; ?>"    class="pf-btn pf-btn-ghost pf-focus-shadow"><?php echo theme_v4_e(theme_v4_t('Anmelden', 'Sign in')); ?></a>
                <?php if (theme_v4_registration_enabled()) : ?>
                <a href="<?php echo $pfRegisterUrl; ?>" class="pf-btn pf-btn-primary pf-focus-shadow"><?php echo theme_v4_e(theme_v4_t('Kostenlos starten', 'Get started for free')); ?></a>
                <?php endif; ?>
            <?php endif; ?>

            <button id="pfMobileToggle"
                    type="button"
                    class="pf-mobile-toggle pf-focus-shadow"
                    aria-label="<?php echo theme_v4_e(theme_v4_t('Menü öffnen', 'Open menu')); ?>"
                    aria-expanded="false"
                    aria-controls="pfMobileDrawer">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <?php if ($pfShowSearch) : ?>
    <div id="pfSearchPanel" class="pf-search-panel" hidden>
        <div class="pf-header-inner pf-search-panel-inner">
            <form role="search" method="get" action="<?php echo $pfSearchUrl; ?>" class="pf-search-form">
                <label for="pf-search" class="pf-visually-hidden"><?php echo theme_v4_e(theme_v4_t('Suche', 'Search')); ?></label>
                <input id="pf-search"
                       type="search"
                       name="q"
                       placeholder="<?php echo htmlspecialchars($pfSearchPh, ENT_QUOTES, 'UTF-8'); ?>"
                       autocomplete="off">
                <button type="submit" aria-label="<?php echo theme_v4_e(theme_v4_t('Suchen', 'Search')); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" focusable="false" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                </button>
            </form>
            <button id="pfSearchClose"
                    type="button"
                    class="pf-icon-btn pf-focus-shadow"
                    aria-label="<?php echo theme_v4_e(theme_v4_t('Suche schließen', 'Close search')); ?>"><span aria-hidden="true">✕</span></button>
        </div>
    </div>
    <?php endif; ?>
</header><!-- #masthead -->

<div id="pfMobileOverlay" class="pf-mobile-overlay" aria-hidden="true"></div>
<?php // Geschlossen per CSS visibility:hidden – die Links sind dann weder fokussierbar noch vorlesbar. ?>
<nav id="pfMobileDrawer"
     class="pf-mobile-drawer"
     aria-label="<?php echo theme_v4_e(theme_v4_t('Mobile Navigation', 'Mobile navigation', $pfLocale)); ?>">
    <?php theme_nav_menu('primary-nav', 'mobile'); ?>
    <?php if (!$pfIsLoggedIn) : ?>
        <div class="pf-cta-group pf-mobile-drawer-cta">
            <a href="<?php echo $pfLoginUrl; ?>"    class="pf-btn pf-btn-ghost"><?php echo theme_v4_e(theme_v4_t('Anmelden', 'Sign in')); ?></a>
            <?php if (theme_v4_registration_enabled()) : ?>
            <a href="<?php echo $pfRegisterUrl; ?>" class="pf-btn pf-btn-primary"><?php echo theme_v4_e(theme_v4_t('Kostenlos starten', 'Get started for free')); ?></a>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <div class="pf-cta-group pf-mobile-drawer-cta">
            <a href="<?php echo $pfMemberUrl; ?>" class="pf-btn pf-btn-primary"><?php echo theme_v4_e(theme_v4_t('Mein Bereich', 'My account')); ?></a>
        </div>
    <?php endif; ?>
</nav>

<div id="content" class="pf-site-content">
