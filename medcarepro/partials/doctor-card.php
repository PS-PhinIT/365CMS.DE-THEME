<?php
/**
 * Partial: Arzt-Karte – MedCare Pro Theme
 *
 * Erwartet $doctor (array|object) mit:
 *   - id, name, title, specialty, specialty_slug, avatar_url,
 *     insurance (array: 'gkv', 'pkv'), rating, review_count,
 *     location, next_appointment, url, verified
 *
 * Verwendung:
 *   <?php $doctor = [...]; include THEME_PATH . 'medcarepro/partials/doctor-card.php'; ?>
 *
 * @package MedCarePro_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$safe = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

if (empty($doctor)) {
    return;
}

$d          = (array) $doctor;
$id         = (int) ($d['id']               ?? 0);
$name       = $safe((string) ($d['name']             ?? $d['display_name'] ?? ''));
$titleAbbr  = $safe((string) ($d['title']            ?? $d['academic_title'] ?? ''));
$specialty  = $safe((string) ($d['specialty']        ?? $d['specialty_name'] ?? ''));
// Teil eines Klassennamens: nur [a-z0-9-] (vorher konnten Leerzeichen weitere Klassen einschleusen, Umlaute blieben stehen).
$specSlug   = theme_v4_slug((string) ($d['specialty_slug'] ?? $d['specialty'] ?? 'general')) ?: 'general';
$avatarUrl  = $safe(mc_media_url($d['avatar_url'] ?? ''));
$location   = $safe((string) ($d['location']         ?? $d['city'] ?? ''));
$rating     = (float) ($d['rating']         ?? 0);
$reviews    = (int) ($d['review_count']   ?? 0);
$nextAppt   = $safe((string) ($d['next_appointment'] ?? ''));
$profileUrl = $safe(mc_safe_url((string) ($d['url'] ?? mc_href('/arzt/' . $id)), mc_href('/arzt/' . $id))); // nur sichere Ziele (Pfad, http/s)
// Terminbuchung nur, wenn /termin als Route oder Seite existiert (sonst 404-Link).
$bookingUrl = theme_v4_link_available(mc_href('/termin')) ? $safe(mc_href('/termin?doctor=' . $id)) : '';
$hasGkv     = !empty($d['insurance']['gkv']) || !empty($d['gkv']);
$hasPkv     = !empty($d['insurance']['pkv']) || !empty($d['pkv']);
$verified   = !empty($d['verified']);
$ratingRnd  = max(0, min(5, (int) round($rating))); // str_repeat() bricht bei negativer Anzahl ab
?>
<article class="mc-card mc-doctor-card" aria-labelledby="doctor-<?php echo $id; ?>">
    <div class="mc-doctor-card__head">
        <?php if ($avatarUrl !== '') : ?>
        <img src="<?php echo $avatarUrl; ?>" alt="<?php echo sprintf(theme_v4_e(theme_v4_t('Profilbild von %s', 'Profile picture of %s')), $name); ?>"
             class="mc-doctor-avatar" width="80" height="80" loading="lazy" decoding="async">
        <?php else : ?>
        <div class="mc-doctor-avatar mc-doctor-avatar--placeholder" aria-hidden="true">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                 focusable="false" aria-hidden="true">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21c0-4.418 3.582-8 8-8s8 3.582 8 8"/>
            </svg>
        </div>
        <?php endif; ?>

        <div class="mc-doctor-card__title-block">
            <h2 class="mc-doctor-name" id="doctor-<?php echo $id; ?>">
                <?php echo $titleAbbr !== '' ? $titleAbbr . ' ' . $name : $name; ?>
                <?php if ($verified) : ?>
                <span class="mc-doctor-verified" title="<?php echo theme_v4_e(theme_v4_t('Verifizierter Arzt', 'Verified doctor')); ?>" aria-label="<?php echo theme_v4_e(theme_v4_t('Verifizierter Arzt', 'Verified doctor')); ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                         focusable="false" aria-hidden="true">
                        <path d="M12 1l3.09 6.26L22 8.27l-5 4.87 1.18 6.88L12 17.27 5.82 20l1.18-6.88L2 8.27l6.91-1.01z"/>
                    </svg>
                </span>
                <?php endif; ?>
            </h2>
            <?php if ($specialty !== '') : ?>
            <p class="mc-doctor-title">
                <span class="mc-specialty-badge mc-specialty-badge--<?php echo $specSlug; ?>"><?php echo $specialty; ?></span>
            </p>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($hasGkv || $hasPkv) : ?>
    <div class="mc-doctor-card__insurance">
        <?php if ($hasGkv) : ?>
        <span class="mc-insurance-badge mc-insurance--gkv"><?php echo theme_v4_e(theme_v4_t('GKV', 'Statutory')); ?></span>
        <?php endif; ?>
        <?php if ($hasPkv) : ?>
        <span class="mc-insurance-badge mc-insurance--pkv"><?php echo theme_v4_e(theme_v4_t('PKV', 'Private')); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($rating > 0) : ?>
    <div class="mc-doctor-rating">
        <span class="mc-doctor-rating__stars" aria-hidden="true">
            <?php echo str_repeat('★', $ratingRnd) . str_repeat('☆', 5 - $ratingRnd); ?>
        </span>
        <span class="mc-doctor-rating__value"><?php echo number_format($rating, 1); ?></span>
        <?php if ($reviews > 0) : ?>
        <span class="mc-doctor-rating__count">(<?php echo $reviews; ?> <?php echo theme_v4_e(theme_v4_t('Bewertungen)', 'reviews)')); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($location !== '') : ?>
    <p class="mc-doctor-location">
        <span class="mc-doctor-location__icon" aria-hidden="true">📍</span>
        <?php echo $location; ?>
    </p>
    <?php endif; ?>

    <?php if ($nextAppt !== '') : ?>
    <p class="mc-doctor-appointment">
        <span class="mc-doctor-appointment__icon" aria-hidden="true">🗓</span>
        <?php echo theme_v4_e(theme_v4_t('Nächster Termin:', 'Next appointment:')); ?> <?php echo $nextAppt; ?>
    </p>
    <?php endif; ?>

    <div class="mc-doctor-card__actions">
        <a href="<?php echo $profileUrl; ?>"
           class="mc-btn mc-btn-outline mc-btn-sm mc-doctor-card__profile-btn"
           aria-label="<?php echo sprintf(theme_v4_e(theme_v4_t('Profil von %s anzeigen', 'Show profile of %s')), $name); ?>">
            <?php echo theme_v4_e(theme_v4_t('Profil', 'Profile')); ?>
        </a>
        <?php if ($bookingUrl !== '') : ?>
        <a href="<?php echo $bookingUrl; ?>"
           class="mc-btn mc-btn-primary mc-btn-sm mc-doctor-card__book-btn"
           aria-label="<?php echo sprintf(theme_v4_e(theme_v4_t('Termin bei %s buchen', 'Book an appointment with %s')), $name); ?>">
            <?php echo theme_v4_e(theme_v4_t('Termin buchen', 'Book an appointment')); ?>
        </a>
        <?php endif; ?>
    </div>
</article>
