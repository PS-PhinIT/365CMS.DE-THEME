<?php
/**
 * PTC Theme – Registrierung (Legacy-Modus `auth_slug_mode = legacy`, Route GET /register)
 *
 * ThemeManager::render() bindet header.php / footer.php automatisch ein. Das Formular sendet an den Core
 * (POST /register → PublicRouter::handleRegister() → \CMS\Auth::register()); Passwort-Richtlinie, Rate-Limit,
 * CSRF und neutrale Meldungen (keine Hinweise auf bereits vergebene Adressen) liegen dort.
 *
 * Variablen des Routers: $showcase (Login-Showcase, 4.1.0).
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

// Altwerte aus der Sitzung (der Core leitet nach einem Fehler per GET zurück; $_POST ist dann leer).
$oldValues = is_array($_SESSION['auth_form_old']['register'] ?? null) ? $_SESSION['auth_form_old']['register'] : [];
unset($_SESSION['auth_form_old']['register']);
$savedUsername = (string) ($oldValues['username'] ?? '');
$savedEmail    = (string) ($oldValues['email'] ?? '');
$savedTerms    = ($oldValues['terms'] ?? '0') === '1';

// Registrierung aktiv? Pflicht-Checkbox? (Einstellungen der Core-Anmeldeseiten)
$registrationEnabled = true;
$disabledMessage     = 'Die Registrierung ist aktuell deaktiviert.';
$registerCaptcha     = false;
$requireTerms        = true;
try {
    $authPages           = \CMS\Services\CmsAuthPageService::getInstance();
    $authSettings        = $authPages->getSettings();
    $registrationEnabled = $authPages->isRegistrationEnabled($authSettings);
    $disabledMessage     = trim((string) ($authSettings['register_disabled_message'] ?? '')) ?: $disabledMessage;
    $registerCaptcha     = ($authSettings['register_captcha'] ?? '0') === '1' && function_exists('cms_captcha_field') && function_exists('cms_captcha_asset_tags');
    $requireTerms        = (string) ($authSettings['register_require_terms'] ?? '1') === '1';
} catch (\Throwable) {
}

// Passwort-Richtlinie (4.1.0, Einstellungen → Sicherheit) statt fest verdrahteter 12 Zeichen.
$minLength   = 12;
$policyParts = [];
try {
    if (class_exists('\\CMS\\Services\\Security\\PasswordPolicyService')) {
        $policy    = \CMS\Services\Security\PasswordPolicyService::getInstance()->definition();
        $minLength = (int) $policy['min_length'];
        foreach (['require_uppercase' => theme_v4_t('Großbuchstabe', 'uppercase letter'), 'require_lowercase' => theme_v4_t('Kleinbuchstabe', 'lowercase letter'), 'require_digit' => theme_v4_t('Ziffer', 'digit'), 'require_special' => theme_v4_t('Sonderzeichen', 'special character')] as $flag => $label) {
            if (!empty($policy[$flag])) {
                $policyParts[] = $label;
            }
        }
    }
} catch (\Throwable) {
    $policyParts = [theme_v4_t('Groß-/Kleinbuchstaben', 'upper and lower case letters'), theme_v4_t('Ziffer', 'digit'), theme_v4_t('Sonderzeichen', 'special character')];
}
$passwordHint = theme_v4_t('Mindestens', 'At least') . ' ' . $minLength . ' ' . theme_v4_t('Zeichen', 'characters') . ($policyParts !== [] ? ', ' . theme_v4_t('mit', 'with') . ' ' . implode(', ', $policyParts) : '') . '.';

// Rechtstexte nur verlinken, wenn die Seiten veröffentlicht sind.
$privacyUrl = $siteUrl . '/datenschutz';
$termsUrl   = $siteUrl . '/agb';
$hasPrivacy = theme_v4_link_available($privacyUrl);
$hasTerms   = theme_v4_link_available($termsUrl);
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
                <h1 class="ptc-auth-title"><?php echo theme_v4_e(theme_v4_t('Registrieren', 'Sign up')); ?></h1>
                <p><?php echo theme_v4_e(theme_v4_t('Erstelle dein kostenloses Konto', 'Create your free account')); ?></p>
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

            <?php if (!$registrationEnabled): ?>
                <div class="ptc-alert ptc-alert-info" role="status">
                    <?php echo htmlspecialchars($disabledMessage, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php else: ?>
            <!-- Register Form -->
            <form method="POST" action="<?php echo htmlspecialchars($siteUrl . '/register', ENT_QUOTES, 'UTF-8'); ?>">
                <?php theme_csrf_field('register'); ?>

                <div class="ptc-form-group">
                    <label class="ptc-form-label" for="username"><?php echo theme_v4_e(theme_v4_t('Benutzername', 'Username')); ?></label>
                    <input class="ptc-form-control"
                           type="text"
                           id="username"
                           name="username"
                           autocomplete="username"
                           required
                           minlength="3"
                           maxlength="50"
                           pattern="[a-zA-Z0-9_\-]+"
                           aria-describedby="username-hint"
                           value="<?php echo htmlspecialchars($savedUsername, ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="ptc-form-hint" id="username-hint"><?php echo theme_v4_e(theme_v4_t('Nur Buchstaben, Zahlen, - und _ erlaubt.', 'Only letters, numbers, - and _ are allowed.')); ?></span>
                </div>

                <div class="ptc-form-group">
                    <label class="ptc-form-label" for="email"><?php echo theme_v4_e(theme_v4_t('E-Mail-Adresse', 'Email address')); ?></label>
                    <input class="ptc-form-control"
                           type="email"
                           id="email"
                           name="email"
                           autocomplete="email"
                           required
                           value="<?php echo htmlspecialchars($savedEmail, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="ptc-form-group">
                    <label class="ptc-form-label" for="password"><?php echo theme_v4_e(theme_v4_t('Passwort', 'Password')); ?></label>
                    <input class="ptc-form-control"
                           type="password"
                           id="password"
                           name="password"
                           autocomplete="new-password"
                           required
                           minlength="<?php echo (int) $minLength; ?>"
                           aria-describedby="password-hint">
                    <span class="ptc-form-hint" id="password-hint"><?php echo htmlspecialchars($passwordHint, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="ptc-form-group">
                    <label class="ptc-form-label" for="password_confirm"><?php echo theme_v4_e(theme_v4_t('Passwort bestätigen', 'Confirm password')); ?></label>
                    <input class="ptc-form-control"
                           type="password"
                           id="password_confirm"
                           name="password2"
                           autocomplete="new-password"
                           required>
                </div>

                <!-- Datenschutz-Checkbox -->
                <div class="ptc-form-group ptc-form-checkbox">
                    <input type="checkbox" id="privacy" name="terms" value="1"<?php echo $requireTerms ? ' required' : ''; ?><?php echo $savedTerms ? ' checked' : ''; ?>>
                    <label for="privacy">
                        <?php echo theme_v4_e(theme_v4_t('Ich stimme der', 'I agree to the')); ?>
                        <?php if ($hasPrivacy): ?>
                            <a href="<?php echo htmlspecialchars($privacyUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo theme_v4_e(theme_v4_t('Datenschutzerklärung', 'privacy policy')); ?><span class="theme-v4-sr-only"> <?php echo theme_v4_e(theme_v4_t('(öffnet in neuem Fenster)', '(opens in a new window)')); ?></span></a>
                        <?php else: ?>
                            <?php echo theme_v4_e(theme_v4_t('Datenschutzerklärung', 'privacy policy')); ?>
                        <?php endif; ?>
                        <?php echo theme_v4_e(theme_v4_t('zu und akzeptiere die', 'and accept the')); ?>
                        <?php if ($hasTerms): ?>
                            <a href="<?php echo htmlspecialchars($termsUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo theme_v4_e(theme_v4_t('Nutzungsbedingungen', 'terms of use')); ?><span class="theme-v4-sr-only"> <?php echo theme_v4_e(theme_v4_t('(öffnet in neuem Fenster)', '(opens in a new window)')); ?></span></a>.
                        <?php else: ?>
                            <?php echo theme_v4_e(theme_v4_t('Nutzungsbedingungen.', 'terms of use.')); ?>
                        <?php endif; ?>
                    </label>
                </div>

                <?php if ($registerCaptcha) : // Einstellung „register_captcha“; ohne Feld lehnte der Core jede Registrierung ab ?>
                    <?php echo cms_captcha_asset_tags(); ?>
                    <?php echo cms_captcha_field('register', 'pow'); ?>
                <?php endif; ?>

                <button type="submit" class="btn-ptc btn-ptc-accent ptc-auth-submit">
                    <?php echo theme_v4_e(theme_v4_t('Konto erstellen', 'Create account')); ?>
                </button>
            </form>
            <?php endif; ?>

            <!-- Footer Links -->
            <div class="ptc-auth-footer">
                <p><?php echo theme_v4_e(theme_v4_t('Bereits registriert?', 'Already registered?')); ?>
                    <a href="<?php echo htmlspecialchars($siteUrl . '/login', ENT_QUOTES, 'UTF-8'); ?>"><?php echo theme_v4_e(theme_v4_t('Jetzt anmelden', 'Sign in now')); ?></a>
                </p>
                <p>
                    <a href="<?php echo htmlspecialchars($siteUrl . '/', ENT_QUOTES, 'UTF-8'); ?>"><span aria-hidden="true">←</span> <?php echo theme_v4_e(theme_v4_t('Zurück zur Startseite', 'Back to home')); ?></a>
                </p>
            </div>

        </div><!-- /.ptc-auth-card -->

        <?php
        // Login-Showcase (365CMS 4.1.0) für die Registrierung, Stile aus css/cms-v4.css.
        if (isset($showcase) && class_exists('\\CMS\\Services\\CmsAuthPageService')) {
            \CMS\Services\CmsAuthPageService::getInstance()->renderShowcase(is_array($showcase) ? $showcase : null, 'register', 'legacy');
        }
        ?>

    </div>
</section>
