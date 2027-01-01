<?php
/**
 * PTC Theme – Kontaktseite (365CMS 4.0.0)
 *
 * Das Formular liefert der Core (Inhalte → Formulare): Prüfung, CSRF, Honeypot, Einwilligung, Speicherung
 * und Mails laufen dort. Diese Vorlage ordnet nur Überschrift, Formular und Kontaktdaten an.
 * header.php öffnet bereits <main id="main-content"> – hier kein eigenes <main>.
 *
 * Variablen des Routers:
 *   $contactForm     – array|null  Formular-Definition
 *   $contactFormHtml – string      fertig gerendertes, escaptes Formular inkl. Meldungen
 *   $isContactPage   – bool        allgemeine Kontaktseite (/contact, /kontakt) statt /contact/<schlüssel>
 *   $title           – string      Seitentitel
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

$ptcLocale       = theme_v4_locale($contentLocale ?? null);
$contactForm     = isset($contactForm) && is_array($contactForm) ? $contactForm : null;
$contactFormHtml = isset($contactFormHtml) ? (string) $contactFormHtml : '';
$isContactPage   = !isset($isContactPage) || (bool) $isContactPage;

$ptcHeading = $isContactPage
    ? theme_v4_t('Kontakt aufnehmen', 'Get in touch', $ptcLocale)
    : trim((string) ($title ?? ($contactForm['title'] ?? theme_v4_t('Kontakt', 'Contact', $ptcLocale))));
$ptcIntro = $isContactPage
    ? theme_v4_t(
        'Fragen zu Stellen, Personalbedarf oder Weiterbildung? Schreiben Sie uns – wir melden uns zeitnah.',
        'Questions about jobs, staffing or training? Write to us and we will get back to you shortly.',
        $ptcLocale
    )
    : '';

// Kontaktdaten: die vorhandenen Footer-Felder des Themes (Customizer → Footer). Fehlende Angaben kommen aus den allgemeinen Einstellungen des Cores.
$ptcContact = theme_v4_contact_details([
    'contact_email'   => ptc_customizer_get('footer', 'footer_email', ''),
    'contact_phone'   => ptc_customizer_get('footer', 'footer_phone', ''),
    'contact_address' => ptc_customizer_get('footer', 'footer_address', ''),
]);
$ptcEmail   = $ptcContact['contact_email'];
$ptcPhone   = $ptcContact['contact_phone'];
$ptcAddress = $ptcContact['contact_address'];
$ptcHours   = $ptcContact['contact_hours'];
$ptcPhoneHref = preg_replace('/[^+0-9]/', '', $ptcPhone) ?? '';
?>

<section class="ptc-page-hero">
    <div class="ptc-container">
        <p class="ptc-hero-overline"><?php echo theme_v4_e(theme_v4_t('Kontakt', 'Contact', $ptcLocale)); ?></p>
        <h1><?php echo theme_v4_e($ptcHeading); ?></h1>
        <?php if ($ptcIntro !== '') : ?>
        <p><?php echo theme_v4_e($ptcIntro); ?></p>
        <?php endif; ?>
    </div>
</section>

<div class="ptc-page-content">
    <div class="ptc-container">
        <div class="theme-v4-contact">
            <div class="theme-v4-contact__main">
                <?php if ($contactFormHtml !== '') : ?>
                    <?php echo $contactFormHtml; // FormRenderer des Cores: vollständig escaped, CSRF + Honeypot ?>
                <?php else : ?>
                <p class="theme-v4-contact__empty"><?php echo theme_v4_e(theme_v4_t('Das Kontaktformular ist derzeit nicht verfügbar.', 'The contact form is currently unavailable.', $ptcLocale)); ?></p>
                <?php endif; ?>
            </div>

            <?php if (implode('', $ptcContact) !== '') : ?>
            <aside class="theme-v4-contact__aside" aria-labelledby="ptc-contact-aside-title">
                <h2 id="ptc-contact-aside-title"><?php echo theme_v4_e(theme_v4_t('So erreichen Sie uns', 'How to reach us', $ptcLocale)); ?></h2>
                <dl>
                    <?php if ($ptcEmail !== '') : ?>
                    <dt><?php echo theme_v4_e(theme_v4_t('E-Mail', 'Email', $ptcLocale)); ?></dt>
                    <dd><a href="mailto:<?php echo theme_v4_e($ptcEmail); ?>"><?php echo theme_v4_e($ptcEmail); ?></a></dd>
                    <?php endif; ?>
                    <?php if ($ptcPhone !== '') : ?>
                    <dt><?php echo theme_v4_e(theme_v4_t('Telefon', 'Phone', $ptcLocale)); ?></dt>
                    <dd><?php if ($ptcPhoneHref !== '') : ?><a href="tel:<?php echo theme_v4_e($ptcPhoneHref); ?>"><?php echo theme_v4_e($ptcPhone); ?></a><?php else : ?><?php echo theme_v4_e($ptcPhone); ?><?php endif; ?></dd>
                    <?php endif; ?>
                    <?php if ($ptcAddress !== '') : ?>
                    <dt><?php echo theme_v4_e(theme_v4_t('Adresse', 'Address', $ptcLocale)); ?></dt>
                    <dd><?php echo nl2br(theme_v4_e($ptcAddress)); ?></dd>
                    <?php endif; ?>
                    <?php if ($ptcHours !== '') : ?>
                    <dt><?php echo theme_v4_e(theme_v4_t('Erreichbarkeit', 'Opening hours', $ptcLocale)); ?></dt>
                    <dd><?php echo nl2br(theme_v4_e($ptcHours)); ?></dd>
                    <?php endif; ?>
                </dl>
            </aside>
            <?php endif; ?>
        </div>
    </div>
</div>
