<?php
/**
 * Template Name: Service Page
 * Template for individual service pages
 */
get_header();

// Get ACF fields
$hero_title = get_field('service_hero_title') ?: get_the_title();
$hero_subtitle = get_field('service_hero_subtitle');
$hero_button_text = get_field('service_hero_button_text') ?: 'Let\'s Chat';
$hero_button_link = get_field('service_hero_button_link') ?: '/contact';

// Hero image (optional - ACF or static based on slug)
$hero_image = get_field('service_hero_image');
$page_slug = get_post_field('post_name', get_post());
$static_images = [
    'growth-strategy-planning' => 'growth-strategy.png',
    'data-analytics-insights' => 'data-analytics.png',
    'creative-design' => 'creative-design.png',
    'media-campaigns' => 'media-campaigns.png',
];
$static_images_sm = [
    'growth-strategy-planning' => '1_sm.png',
    'data-analytics-insights' => '2_sm.png',
    'creative-design' => '3_sm.png',
    'media-campaigns' => '4_sm.png',
];
$static_apart_images = [
    'growth-strategy-planning' => '1se.png',
    'data-analytics-insights' => '2se.png',
    'creative-design' => '3se.png',
    'media-campaigns' => '4se.png',
];
$static_hero_image = isset($static_images[$page_slug]) ? get_template_directory_uri() . '/assets/images/services/' . $static_images[$page_slug] : '';
$static_hero_image_sm = isset($static_images_sm[$page_slug]) ? get_template_directory_uri() . '/assets/images/services/' . $static_images_sm[$page_slug] : '';

// Stats cards (optional, fallback if no image)
$show_stats = get_field('service_show_stats');
$stats = get_field('service_stats');

// Overview — ACF или контент страницы
$overview_text = get_field('service_overview');
if (empty($overview_text)) {
    $page_content = get_post()->post_content;
    $overview_text = $page_content ? apply_filters('the_content', $page_content) : '';
}

// What we do items
$what_we_do_items = get_field('service_what_we_do');

// What sets us apart
$apart_title = get_field('service_apart_title') ?: 'What sets us apart';
$apart_text = get_field('service_apart_text');
$apart_image = get_field('service_apart_image');
?>

<main class="service-page">
    <!-- Hero Section -->
    <section class="service-hero">
        <div class="service-hero__bg">
            <!-- Grid dots pattern -->
            <div class="service-hero__grid"></div>
        </div>
        
        <div class="container">
            <div class="service-hero__content">
                <div class="service-hero__text">
                    <h1 class="service-hero__title"><?php echo wp_kses_post($hero_title); ?></h1>
                    <?php if ($hero_subtitle): ?>
                        <p class="service-hero__subtitle"><?php echo esc_html($hero_subtitle); ?></p>
                    <?php endif; ?>
                    <div class="service-hero__actions">
                        <a href="<?php echo esc_url($hero_button_link); ?>" class="btn-updated btn-updated--primary service-hero__btn">
                            <span class="btn-updated__dot" aria-hidden="true"></span>
                            <span class="btn-updated__label"><?php echo esc_html($hero_button_text); ?></span>
                        </a>
                        <a href="<?php echo esc_url(home_url('/portfolio/')); ?>" class="btn-updated btn-updated--tertiary-inverse">
                            <span class="btn-updated__label">See our portfolio</span>
                        </a>
                    </div>
                </div>
                
                <?php if ($hero_image): ?>
                <div class="service-hero__image">
                    <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>" width="<?php echo esc_attr($hero_image['width'] ?? ''); ?>" height="<?php echo esc_attr($hero_image['height'] ?? ''); ?>" fetchpriority="high" decoding="async">
                </div>
                <?php elseif ($static_hero_image): ?>
                <div class="service-hero__image">
                    <?php
                    $hero_dims = [
                        'growth-strategy-planning' => [1210, 573],
                        'data-analytics-insights'  => [3648, 2145],
                        'creative-design'          => [1247, 745],
                        'media-campaigns'          => [3540, 1719],
                    ];
                    $hero_w = $hero_dims[$page_slug][0] ?? '';
                    $hero_h = $hero_dims[$page_slug][1] ?? '';
                    ?>
                    <picture>
                        <?php
                        $hero_sm_webp = $static_hero_image_sm && function_exists('neamob_theme_webp_url_if_exists')
                            ? neamob_theme_webp_url_if_exists($static_hero_image_sm)
                            : '';
                        ?>
                        <?php if ($hero_sm_webp): ?>
                        <source media="(max-width: 1199px)" srcset="<?php echo esc_url($hero_sm_webp); ?>" type="image/webp">
                        <?php endif; ?>
                        <?php if ($static_hero_image_sm): ?>
                        <source media="(max-width: 1199px)" srcset="<?php echo esc_url($static_hero_image_sm); ?>">
                        <?php endif; ?>
                        <img src="<?php echo esc_url($static_hero_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"<?php echo $hero_w && $hero_h ? ' width="' . (int) $hero_w . '" height="' . (int) $hero_h . '"' : ''; ?> fetchpriority="high" decoding="async">
                    </picture>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Overview Section -->
    <?php if ($overview_text): ?>
    <section class="service-overview">
        <div class="container">
            <div class="service-overview__layout">
                <div class="service-overview__label">OVERVIEW</div>
                <div class="service-overview__text">
                    <?php echo wp_kses_post($overview_text); ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- What We Do Section -->
    <?php if ($what_we_do_items): ?>
    <section class="service-whatwedo">
        <div class="container">
            <h2 class="service-whatwedo__title">What we do</h2>
            
            <div class="service-whatwedo__list">
                <?php foreach ($what_we_do_items as $index => $item): ?>
                <div class="service-whatwedo__item">
                    <span class="service-whatwedo__number"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></span>
                    <div class="service-whatwedo__content">
                        <h3 class="service-whatwedo__item-title"><?php echo esc_html($item['item_title']); ?></h3>
                        <p class="service-whatwedo__item-text"><?php echo esc_html($item['item_description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- What Sets Us Apart Section -->
    <?php if ($apart_text): ?>
    <section class="service-apart">
        <div class="container">
            <div class="service-apart__layout">
                <div class="service-apart__image">
                    <?php
                    $apart_img_url = '';
                    if (isset($static_apart_images[$page_slug])) {
                        $apart_img_url = get_template_directory_uri() . '/assets/images/services/' . $static_apart_images[$page_slug];
                    } elseif ($apart_image) {
                        $apart_img_url = $apart_image['url'];
                    } else {
                        $apart_img_url = get_template_directory_uri() . '/assets/images/services/apart-image.png';
                    }
                    $apart_img_alt = ($apart_image && !empty($apart_image['alt'])) ? $apart_image['alt'] : $apart_title;
                    ?>
                    <img src="<?php echo esc_url($apart_img_url); ?>" alt="<?php echo esc_attr($apart_img_alt); ?>" width="430" height="380" loading="lazy" decoding="async">
                </div>
                <div class="service-apart__content">
                    <h2 class="service-apart__title"><?php echo esc_html($apart_title); ?></h2>
                    <div class="service-apart__text">
                        <?php echo wp_kses_post($apart_text); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php 
// Contact Form before footer
get_template_part('template-parts/contact-form');

get_footer(); 
?>

