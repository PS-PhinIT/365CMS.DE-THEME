<?php
/**
 * Registrierung – MedCare Pro Theme
 *
 * Unterstützt Patienten- und Arzt-Registrierung via GET-Parameter ?type=doctor (nur Darstellung).
 *
 * Legacy-Modus (`auth_slug_mode = legacy`, PublicRouter::redirectLegacyRegister()): Der Core übergibt
 * `$showcase`. Das Formular postet an den Core (PublicRouter::handleRegister(), CSRF-Aktion `register`,
 * Rate-Limit, Passwort-Richtlinie), der ausschließlich über `\CMS\Auth::instance()->register()` anlegt und
 * neutrale Meldungen als Session-Flash zurückgibt – ohne Hinweis, ob eine E-Mail-Adresse bereits existiert.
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

if (theme_is_logged_in()) {
    header('Location: ' . theme_route_url('member'));
    exit;
}

$isDoctor       = ($_GET['type'] ?? '') === 'doctor'; // nur Darstellung; die Rolle vergibt der Core
$safe           = static fn(mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$registrationOn = mc_registration_enabled();
$disabledMessage = theme_v4_t('Die Registrierung ist derzeit deaktiviert.', 'Registration is currently disabled.');
$registerCaptcha     = false;
try {
    // Eigener Hinweistext aus „Benutzer → Einstellungen“, wie auf der Core-Seite.
    $authSettings    = \CMS\Services\CmsAuthPageService::getInstance()->getSettings();
    $disabledMessage = trim((string) ($authSettings['register_disabled_message'] ?? '')) ?: $disabledMessage;
    $registerCaptcha     = ($authSettings['register_captcha'] ?? '0') === '1' && function_exists('cms_captcha_field') && function_exists('cms_captcha_asset_tags');
} catch (\Throwable) {
}

// POST /login bzw. /register verarbeitet der Core (PublicRouter::handleLogin/handleRegister,
// CSRF-Aktion 'login'/'register'); Meldungen kommen als Session-Flash zurück.
$error   = isset($_SESSION['error']) && is_string($_SESSION['error']) ? $_SESSION['error'] : null;
$success = isset($_SESSION['success']) && is_string($_SESSION['success']) ? $_SESSION['success'] : null;
unset($_SESSION['error'], $_SESSION['success']);

// Eingaben des letzten Versuchs (der Core legt sie in auth_form_old ab) – nie Passwörter.
$oldInput = is_array($_SESSION['auth_form_old']['register'] ?? null) ? $_SESSION['auth_form_old']['register'] : [];
unset($_SESSION['auth_form_old']['register']);
$postedEmail    = mb_substr(trim((string) ($oldInput['email'] ?? '')), 0, 254);
$postedUsername = mb_substr(trim((string) ($oldInput['username'] ?? '')), 0, 80);
$postedTerms    = ($oldInput['terms'] ?? '0') === '1';

// Passwort-Richtlinie des Cores (4.1.0, Einstellungen → Sicherheit; Standard 12 Zeichen) statt fest 8 Zeichen:
// Mit `minlength="8"` und dem Hinweis „Mindestens 8 Zeichen“ lehnte der Core gültig wirkende Eingaben ab.
$mcMinLength   = 12;
$mcPolicyParts = [];
try {
    if (class_exists('\\CMS\\Services\\Security\\PasswordPolicyService')) {
        $mcPolicy    = \CMS\Services\Security\PasswordPolicyService::getInstance()->definition();
        $mcMinLength = max(1, (int) ($mcPolicy['min_length'] ?? 12));
        foreach (['require_uppercase' => theme_v4_t('Großbuchstabe', 'uppercase letter'), 'require_lowercase' => theme_v4_t('Kleinbuchstabe', 'lowercase letter'), 'require_digit' => theme_v4_t('Ziffer', 'digit'), 'require_special' => theme_v4_t('Sonderzeichen', 'special character')] as $mcFlag => $mcLabel) {
            if (!empty($mcPolicy[$mcFlag])) {
                $mcPolicyParts[] = $mcLabel;
            }
        }
    }
} catch (\Throwable) {
}
$mcPasswordHint = theme_v4_t('Mindestens', 'At least') . ' ' . $mcMinLength . ' ' . theme_v4_t('Zeichen', 'characters') . ($mcPolicyParts !== [] ? ', ' . theme_v4_t('mit', 'with') . ' ' . implode(', ', $mcPolicyParts) : '') . '.';

try {
    $csrfToken = \CMS\Security::instance()->generateToken('register');
} catch (\Throwable) {
    $csrfToken = '';
}

$privText   = (string) mc_get_setting('dsgvo_medical', 'privacy_form_text', theme_v4_t('Ihre Daten werden gemäß DSGVO und § 203 StGB vertraulich behandelt.', 'Your data is treated confidentially under the GDPR and section 203 of the German Criminal Code.'));
$loginUrl   = $safe(theme_route_url('login'));
$registerAction = $safe(mc_href('/register'));
$privacyUrl = theme_v4_link_available(theme_route_url('privacy')) ? $safe(theme_route_url('privacy')) : ''; // nur veröffentlichte Seite

?>
<main id="main" class="mc-main mc-auth-page">
    <div class="mc-container">
        <div class="mc-form-card mc-auth-card mc-auth-card--wide">

            <div class="mc-auth-card__head">
                <span class="mc-auth-card__icon" aria-hidden="true">
                    <?php if ($isDoctor) : ?>
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                             focusable="false" aria-hidden="true">
                            <circle cx="12" cy="7" r="3"/>
                            <path d="M5 21c0-3.866 3.134-7 7-7s7 3.134 7 7"/>
                            <path d="M16 14h2v3h-2zM16 17h2v3a1 1 0 0 1-1 1 1 1 0 0 1-1-1z"/>
                        </svg>
                    <?php else : ?>
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                             focusable="false" aria-hidden="true">
                            <path d="M10 4h4v4h4v4h-4v4h-4v-4H6V8h4z"/>
                            <path d="M4 21V12a8 8 0 0 1 16 0v9"/>
                        </svg>
                    <?php endif; ?>
                </span>
                <h1 class="mc-auth-card__title">
                    <?php echo $isDoctor ? 'Als Arzt registrieren' : theme_v4_t('Konto erstellen', 'Create account'); ?>
                </h1>
                <p class="mc-auth-card__lead">
                    <?php echo $isDoctor
                        ? theme_v4_t('Erstellen Sie Ihr Arztprofil und erreichen Sie neue Patienten.', 'Create your doctor profile and reach new patients.')
                        : theme_v4_t('Kostenlos anmelden und Ärzte finden.', 'Sign up for free and find doctors.'); ?>
                </p>
            </div>

            <?php // Umschalter sind Links (Seitenwechsel), daher aria-current statt Tab-Rollen. ?>
            <nav class="mc-auth-toggle" aria-label="<?php echo theme_v4_e(theme_v4_t('Registrierungs-Typ', 'Type of account')); ?>">
                <a href="?type=patient"
                   class="mc-auth-toggle__btn<?php echo !$isDoctor ? ' is-active' : ''; ?>"
                   <?php echo !$isDoctor ? 'aria-current="page"' : ''; ?>>
                    Patient
                </a>
                <a href="?type=doctor"
                   class="mc-auth-toggle__btn<?php echo $isDoctor ? ' is-active' : ''; ?>"
                   <?php echo $isDoctor ? 'aria-current="page"' : ''; ?>>
                    <?php echo theme_v4_e(theme_v4_t('Arzt / Therapeut', 'Doctor / therapist')); ?>
                </a>
            </nav>

            <?php if (!empty($error)) : ?>
            <div class="mc-alert mc-alert-error" role="alert"><?php echo $safe($error); ?></div>
            <?php endif; ?>
            <?php if (!empty($success)) : ?>
            <div class="mc-alert mc-alert-success" role="status">
                <?php echo $safe($success); ?><br>
                <a href="<?php echo $loginUrl; ?>" class="mc-alert-link"><?php echo theme_v4_e(theme_v4_t('Jetzt anmelden →', 'Sign in now →')); ?></a>
            </div>
            <?php endif; ?>

            <?php if (empty($success) && !$registrationOn) : ?>
            <div class="mc-alert mc-alert-error" role="status"><?php echo $safe($disabledMessage); ?></div>
            <?php endif; ?>

            <?php if (empty($success) && $registrationOn) : ?>
            <form method="POST" action="<?php echo $registerAction; ?>" novalidate class="mc-auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo $safe($csrfToken); ?>">

                <div class="mc-honeypot" aria-hidden="true">
                    <label for="honeypot_field"><?php echo theme_v4_e(theme_v4_t('Dieses Feld leer lassen', 'Leave this field empty')); ?></label>
                    <input id="honeypot_field" type="text" name="honeypot_field" tabindex="-1" autocomplete="off">
                </div>

                <div class="mc-form-group">
                    <label for="reg-email" class="mc-label">
                        <?php echo theme_v4_e(theme_v4_t('E-Mail-Adresse', 'Email address')); ?> <span class="mc-required" aria-hidden="true">*</span>
                    </label>
                    <input id="reg-email"
                           type="email"
                           name="email"
                           class="mc-input"
                           value="<?php echo $safe($postedEmail); ?>"
                           autocomplete="email"
                           required
                           aria-required="true"
                           placeholder="<?php echo theme_v4_e(theme_v4_t('ihre@email.de', 'you@example.com')); ?>">
                </div>

                <div class="mc-form-group">
                    <label for="reg-username" class="mc-label">
                        <?php echo $isDoctor ? 'Name / Praxisname' : 'Benutzername'; ?>
                        <span class="mc-required" aria-hidden="true">*</span>
                    </label>
                    <input id="reg-username"
                           type="text"
                           name="username"
                           class="mc-input"
                           value="<?php echo $safe($postedUsername); ?>"
                           autocomplete="username"
                           autocapitalize="none"
                           spellcheck="false"
                           required
                           aria-required="true"
                           aria-describedby="reg-username-hint"
                           placeholder="<?php echo $isDoctor ? 'praxis_mustermann' : 'max_mustermann'; ?>"
                           minlength="3"
                           maxlength="50">
                    <p class="mc-form-hint" id="reg-username-hint"><?php echo theme_v4_e(theme_v4_t('3–50 Zeichen: Buchstaben, Zahlen und Unterstrich. Den Praxisnamen ergänzen Sie später im Profil.', '3–50 characters: letters, numbers and underscore. You can add the practice name to your profile later.')); ?></p>
                </div>

                <div class="mc-form-group">
                    <label for="reg-password" class="mc-label">
                        <?php echo theme_v4_e(theme_v4_t('Passwort', 'Password')); ?> <span class="mc-required" aria-hidden="true">*</span>
                    </label>
                    <input id="reg-password"
                           type="password"
                           name="password"
                           class="mc-input"
                           autocomplete="new-password"
                           required
                           aria-required="true"
                           aria-describedby="reg-password-hint"
                           minlength="<?php echo (int) $mcMinLength; ?>">
                    <p class="mc-form-hint" id="reg-password-hint"><?php echo $safe($mcPasswordHint); ?></p>
                </div>

                <div class="mc-form-group">
                    <label for="reg-password-confirm" class="mc-label">
                        <?php echo theme_v4_e(theme_v4_t('Passwort bestätigen', 'Confirm password')); ?> <span class="mc-required" aria-hidden="true">*</span>
                    </label>
                    <input id="reg-password-confirm"
                           type="password"
                           name="password2"
                           class="mc-input"
                           autocomplete="new-password"
                           required
                           aria-required="true"
                           placeholder="<?php echo theme_v4_e(theme_v4_t('Passwort wiederholen', 'Repeat password')); ?>">
                </div>

                <div class="mc-form-group mc-form-check">
                    <input id="reg-privacy"
                           type="checkbox"
                           name="terms"
                           value="1"
                           required
                           aria-required="true"
                           class="mc-checkbox"<?php echo $postedTerms ? ' checked' : ''; ?>>
                    <label for="reg-privacy" class="mc-checkbox-label">
                        <?php echo theme_v4_e(theme_v4_t('Ich habe die', 'I have read the')); ?>
                        <?php if ($privacyUrl !== '') : ?>
                        <a href="<?php echo $privacyUrl; ?>" target="_blank" rel="noopener noreferrer"><?php echo theme_v4_e(theme_v4_t('Datenschutzerklärung', 'privacy policy')); ?></a>
                        <?php else : ?>
                        <?php echo theme_v4_e(theme_v4_t('Datenschutzerklärung', 'privacy policy')); ?>
                        <?php endif; ?>
                        <?php echo theme_v4_e(theme_v4_t('gelesen und stimme der Verarbeitung meiner Daten zu.', 'and agree to the processing of my data.')); ?>
                        <span class="mc-required" aria-hidden="true">*</span>
                    </label>
                </div>

                <?php if ($registerCaptcha) : // Einstellung „register_captcha“; ohne Feld lehnte der Core jede Registrierung ab ?>
                    <?php echo cms_captcha_asset_tags(); ?>
                    <?php echo cms_captcha_field('register', 'pow'); ?>
                <?php endif; ?>

                <button type="submit" class="mc-btn mc-btn-primary mc-btn-block">
                    <?php echo $isDoctor ? 'Arztprofil erstellen' : theme_v4_t('Konto erstellen', 'Create account'); ?>
                </button>
            </form>
            <?php endif; ?>

            <hr class="mc-form-divider">
            <div class="mc-form-links mc-form-links--single">
                <a href="<?php echo $loginUrl; ?>"><?php echo theme_v4_e(theme_v4_t('Bereits registriert? Anmelden', 'Already registered? Sign in')); ?></a>
            </div>
            <p class="mc-dsgvo-note">
                <span aria-hidden="true">🔒</span> <?php echo $safe($privText); ?>
            </p>
        </div>

        <?php
        // Login-Showcase (365CMS 4.1.0) für die Registrierung, Stile aus css/cms-v4.css.
        if (isset($showcase) && class_exists('\\CMS\\Services\\CmsAuthPageService')) {
            \CMS\Services\CmsAuthPageService::getInstance()->renderShowcase(is_array($showcase) ? $showcase : null, 'register', 'legacy');
        }
        ?>
    </div>
</main>
