<?php
/**
 * PTC Theme – Login (Legacy-Modus `auth_slug_mode = legacy`, Route GET /login)
 *
 * ThemeManager::render() bindet header.php / footer.php automatisch ein. Das Formular sendet an den Core
 * (POST /login → PublicRouter::handleLogin() → \CMS\Auth::login()); Rate-Limit, MFA, CSRF und neutrale
 * Fehlermeldungen liegen dort. Die Vorlage zeigt nur Flash-Meldungen und Altwerte aus der Sitzung.
 *
 * Variablen des Routers: $login_redirect (geprüftes Weiterleitungsziel), $showcase (Login-Showcase, 4.1.0).
 *
 * @package PTC_Theme
 */
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_page_intro')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}

$siteUrl   = ptc_site_url();
$siteTitle = ptc_site_title();
$logoUrl   = theme_v4_site_logo(ptc_safe_url((string) ptc_customizer_get('header', 'logo_url', '')));
$error     = theme_get_flash('error');
$success   = theme_get_flash('success');

// Altwerte legt der Core nach einem Fehlversuch in der Sitzung ab (nach dem Redirect ist $_POST leer).
$oldValues = is_array($_SESSION['auth_form_old']['login'] ?? null) ? $_SESSION['auth_form_old']['login'] : [];
unset($_SESSION['auth_form_old']['login']);
$savedUsername = (string) ($oldValues['username'] ?? $oldValues['email'] ?? '');
$redirectTo    = isset($login_redirect) && is_string($login_redirect) ? trim($login_redirect) : '';
// Zusätzlich zur Core-Prüfung: nur interne Pfade (kein `//host`, kein `/\host`, keine Steuerzeichen).
$redirectTo    = str_starts_with($redirectTo, '/') && !str_starts_with($redirectTo, '//') && !str_contains($redirectTo, '\\')
    && preg_match('/[\x00-\x1F\x7F]/', $redirectTo) !== 1 ? $redirectTo : '';
$forgotUrl     = $siteUrl . '/forgot-password';
?>

<section class="ptc-auth-section">
    <div class="ptc-auth-wrap">

        <!-- Auth Card -->
        <div class="ptc-auth-card">

            <!-- Logo -->
            <div class="ptc-auth-logo">
                <?php if ($logoUrl !== ''): ?>
                    <?php echo theme_v4_img($logoUrl, html_entity_decode($siteTitle, ENT_QUOTES, 'UTF-8'), ['class' => 'ptc-auth-logo-img', 'lcp' => true]); ?>
                <?php else: ?>
                    <svg width="52" height="52" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                        <circle cx="18" cy="18" r="18" fill="var(--color-primary)"/>
                        <path d="M10 12h5v3h-5zM10 17h5v3h-5zM10 22h5v3h-5zM17 12h9v3h-9zM17 17h7v3h-7zM17 22h5v3h-5z" fill="var(--color-accent)"/>
                    </svg>
                <?php endif; ?>
                <h1 class="ptc-auth-title"><?php echo theme_v4_e(theme_v4_t('Anmelden', 'Sign in')); ?></h1>
                <p><?php echo theme_v4_e(theme_v4_t('Melde dich mit deinem Konto an', 'Sign in with your account')); ?></p>
            </div>

            <!-- Flash Messages (Texte des Cores, neutral formuliert) -->
            <?php if (trim($error) !== ''): ?>
                <div class="ptc-alert ptc-alert-error" role="alert">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if (trim($success) !== ''): ?>
                <div class="ptc-alert ptc-alert-success" role="status">
                    <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="<?php echo htmlspecialchars($siteUrl . '/login', ENT_QUOTES, 'UTF-8'); ?>">
                <?php theme_csrf_field('login'); ?>
                <?php if ($redirectTo !== ''): ?>
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirectTo, ENT_QUOTES, 'UTF-8'); ?>">
                <?php endif; ?>

                <div class="ptc-form-group">
                    <label class="ptc-form-label" for="username"><?php echo theme_v4_e(theme_v4_t('Benutzername oder E-Mail', 'Username or email')); ?></label>
                    <input class="ptc-form-control"
                           type="text"
                           id="username"
                           name="username"
                           autocomplete="username"
                           required
                           value="<?php echo htmlspecialchars($savedUsername, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="ptc-form-group">
                    <label class="ptc-form-label" for="password"><?php echo theme_v4_e(theme_v4_t('Passwort', 'Password')); ?></label>
                    <input class="ptc-form-control"
                           type="password"
                           id="password"
                           name="password"
                           autocomplete="current-password"
                           required>
                </div>

                <div class="ptc-form-group ptc-form-checkbox">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember"><?php echo theme_v4_e(theme_v4_t('Angemeldet bleiben', 'Keep me signed in')); ?></label>
                </div>

                <button type="submit" class="btn-ptc btn-ptc-accent ptc-auth-submit">
                    <?php echo theme_v4_e(theme_v4_t('Anmelden', 'Sign in')); ?>
                </button>
            </form>

            <!-- Footer Links -->
            <div class="ptc-auth-footer">
                <p><a href="<?php echo htmlspecialchars($forgotUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo theme_v4_e(theme_v4_t('Passwort vergessen?', 'Forgot password?')); ?></a></p>
                <?php if (theme_v4_registration_enabled()) : ?>
                <p><?php echo theme_v4_e(theme_v4_t('Noch kein Konto?', 'No account yet?')); ?>
                    <a href="<?php echo htmlspecialchars($siteUrl . '/register', ENT_QUOTES, 'UTF-8'); ?>"><?php echo theme_v4_e(theme_v4_t('Jetzt registrieren', 'Sign up now')); ?></a>
                </p>
                <?php endif; ?>
                <p>
                    <a href="<?php echo htmlspecialchars($siteUrl . '/', ENT_QUOTES, 'UTF-8'); ?>"><span aria-hidden="true">←</span> <?php echo theme_v4_e(theme_v4_t('Zurück zur Startseite', 'Back to home')); ?></a>
                </p>
            </div>

        </div><!-- /.ptc-auth-card -->

        <?php
        // Login-Showcase (365CMS 4.1.0): dieselben Inhalte wie auf der Core-Loginseite, Stile aus css/cms-v4.css.
        if (isset($showcase) && class_exists('\\CMS\\Services\\CmsAuthPageService')) {
            \CMS\Services\CmsAuthPageService::getInstance()->renderShowcase(is_array($showcase) ? $showcase : null, 'login', 'legacy');
        }
        ?>

    </div>
</section>
