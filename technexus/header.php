<?php
/**
 * TechNexus Theme – Header Template
 *
 * @package TechNexus_Theme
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
$tnLocale    = theme_v4_locale($contentLocale ?? null);
$tnIsPreview = theme_v4_is_preview(get_defined_vars());

$tnTitle     = tn_site_title();
$tnTitleEsc  = tn_html_attr($tnTitle);
$tnBodyClass = tn_body_class();
$tnHomeUrl   = tn_html_attr(theme_route_url('home'));
$tnLoginUrl  = tn_html_attr(theme_route_url('login'));
$tnRegUrl    = tn_html_attr(theme_route_url('register'));
$tnMemberUrl = tn_html_attr(theme_route_url('member'));
$tnSearchUrl = tn_html_attr(theme_route_url('search'));

$tnLogoUrl        = theme_v4_site_logo((string) tn_get_setting('header', 'logo_url', ''));
$tnLogoDims       = $tnLogoUrl !== '' ? theme_v4_image_dimensions($tnLogoUrl) : null;
$tnShowStatus     = filter_var(tn_get_setting('header', 'show_status_dot', true), FILTER_VALIDATE_BOOLEAN);
$tnBlurHeader     = filter_var(tn_get_setting('header', 'enable_blur_header', true), FILTER_VALIDATE_BOOLEAN);
$tnShowDarkToggle = filter_var(tn_get_setting('advanced', 'enable_dark_mode_toggle', true), FILTER_VALIDATE_BOOLEAN);
$tnIsLoggedIn     = theme_is_logged_in();

$tnPrefersDark = filter_var(tn_get_setting('advanced', 'prefers_dark_mode', false), FILTER_VALIDATE_BOOLEAN);
$tnHtmlTheme   = $tnPrefersDark ? 'dark' : 'light';
?><!DOCTYPE html>
<html lang="<?php echo tn_html_attr($tnLocale); ?>" data-theme="<?php echo tn_html_attr($tnHtmlTheme); ?>" data-theme-default="<?php echo $tnPrefersDark ? 'dark' : 'system'; ?>">
<head>
    <meta charset="UTF-8">
    <?= function_exists('cms_csp_runtime_tags') ? cms_csp_runtime_tags(true) : '' ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo tn_html_attr(theme_v4_document_title($title ?? null, get_defined_vars())); ?></title>
    <?php echo theme_v4_head_tags($tnIsPreview, \CMS\ThemeManager::instance()->getSiteDescription()); ?>
    <?php echo theme_v4_favicon_tag(); ?>
    <?php \CMS\Hooks::doAction('head'); ?>
</head>

<body class="<?php echo $tnBodyClass; ?><?php echo $tnIsPreview ? ' is-preview' : ''; ?>">
<div id="page" class="site">
    <a class="skip-link tn-focus-shadow" href="#main"><?php echo tn_html_attr(theme_v4_t('Zum Inhalt springen', 'Skip to content', $tnLocale)); ?></a>
    <?php if ($tnIsPreview) : ?>
    <p class="theme-v4-preview-banner" role="status"><?php echo tn_html_attr(theme_v4_t('Vorschau – dieser Inhalt ist nicht veröffentlicht.', 'Preview – this content is not published.', $tnLocale)); ?></p>
    <?php endif; ?>

    <header id="masthead"
            class="site-header<?php echo $tnBlurHeader ? ' blur-enabled' : ''; ?>">
        <div class="header-container">
            <div class="header-inner">

                <div class="site-branding">
                    <div class="site-logo">
                        <a href="<?php echo $tnHomeUrl; ?>"
                           class="tn-focus-shadow"
                           aria-label="<?php echo $tnTitleEsc; ?> – <?php echo tn_html_attr(theme_v4_t('Startseite', 'Home', $tnLocale)); ?>">
                            <?php if ($tnLogoUrl !== '') : ?>
                                <img src="<?php echo tn_html_attr($tnLogoUrl); ?>"
                                     alt=""
                                     class="site-logo-img"<?php echo $tnLogoDims !== null ? ' width="' . (int) $tnLogoDims[0] . '" height="' . (int) $tnLogoDims[1] . '"' : ''; ?>>
                            <?php else : ?>
                                <svg class="site-logo-mark" viewBox="0 0 60 60" fill="none"
                                     xmlns="http://www.w3.org/2000/svg"
                                     focusable="false" aria-hidden="true">
                                    <rect x="2" y="2" width="56" height="56" rx="10" fill="currentColor" opacity="0.12"/>
                                    <circle cx="30" cy="30" r="4" fill="currentColor"/>
                                    <circle cx="14" cy="14" r="3.5" fill="currentColor"/>
                                    <circle cx="46" cy="14" r="3.5" fill="currentColor"/>
                                    <circle cx="14" cy="46" r="3.5" fill="currentColor"/>
                                    <circle cx="46" cy="46" r="3.5" fill="currentColor"/>
                                    <line x1="30" y1="30" x2="14" y2="14" stroke="currentColor" stroke-width="1.5" opacity="0.55"/>
                                    <line x1="30" y1="30" x2="46" y2="14" stroke="currentColor" stroke-width="1.5" opacity="0.55"/>
                                    <line x1="30" y1="30" x2="14" y2="46" stroke="currentColor" stroke-width="1.5" opacity="0.55"/>
                                    <line x1="30" y1="30" x2="46" y2="46" stroke="currentColor" stroke-width="1.5" opacity="0.55"/>
                                </svg>
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="site-identity">
                        <span class="site-title">
                            <a href="<?php echo $tnHomeUrl; ?>" rel="home" class="tn-focus-shadow">
                                <?php echo $tnTitleEsc; ?>
                            </a>
                        </span>
                        <?php if ($tnShowStatus && $tnIsLoggedIn) : ?>
                            <span class="status-indicator" title="Online" aria-hidden="true"></span>
                        <?php endif; ?>
                    </div>
                </div>

                <nav id="site-navigation"
                     class="main-navigation"
                     aria-label="<?php echo tn_html_attr(theme_v4_t('Hauptmenü', 'Main menu', $tnLocale)); ?>">
                    <?php // Eine responsive Navigation für Desktop und Mobil (Schalter #mobileMenuToggle): main_nav einmal (Kontext desktop), sonst doppelte Einträge. ?>
                    <?php theme_nav_menu('primary', 'desktop'); ?>
                    <ul class="tn-nav-account">
                        <?php if ($tnIsLoggedIn) : ?>
                            <li><a href="<?php echo $tnMemberUrl; ?>">Dashboard</a></li>
                        <?php else : ?>
                            <li><a href="<?php echo $tnLoginUrl; ?>"><?php echo tn_html_attr(theme_v4_t('Anmelden', 'Sign in', $tnLocale)); ?></a></li>
                            <?php if (theme_v4_registration_enabled()) : ?>
                                <li><a href="<?php echo $tnRegUrl; ?>"><?php echo tn_html_attr(theme_v4_t('Registrieren', 'Register', $tnLocale)); ?></a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </nav>

                <div class="header-actions">
                    <?php if ($tnShowDarkToggle) : ?>
                        <button class="theme-toggle tn-icon-btn tn-focus-shadow"
                                id="themeToggle"
                                type="button"
                                aria-pressed="<?php echo $tnPrefersDark ? 'true' : 'false'; ?>"
                                aria-label="<?php echo tn_html_attr(theme_v4_t('Dunkelmodus', 'Dark mode', $tnLocale)); ?>">
                            <span class="theme-toggle-icon dark-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" focusable="false" aria-hidden="true">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                                </svg>
                            </span>
                            <span class="theme-toggle-icon light-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" focusable="false" aria-hidden="true">
                                    <circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                                </svg>
                            </span>
                        </button>
                    <?php endif; ?>

                    <button class="search-toggle tn-icon-btn tn-focus-shadow"
                            id="searchToggle"
                            type="button"
                            aria-label="<?php echo theme_v4_e(theme_v4_t('Suche öffnen', 'Open search')); ?>"
                            aria-expanded="false"
                            aria-controls="searchPanel">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             width="20" height="20" focusable="false" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>

                    <?php if ($tnIsLoggedIn) : ?>
                        <a href="<?php echo $tnMemberUrl; ?>"
                           class="btn btn-outline btn-header">
                            Dashboard
                        </a>
                    <?php else : ?>
                        <a href="<?php echo $tnLoginUrl; ?>"
                           class="btn btn-outline btn-header">
                            <?php echo theme_v4_e(theme_v4_t('Anmelden', 'Sign in')); ?>
                        </a>
                        <?php if (theme_v4_registration_enabled()) : ?>
                        <a href="<?php echo $tnRegUrl; ?>"
                           class="btn btn-primary btn-header">
                            <?php echo theme_v4_e(theme_v4_t('Registrieren', 'Sign up')); ?>
                        </a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <button class="mobile-menu-toggle tn-icon-btn tn-focus-shadow"
                            id="mobileMenuToggle"
                            type="button"
                            aria-label="<?php echo theme_v4_e(theme_v4_t('Menü öffnen', 'Open menu')); ?>"
                            aria-expanded="false"
                            aria-controls="site-navigation">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             width="24" height="24" focusable="false" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>
    </header>

    <div id="searchPanel" class="search-panel" hidden>
        <div class="search-panel-inner">
            <form action="<?php echo $tnSearchUrl; ?>" method="get" class="search-form" role="search" aria-label="<?php echo tn_html_attr(theme_v4_t('Suche', 'Search', $tnLocale)); ?>">
                <label for="tn-search-input" class="tn-visually-hidden"><?php echo theme_v4_e(theme_v4_t('Suche', 'Search')); ?></label>
                <input id="tn-search-input"
                       type="search"
                       name="q"
                       placeholder="<?php echo theme_v4_e(theme_v4_t('IT-Experten, Tech-Skills, Firmen suchen…', 'Search IT experts, tech skills, companies…')); ?>"
                       class="search-input tn-focus-shadow"
                       autocomplete="off">
                <button type="submit" class="btn btn-primary" aria-label="<?php echo theme_v4_e(theme_v4_t('Suchen', 'Search')); ?>"><?php echo theme_v4_e(theme_v4_t('Suchen', 'Search')); ?></button>
            </form>
            <button class="search-close tn-icon-btn tn-focus-shadow"
                    id="searchClose"
                    type="button"
                    aria-label="<?php echo theme_v4_e(theme_v4_t('Suche schließen', 'Close search')); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" focusable="false" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="content" class="site-content">
