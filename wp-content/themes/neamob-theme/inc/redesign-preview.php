<?php
/**
 * Admin-only redesign preview pages (noindex, blocked for visitors).
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Page slugs that are redesign previews. */
const NEAMOB_REDESIGN_PAGE_SLUGS = [
    'home-redesign',
    'portfolio-redesign',
    'ecommerce-analytics-dashboards',
    'lead-generation-dashboard',
    'core-app-dashboards',
];

/** Post slug for blog redesign preview. */
const NEAMOB_REDESIGN_POST_SLUG = 'blog-post-redesign';

/** Post meta flag for redesign preview copies. */
const NEAMOB_REDESIGN_POST_META = '_neamob_redesign_preview';

/**
 * Whether the current request is a redesign preview page/post.
 */
function neamob_is_redesign_preview(): bool
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return false;
    }

    if (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        return in_array($slug, NEAMOB_REDESIGN_PAGE_SLUGS, true);
    }

    if (is_singular('post')) {
        $post_id = get_queried_object_id();
        if (get_post_meta($post_id, NEAMOB_REDESIGN_POST_META, true)) {
            return true;
        }

        return get_post_field('post_name', $post_id) === NEAMOB_REDESIGN_POST_SLUG;
    }

    return false;
}

/**
 * Restrict redesign previews to administrators.
 * Guests/non-admins are sent to the live equivalents — never to wp-login.
 */
function neamob_redesign_preview_access_control(): void
{
    if (!neamob_is_redesign_preview()) {
        return;
    }

    if (neamob_redesign_preview_user_can_view()) {
        nocache_headers();
        return;
    }

    $target = home_url('/');

    if (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if ($slug === 'portfolio-redesign') {
            $target = home_url('/portfolio/');
        } elseif ($slug === 'home-redesign') {
            $target = home_url('/');
        } elseif (in_array($slug, [
            'ecommerce-analytics-dashboards',
            'lead-generation-dashboard',
            'core-app-dashboards',
        ], true)) {
            $target = home_url('/business-intelligence/');
        }
    } elseif (is_singular('post')) {
        $preview_id = get_queried_object_id();
        $preview = get_post($preview_id);
        $clean_title = $preview
            ? (preg_replace('/\s*\(Redesign\)\s*$/i', '', $preview->post_title) ?: $preview->post_title)
            : '';
        $source = 0;
        if ($clean_title !== '') {
            $candidates = get_posts([
                'post_type'              => 'post',
                'post_status'            => 'publish',
                'posts_per_page'         => 20,
                's'                      => $clean_title,
                'post__not_in'           => [$preview_id],
                'fields'                 => 'ids',
                'no_found_rows'          => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            ]);
            foreach ($candidates as $cid) {
                $candidate = get_post((int) $cid);
                if ($candidate && strcasecmp($candidate->post_title, $clean_title) === 0) {
                    $source = (int) $cid;
                    break;
                }
            }
        }
        if ($source) {
            $target = get_permalink($source);
        } else {
            $posts_page = (int) get_option('page_for_posts');
            $target = $posts_page ? get_permalink($posts_page) : home_url('/blog/');
        }
    }

    // 302: browsers cache 301 forever, so a guest hit would lock out admins.
    nocache_headers();
    header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0', true);
    header('Pragma: no-cache', true);
    wp_safe_redirect($target, 302);
    exit;
}
add_action('template_redirect', 'neamob_redesign_preview_access_control', 0);

/**
 * Admins (and anyone who can edit pages) may view gated preview URLs.
 */
function neamob_redesign_preview_user_can_view(): bool
{
    return is_user_logged_in() && (current_user_can('manage_options') || current_user_can('edit_pages'));
}

/**
 * Use the v2 single template for redesign blog posts (preview copy or live flag).
 */
function neamob_redesign_single_template(string $template): string
{
    if (!is_singular('post')) {
        return $template;
    }

    $live = function_exists('neamob_is_redesign_live') && neamob_is_redesign_live('posts');
    if (!neamob_is_redesign_preview() && !$live) {
        return $template;
    }

    $v2 = locate_template('single-v2.php');
    return $v2 ?: $template;
}
add_filter('single_template', 'neamob_redesign_single_template');

/**
 * Prevent search engines from indexing redesign previews.
 */
function neamob_redesign_preview_robots(array $robots): array
{
    if (!neamob_is_redesign_preview()) {
        return $robots;
    }

    return array_merge($robots, [
        'noindex'   => true,
        'nofollow'  => true,
        'noarchive' => true,
        'noimageindex' => true,
    ]);
}
add_filter('wp_robots', 'neamob_redesign_preview_robots');

function neamob_redesign_preview_robots_header(): void
{
    if (neamob_is_redesign_preview()) {
        header('X-Robots-Tag: noindex, nofollow, noarchive, noimageindex', true);
        nocache_headers();
    }
}
add_action('template_redirect', 'neamob_redesign_preview_robots_header', 1);

function neamob_redesign_preview_rank_math_robots(array $robots): array
{
    if (!neamob_is_redesign_preview()) {
        return $robots;
    }

    return [
        'index'  => 'noindex',
        'follow' => 'nofollow',
    ];
}
add_filter('rank_math/frontend/robots', 'neamob_redesign_preview_rank_math_robots');

function neamob_redesign_preview_exclude_from_sitemap(bool $exclude, string $type, $object): bool
{
    if (!$exclude && neamob_is_redesign_preview()) {
        return true;
    }

    if ($type === 'post' && is_object($object) && isset($object->ID)) {
        if (get_post_meta($object->ID, NEAMOB_REDESIGN_POST_META, true)) {
            return true;
        }
        if (isset($object->post_name) && $object->post_name === NEAMOB_REDESIGN_POST_SLUG) {
            return true;
        }
    }

    if ($type === 'page' && is_object($object) && isset($object->post_name)) {
        if (in_array($object->post_name, NEAMOB_REDESIGN_PAGE_SLUGS, true)) {
            return true;
        }
    }

    return $exclude;
}
add_filter('rank_math/sitemap/exclude_object', 'neamob_redesign_preview_exclude_from_sitemap', 10, 3);

/**
 * IDs of redesign preview posts that must never appear in public blog loops.
 *
 * @return int[]
 */
function neamob_redesign_preview_post_ids(): array
{
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }

    $ids = [];
    $by_slug = get_posts([
        'name'           => NEAMOB_REDESIGN_POST_SLUG,
        'post_type'      => 'post',
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);
    if (!empty($by_slug)) {
        $ids = array_merge($ids, $by_slug);
    }

    $by_meta = get_posts([
        'post_type'      => 'post',
        'post_status'    => 'any',
        'posts_per_page' => 50,
        'fields'         => 'ids',
        'meta_key'       => NEAMOB_REDESIGN_POST_META,
        'meta_value'     => '1',
    ]);
    if (!empty($by_meta)) {
        $ids = array_merge($ids, $by_meta);
    }

    $ids = array_values(array_unique(array_map('intval', $ids)));
    return $ids;
}

/**
 * IDs of redesign preview pages (home-redesign / portfolio-redesign).
 *
 * @return int[]
 */
function neamob_redesign_preview_page_ids(): array
{
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }

    $ids = [];
    foreach (NEAMOB_REDESIGN_PAGE_SLUGS as $slug) {
        $page = get_page_by_path($slug);
        if ($page) {
            $ids[] = (int) $page->ID;
        }
    }

    $ids = array_values(array_unique($ids));
    return $ids;
}

/**
 * Whether a post/page ID is a redesign preview object.
 */
function neamob_is_redesign_preview_id(int $post_id): bool
{
    if ($post_id <= 0) {
        return false;
    }

    if (in_array($post_id, neamob_redesign_preview_post_ids(), true)) {
        return true;
    }

    if (in_array($post_id, neamob_redesign_preview_page_ids(), true)) {
        return true;
    }

    $slug = (string) get_post_field('post_name', $post_id);
    if ($slug === NEAMOB_REDESIGN_POST_SLUG || in_array($slug, NEAMOB_REDESIGN_PAGE_SLUGS, true)) {
        return true;
    }

    return (bool) get_post_meta($post_id, NEAMOB_REDESIGN_POST_META, true);
}

/**
 * Hide redesign preview posts/pages from public loops, search, and archives.
 * Prevents "(Redesign)" cards and login redirects when visitors click them.
 */
function neamob_redesign_preview_exclude_from_queries(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    if (!$query->is_home() && !$query->is_category() && !$query->is_tag() && !$query->is_search() && !$query->is_author() && !$query->is_date()) {
        return;
    }

    $exclude = array_merge(
        neamob_redesign_preview_post_ids(),
        // Search can return pages too
        $query->is_search() ? neamob_redesign_preview_page_ids() : []
    );
    if (!$exclude) {
        return;
    }

    $existing = $query->get('post__not_in');
    $existing = is_array($existing) ? $existing : [];
    $query->set('post__not_in', array_values(array_unique(array_merge($existing, $exclude))));
}
add_action('pre_get_posts', 'neamob_redesign_preview_exclude_from_queries');

/**
 * Keep preview pages out of auto menus / page lists.
 */
function neamob_redesign_preview_exclude_from_page_lists(array $exclude): array
{
    return array_values(array_unique(array_merge(
        array_map('intval', $exclude),
        neamob_redesign_preview_page_ids()
    )));
}
add_filter('wp_list_pages_excludes', 'neamob_redesign_preview_exclude_from_page_lists');

/**
 * Strip "(Redesign)" suffix if a preview title ever leaks into the frontend.
 */
function neamob_redesign_preview_clean_title(string $title, $post_id = 0): string
{
    if (is_admin()) {
        return $title;
    }

    $post_id = (int) $post_id;
    if ($post_id && neamob_is_redesign_preview_id($post_id)) {
        return preg_replace('/\s*\(Redesign\)\s*$/i', '', $title) ?: $title;
    }

    // Also scrub if the visible title still carries the suffix
    if (preg_match('/\s*\(Redesign\)\s*$/i', $title)) {
        return preg_replace('/\s*\(Redesign\)\s*$/i', '', $title) ?: $title;
    }

    return $title;
}
add_filter('the_title', 'neamob_redesign_preview_clean_title', 10, 2);

/**
 * One-shot: rename existing preview objects so "(Redesign)" is gone in admin too.
 */
function neamob_redesign_preview_strip_titles(): void
{
    if (get_option('neamob_redesign_preview_titles_stripped') === '1') {
        return;
    }

    $map = [
        'home-redesign'      => 'Home',
        'portfolio-redesign' => 'Portfolio',
    ];

    foreach ($map as $slug => $clean) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_title !== $clean) {
            wp_update_post([
                'ID'         => $page->ID,
                'post_title' => $clean,
            ]);
        }
    }

    foreach (neamob_redesign_preview_post_ids() as $pid) {
        $post = get_post($pid);
        if (!$post) {
            continue;
        }
        $title = $post->post_title;
        $clean = preg_replace('/\s*\(Redesign\)\s*$/i', '', $title);
        if ($clean && $clean !== $title) {
            wp_update_post([
                'ID'         => $pid,
                'post_title' => $clean,
            ]);
        }
    }

    update_option('neamob_redesign_preview_titles_stripped', '1', false);
}
add_action('after_setup_theme', 'neamob_redesign_preview_strip_titles', 25);

function neamob_redesign_preview_body_class(array $classes): array
{
    // Live surfaces add the class via neamob_redesign_live_body_class(); preview URLs here.
    if (neamob_is_redesign_preview() && !in_array('redesign-preview', $classes, true)) {
        $classes[] = 'redesign-preview';
    }
    return $classes;
}
add_filter('body_class', 'neamob_redesign_preview_body_class');

/**
 * Safari iOS bottom chrome / overscroll samples html|body canvas + theme-color.
 * Dark only on home/portfolio redesign (dark footer). Blog stays light.
 */
function neamob_redesign_preview_theme_color(): void
{
    $active = function_exists('neamob_is_redesign_active')
        ? neamob_is_redesign_active()
        : neamob_is_redesign_preview();
    if (!$active) {
        return;
    }
    $dark = is_page_template('front-page-v2.php')
        || is_page_template('page-portfolio-v2.php')
        || (function_exists('neamob_is_redesign_live') && neamob_is_redesign_live('home') && is_front_page())
        || (function_exists('neamob_is_redesign_live') && neamob_is_redesign_live('portfolio') && is_page('portfolio'));
    if ($dark) {
        echo '<meta name="theme-color" content="#050b15">' . "\n";
        echo '<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">' . "\n";
        return;
    }
    echo '<meta name="theme-color" content="#f9fafb">' . "\n";
}
add_action('wp_head', 'neamob_redesign_preview_theme_color', 1);

/**
 * Hide WP admin bar on redesign previews so layout matches mockups 1:1.
 */
function neamob_redesign_preview_hide_admin_bar(): void
{
    if (neamob_is_redesign_preview()) {
        show_admin_bar(false);
    }
}
add_action('wp', 'neamob_redesign_preview_hide_admin_bar');
add_filter('show_admin_bar', static function ($show) {
    return neamob_is_redesign_preview() ? false : $show;
});

/**
 * Audit booking popup — global header CTA + redesign surfaces.
 */
function neamob_redesign_audit_form_overlay(): void
{
    $header_v2 = function_exists('neamob_use_header_v2') && neamob_use_header_v2();
    $active = function_exists('neamob_is_redesign_active')
        ? neamob_is_redesign_active()
        : neamob_is_redesign_preview();
    if (!$header_v2 && !$active) {
        return;
    }

    get_template_part('template-parts/audit-form-overlay');
}
add_action('wp_footer', 'neamob_redesign_audit_form_overlay', 5);

/**
 * Case study download popup — redesign surfaces + classic homepage partners.
 */
function neamob_case_study_form_overlay(): void
{
    $active = function_exists('neamob_is_redesign_active')
        ? neamob_is_redesign_active()
        : neamob_is_redesign_preview();
    if ($active || is_front_page()) {
        get_template_part('template-parts/case-study-form-overlay');
    }
}
add_action('wp_footer', 'neamob_case_study_form_overlay', 5);

/**
 * Copy post meta from one post to another (for creating redesign page copies).
 */
function neamob_copy_post_meta(int $source_id, int $target_id, array $skip_keys = []): void
{
    $default_skip = [
        '_edit_lock',
        '_edit_last',
        '_wp_old_slug',
        NEAMOB_REDESIGN_POST_META,
    ];
    $skip_keys = array_merge($default_skip, $skip_keys);

    $meta = get_post_meta($source_id);
    if (!is_array($meta)) {
        return;
    }

    foreach ($meta as $key => $values) {
        if (in_array($key, $skip_keys, true)) {
            continue;
        }

        delete_post_meta($target_id, $key);
        foreach ($values as $value) {
            add_post_meta($target_id, $key, maybe_unserialize($value));
        }
    }
}

/**
 * Create or update redesign preview pages/posts on theme setup (local/dev).
 */
function neamob_setup_redesign_preview_content(): void
{
    if (!function_exists('get_page_by_path')) {
        return;
    }

    $home_source = get_page_by_path('home');
    if ($home_source) {
        $home_redesign = get_page_by_path('home-redesign');
        if (!$home_redesign) {
            $home_id = wp_insert_post([
                'post_title'   => 'Home',
                'post_name'    => 'home-redesign',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ], true);

            if (!is_wp_error($home_id)) {
                update_post_meta($home_id, '_wp_page_template', 'front-page-v2.php');
                neamob_copy_post_meta($home_source->ID, $home_id);
                update_post_meta($home_id, '_wp_page_template', 'front-page-v2.php');
            }
        }
    }

    $portfolio_source = get_page_by_path('portfolio');
    if ($portfolio_source) {
        $portfolio_redesign = get_page_by_path('portfolio-redesign');
        if (!$portfolio_redesign) {
            $portfolio_id = wp_insert_post([
                'post_title'   => 'Portfolio',
                'post_name'    => 'portfolio-redesign',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ], true);

            if (!is_wp_error($portfolio_id)) {
                update_post_meta($portfolio_id, '_wp_page_template', 'page-portfolio-v2.php');
                neamob_copy_post_meta($portfolio_source->ID, $portfolio_id);
                update_post_meta($portfolio_id, '_wp_page_template', 'page-portfolio-v2.php');
            }
        }
    }

    $blog_source = get_posts([
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    if (!empty($blog_source)) {
        $source_post = $blog_source[0];
        $blog_redesign = get_page_by_path(NEAMOB_REDESIGN_POST_SLUG, OBJECT, 'post');

        if (!$blog_redesign) {
            $post_id = wp_insert_post([
                'post_title'   => $source_post->post_title,
                'post_name'    => NEAMOB_REDESIGN_POST_SLUG,
                'post_status'  => 'publish',
                'post_type'    => 'post',
                'post_content' => $source_post->post_content,
                'post_excerpt' => $source_post->post_excerpt,
            ], true);

            if (!is_wp_error($post_id)) {
                update_post_meta($post_id, NEAMOB_REDESIGN_POST_META, '1');
                neamob_copy_post_meta($source_post->ID, $post_id);
                update_post_meta($post_id, NEAMOB_REDESIGN_POST_META, '1');

                $taxonomies = get_object_taxonomies('post');
                foreach ($taxonomies as $taxonomy) {
                    $terms = wp_get_object_terms($source_post->ID, $taxonomy, ['fields' => 'ids']);
                    if (!is_wp_error($terms) && !empty($terms)) {
                        wp_set_object_terms($post_id, $terms, $taxonomy);
                    }
                }

                $thumb_id = get_post_thumbnail_id($source_post->ID);
                if ($thumb_id) {
                    set_post_thumbnail($post_id, $thumb_id);
                }
            }
        }
    }
}
add_action('after_setup_theme', 'neamob_setup_redesign_preview_content', 20);
