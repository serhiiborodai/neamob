<?php
/**
 * Template Name: Home (Redesign)
 * Admin-only preview copy for homepage redesign.
 * Uses ACF fields for dynamic content.
 *
 * @package Neamob_Theme
 */

get_header();

// Get ACF fields with defaults
$hero_title = get_field('hero_title') ?: 'We make the <em>complex</em> simple';
// Figma: "complex" = Playfair Display Medium Italic — wrap if ACF has plain text
if (is_string($hero_title) && stripos($hero_title, '<em') === false) {
    $hero_title = preg_replace('/\bcomplex\b/i', '<em>$0</em>', $hero_title, 1);
}
// Mockup stacks title as two lines: "We make the" / "complex simple"
if (is_string($hero_title) && strpos($hero_title, '<br') === false && preg_match('/^(.*?)\s+(<em>.*?<\/em>\s*.*)$/s', $hero_title, $hero_title_parts)) {
    $hero_title = '<span class="hero-section__title-line">' . $hero_title_parts[1] . '</span>'
        . '<span class="hero-section__title-line">' . $hero_title_parts[2] . '</span>';
} elseif (is_string($hero_title) && strpos($hero_title, '<br') !== false) {
    $hero_title = preg_replace(
        '/<br\s*\/?>/i',
        '</span><span class="hero-section__title-line">',
        '<span class="hero-section__title-line">' . $hero_title . '</span>'
    );
}
$hero_text = get_field('hero_text') ?: 'Data-driven strategy, measured in outcomes: revenue, qualified leads, cost per lead. Not reports — results.';
$hero_button_text = get_field('hero_button_text') ?: 'Book a Free Audit';
$hero_button_link = get_field('hero_button_link');
$hero_button_url = $hero_button_link ? $hero_button_link['url'] : '#audit-form';
$hero_bg_image = get_field('hero_bg_image');
$hero_stats = get_field('hero_stats');
if (empty($hero_stats) || !is_array($hero_stats)) {
    // Defaults match Figma featured results (first screen)
    $hero_stats = [
        ['stat_value' => '3.4x', 'stat_label' => 'Profit in the first year', 'stat_source' => 'Sensibo · 1st year'],
        ['stat_value' => '+468%', 'stat_label' => 'Monthly qualified leads', 'stat_source' => 'CCFA · Q1–Q2'],
        ['stat_value' => '+181%', 'stat_label' => 'Peak-season ROAS YoY', 'stat_source' => 'Weber · Mar–May'],
        ['stat_value' => '+194%', 'stat_label' => 'Monthly installs', 'stat_source' => 'RecApp · iOS launch'],
    ];
}
$logo_wall_title = get_field('logo_wall_title') ?: 'Growth partners, past and present';
$services_section_title = get_field('services_section_title') ?: 'Our services';
$cta_short_title = get_field('cta_short_title') ?: 'Ready to see your numbers grow?';
$cta_short_text = get_field('cta_short_text') ?: 'Fill out the form and our team will get back to you within 48 hours.';
$faq_cta_text = get_field('faq_cta_text') ?: 'Book a Free Audit';
$faq_cta_link = get_field('faq_cta_link');
$faq_cta_url = ($faq_cta_link && !empty($faq_cta_link['url'])) ? $faq_cta_link['url'] : '#audit-form';
$icon_base = get_template_directory_uri() . '/assets/icons/redesign/';
$hero_bg_default = get_template_directory_uri() . '/assets/images/hp.webp';
$hero_bg_mobile = get_template_directory_uri() . '/assets/images/hp-mobile.webp';
$hero_bg_mobile_fallback = get_template_directory_uri() . '/assets/images/hp-mobile.png';

$value_title = get_field('value_title') ?: 'We focus on what brings value & the bottom line';
$value_text = get_field('value_text') ?: 'We transform raw data into insights with analytics, visualization, and infrastructure to drive smarter decisions and better performance.';
$value_button_text = get_field('value_button_text') ?: 'Book Free Audit';
$value_button_link = get_field('value_button_link');
$value_button_url = $value_button_link ? $value_button_link['url'] : '/contact';
$value_stats_text = get_field('value_stats_text') ?: 'Built a targeting framework and ran keyword analysis for audience insights that resulted in';
$value_stats_number = get_field('value_stats_number') ?: '+358%';
$value_stats_label = get_field('value_stats_label') ?: 'Qualified Leads YoY';
$value_image = get_field('value_image');
$value_tags = get_field('value_tags');
?>

<!-- Hero Section (Redesign) -->
<section class="hero-section hero-section--v2">
    <div class="hero-section__bg">
        <?php $bg_url = $hero_bg_image ?: $hero_bg_default; ?>
        <picture>
            <source media="(max-width: 750px)" srcset="<?php echo esc_url($hero_bg_mobile); ?>" type="image/webp">
            <source media="(max-width: 750px)" srcset="<?php echo esc_url($hero_bg_mobile_fallback); ?>">
            <img src="<?php echo esc_url($bg_url); ?>" alt="" class="hero-section__bg-img" width="750" height="1280" fetchpriority="high" decoding="sync">
        </picture>
    </div>
    <div class="container">
        <div class="hero-section__grid">
            <div class="hero-section__content">
                <h1 class="hero-section__title"><?php echo wp_kses($hero_title, ['em' => [], 'br' => [], 'span' => ['class' => true]]); ?></h1>
                <p class="hero-section__text"><?php echo esc_html($hero_text); ?></p>
                <div class="hero-section__actions">
                    <a href="<?php echo esc_url($hero_button_url); ?>" class="btn-updated btn-updated--primary" data-open-audit-form>
                        <span class="btn-updated__dot" aria-hidden="true"></span>
                        <span class="btn-updated__label"><?php echo esc_html($hero_button_text); ?></span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/portfolio/')); ?>" class="btn-updated btn-updated--tertiary-inverse">
                        <span class="btn-updated__label">See our portfolio</span>
                    </a>
                </div>
            </div>
            <?php if (!empty($hero_stats)): ?>
            <div class="hero-section__stats">
                <?php foreach ($hero_stats as $stat):
                    $value = trim($stat['stat_value'] ?? '');
                    $label = trim($stat['stat_label'] ?? '');
                    $source = trim($stat['stat_source'] ?? '');
                    if ($value === '' && $label === '') {
                        continue;
                    }
                ?>
                <article class="hero-stat-card">
                    <?php if ($value): ?>
                        <div class="hero-stat-card__value"><?php echo esc_html($value); ?></div>
                    <?php endif; ?>
                    <?php if ($label): ?>
                        <div class="hero-stat-card__label"><?php echo esc_html($label); ?></div>
                    <?php endif; ?>
                    <?php if ($source): ?>
                        <div class="hero-stat-card__source"><?php echo esc_html($source); ?></div>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Client Logo Wall -->
<?php
$client_logos = neamob_get_client_logos();
if (!empty($client_logos)):
?>
<section class="logo-wall">
    <div class="container">
        <p class="logo-wall__title"><?php echo esc_html($logo_wall_title); ?></p>
        <div class="logo-wall__grid">
            <?php foreach ($client_logos as $logo_post):
                $logo_img = function_exists('neamob_get_client_logo_image')
                    ? neamob_get_client_logo_image($logo_post, 'light')
                    : null;
                $logo_url = $logo_img['url'] ?? get_the_post_thumbnail_url($logo_post->ID, 'full');
                if (!$logo_url) {
                    continue;
                }
                $link = get_field('client_logo_url', $logo_post->ID);
                if (!$link && function_exists('neamob_client_logo_known_urls')) {
                    $known = neamob_client_logo_known_urls();
                    $link = $known[$logo_post->post_title] ?? '';
                }
                $item_mod = 'logo-wall__item--' . sanitize_title($logo_post->post_title);
            ?>
            <div class="logo-wall__item <?php echo esc_attr($item_mod); ?>">
                <?php
                $logo_alt = $logo_post->post_title;
                if (!empty($logo_img['id'])) {
                    $logo_tag = wp_get_attachment_image(
                        (int) $logo_img['id'],
                        'medium',
                        false,
                        [
                            'alt' => $logo_alt,
                            'loading' => 'lazy',
                            'decoding' => 'async',
                        ]
                    );
                } else {
                    $logo_w = !empty($logo_img['width']) ? (int) $logo_img['width'] : 0;
                    $logo_h = !empty($logo_img['height']) ? (int) $logo_img['height'] : 0;
                    $logo_wh = ($logo_w && $logo_h) ? ' width="' . $logo_w . '" height="' . $logo_h . '"' : '';
                    $logo_tag = '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr($logo_alt) . '" loading="lazy" decoding="async"' . $logo_wh . '>';
                }
                ?>
                <?php if ($link): ?>
                    <a href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo $logo_tag; ?>
                    </a>
                <?php else: ?>
                    <?php echo $logo_tag; ?>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_template_part('template-parts/home-v2/presentation-video'); ?>

<?php get_template_part('template-parts/home-v2/services-section'); ?>

<!-- CTA Short Form (Redesign) — after Services, before BI -->
<?php get_template_part('template-parts/cta-short-form'); ?>

<?php get_template_part('template-parts/home-v2/sections'); ?>

<div class="video-overlay" id="video-overlay" hidden>
    <div class="video-overlay__backdrop" data-close-video-overlay></div>
    <div class="video-overlay__container" role="dialog" aria-modal="true" aria-label="Video">
        <button type="button" class="video-overlay__close" data-close-video-overlay aria-label="Close video">&times;</button>
        <video
            class="video-overlay__player"
            playsinline
            preload="none"
            data-default-src="<?php echo esc_url(get_template_directory_uri() . '/assets/videos/snappper.webm'); ?>"
        ></video>
    </div>
</div>

<!-- Case Study Download Form (overlay) — rendered in wp_footer -->

<!-- Contact Form Section -->
<?php get_template_part('template-parts/contact-form-v2'); ?>

<?php get_footer(); ?>

