<?php
/**
 * Neamob Theme Functions
 *
 * @package Neamob_Theme
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Include ACF fields registration
require_once get_template_directory() . '/inc/acf-fields.php';
require_once get_template_directory() . '/inc/gallery-metabox.php';
require_once get_template_directory() . '/inc/portfolio-gallery-cms.php';
require_once get_template_directory() . '/inc/faq-metabox.php';
require_once get_template_directory() . '/inc/google-sheets.php';
require_once get_template_directory() . '/inc/redesign-preview.php';
require_once get_template_directory() . '/inc/seo-sitemap.php';
require_once get_template_directory() . '/inc/seo-services-schema.php';
require_once get_template_directory() . '/inc/bi-dashboard-content.php';
require_once get_template_directory() . '/inc/bi-dashboard-cms.php';
require_once get_template_directory() . '/inc/bi-dashboard-seo.php';
require_once get_template_directory() . '/inc/redesign-live.php';
require_once get_template_directory() . '/inc/client-logos.php';
require_once get_template_directory() . '/inc/comparison-table.php';
require_once get_template_directory() . '/inc/acq.php';

/**
 * Fix relative URLs in wp-admin by setting <base> to admin_url().
 */
function neamob_admin_base_tag() {
    echo '<base href="' . esc_url(admin_url()) . '">' . "\n";
}
add_action('admin_head', 'neamob_admin_base_tag', 1);

/**
 * Homepage-only case shells (Sensibo/CCFA cards) have show_on_homepage but no case body.
 * Full cases (e.g. Ilouz) may also be on the homepage — those must stay public everywhere.
 */
function neamob_case_study_is_homepage_only_shell(int $post_id): bool
{
    if (!function_exists('get_field') || !get_field('show_on_homepage', $post_id)) {
        return false;
    }

    if (get_field('case_challenge', $post_id) || get_field('case_solution', $post_id) || get_field('case_results', $post_id)) {
        return false;
    }

    $post = get_post($post_id);
    if ($post && trim((string) $post->post_content) !== '') {
        return false;
    }

    return true;
}

/**
 * Ordered list of case studies as on the Case Studies archive (date DESC, no homepage shells).
 *
 * @return int[] Post IDs newest-first.
 */
function neamob_get_case_study_nav_ids(): array
{
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }

    $query = new WP_Query([
        'post_type' => 'case_study',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
        'fields' => 'ids',
        'no_found_rows' => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
    ]);

    $ids = [];
    foreach ($query->posts as $post_id) {
        $post_id = (int) $post_id;
        if (!neamob_case_study_is_homepage_only_shell($post_id)) {
            $ids[] = $post_id;
        }
    }

    return $ids;
}

/**
 * Previous / next case study matching archive order, with loop.
 * Previous = earlier in list (or last when at first). Next = later in list (or first when at last).
 *
 * @return array{prev: ?WP_Post, next: ?WP_Post}
 */
function neamob_get_case_study_adjacent(int $post_id): array
{
    $ids = neamob_get_case_study_nav_ids();
    $count = count($ids);
    $empty = ['prev' => null, 'next' => null];

    if ($count === 0) {
        return $empty;
    }

    $index = array_search($post_id, $ids, true);
    if ($index === false) {
        return $empty;
    }

    if ($count === 1) {
        return $empty;
    }

    $prev_id = $ids[($index - 1 + $count) % $count];
    $next_id = $ids[($index + 1) % $count];

    return [
        'prev' => get_post($prev_id),
        'next' => get_post($next_id),
    ];
}

/**
 * Return 404 for homepage-only case shells (no individual page).
 * Full case studies that also appear on the homepage stay accessible.
 */
function neamob_block_homepage_case_studies() {
    if (!is_singular('case_study')) {
        return;
    }

    if (!neamob_case_study_is_homepage_only_shell(get_queried_object_id())) {
        return;
    }

    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
    $template = get_404_template();
    if ($template) {
        include $template;
    } else {
        get_header();
        echo '<main style="padding:80px 20px;text-align:center;"><h1>404 — Page not found</h1></main>';
        get_footer();
    }
    exit;
}
add_action('template_redirect', 'neamob_block_homepage_case_studies');

/**
 * Theme Setup
 */
function neamob_theme_setup()
{
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');

    // Add custom image sizes
    add_image_size('slider-image', 1200, 600, true);
    add_image_size('card-image', 600, 400, true);
    // Logo wall / portfolio marquee: ~36–44px CSS height, 3x retina.
    add_image_size('client-logo', 160, 160, false);

    // Register navigation menus
    register_nav_menus([
        'primary' => __('Primary Menu', 'neamob-theme'),
        'footer' => __('Footer Menu', 'neamob-theme'),
    ]);

    // Add support for HTML5 markup
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Add support for custom logo
    add_theme_support('custom-logo', [
        'height' => 80,
        'width' => 200,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    // Add support for wide alignment in Gutenberg
    add_theme_support('align-wide');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'neamob_theme_setup');

/**
 * Swiper is only used on home, about, and portfolio carousels.
 */
function neamob_needs_swiper()
{
    if (is_front_page()) {
        return true;
    }
    if (is_page(['about-us', 'portfolio'])) {
        return true;
    }
    if (is_page_template([
        'front-page.php',
        'front-page-v2.php',
        'page-about.php',
        'page-portfolio.php',
        'page-portfolio-v2.php',
    ])) {
        return true;
    }
    return false;
}

/**
 * Enqueue scripts and styles
 */
function neamob_enqueue_scripts()
{
    $theme_version = wp_get_theme()->get('Version');

    // Header v2 (global) + redesign surfaces: self-hosted Poppins + Playfair.
    // Classic page body still uses Google DM Sans / Raleway for non-redesign content.
    $header_v2 = function_exists('neamob_use_header_v2') && neamob_use_header_v2();
    $is_redesign = (function_exists('neamob_is_redesign_active') && neamob_is_redesign_active())
        || (function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview());
    $needs_redesign_fonts = $header_v2 || $is_redesign;
    if ($needs_redesign_fonts) {
        $fonts_css = get_template_directory() . '/assets/fonts/redesign-fonts.css';
        wp_enqueue_style(
            'neamob-redesign-fonts',
            get_template_directory_uri() . '/assets/fonts/redesign-fonts.css',
            [],
            file_exists($fonts_css) ? (string) filemtime($fonts_css) : $theme_version
        );
        $google_fonts = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Raleway:wght@400;500;600;700;800&display=swap';
    } else {
        $google_fonts = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,500;1,600&family=Raleway:wght@400;500;600;700;800&display=swap';
    }
    if (!$needs_redesign_fonts) {
        wp_enqueue_style(
            'google-fonts',
            $google_fonts,
            [],
            null
        );
    }

    $needs_swiper = function_exists('neamob_needs_swiper') ? neamob_needs_swiper() : true;
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    if ($needs_swiper) {
        $swiper_css = $theme_dir . '/assets/vendor/swiper/swiper-bundle.min.css';
        $swiper_js  = $theme_dir . '/assets/vendor/swiper/swiper-bundle.min.js';
        wp_enqueue_style(
            'swiper-css',
            $theme_uri . '/assets/vendor/swiper/swiper-bundle.min.css',
            [],
            file_exists($swiper_css) ? (string) filemtime($swiper_css) : '11.0.0'
        );
        wp_enqueue_script(
            'swiper-js',
            $theme_uri . '/assets/vendor/swiper/swiper-bundle.min.js',
            [],
            file_exists($swiper_js) ? (string) filemtime($swiper_js) : '11.0.0',
            true
        );
    }

    // Theme styles - minified CSS (compiled from SCSS)
    wp_enqueue_style(
        'neamob-style',
        $theme_uri . '/css/style.min.css',
        [],
        filemtime($theme_dir . '/css/style.min.css')
    );

    // Lenis smooth scroll (self-hosted). CSS is required — JS preventDefault
    // without it freezes page scroll. JS itself is skipped on touch in main.js.
    $lenis_css = $theme_dir . '/assets/vendor/lenis/lenis.css';
    $lenis_js  = $theme_dir . '/assets/vendor/lenis/lenis.min.js';
    wp_enqueue_style(
        'lenis-css',
        $theme_uri . '/assets/vendor/lenis/lenis.css',
        [],
        file_exists($lenis_css) ? (string) filemtime($lenis_css) : '1.1.18'
    );
    wp_enqueue_script(
        'lenis-js',
        $theme_uri . '/assets/vendor/lenis/lenis.min.js',
        [],
        file_exists($lenis_js) ? (string) filemtime($lenis_js) : '1.1.18',
        true
    );

    // Theme custom JS (minified if available)
    $main_js_min = get_template_directory() . '/js/main.min.js';
    $main_js_src = file_exists($main_js_min)
        ? get_template_directory_uri() . '/js/main.min.js'
        : get_template_directory_uri() . '/js/main.js';
    $main_js_ver = file_exists($main_js_min)
        ? filemtime($main_js_min)
        : filemtime(get_template_directory() . '/js/main.js');

    $js_deps = ['lenis-js'];
    if ($needs_swiper) {
        $js_deps[] = 'swiper-js';
    }

    wp_enqueue_script(
        'neamob-script',
        $main_js_src,
        $js_deps,
        $main_js_ver,
        true
    );

    // Pass data to JS
    wp_localize_script('neamob-script', 'neamobData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'siteUrl' => get_site_url(),
    ]);
}
add_action('wp_enqueue_scripts', 'neamob_enqueue_scripts');

/**
 * Below-fold styles (Swiper carousels, CF7 forms) must not block hero LCP.
 */
function neamob_async_noncritical_css($html, $handle)
{
    if (!in_array($handle, ['swiper-css', 'contact-form-7'], true)) {
        return $html;
    }
    $html = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $html);
    $html = str_replace('media="all"', 'media="print" onload="this.media=\'all\'"', $html);
    if (strpos($html, 'onload=') === false) {
        $html = str_replace(' />', ' media="print" onload="this.media=\'all\'" />', $html);
    }
    return $html . '<noscript>' . str_replace([" media='print' onload=\"this.media='all'\"", ' media="print" onload="this.media=\'all\'"'], '', $html) . '</noscript>';
}
add_filter('style_loader_tag', 'neamob_async_noncritical_css', 10, 2);

/**
 * WordPress marks the first large loop image as LCP. On the homepage that is a
 * below-fold blog card, which then races the real hero image.
 */
function neamob_front_page_drop_competing_lcp($loading_attrs, $tag_name, $attr, $context)
{
    if ($tag_name !== 'img' || !is_front_page()) {
        return $loading_attrs;
    }
    if (!empty($loading_attrs['fetchpriority']) && $loading_attrs['fetchpriority'] === 'high') {
        unset($loading_attrs['fetchpriority']);
        if (empty($loading_attrs['loading']) && empty($attr['loading'])) {
            $loading_attrs['loading'] = 'lazy';
        }
    }
    return $loading_attrs;
}
add_filter('wp_get_loading_optimization_attributes', 'neamob_front_page_drop_competing_lcp', 10, 4);

/**
 * Print a high-priority image preload for the current page LCP candidate.
 *
 * @param string $href Absolute or site-relative image URL.
 * @param array  $args Optional. type, media.
 */
function neamob_theme_webp_url_if_exists($url)
{
    if (!is_string($url) || $url === '') {
        return '';
    }
    $theme_uri = get_template_directory_uri();
    $prefix    = $theme_uri . '/assets/images/';
    if (strpos($url, $prefix) !== 0 || !preg_match('/\.(png|jpe?g)$/i', $url)) {
        return '';
    }
    $rel  = substr($url, strlen($theme_uri));
    $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $rel);
    if (!$webp || !is_readable(get_template_directory() . $webp)) {
        return '';
    }
    return $theme_uri . $webp;
}

function neamob_print_lcp_preload($href, $args = [])
{
    if (!$href) {
        return;
    }
    $out = '<link rel="preload" as="image" href="' . esc_url($href) . '" fetchpriority="high"';
    if (!empty($args['type'])) {
        $out .= ' type="' . esc_attr($args['type']) . '"';
    }
    if (!empty($args['media'])) {
        $out .= ' media="' . esc_attr($args['media']) . '"';
    }
    echo $out . '>' . "\n";
}

/**
 * Preload the largest above-the-fold image on each public template.
 */
function neamob_preload_lcp_image()
{
    $base = get_template_directory_uri();

    if (is_front_page() || is_page_template('page-case-study-rehab.php') || is_page('neamob-rehabilitation-center-case-study')) {
        neamob_print_lcp_preload($base . '/assets/images/hp-mobile.webp', [
            'type'  => 'image/webp',
            'media' => '(max-width: 750px)',
        ]);
        neamob_print_lcp_preload($base . '/assets/images/hp.webp', [
            'type'  => 'image/webp',
            'media' => '(min-width: 751px)',
        ]);
        return;
    }

    if (is_page('about-us') || is_page_template('page-about.php')) {
        if (!function_exists('neamob_get_gallery_images')) {
            return;
        }
        $items = neamob_get_gallery_images('_neamob_about_gallery', get_queried_object_id(), 'large');
        if (!empty($items[0]['url']) && empty($items[0]['is_video'])) {
            neamob_print_lcp_preload($items[0]['url']);
        }
        return;
    }

    if (is_page_template('page-service.php')) {
        $slug = get_post_field('post_name', get_queried_object_id());
        $sm   = [
            'growth-strategy-planning' => '1_sm.png',
            'data-analytics-insights'  => '2_sm.png',
            'creative-design'          => '3_sm.png',
            'media-campaigns'          => '4_sm.png',
        ];
        if (!empty($sm[$slug])) {
            // Desktop originals can be 2MB+; only preload the mobile source used as LCP.
            $png  = $base . '/assets/images/services/' . $sm[$slug];
            $webp = neamob_theme_webp_url_if_exists($png);
            neamob_print_lcp_preload($webp ?: $png, array_filter([
                'type'  => $webp ? 'image/webp' : '',
                'media' => '(max-width: 1199px)',
            ]));
        }
        return;
    }

    if (is_page_template('page-bi.php') || is_page('business-intelligence')) {
        $png  = $base . '/assets/images/bi/hero-mobile.png';
        $webp = neamob_theme_webp_url_if_exists($png);
        neamob_print_lcp_preload($webp ?: $png, $webp ? ['type' => 'image/webp'] : []);
        return;
    }

    if (is_page_template('page-bi-dashboard.php')) {
        if (!function_exists('neamob_get_bi_dashboard_content')) {
            return;
        }
        $content = neamob_get_bi_dashboard_content();
        $hero    = $content['hero']['hero_image'] ?? '';
        if ($hero) {
            $img_base = $base . '/assets/images/bi-dashboards/';
            $url      = function_exists('neamob_bi_dashboard_asset_url')
                ? neamob_bi_dashboard_asset_url($hero, $img_base)
                : $img_base . $hero;
            $webp = neamob_theme_webp_url_if_exists($url);
            neamob_print_lcp_preload($webp ?: $url, $webp ? ['type' => 'image/webp'] : []);
        }
        return;
    }

    if (is_page('portfolio') || is_page_template('page-portfolio-v2.php')) {
        $png  = $base . '/assets/images/portfolio-redesign/hero-bg.png';
        $webp = neamob_theme_webp_url_if_exists($png);
        neamob_print_lcp_preload($webp ?: $png, $webp ? ['type' => 'image/webp'] : []);
        return;
    }

    if (is_home() && !is_paged()) {
        $exclude = function_exists('neamob_redesign_preview_post_ids')
            ? neamob_redesign_preview_post_ids()
            : [];
        $latest  = get_posts([
            'numberposts' => 1,
            'post_status' => 'publish',
            'post__not_in' => $exclude,
        ]);
        if ($latest && has_post_thumbnail($latest[0])) {
            $src = wp_get_attachment_image_src(get_post_thumbnail_id($latest[0]), 'medium_large');
            if ($src) {
                neamob_print_lcp_preload($src[0]);
            }
        }
        return;
    }

    if (is_category() && !is_paged()) {
        $q = $GLOBALS['wp_query'] ?? null;
        if ($q && !empty($q->posts[0]) && has_post_thumbnail($q->posts[0])) {
            $src = wp_get_attachment_image_src(get_post_thumbnail_id($q->posts[0]), 'medium_large');
            if ($src) {
                neamob_print_lcp_preload($src[0]);
            }
        }
        return;
    }

    if (is_singular('case_study') && has_post_thumbnail()) {
        $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
        if ($src) {
            neamob_print_lcp_preload($src[0]);
        }
        return;
    }

    if (is_singular('post')) {
        $raw = (string) get_post_field('post_content', get_queried_object_id());
        if (preg_match('/<img[^>]+src=["\']([^"\']+)/i', $raw, $m)) {
            neamob_print_lcp_preload($m[1]);
        } elseif (has_post_thumbnail()) {
            $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
            if ($src) {
                neamob_print_lcp_preload($src[0]);
            }
        }
    }
}
add_action('wp_head', 'neamob_preload_lcp_image', 2);

/**
 * Lazy-load in-content images after the LCP candidate on blog posts.
 */
function neamob_lazy_non_lcp_content_images($filtered_image, $context, $attachment_id)
{
    if ($context !== 'the_content') {
        return $filtered_image;
    }
    if (strpos($filtered_image, 'fetchpriority') !== false || strpos($filtered_image, 'loading=') !== false) {
        return $filtered_image;
    }
    return str_replace('<img ', '<img loading="lazy" decoding="async" ', $filtered_image);
}
add_filter('wp_content_img_tag', 'neamob_lazy_non_lcp_content_images', 20, 3);

/**
 * CookieYes banner JS was render-blocking in <head> (~1.3s).
 * HTML is printed in wp_footer, so the script can load there too.
 */
function neamob_defer_cookie_banner_script()
{
    $scripts = wp_scripts();
    foreach (['cookie-law-info', 'cookie-law-info-wca'] as $handle) {
        if (isset($scripts->registered[$handle])) {
            $scripts->add_data($handle, 'group', 1);
        }
    }
}
add_action('wp_enqueue_scripts', 'neamob_defer_cookie_banner_script', 100);

/**
 * Register widget areas
 */
function neamob_widgets_init()
{
    register_sidebar([
        'name' => __('Main Sidebar', 'neamob-theme'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here.', 'neamob-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ]);

    register_sidebar([
        'name' => __('Footer Widget Area 1', 'neamob-theme'),
        'id' => 'footer-1',
        'description' => __('Footer widget area.', 'neamob-theme'),
        'before_widget' => '<div id="%1$s" class="footer-column %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ]);

    register_sidebar([
        'name' => __('Footer Widget Area 2', 'neamob-theme'),
        'id' => 'footer-2',
        'description' => __('Footer widget area.', 'neamob-theme'),
        'before_widget' => '<div id="%1$s" class="footer-column %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ]);

    register_sidebar([
        'name' => __('Footer Widget Area 3', 'neamob-theme'),
        'id' => 'footer-3',
        'description' => __('Footer widget area.', 'neamob-theme'),
        'before_widget' => '<div id="%1$s" class="footer-column %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ]);
}
add_action('widgets_init', 'neamob_widgets_init');

/**
 * Register Custom Gutenberg Blocks
 */
function neamob_register_blocks()
{
    // Check if Gutenberg is available
    if (!function_exists('register_block_type')) {
        return;
    }

    // Register block styles
    wp_register_style(
        'neamob-blocks-style',
        get_template_directory_uri() . '/css/blocks.css',
        [],
        wp_get_theme()->get('Version')
    );
}
add_action('init', 'neamob_register_blocks');

/**
 * Add custom block category
 */
function neamob_block_categories($categories)
{
    return array_merge(
        [
            [
                'slug' => 'neamob-blocks',
                'title' => __('Neamob Blocks', 'neamob-theme'),
                'icon' => 'layout',
            ],
        ],
        $categories
    );
}
add_filter('block_categories_all', 'neamob_block_categories');

/**
 * Add custom patterns for reusable HTML blocks
 */
function neamob_register_block_patterns()
{
    // Hero Section Pattern
    register_block_pattern(
        'neamob/hero-section',
        [
            'title' => __('Hero Section', 'neamob-theme'),
            'description' => __('Full-width hero section with background', 'neamob-theme'),
            'categories' => ['neamob-blocks'],
            'content' => '<!-- wp:group {"className":"hero-slider","layout":{"type":"constrained"}} -->
<div class="wp-block-group hero-slider">
    <!-- wp:heading {"level":1,"textAlign":"center"} -->
    <h1 class="wp-block-heading has-text-align-center">Welcome to Neamob</h1>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"align":"center"} -->
    <p class="has-text-align-center">Your success is our mission</p>
    <!-- /wp:paragraph -->
    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons">
        <!-- wp:button {"className":"btn btn--primary"} -->
        <div class="wp-block-button btn-updated btn-updated--primary"><a class="wp-block-button__link wp-element-button btn-updated btn-updated--primary">Get Started</a></div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
        ]
    );

    // Feature Cards Pattern
    register_block_pattern(
        'neamob/feature-cards',
        [
            'title' => __('Feature Cards', 'neamob-theme'),
            'description' => __('Grid of feature cards', 'neamob-theme'),
            'categories' => ['neamob-blocks'],
            'content' => '<!-- wp:group {"className":"feature-grid","layout":{"type":"constrained"}} -->
<div class="wp-block-group feature-grid">
    <!-- wp:group {"className":"feature-card"} -->
    <div class="wp-block-group feature-card">
        <!-- wp:heading {"level":3} -->
        <h3>Feature One</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Description of the first feature goes here.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    <!-- wp:group {"className":"feature-card"} -->
    <div class="wp-block-group feature-card">
        <!-- wp:heading {"level":3} -->
        <h3>Feature Two</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Description of the second feature goes here.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    <!-- wp:group {"className":"feature-card"} -->
    <div class="wp-block-group feature-card">
        <!-- wp:heading {"level":3} -->
        <h3>Feature Three</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Description of the third feature goes here.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->',
        ]
    );

    // CTA Block Pattern
    register_block_pattern(
        'neamob/cta-block',
        [
            'title' => __('Call to Action', 'neamob-theme'),
            'description' => __('CTA section with button', 'neamob-theme'),
            'categories' => ['neamob-blocks'],
            'content' => '<!-- wp:group {"className":"cta-block","layout":{"type":"constrained"}} -->
<div class="wp-block-group cta-block">
    <!-- wp:heading {"textAlign":"center"} -->
    <h2 class="wp-block-heading has-text-align-center">Ready to Get Started?</h2>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"align":"center"} -->
    <p class="has-text-align-center">Join thousands of satisfied customers today.</p>
    <!-- /wp:paragraph -->
    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons">
        <!-- wp:button {"className":"btn btn--primary"} -->
        <div class="wp-block-button btn-updated btn-updated--primary"><a class="wp-block-button__link wp-element-button btn-updated btn-updated--primary">Contact Us</a></div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
        ]
    );

    // Slider Block Pattern
    register_block_pattern(
        'neamob/slider-section',
        [
            'title' => __('Slider Section', 'neamob-theme'),
            'description' => __('Swiper slider container', 'neamob-theme'),
            'categories' => ['neamob-blocks'],
            'content' => '<!-- wp:html -->
<div class="neamob-slider">
    <div class="swiper cards-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="" alt="Slide 1">
                <div class="slide-content">
                    <h3>Slide Title 1</h3>
                    <p>Slide description goes here.</p>
                </div>
            </div>
            <div class="swiper-slide">
                <img src="" alt="Slide 2">
                <div class="slide-content">
                    <h3>Slide Title 2</h3>
                    <p>Slide description goes here.</p>
                </div>
            </div>
            <div class="swiper-slide">
                <img src="" alt="Slide 3">
                <div class="slide-content">
                    <h3>Slide Title 3</h3>
                    <p>Slide description goes here.</p>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>
<!-- /wp:html -->',
        ]
    );

    // Contact Form Pattern (for Contact Form 7)
    register_block_pattern(
        'neamob/contact-section',
        [
            'title' => __('Contact Section', 'neamob-theme'),
            'description' => __('Contact form section', 'neamob-theme'),
            'categories' => ['neamob-blocks'],
            'content' => '<!-- wp:group {"className":"section contact-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group section contact-section">
    <!-- wp:heading {"textAlign":"center"} -->
    <h2 class="wp-block-heading has-text-align-center">Contact Us</h2>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"align":"center"} -->
    <p class="has-text-align-center">Have questions? We would love to hear from you.</p>
    <!-- /wp:paragraph -->
    <!-- wp:shortcode -->
    [contact-form-7 id="" title="Contact Form"]
    <!-- /wp:shortcode -->
</div>
<!-- /wp:group -->',
        ]
    );
}
add_action('init', 'neamob_register_block_patterns');

/**
 * Register block pattern category
 */
function neamob_register_block_pattern_categories()
{
    register_block_pattern_category(
        'neamob-blocks',
        ['label' => __('Neamob Blocks', 'neamob-theme')]
    );
}
add_action('init', 'neamob_register_block_pattern_categories');

/**
 * Shortcode for Swiper Slider
 * Usage: [neamob_slider type="hero|cards|testimonials"]
 */
function neamob_slider_shortcode($atts)
{
    $atts = shortcode_atts([
        'type' => 'cards',
        'slides' => 3,
        'autoplay' => 'true',
    ], $atts, 'neamob_slider');

    $slider_class = 'neamob-slider';
    $swiper_class = sanitize_html_class($atts['type']) . '-slider';

    ob_start();
    ?>
    <div class="<?php echo esc_attr($slider_class); ?>" data-slider-type="<?php echo esc_attr($atts['type']); ?>" data-autoplay="<?php echo esc_attr($atts['autoplay']); ?>">
        <div class="swiper <?php echo esc_attr($swiper_class); ?>">
            <div
                class="swiper-wrapper"><?php
                // Get slider content based on type
                $slides_html = apply_filters('neamob_slider_slides', '', $atts['type']);
                echo $slides_html;
                ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('neamob_slider', 'neamob_slider_shortcode');

/**
 * Shortcode for custom blocks
 * Usage: [neamob_block type="primary|accent|light" title="" content=""]
 */
function neamob_block_shortcode($atts, $content = null)
{
    $atts = shortcode_atts([
        'type' => 'light',
        'title' => '',
    ], $atts, 'neamob_block');

    $class = 'custom-block custom-block--' . sanitize_html_class($atts['type']);

    ob_start();
    ?>
    <div
        class="<?php echo esc_attr($class); ?>">
        <?php if (!empty($atts['title'])): ?>
            <h2><?php echo esc_html($atts['title']); ?></h2>
        <?php endif; ?>
        <?php echo do_shortcode($content); ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('neamob_block', 'neamob_block_shortcode');

/**
 * Allow HTML in shortcodes
 */
function neamob_allow_html_shortcode($atts, $content = null)
{
    return do_shortcode($content);
}
add_shortcode('html_block', 'neamob_allow_html_shortcode');

/**
 * Add AccessYes Accessibility Widget support
 * To enable: Go to Appearance > Customize > Accessibility Widget
 * Or add your AccessYes script ID to the theme
 */
function neamob_customizer_accessibility($wp_customize)
{
    // Add Accessibility section
    $wp_customize->add_section('neamob_accessibility', [
        'title' => __('Accessibility Widget', 'neamob-theme'),
        'priority' => 200,
    ]);

    // AccessYes Widget ID
    $wp_customize->add_setting('accessyes_enabled', [
        'default' => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ]);

    $wp_customize->add_control('accessyes_enabled', [
        'label' => __('Enable AccessYes Widget', 'neamob-theme'),
        'description' => __('Enable the CookieYes AccessYes accessibility widget', 'neamob-theme'),
        'section' => 'neamob_accessibility',
        'type' => 'checkbox',
    ]);

    // Custom accessibility script
    $wp_customize->add_setting('accessibility_script', [
        'default' => '',
        'sanitize_callback' => 'wp_kses_post',
    ]);

    $wp_customize->add_control('accessibility_script', [
        'label' => __('Custom Accessibility Script', 'neamob-theme'),
        'description' => __('Paste your AccessYes installation code here (from cookieyes.com)', 'neamob-theme'),
        'section' => 'neamob_accessibility',
        'type' => 'textarea',
    ]);
}
add_action('customize_register', 'neamob_customizer_accessibility');

/**
 * Output AccessYes widget script
 */
function neamob_output_accessibility_widget()
{
    $enabled = get_theme_mod('accessyes_enabled', false);
    $script = get_theme_mod('accessibility_script', '');

    if ($enabled && !empty($script)) {
        echo $script;
    }
}
add_action('wp_footer', 'neamob_output_accessibility_widget');

/**
 * Register Case Studies Custom Post Type
 */
function neamob_register_case_studies_cpt()
{
    $labels = [
        'name' => __('Case Studies', 'neamob-theme'),
        'singular_name' => __('Case Study', 'neamob-theme'),
        'menu_name' => __('Case Studies', 'neamob-theme'),
        'add_new' => __('Add New', 'neamob-theme'),
        'add_new_item' => __('Add New Case Study', 'neamob-theme'),
        'edit_item' => __('Edit Case Study', 'neamob-theme'),
        'new_item' => __('New Case Study', 'neamob-theme'),
        'view_item' => __('View Case Study', 'neamob-theme'),
        'search_items' => __('Search Case Studies', 'neamob-theme'),
        'not_found' => __('No case studies found', 'neamob-theme'),
        'not_found_in_trash' => __('No case studies found in trash', 'neamob-theme'),
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => ['slug' => 'case-study'],
        'capability_type' => 'post',
        'has_archive' => 'case-studies',
        'hierarchical' => false,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest' => true,
    ];

    register_post_type('case_study', $args);
}
add_action('init', 'neamob_register_case_studies_cpt');

/**
 * Register Jobs/Careers CPT
 */
function neamob_register_jobs_cpt()
{
    register_post_type('job', [
        'labels' => [
            'name' => 'Jobs',
            'singular_name' => 'Job',
            'add_new' => 'Add New Job',
            'add_new_item' => 'Add New Job',
            'edit_item' => 'Edit Job',
            'view_item' => 'View Job',
            'all_items' => 'All Jobs',
            'search_items' => 'Search Jobs',
            'not_found' => 'No jobs found',
        ],
        'public' => true,
        'has_archive' => 'careers',
        'rewrite' => ['slug' => 'careers', 'with_front' => false],
        'menu_icon' => 'dashicons-businessman',
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
    ]);

}
add_action('init', 'neamob_register_jobs_cpt');

/**
 * Register Team Members CPT
 */
function neamob_register_team_cpt()
{
    register_post_type('team_member', [
        'labels' => [
            'name' => 'Team Members',
            'singular_name' => 'Team Member',
            'add_new' => 'Add New Member',
            'add_new_item' => 'Add New Team Member',
            'edit_item' => 'Edit Team Member',
            'view_item' => 'View Team Member',
            'all_items' => 'All Team Members',
            'search_items' => 'Search Team Members',
            'not_found' => 'No team members found',
        ],
        'public' => true,
        'has_archive' => false,
        'rewrite' => ['slug' => 'team'],
        'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'thumbnail'],
        'show_in_rest' => true,
    ]);

    // Register Team Department Taxonomy
    register_taxonomy('team_department', 'team_member', [
        'labels' => [
            'name' => 'Departments',
            'singular_name' => 'Department',
            'search_items' => 'Search Departments',
            'all_items' => 'All Departments',
            'edit_item' => 'Edit Department',
            'add_new_item' => 'Add New Department',
        ],
        'hierarchical' => true,
        'public' => true,
        'rewrite' => ['slug' => 'department'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'neamob_register_team_cpt');

/**
 * Increment job applications counter when CF7 form is submitted
 */
function neamob_count_job_application($contact_form)
{
    $form_id = $contact_form->id();

    // Only process job application form (ID: 61)
    if ($form_id != 61) {
        return;
    }

    $submission = WPCF7_Submission::get_instance();
    if ($submission) {
        $data = $submission->get_posted_data();
        $job_id = isset($data['job-id']) ? intval($data['job-id']) : 0;

        if ($job_id > 0 && get_post_type($job_id) === 'job') {
            $current = (int) get_post_meta($job_id, 'job_applications_count', true);
            update_post_meta($job_id, 'job_applications_count', $current + 1);
        }
    }
}
add_action('wpcf7_mail_sent', 'neamob_count_job_application');

/**
 * CF7 submit → Btn-updated primary-input (markup classes; CSS has no CF7 aliases).
 */
add_filter('wpcf7_form_elements', function ($html) {
    if (!is_string($html) || $html === '' || str_contains($html, 'btn-updated--primary-input')) {
        return $html;
    }
    return preg_replace(
        '/\b(class=(["\']))([^"\']*\bwpcf7-submit\b[^"\']*)(\2)/',
        '$1$3 btn-updated btn-updated--primary-input$4',
        $html
    );
});

// Case Study meta box removed — use ACF (Case Study Details) instead

/**
 * Helper function to get case studies for display
 */
function neamob_get_case_studies($args = [])
{
    $defaults = [
        'post_type' => 'case_study',
        'posts_per_page' => 2,
        'orderby' => 'date',
        'order' => 'DESC',
    ];

    $args = wp_parse_args($args, $defaults);
    return new WP_Query($args);
}

/**
 * Shortcode to display case studies
 * Usage: [case_studies count="2"]
 */
function neamob_case_studies_shortcode($atts)
{
    $atts = shortcode_atts([
        'count' => 2,
    ], $atts, 'case_studies');

    $query = neamob_get_case_studies(['posts_per_page' => intval($atts['count'])]);

    if (!$query->have_posts()) {
        return '';
    }

    ob_start();
    ?>
    <div
        class="case-studies-grid">
        <?php while ($query->have_posts()):
            $query->the_post();
            $badge_text = get_field('badge_text') ?: get_post_meta(get_the_ID(), '_case_study_badge_text', true);
            $badge_value = get_field('badge_value') ?: get_post_meta(get_the_ID(), '_case_study_badge_value', true);
            $client_logo = get_field('client_logo');
            if (empty($client_logo)) $client_logo = get_post_meta(get_the_ID(), '_case_study_client_logo', true);
            if (is_array($client_logo) && isset($client_logo['url'])) $client_logo = $client_logo['url'];
            $client_name = get_field('client_name') ?: get_post_meta(get_the_ID(), '_case_study_client_name', true);
            ?>
            <article class="case-card">
                <div class="case-card__header">
                    <div class="case-card__logo">
                        <?php if ($client_logo): ?>
                            <img src="<?php echo esc_url($client_logo); ?>" alt="<?php echo esc_attr($client_name); ?>">
                        <?php else: ?>
                            <span class="case-card__logo-empty" aria-hidden="true"></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($badge_value && $badge_text): ?>
                        <div class="case-card__badge">
                            <div class="case-card__badge-bg"></div>
                            <div class="case-card__badge-text"><?php echo esc_html($badge_value . ' ' . $badge_text); ?></div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="case-card__content">
                    <p class="case-card__text"><?php echo wp_trim_words(get_the_excerpt(), 50); ?></p>
                </div>
                <a href="<?php the_permalink(); ?>" class="case-card__link">Read More</a>
            </article>
        <?php endwhile; ?>
    </div>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('case_studies', 'neamob_case_studies_shortcode');



// Remove width and height from post thumbnails
add_filter('post_thumbnail_html', function($html) {
    return preg_replace('/(width|height)="\d*"\s/', '', $html);
}, 10);

// Services в меню — заглушка: ссылку заменить на #, подпункты остаются
add_filter('wp_nav_menu_objects', function($items, $args) {
    if ($args->theme_location !== 'primary') return $items;
    foreach ($items as $i) {
        if (stripos($i->title, 'Services') !== false && $i->menu_item_parent == '0') {
            $i->url = '#';
        }
    }
    return $items;
}, 10, 2);

// Replace menu links with # URL to span
add_filter('walker_nav_menu_start_el', function($item_output, $item, $depth, $args) {
    if ($item->url === '#') {
        $item_output = preg_replace('/<a[^>]*>/', '<span class="menu-placeholder">', $item_output);
        $item_output = str_replace('</a>', '</span>', $item_output);
    }
    return $item_output;
}, 10, 4);

// Класс cookie-policy, page-simple на body
add_filter('body_class', function ($classes) {
    if (!is_singular('page')) return $classes;
    $slug = get_post_field('post_name', get_queried_object_id());
    if ($slug === 'cookie-policy') $classes[] = 'cookie-policy';
    if (in_array($slug, ['creative-showcase', 'web-projects', 'social-media-campaigns', 'contact'], true)) {
        $classes[] = 'page-simple';
    }
    return $classes;
});

// Страницы creative-showcase, web-projects, social-media-campaigns, contact — шаблон как cookie/privacy (page.php)
add_filter('template_include', function($template) {
    if (!is_singular('page')) return $template;
    $slug = get_post_field('post_name', get_queried_object_id());
    if (in_array($slug, ['creative-showcase', 'web-projects', 'social-media-campaigns', 'contact'], true)) {
        return get_template_directory() . '/page.php';
    }
    return $template;
}, 5);

/**
 * Resend HTTP API для отправки писем (обход блокировки SMTP-портов на DigitalOcean).
 *
 * wp-config.php:
 *   define('NEAMOB_RESEND_API_KEY', 're_...');
 *   define('NEAMOB_MAIL_FROM', 'onboarding@resend.dev');
 */
add_filter('pre_wp_mail', function ($null, $atts) {
    if (!defined('NEAMOB_RESEND_API_KEY') || !NEAMOB_RESEND_API_KEY) {
        return null;
    }

    $to = is_array($atts['to']) ? $atts['to'] : [$atts['to']];
    $subject = $atts['subject'] ?? '';
    $message = $atts['message'] ?? '';
    $from = defined('NEAMOB_MAIL_FROM') ? NEAMOB_MAIL_FROM : 'onboarding@resend.dev';

    $headers = $atts['headers'] ?? [];
    if (is_string($headers)) {
        $headers = explode("\n", str_replace("\r\n", "\n", $headers));
    }

    $reply_to = [];
    $from_header = '';
    foreach ($headers as $header) {
        if (preg_match('/^Reply-To:\s*(.+)$/i', trim($header), $m)) {
            $reply_to[] = trim($m[1]);
        }
        if (preg_match('/^From:\s*(.+)$/i', trim($header), $m)) {
            $from_header = trim($m[1]);
        }
    }

    $is_html = false;
    foreach ($headers as $header) {
        if (preg_match('/^Content-Type:\s*text\/html/i', trim($header))) {
            $is_html = true;
            break;
        }
    }

    $from_name = get_bloginfo('name');
    if ($from_header && preg_match('/^(.+?)\s*</', $from_header, $nm)) {
        $from_name = trim($nm[1], '" ');
    }

    $payload = [
        'from' => $from_name . ' <' . $from . '>',
        'to'   => $to,
        'subject' => $subject,
    ];

    if ($is_html) {
        $payload['html'] = $message;
    } else {
        $payload['text'] = $message;
    }

    if (!empty($reply_to)) {
        $payload['reply_to'] = $reply_to[0];
    }

    if (!empty($atts['attachments'])) {
        $resend_attachments = [];
        foreach ((array) $atts['attachments'] as $file_path) {
            if (is_file($file_path) && is_readable($file_path)) {
                $resend_attachments[] = [
                    'filename' => basename($file_path),
                    'content'  => base64_encode(file_get_contents($file_path)),
                ];
            }
        }
        if ($resend_attachments) {
            $payload['attachments'] = $resend_attachments;
        }
    }

    $response = wp_remote_post('https://api.resend.com/emails', [
        'timeout' => 15,
        'headers' => [
            'Authorization' => 'Bearer ' . NEAMOB_RESEND_API_KEY,
            'Content-Type'  => 'application/json',
        ],
        'body' => wp_json_encode($payload),
    ]);

    if (is_wp_error($response)) {
        error_log('[Neamob Resend] WP Error: ' . $response->get_error_message());
        return false;
    }

    $code = wp_remote_retrieve_response_code($response);

    if ($code >= 200 && $code < 300) {
        return true;
    }

    error_log('[Neamob Resend] API error (HTTP ' . $code . '): ' . wp_remote_retrieve_body($response));
    return false;
}, 10, 2);

// light-footer на Cookie Policy, Privacy Policy, Careers, Blog, Case Studies и page-simple
add_filter('body_class', function ($classes) {
    if (is_home() || is_post_type_archive('case_study')) {
        $classes[] = 'light-footer';
        return $classes;
    }
    $simple_slugs = ['cookie-policy', 'privacy-policy', 'careers-page', 'blog', 'creative-showcase', 'web-projects', 'social-media-campaigns', 'contact'];
    if (is_singular('page') && in_array(get_post_field('post_name', get_queried_object_id()), $simple_slugs, true)) {
        $classes[] = 'light-footer';
    }
    return $classes;
});

/**
 * Delay GTM, Hotjar, and reCAPTCHA until user input or 4s after load.
 * Facebook/Ads tags ride along with GTM.
 */
function neamob_delay_third_parties()
{
    $recaptcha_src = '';
    $recaptcha_index = '';
    $recaptcha_obj = null;
    if (class_exists('WPCF7_RECAPTCHA')) {
        $service = WPCF7_RECAPTCHA::get_instance();
        if ($service && $service->is_active()) {
            $recaptcha_src = add_query_arg('render', $service->get_sitekey(), 'https://www.google.com/recaptcha/api.js');
            if (function_exists('wpcf7_plugin_url')) {
                $recaptcha_index = wpcf7_plugin_url('modules/recaptcha/index.js');
            }
            $recaptcha_obj = [
                'sitekey' => $service->get_sitekey(),
                'actions' => ['homepage' => 'homepage', 'contactform' => 'contactform'],
            ];
        }
    }
    ?>
    <script>
    window.dataLayer = window.dataLayer || [];
    <?php if ($recaptcha_obj): ?>
    var wpcf7_recaptcha = <?php echo wp_json_encode($recaptcha_obj); ?>;
    <?php endif; ?>
    (function () {
        var tp = false;
        var rc = false;
        function loadScript(src, cb) {
            var s = document.createElement('script');
            s.async = true;
            s.src = src;
            if (cb) { s.onload = cb; }
            document.head.appendChild(s);
        }
        function loadMarketing() {
            if (tp) return;
            tp = true;
            (function (w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-TQB84FGB');
            (function (h, o, t, j, a, r) {
                h.hj = h.hj || function () { (h.hj.q = h.hj.q || []).push(arguments); };
                h._hjSettings = {hjid: 2981886, hjsv: 6};
                a = o.getElementsByTagName('head')[0];
                r = o.createElement('script'); r.async = 1;
                r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
                a.appendChild(r);
            })(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
        }
        function loadRecaptcha() {
            if (rc) return;
            rc = true;
            <?php if ($recaptcha_src && $recaptcha_index): ?>
            loadScript(<?php echo wp_json_encode($recaptcha_src); ?>, function () {
                loadScript(<?php echo wp_json_encode($recaptcha_index); ?>);
            });
            <?php endif; ?>
        }
        ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach(function (ev) {
            window.addEventListener(ev, loadMarketing, {once: true, passive: true});
        });
        window.addEventListener('load', function () {
            setTimeout(loadMarketing, 4000);
        });
        document.addEventListener('focusin', function (e) {
            if (!e.target || !e.target.closest) return;
            if (e.target.closest('.wpcf7, form, .audit-form-overlay, .contact-form-section')) {
                loadRecaptcha();
                loadMarketing();
            }
        }, true);
    })();
    </script>
    <?php
}
add_action('wp_footer', 'neamob_delay_third_parties', 5);

add_action('wp_enqueue_scripts', function () {
    wp_dequeue_script('wpcf7-recaptcha');
    wp_dequeue_script('google-recaptcha');
}, 100);

/**
 * 301 Redirects for shortened case study URLs (SEO audit recommendation #6)
 * After adding these, change post slugs in WP Admin to the new short versions.
 */
add_action('template_redirect', function () {
    $redirects = [
        '/case-study/scaling-sensibos-smart-home-business-35-profit-growth-through-performance-marketing/' => '/case-study/sensibo-performance-marketing/',
        '/case-study/driving-qualified-leads-for-canadian-centre-for-addictions-through-strategic-digital-marketing/' => '/case-study/ccfa-digital-marketing/',
    ];

    $request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if (isset($redirects[$request])) {
        wp_redirect(home_url($redirects[$request]), 301);
        exit;
    }
});

/**
 * FAQ Schema (JSON-LD) — auto-generated based on context:
 * - Single blog post: uses _neamob_faq post meta (custom metabox Q&A pairs)
 * - Homepage: uses FAQ CPT items (post title = question, faq_answer ACF field = answer)
 */
add_action('wp_head', function () {
    $entities = [];

    if (is_singular('post')) {
        // Blog post: pull from custom FAQ metabox
        $faq_items = get_post_meta(get_the_ID(), '_neamob_faq', true);
        if (is_array($faq_items)) {
            foreach ($faq_items as $item) {
                $q = trim($item['q'] ?? '');
                $a = trim($item['a'] ?? '');
                if ($q && $a) {
                    $entities[] = [
                        '@type'          => 'Question',
                        'name'           => $q,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => wp_strip_all_tags($a),
                        ],
                    ];
                }
            }
        }
    } elseif (is_front_page()) {
        // Homepage: pull from FAQ CPT
        $faq_query = neamob_get_faqs();
        if ($faq_query->have_posts()) {
            while ($faq_query->have_posts()) {
                $faq_query->the_post();
                $q = get_the_title();
                $a = get_field('faq_answer');
                if ($q && $a) {
                    $entities[] = [
                        '@type'          => 'Question',
                        'name'           => $q,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => wp_strip_all_tags($a),
                        ],
                    ];
                }
            }
            wp_reset_postdata();
        }
    }

    if (empty($entities)) {
        return;
    }

    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
}, 20);


/**
 * Mid-post CTAs for redesign blog preview only:
 * 1) Case-study card after the 4th paragraph
 * 2) Let's chat banner before the last H2
 */
function neamob_insert_single_post_mid_cta(string $content): string
{
    if (is_admin() || !is_singular('post') || !in_the_loop() || !is_main_query()) {
        return $content;
    }

    $is_redesign = (function_exists('neamob_is_redesign_active') && neamob_is_redesign_active())
        || (function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview());
    if (!$is_redesign) {
        return $content;
    }

    if ($content === '') {
        return $content;
    }

    // 1) Case-study CTA — after 4th paragraph
    if (!str_contains($content, 'single-post__case-cta')) {
        $photo_url = '';
        $photo_id = (int) get_option('neamob_mid_cta_photo_id');
        if ($photo_id) {
            $photo_url = wp_get_attachment_image_url($photo_id, 'large') ?: '';
        }
        if ($photo_url === '') {
            $theme_photo = get_template_directory() . '/assets/images/photo-container.png';
            if (file_exists($theme_photo)) {
                $photo_url = get_template_directory_uri() . '/assets/images/photo-container.png';
            }
        }

        $illumin_case_url = 'https://drive.google.com/file/d/1grv4J3BA92UEglwit5LaFVnm0XzhP-bG/view';

        $case_cta = '<aside class="single-post__case-cta">'
            . '<div class="single-post__case-cta-content">'
            . '<h3 class="single-post__case-cta-title">What this looks like in practice</h3>'
            . '<p class="single-post__case-cta-text">One client, 12 months, full transparency: the strategy, the channels, and the results — including the numbers.</p>'
            . '<a href="' . esc_url($illumin_case_url) . '" class="btn-updated btn-updated--tertiary-inverse single-post__case-cta-link" data-open-case-study-form data-redirect-url="' . esc_url($illumin_case_url) . '"><span class="btn-updated__label">Get the case study</span></a>'
            . '</div>';

        if ($photo_url !== '') {
            $case_cta .= '<div class="single-post__case-cta-media">'
                . '<img src="' . esc_url($photo_url) . '" alt="" loading="lazy" width="580" height="504">'
                . '</div>';
        }

        $case_cta .= '</aside>';

        if (preg_match_all('/<\/p>/i', $content, $p_matches, PREG_OFFSET_CAPTURE)
            && count($p_matches[0]) >= 4
        ) {
            $end = $p_matches[0][3];
            $pos = (int) $end[1] + strlen($end[0]);
            $content = substr($content, 0, $pos) . $case_cta . substr($content, $pos);
        } else {
            $content .= $case_cta;
        }
    }

    // 2) Let's chat banner — before last H2
    if (!str_contains($content, 'class="single-post__cta"')) {
        $chat_cta = '<div class="single-post__cta">'
            . '<p class="single-post__cta-text">Ready to take your marketing to the next level?</p>'
            . '<a href="#audit-form" class="btn-updated btn-updated--primary single-post__cta-btn" data-open-audit-form>'
            . '<span class="btn-updated__dot" aria-hidden="true"></span>'
            . '<span class="btn-updated__label">Let\'s chat</span>'
            . '</a>'
            . '</div>';

        if (preg_match_all('/<h2\b[^>]*>/i', $content, $h_matches, PREG_OFFSET_CAPTURE)) {
            $last = end($h_matches[0]);
            $pos = (int) $last[1];
            $content = substr($content, 0, $pos) . $chat_cta . substr($content, $pos);
        } else {
            $content .= $chat_cta;
        }
    }

    return $content;
}
add_filter('the_content', 'neamob_insert_single_post_mid_cta', 12);
