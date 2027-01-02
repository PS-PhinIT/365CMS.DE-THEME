<?php
/**
 * Einzelner Blog-Beitrag – MedCare Pro Theme
 *
 * Erwartet: $post (object|null)
 *
 * @package MedCarePro_Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_v4_content')) { // Update noch nicht vollständig übertragen
    headers_sent() || http_response_code(503);
    exit('Die Website wird gerade aktualisiert.');
}


$safe    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$blogUrl    = $safe(theme_v4_localized_url('/blog'));
$homeUrl    = $safe(theme_route_url('home'));
$doctorsUrl = theme_v4_link_available(theme_route_url('doctors')) ? $safe(theme_route_url('doctors')) : ''; // nur, wenn /aerzte existiert

// Der Core übergibt den Beitrag als Objekt ($post); 'content' ist bereits gerendertes, sanitiertes HTML.
$post = isset($post) && is_array($post) ? (object) $post : ($post ?? null);
?>
<main id="main" class="mc-main mc-blog-single" role="main">
    <div class="mc-container mc-blog-single__container">

        <?php if (!empty($post)) :
            $title    = $safe((string) ($post->title ?? ''));
            $content  = (string) ($post->content ?? '');
            $rawDate  = (string) ($post->published_at ?? $post->created_at ?? '');
            $date     = mc_format_date($rawDate);
            $dateIso  = mc_format_date($rawDate, 'Y-m-d');
            $author   = $safe((string) ($post->author_name ?? ''));
            $category = $safe((string) ($post->category_name ?? ''));
            $imgUrl   = mc_media_url($post->thumbnail_url ?? $post->featured_image ?? '');
            // Angaben nach „Beiträge“ im Theme-Editor
            $date     = theme_v4_flag('posts', 'show_date', true) ? $date : '';
            $author   = theme_v4_flag('posts', 'show_author', true) ? $author : '';
            $category = theme_v4_flag('posts', 'show_terms', true) ? $category : '';
            $imgUrl   = theme_v4_flag('posts', 'show_image', true) ? $imgUrl : '';
            $showPriv = filter_var(mc_get_setting('dsgvo_medical', 'show_privacy_on_forms', true), FILTER_VALIDATE_BOOLEAN);
            $privacyNote = $showPriv
                ? (string) mc_get_setting('dsgvo_medical', 'privacy_form_text', '')
                : '';
        ?>

        <nav class="mc-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo $homeUrl; ?>"><?php echo theme_v4_e(theme_v4_t('Startseite', 'Home')); ?></a>
            <span class="mc-breadcrumb__sep" aria-hidden="true">›</span>
            <a href="<?php echo $blogUrl; ?>"><?php echo theme_v4_e(theme_v4_t('Gesundheitsratgeber', 'Health guide')); ?></a>
            <span class="mc-breadcrumb__sep" aria-hidden="true">›</span>
            <span aria-current="page"><?php echo $title; ?></span>
        </nav>

        <article class="mc-blog-single__article" aria-labelledby="post-title">
            <header class="mc-blog-single__header">
                <?php if ($category !== '') : ?>
                <span class="mc-specialty-badge mc-blog-single__category"><?php echo $category; ?></span>
                <?php endif; ?>

                <?php echo theme_v4_sponsored($post, 'single'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
                <h1 id="post-title" class="mc-blog-single__title"><?php echo $title; ?></h1>

                <div class="mc-blog-single__meta">
                    <?php if ($author !== '') : ?>
                    <span class="mc-blog-single__author"><?php echo $author; ?></span>
                    <?php endif; ?>
                    <?php if ($date !== '') : ?>
                    <time class="mc-blog-single__date" datetime="<?php echo $safe($dateIso); ?>"><?php echo $safe($date); ?></time>
                    <?php endif; ?>
                    <span class="mc-blog-single__back">
                        <a href="<?php echo $blogUrl; ?>"><?php echo theme_v4_e(theme_v4_t('← Zurück zum Ratgeber', '← Back to the guide')); ?></a>
                    </span>
                </div>
            </header>

            <?php if ($imgUrl !== '') : ?>
            <?php echo theme_v4_img($imgUrl, '', ['class' => 'mc-blog-single__hero-img', 'lcp' => true, 'item' => $post]); // LCP-Bild: fetchpriority, width/height, Fokus-Punkt ?>
            <?php endif; ?>

            <?php echo theme_v4_sponsored($post, 'notice'); // Kennzeichnung bezahlter Beiträge, maskiert ?>
            <?php if ($content !== '' || theme_v4_locked_notice((array) $post) !== '') : ?>
            <div class="mc-card mc-blog-single__content prose" data-photoswipe>
                <?php echo theme_v4_content($post, $content); // vom Core gerendertes, sanitiertes HTML – unverändert ?>
            </div>
            <?php endif; ?>

            <?php theme_v4_box('terms'); // Reihenfolge: Theme-Editor, Beiträge ?>
            <?php echo theme_v4_flag('posts', 'show_terms', true) ? theme_v4_post_terms($post) : ''; // Kategorie und Schlagwörter, maskiert ?>
            <?php theme_v4_box('disclaimer'); ?>
            <div class="mc-medical-disclaimer" role="note">
                <strong class="mc-medical-disclaimer__tag">
                    <span aria-hidden="true">⚕</span> <?php echo theme_v4_e(theme_v4_copy('post_disclaimer_heading', 'Medizinischer Hinweis', 'Medical note')); ?>
                </strong>
                <p>
                    <?php echo theme_v4_e(theme_v4_copy('post_disclaimer_text', 'Dieser Artikel dient ausschließlich der allgemeinen Information. Er ersetzt keine professionelle ärztliche Beratung. Bei gesundheitlichen Beschwerden wenden Sie sich bitte an einen Arzt.', 'This article is for general information only. It does not replace professional medical advice. If you have health problems, please consult a doctor.')); ?>
                </p>
            </div>

            <?php if ($privacyNote !== '') : ?>
            <p class="mc-dsgvo-note mc-blog-single__privacy"><?php echo $safe($privacyNote); ?></p>
            <?php endif; ?>
            <?php theme_v4_box('share'); ?>
            <?php echo theme_v4_share($post); // maskiert ?>
            <?php theme_v4_box('related'); ?>
            <?php echo theme_v4_related($post); // maskiert ?>
            <?php theme_v4_box('comments'); ?>
            <?php echo theme_v4_comments($post, theme_v4_flag('article', 'show_comments')); // Kommentare, maskiert ?>
            <?php theme_v4_box(null); ?>
        </article>

        <nav class="mc-blog-single__nav" aria-label="<?php echo theme_v4_e(theme_v4_t('Beitragsnavigation', 'Post navigation')); ?>">
            <a href="<?php echo $blogUrl; ?>" class="mc-btn mc-btn-outline"><?php echo theme_v4_e(theme_v4_t('← Alle Beiträge', '← All posts')); ?></a>
            <?php if ($doctorsUrl !== '') : ?><a href="<?php echo $doctorsUrl; ?>" class="mc-btn mc-btn-primary"><?php echo theme_v4_e(theme_v4_t('Passenden Arzt finden', 'Find the right doctor')); ?></a><?php endif; ?>
        </nav>

        <?php else : ?>
        <div class="mc-card mc-empty-state">
            <div class="mc-empty-state__icon" aria-hidden="true">🔍</div>
            <h1 class="mc-empty-state__title"><?php echo theme_v4_e(theme_v4_t('Beitrag nicht gefunden', 'Post not found')); ?></h1>
            <p class="mc-empty-state__text"><?php echo theme_v4_e(theme_v4_t('Dieser Beitrag existiert leider nicht mehr.', 'Unfortunately, this post no longer exists.')); ?></p>
            <a href="<?php echo $blogUrl; ?>" class="mc-btn mc-btn-primary mc-empty-state__action"><?php echo theme_v4_e(theme_v4_t('Zurück zum Ratgeber', 'Back to the guide')); ?></a>
        </div>
        <?php endif; ?>

    </div>
</main>
