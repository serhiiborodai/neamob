<?php
/**
 * Rank Math sitemap / robots hygiene for live redesign URLs.
 *
 * Keeps sitemap aligned with public pages: drop preview/sample/legacy CPT
 * and theme asset noise; help Google render CSS/JS.
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Page/post slugs that must never appear in the XML sitemap. */
const NEAMOB_SITEMAP_EXCLUDE_SLUGS = [
    'sample-page',
    'home-redesign',
    'portfolio-redesign',
    'blog-post-redesign',
    // Parent /services/ 301s to home; child /services/* stay.
    'services',
];

/**
 * Resolve post IDs for excluded slugs (any relevant post type).
 *
 * @return int[]
 */
function neamob_sitemap_excluded_ids(): array
{
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }

    $ids = [];
    $types = ['page', 'post', 'service'];

    foreach (NEAMOB_SITEMAP_EXCLUDE_SLUGS as $slug) {
        $found = get_posts([
            'name'                   => $slug,
            'post_type'              => $types,
            'post_status'            => ['publish', 'private', 'draft'],
            'posts_per_page'         => 20,
            'fields'                 => 'ids',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);
        if (!empty($found)) {
            $ids = array_merge($ids, array_map('intval', $found));
        }
    }

    if (defined('NEAMOB_REDESIGN_POST_META')) {
        $by_meta = get_posts([
            'post_type'              => 'post',
            'post_status'            => 'any',
            'posts_per_page'         => 50,
            'fields'                 => 'ids',
            'meta_key'               => NEAMOB_REDESIGN_POST_META,
            'meta_value'             => '1',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);
        if (!empty($by_meta)) {
            $ids = array_merge($ids, array_map('intval', $by_meta));
        }
    }

    $ids = array_values(array_unique(array_filter($ids)));
    return $ids;
}

/**
 * Drop legacy CPT + junk pages from Rank Math sitemap.
 *
 * @param int[] $exclude Existing exclude IDs.
 * @return int[]
 */
function neamob_sitemap_posts_to_exclude(array $exclude): array
{
    return array_values(array_unique(array_merge($exclude, neamob_sitemap_excluded_ids())));
}
add_filter('rank_math/sitemap/posts_to_exclude', 'neamob_sitemap_posts_to_exclude');

/**
 * Never emit the old service-items CPT sitemap.
 *
 * @param bool   $exclude Whether to exclude.
 * @param string $type    Post type.
 */
function neamob_sitemap_exclude_post_type(bool $exclude, string $type): bool
{
    if ($type === 'service') {
        return true;
    }
    return $exclude;
}
add_filter('rank_math/sitemap/exclude_post_type', 'neamob_sitemap_exclude_post_type', 10, 2);

/**
 * Belt-and-suspenders: strip excluded entries if they still slip through.
 *
 * @param array|false $url  URL array or false.
 * @param string      $type Object type.
 * @param object      $object Post/term/user object.
 * @return array|false
 */
function neamob_sitemap_filter_entry($url, string $type, $object)
{
    if (empty($url) || $type !== 'post' || !is_object($object)) {
        return $url;
    }

    $id = isset($object->ID) ? (int) $object->ID : 0;
    if ($id && in_array($id, neamob_sitemap_excluded_ids(), true)) {
        return false;
    }

    if (!empty($object->post_type) && $object->post_type === 'service') {
        return false;
    }

    if (!empty($object->post_name) && in_array($object->post_name, NEAMOB_SITEMAP_EXCLUDE_SLUGS, true)) {
        return false;
    }

    return $url;
}
add_filter('rank_math/sitemap/entry', 'neamob_sitemap_filter_entry', 10, 3);

/**
 * Do not list theme-bundled assets as sitemap images (uploads stay).
 *
 * @param array $images Image items.
 * @param int   $post_id Post ID.
 * @return array
 */
function neamob_sitemap_filter_urlimages(array $images, int $post_id): array
{
    unset($post_id);
    return array_values(array_filter($images, static function ($img) {
        $src = is_array($img) ? ($img['src'] ?? '') : (string) $img;
        if ($src === '') {
            return false;
        }
        return strpos($src, '/wp-content/themes/') === false;
    }));
}
add_filter('rank_math/sitemap/urlimages', 'neamob_sitemap_filter_urlimages', 10, 2);

/**
 * Force noindex on junk/legacy public URLs (sample + redesign previews).
 *
 * @param array $robots Robots directives.
 * @return array
 */
function neamob_sitemap_force_noindex_robots(array $robots): array
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return $robots;
    }

    if (!is_singular()) {
        return $robots;
    }

    $post = get_queried_object();
    if (!$post || empty($post->post_name)) {
        return $robots;
    }

    $slug = $post->post_name;
    $force = in_array($slug, NEAMOB_SITEMAP_EXCLUDE_SLUGS, true)
        || (!empty($post->post_type) && $post->post_type === 'service');

    if (!$force) {
        return $robots;
    }

    return [
        'index'  => 'noindex',
        'follow' => 'nofollow',
    ];
}
add_filter('rank_math/frontend/robots', 'neamob_sitemap_force_noindex_robots', 20);

/**
 * Persist Rank Math sitemap settings + noindex meta once after deploy.
 */
function neamob_sitemap_bootstrap_settings(): void
{
    if (get_option('neamob_sitemap_hygiene_v1') === '1') {
        return;
    }

    // Turn off CPT in Rank Math sitemap settings if option exists.
    $sitemap = get_option('rank-math-options-sitemap', []);
    if (is_array($sitemap)) {
        $sitemap['pt_service_sitemap'] = 'off';
        update_option('rank-math-options-sitemap', $sitemap, false);
    }

    // Titles: noindex service CPT by default.
    $titles = get_option('rank-math-options-titles', []);
    if (is_array($titles)) {
        $titles['pt_service_custom_robots'] = 'on';
        $titles['pt_service_robots'] = ['noindex', 'nofollow'];
        update_option('rank-math-options-titles', $titles, false);
    }

    foreach (neamob_sitemap_excluded_ids() as $id) {
        update_post_meta((int) $id, 'rank_math_robots', ['noindex', 'nofollow']);
    }

    // All published service CPT items.
    $services = get_posts([
        'post_type'              => 'service',
        'post_status'            => 'publish',
        'posts_per_page'         => 100,
        'fields'                 => 'ids',
        'no_found_rows'          => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
    ]);
    foreach ($services as $sid) {
        update_post_meta((int) $sid, 'rank_math_robots', ['noindex', 'nofollow']);
    }

    // Mark done BEFORE any cache wipe — Rank Math file cache can fatal on FTP FS.
    update_option('neamob_sitemap_hygiene_v1', '1', false);
    neamob_sitemap_clear_file_cache();
}
add_action('init', 'neamob_sitemap_bootstrap_settings', 30);

/**
 * Clear Rank Math sitemap file cache without WP_Filesystem/FTP.
 */
function neamob_sitemap_clear_file_cache(): void
{
    $dirs = [
        WP_CONTENT_DIR . '/uploads/rank-math',
        WP_CONTENT_DIR . '/rank-math',
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            continue;
        }
        foreach (glob($dir . '/rank_math_*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
}

/**
 * Bust Rank Math sitemap cache when hygiene option is reset (admins only).
 */
function neamob_sitemap_invalidate_on_demand(): void
{
    if (!isset($_GET['neamob_flush_sitemap']) || !current_user_can('manage_options')) {
        return;
    }
    delete_option('neamob_sitemap_hygiene_v1');
    delete_option('neamob_sitemap_hygiene_v2');
    delete_option('neamob_sitemap_hygiene_v3');
    neamob_sitemap_clear_file_cache();
    wp_safe_redirect(remove_query_arg('neamob_flush_sitemap'));
    exit;
}
add_action('admin_init', 'neamob_sitemap_invalidate_on_demand');

/**
 * Enable case_study in Rank Math sitemap; retire broken legacy case shells.
 */
function neamob_sitemap_hygiene_v2(): void
{
    if (get_option('neamob_sitemap_hygiene_v2') === '1') {
        return;
    }

    $sitemap = get_option('rank-math-options-sitemap', []);
    if (is_array($sitemap)) {
        $sitemap['pt_case_study_sitemap'] = 'on';
        update_option('rank-math-options-sitemap', $sitemap, false);
    }

    // Old shells that 404 / duplicate live cases (designer SEO notes 23 Oct).
    $legacy_map = [
        34 => 92, // sensibo → live Sensibo case
        35 => 91, // canadian-centre-for-addictions → live CCFA case
    ];

    foreach ($legacy_map as $old_id => $new_id) {
        $old = get_post((int) $old_id);
        $new = get_post((int) $new_id);
        if (!$old || !$new) {
            continue;
        }

        update_post_meta((int) $old_id, 'rank_math_robots', ['noindex', 'nofollow']);
        if ($old->post_status === 'publish') {
            wp_update_post([
                'ID'          => (int) $old_id,
                'post_status' => 'draft',
            ]);
        }
    }

    update_option('neamob_sitemap_hygiene_v2', '1', false);
    neamob_sitemap_clear_file_cache();
}
add_action('init', 'neamob_sitemap_hygiene_v2', 31);

/**
 * Public BI dashboard subpages: indexable, in sitemap.
 */
function neamob_sitemap_hygiene_v3(): void
{
    if (get_option('neamob_sitemap_hygiene_v3') === '1') {
        return;
    }

    $slugs = [
        'ecommerce-analytics-dashboards',
        'lead-generation-dashboard',
        'core-app-dashboards',
    ];

    foreach ($slugs as $slug) {
        $page = get_page_by_path($slug);
        if (!$page) {
            continue;
        }
        update_post_meta((int) $page->ID, 'rank_math_robots', ['index', 'follow']);
        if ($page->post_status !== 'publish') {
            wp_update_post([
                'ID'          => (int) $page->ID,
                'post_status' => 'publish',
            ]);
        }
    }

    update_option('neamob_sitemap_hygiene_v3', '1', false);
    neamob_sitemap_clear_file_cache();
}
add_action('init', 'neamob_sitemap_hygiene_v3', 32);

/**
 * 301 legacy case-study shells to live URLs.
 */
function neamob_legacy_case_study_redirects(): void
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return;
    }

    $map = [
        '/case-study/sensibo/' => '/case-study/scaling-sensibos-smart-home-business-35-profit-growth-through-performance-marketing/',
        '/case-study/canadian-centre-for-addictions/' => '/case-study/driving-qualified-leads-for-canadian-centre-for-addictions-through-strategic-digital-marketing/',
    ];

    $path = untrailingslashit(wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '') . '/';
    if (isset($map[$path])) {
        wp_safe_redirect(home_url($map[$path]), 301);
        exit;
    }
}
add_action('template_redirect', 'neamob_legacy_case_study_redirects', 1);
