<?php
/**
 * Client Logo Wall — managed in WP Admin (Client Logos).
 *
 * Non-technical editors: set Featured Image + Order + optional URL.
 * Theme assets under assets/logos/client-wall/ are only a seed/sync source.
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Client Logo CPT (homepage logo wall + portfolio marquee).
 */
function neamob_register_client_logo_cpt(): void
{
    register_post_type('client_logo', [
        'labels' => [
            'name'               => 'Client Logos',
            'singular_name'      => 'Client Logo',
            'add_new'            => 'Add Logo',
            'add_new_item'       => 'Add Client Logo',
            'edit_item'          => 'Edit Client Logo',
            'new_item'           => 'New Client Logo',
            'view_item'          => 'View Client Logo',
            'all_items'          => 'All Logos',
            'search_items'       => 'Search Logos',
            'not_found'          => 'No logos found — click “Add Logo”',
            'not_found_in_trash' => 'No logos in Trash',
            'menu_name'          => 'Client Logos',
        ],
        'description'         => 'Homepage logo wall + portfolio strip. Change Order number to reorder (0 = first).',
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 7,
        'menu_icon'           => 'dashicons-images-alt2',
        'supports'            => ['title', 'thumbnail', 'page-attributes'],
        'show_in_rest'        => true,
        // Editors/managers can fully manage logos without developer access.
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
    ]);
}
add_action('init', 'neamob_register_client_logo_cpt');

/**
 * Optional external link for a client logo.
 */
function neamob_register_client_logo_fields(): void
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_client_logo',
        'title' => 'Client Logo Settings',
        'fields' => [
            [
                'key' => 'field_client_logo_url',
                'label' => 'Website URL (optional)',
                'name' => 'client_logo_url',
                'type' => 'url',
                'instructions' => 'If set, the logo becomes a clickable link on the site.',
            ],
            [
                'key' => 'field_client_logo_on_dark',
                'label' => 'Logo on dark background (optional)',
                'name' => 'client_logo_on_dark',
                'type' => 'image',
                'return_format' => 'id',
                'preview_size' => 'medium',
                'library' => 'all',
                'instructions' => 'Light/white version for the portfolio redesign marquee (dark hero). Featured Image = dark version for the homepage logo wall.',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'client_logo',
                ],
            ],
        ],
    ]);
}
add_action('acf/init', 'neamob_register_client_logo_fields');

/**
 * Admin list: show logo preview + Order for managers.
 */
function neamob_client_logo_admin_columns(array $columns): array
{
    $new = [];
    $new['cb'] = $columns['cb'] ?? '';
    $new['neamob_logo'] = 'Logo';
    $new['title'] = 'Company name';
    $new['neamob_order'] = 'Order';
    $new['date'] = $columns['date'] ?? 'Date';
    return $new;
}
add_filter('manage_client_logo_posts_columns', 'neamob_client_logo_admin_columns');

function neamob_client_logo_admin_column_content(string $column, int $post_id): void
{
    if ($column === 'neamob_logo') {
        $thumb = get_the_post_thumbnail($post_id, [80, 40], [
            'style' => 'max-height:40px;width:auto;background:#f0f0f1;padding:4px;border-radius:4px;',
        ]);
        echo $thumb ?: '<span style="color:#999">No image — set Featured Image</span>';
        return;
    }
    if ($column === 'neamob_order') {
        $post = get_post($post_id);
        echo esc_html((string) ($post->menu_order ?? 0));
    }
}
add_action('manage_client_logo_posts_custom_column', 'neamob_client_logo_admin_column_content', 10, 2);

function neamob_client_logo_sortable_columns(array $columns): array
{
    $columns['neamob_order'] = 'menu_order';
    return $columns;
}
add_filter('manage_edit-client_logo_sortable_columns', 'neamob_client_logo_sortable_columns');

/**
 * Default admin list sort by Order ascending.
 */
function neamob_client_logo_admin_order(WP_Query $query): void
{
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->get('post_type') !== 'client_logo') {
        return;
    }
    if (!$query->get('orderby')) {
        $query->set('orderby', 'menu_order');
        $query->set('order', 'ASC');
    }
}
add_action('pre_get_posts', 'neamob_client_logo_admin_order');

/**
 * Help text on the list / edit screens.
 */
function neamob_client_logo_admin_help(): void
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'client_logo') {
        return;
    }
    echo '<div class="notice notice-info" style="padding:12px 16px;margin:12px 0;">'
        . '<strong>Client Logos — manage without a developer</strong>'
        . '<ol style="margin:8px 0 0 18px;">'
        . '<li><strong>Add Logo</strong> → company name in the Title field (what visitors see as alt text).</li>'
        . '<li>Upload the <strong>dark</strong> logo as <strong>Featured Image</strong> (homepage logo wall, light background).</li>'
        . '<li>Optional: <strong>Logo on dark background</strong> — light/white PNG for the portfolio redesign marquee.</li>'
        . '<li>Set <strong>Order</strong> in the Order box: <code>0</code> = first on the site, then 1, 2, 3…</li>'
        . '<li>Optional: Website URL — makes the logo clickable.</li>'
        . '<li><strong>Publish</strong> to show it. Move to Trash to remove it from the homepage &amp; portfolio.</li>'
        . '</ol>'
        . '<p style="margin:8px 0 0;">File names in Media Library do not matter — Featured Image + Order (+ optional on-dark image) do.</p>'
        . '</div>';
}
add_action('admin_notices', 'neamob_client_logo_admin_help');

/**
 * Require Featured Image for clarity.
 */
function neamob_client_logo_require_thumbnail(): void
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'client_logo') {
        return;
    }
    ?>
    <script>
    jQuery(function ($) {
        $('#post').on('submit', function (e) {
            if ($('#set-post-thumbnail img').length === 0 && $('#remove-post-thumbnail').length === 0) {
                // WP shows "Set featured image" link when empty
                if ($('#postimagediv img').length === 0) {
                    alert('Please set a Featured Image (the logo) before publishing.');
                    e.preventDefault();
                    $('#postimagediv').css('outline', '2px solid #d63638');
                }
            }
        });
    });
    </script>
    <?php
}
add_action('admin_footer-post.php', 'neamob_client_logo_require_thumbnail');
add_action('admin_footer-post-new.php', 'neamob_client_logo_require_thumbnail');

/**
 * Relabel Page Attributes → Display Order for managers.
 */
function neamob_client_logo_attributes_metabox(): void
{
    remove_meta_box('pageparentdiv', 'client_logo', 'side');
    add_meta_box(
        'neamob_client_logo_order',
        'Display Order',
        static function ($post): void {
            echo '<p style="margin:0 0 8px;">Lower number = earlier on the logo wall.<br><strong>0</strong> is first.</p>';
            echo '<label for="menu_order"><strong>Order</strong></label> ';
            echo '<input type="number" name="menu_order" id="menu_order" value="'
                . esc_attr((string) $post->menu_order)
                . '" style="width:100%;max-width:120px;">';
        },
        'client_logo',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'neamob_client_logo_attributes_metabox');

/**
 * Featured Image helper text for managers.
 */
function neamob_client_logo_thumbnail_html(string $content, int $post_id): string
{
    if (get_post_type($post_id) !== 'client_logo') {
        return $content;
    }
    return '<p style="margin-top:0"><strong>This image is what appears on the site.</strong></p>' . $content;
}
add_filter('admin_post_thumbnail_html', 'neamob_client_logo_thumbnail_html', 10, 2);

/**
 * Client logos for redesign homepage wall / portfolio.
 */
function neamob_get_client_logos(): array
{
    return get_posts([
        'post_type'      => 'client_logo',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    ]);
}

/**
 * Logo image URL for a surface.
 * - light: Featured Image (dark artwork on light homepage wall)
 * - dark: optional ACF light/white artwork for portfolio hero; falls back to Featured Image
 *
 * @return array{url:string,on_dark:bool}|null
 */
function neamob_get_client_logo_image($logo_post, string $surface = 'light'): ?array
{
    if (!$logo_post || empty($logo_post->ID)) {
        return null;
    }

    $post_id = (int) $logo_post->ID;
    $featured = get_the_post_thumbnail_url($post_id, 'full');

    if ($surface === 'dark') {
        $on_dark_id = get_field('client_logo_on_dark', $post_id);
        if (is_array($on_dark_id) && isset($on_dark_id['ID'])) {
            $on_dark_id = (int) $on_dark_id['ID'];
        }
        $on_dark_id = (int) $on_dark_id;
        if ($on_dark_id > 0) {
            $src = wp_get_attachment_image_src($on_dark_id, 'full');
            if ($src) {
                return [
                    'id' => $on_dark_id,
                    'url' => $src[0],
                    'width' => (int) $src[1],
                    'height' => (int) $src[2],
                    'on_dark' => true,
                ];
            }
        }
    }

    $thumb_id = (int) get_post_thumbnail_id($post_id);
    if ($thumb_id) {
        $src = wp_get_attachment_image_src($thumb_id, 'full');
        if ($src) {
            return [
                'id' => $thumb_id,
                'url' => $src[0],
                'width' => (int) $src[1],
                'height' => (int) $src[2],
                'on_dark' => false,
            ];
        }
    }

    if (!$featured) {
        return null;
    }

    return ['url' => $featured, 'on_dark' => false];
}

/**
 * Public URL of a WebP Express conversion if the file exists on disk.
 */
function neamob_webp_express_url_if_exists(string $url): string
{
    $url = preg_replace('/\?.*$/', '', $url);
    if (!is_string($url) || !preg_match('/\.(png|jpe?g)$/i', $url)) {
        return '';
    }
    $path = wp_make_link_relative($url);
    $path = ltrim((string) $path, '/');
    if ($path === '') {
        return '';
    }
    $express_rel = 'webp-express/webp-images/doc-root/' . $path . '.webp';
    $express_abs = trailingslashit(WP_CONTENT_DIR) . $express_rel;
    if (is_readable($express_abs)) {
        return content_url($express_rel);
    }
    $abs = ABSPATH . $path . '.webp';
    if (is_readable($abs)) {
        return $url . '.webp';
    }
    return '';
}

/**
 * Make sure a client-logo intermediate size and WebP exist (max 160px).
 *
 * @return array{url:string,webp:string,width:int,height:int}|null
 */
function neamob_ensure_client_logo_derivative(int $attachment_id): ?array
{
    $file = get_attached_file($attachment_id);
    if (!$file || !is_readable($file)) {
        return null;
    }

    $src = wp_get_attachment_image_src($attachment_id, 'client-logo');
    if (!$src) {
        $src = wp_get_attachment_image_src($attachment_id, 'full');
    }
    if (!$src) {
        return null;
    }

    $meta = wp_get_attachment_metadata($attachment_id);
    if (!is_array($meta)) {
        $meta = [];
    }
    $orig_w = (int) ($meta['width'] ?? $src[1]);
    $orig_h = (int) ($meta['height'] ?? $src[2]);
    $max    = 160;

    if (empty($meta['sizes']['client-logo']) && ($orig_w > $max || $orig_h > $max)) {
        $editor = wp_get_image_editor($file);
        if (!is_wp_error($editor)) {
            $editor->set_quality(80);
            $editor->resize($max, $max, false);
            $saved = $editor->save();
            if (!is_wp_error($saved) && !empty($saved['path'])) {
                $meta['sizes']['client-logo'] = [
                    'file'      => wp_basename($saved['file'] ?? $saved['path']),
                    'width'     => (int) $saved['width'],
                    'height'    => (int) $saved['height'],
                    'mime-type' => $saved['mime-type'] ?? 'image/png',
                ];
                wp_update_attachment_metadata($attachment_id, $meta);
                $src = [
                    $saved['url'] ?? trailingslashit(dirname($src[0])) . wp_basename($saved['path']),
                    (int) $saved['width'],
                    (int) $saved['height'],
                ];
            }
        }
    }

    $url  = $src[0];
    $path = wp_make_link_relative(preg_replace('/\?.*$/', '', $url));
    $path = ltrim((string) $path, '/');
    $png_abs = ABSPATH . $path;
    if (!is_readable($png_abs) && !empty($meta['sizes']['client-logo']['file'])) {
        $png_abs = trailingslashit(dirname($file)) . $meta['sizes']['client-logo']['file'];
        $url = trailingslashit(dirname($src[0])) . $meta['sizes']['client-logo']['file'];
        $path = ltrim(wp_make_link_relative($url), '/');
    }

    $webp_url = neamob_webp_express_url_if_exists($url);
    if ($webp_url === '' && is_readable($png_abs) && preg_match('/\.(png|jpe?g)$/i', $png_abs)) {
        $express_rel = 'webp-express/webp-images/doc-root/' . $path . '.webp';
        $express_abs = trailingslashit(WP_CONTENT_DIR) . $express_rel;
        if (!is_dir(dirname($express_abs))) {
            wp_mkdir_p(dirname($express_abs));
        }
        $editor = wp_get_image_editor($png_abs);
        if (!is_wp_error($editor)) {
            $editor->set_quality(80);
            $saved = $editor->save($express_abs, 'image/webp');
            if (!is_wp_error($saved) && is_readable($express_abs)) {
                $webp_url = content_url($express_rel);
            }
        }
        if ($webp_url === '' && function_exists('imagewebp')) {
            $ext = strtolower(pathinfo($png_abs, PATHINFO_EXTENSION));
            $im  = ($ext === 'png') ? @imagecreatefrompng($png_abs) : @imagecreatefromjpeg($png_abs);
            if ($im) {
                imagepalettetotruecolor($im);
                imagealphablending($im, true);
                imagesavealpha($im, true);
                if (@imagewebp($im, $express_abs, 80)) {
                    $webp_url = content_url($express_rel);
                }
                imagedestroy($im);
            }
        }
    }

    return [
        'url'    => $url,
        'webp'   => $webp_url,
        'width'  => (int) $src[1],
        'height' => (int) $src[2],
    ];
}

/**
 * <picture> (WebP + PNG/JPEG) for a client logo at the 160px size.
 */
function neamob_client_logo_img_html(int $attachment_id, string $alt, array $attr = []): string
{
    $files = neamob_ensure_client_logo_derivative($attachment_id);
    if (!$files) {
        return '';
    }
    $attr = array_merge([
        'alt'      => $alt,
        'loading'  => 'lazy',
        'decoding' => 'async',
        'width'    => $files['width'],
        'height'   => $files['height'],
    ], $attr);
    $img_attr = '';
    foreach ($attr as $name => $value) {
        if ($value === '' || $value === null) {
            continue;
        }
        $img_attr .= ' ' . $name . '="' . esc_attr((string) $value) . '"';
    }
    $img = '<img src="' . esc_url($files['url']) . '"' . $img_attr . '>';
    if ($files['webp'] !== '') {
        return '<picture><source srcset="' . esc_url($files['webp']) . '" type="image/webp">' . $img . '</picture>';
    }
    return $img;
}

/**
 * Generate 160px + WebP derivatives for every Client Logo featured image.
 *
 * @return array{ok:int,fail:int}
 */
function neamob_prepare_client_logo_derivatives(): array
{
    $ok = 0;
    $fail = 0;
    $posts = get_posts([
        'post_type'      => 'client_logo',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    foreach ($posts as $post) {
        $id = (int) get_post_thumbnail_id($post->ID);
        if ($id <= 0 || !neamob_ensure_client_logo_derivative($id)) {
            $fail++;
            continue;
        }
        $ok++;
    }
    return ['ok' => $ok, 'fail' => $fail, 'total' => count($posts)];
}

/**
 * Human title from numbered asset filename: "03-ilouz" → "Ilouz".
 */
function neamob_client_logo_title_from_basename(string $basename): string
{
    $name = preg_replace('/^\d+-/', '', $basename);
    $map = [
        'force'         => 'Force of Nature',
        'ilouz'         => 'Ilouz Group',
        'myq'           => 'myQ',
        'mm'            => 'MM',
        'ccfa'          => 'CCFA',
        'resim'         => 'ReSIM',
        're_sim'        => 'ReSIM',
        'taliasari'     => 'Talia Sari',
        'rentbase'      => 'RentBase',
        'bringiton'     => 'Bring It On',
        'junkineering'  => 'Junkineering',
        'playbox'       => 'PlayBox',
        'newdawn'       => 'New Dawn',
        'storquest'     => 'StorQuest',
        'tevaplanter'   => 'Tevaplanter',
        'nutrire'       => 'Nutrire',
        'taboola'       => 'Taboola',
        'accolade'      => 'Accolade',
        'weber'         => 'Weber',
        'kydeco'        => 'Kydeco',
    ];
    $key = strtolower($name);
    if (isset($map[$key])) {
        return $map[$key];
    }
    return ucwords(str_replace(['_', '-'], ' ', $name));
}

/**
 * Website URLs for logo wall / portfolio marquee — mirrored from homepage partner slider.
 * Empty string = intentionally no link (same as old homepage).
 *
 * @return array<string, string> title => url
 */
function neamob_client_logo_known_urls(): array
{
    return [
        'Weber'            => 'https://www.weber.com/',
        'Accolade'         => 'https://www.accoladerecovery.com/',
        'Force of Nature'  => 'https://forceofnature.com/',
        'Ilouz Group'      => 'https://ilouzgroup.co.il/',
        'myQ'              => 'https://www.myq.com/',
        'Nutrire'          => 'https://nutrire.com/',
        'Taboola'          => 'https://www.taboola.com/',
        'Athletico'        => 'https://www.athletico.com/',
        'StorQuest'        => 'https://www.storquest.com/',
        'Sandstone'        => 'https://www.sandstonecare.com/',
        'CCFA'             => 'https://canadiancentreforaddictions.org/',
        'Sensibo'          => 'https://sensibo.com/',
        'New Dawn'         => 'https://newdawnconstruction.org/',
        'ReSIM'            => 'https://esimplans.com/',
        'Tevaplanter'      => 'https://tevaplanter.com/',
        'Blyp'             => '',
        'Talia Sari'       => 'https://taliasari.com/',
        'RentBase'         => '',
        'Rupert'           => '',
        'MM'               => 'https://matthew-mercury.com/',
        'Upright'          => 'https://www.uprightpose.com/',
        'Buff'             => 'https://www.buff.game/',
        'Crowded'          => '',
        'Feelbe'           => 'https://feelbe.com/',
        'Murka'            => 'https://murka.com/',
        'Bring It On'      => 'https://www.bringiton.games/',
        'Mayu'             => '',
        'Junkineering'     => 'https://www.junkineering.io/',
        'Funzy'            => 'https://www.funzy.games/',
        'PlayBox'          => '',
        'Kydeco'           => 'https://kydeco.com/',
    ];
}

/**
 * Fill client_logo_url from known homepage map.
 * $force=true overwrites; false only fills empty fields.
 *
 * @return array{set:int,skipped:int,unknown:int}
 */
function neamob_client_logo_apply_known_urls(bool $force = false): array
{
    $stats = ['set' => 0, 'skipped' => 0, 'unknown' => 0];
    $map = neamob_client_logo_known_urls();
    $logos = neamob_get_client_logos();
    foreach ($logos as $post) {
        $title = $post->post_title;
        if (!array_key_exists($title, $map)) {
            $stats['unknown']++;
            continue;
        }
        $current = (string) (get_field('client_logo_url', $post->ID) ?: get_post_meta($post->ID, 'client_logo_url', true) ?: '');
        $next = $map[$title];
        if (!$force && $current !== '') {
            $stats['skipped']++;
            continue;
        }
        update_field('client_logo_url', $next, $post->ID);
        update_post_meta($post->ID, 'client_logo_url', $next);
        $stats['set']++;
    }
    return $stats;
}

/**
 * Attach (or replace) featured image from a local file path.
 */
function neamob_client_logo_set_thumbnail_from_file(int $post_id, string $file_path, string $title): bool
{
    if (!file_exists($file_path)) {
        return false;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $upload_dir = wp_upload_dir();
    if (!empty($upload_dir['error'])) {
        return false;
    }

    $filename = sanitize_file_name(basename($file_path));
    $dest = trailingslashit($upload_dir['path']) . wp_unique_filename($upload_dir['path'], $filename);
    if (!copy($file_path, $dest)) {
        return false;
    }

    $filetype = wp_check_filetype($filename);
    $attachment_id = wp_insert_attachment([
        'post_mime_type' => $filetype['type'] ?: 'image/png',
        'post_title'     => $title,
        'post_content'   => '',
        'post_status'    => 'inherit',
    ], $dest, $post_id);

    if (is_wp_error($attachment_id)) {
        return false;
    }

    $attach_data = wp_generate_attachment_metadata($attachment_id, $dest);
    wp_update_attachment_metadata($attachment_id, $attach_data);

    $old = get_post_thumbnail_id($post_id);
    set_post_thumbnail($post_id, $attachment_id);
    if ($old && (int) $old !== (int) $attachment_id) {
        // Keep old file in media library (managers may reuse); do not force-delete.
    }

    return true;
}

/**
 * Sync CPT from numbered PNGs in assets/logos/client-wall/
 * Order = filename number (00, 01, …). Title = readable name (filename ≠ artwork).
 *
 * @return array{created:int,updated:int,trashed:int,files:int}
 */
function neamob_sync_client_logos_from_assets(bool $trash_missing = true): array
{
    $dir = get_template_directory() . '/assets/logos/client-wall';
    $result = ['created' => 0, 'updated' => 0, 'trashed' => 0, 'files' => 0];
    if (!is_dir($dir)) {
        return $result;
    }

    $files = glob($dir . '/*.png') ?: [];
    // Prefer numbered files; natural sort → display order.
    // Skip *-on-dark.png variants (attached via ACF, not separate CPT rows).
    $files = array_values(array_filter($files, static function ($path) {
        if (!preg_match('/\/\d+-/', $path)) {
            return false;
        }
        return !str_ends_with(strtolower(basename($path)), '-on-dark.png');
    }));
    sort($files, SORT_NATURAL | SORT_FLAG_CASE);
    $result['files'] = count($files);

    $keep_ids = [];

    foreach ($files as $order => $file_path) {
        $basename = pathinfo($file_path, PATHINFO_FILENAME);
        $title = neamob_client_logo_title_from_basename($basename);
        $slug_key = sanitize_title($title);

        $existing = get_posts([
            'post_type'      => 'client_logo',
            'title'          => $title,
            'posts_per_page' => 1,
            'post_status'    => ['publish', 'draft', 'pending', 'private'],
        ]);

        if (!$existing) {
            // Fallback: match by slug-like title
            $existing = get_posts([
                'post_type'      => 'client_logo',
                'name'           => $slug_key,
                'posts_per_page' => 1,
                'post_status'    => ['publish', 'draft', 'pending', 'private'],
            ]);
        }

        if ($existing) {
            $post_id = (int) $existing[0]->ID;
            wp_update_post([
                'ID'          => $post_id,
                'post_title'  => $title,
                'post_status' => 'publish',
                'menu_order'  => $order,
            ]);
            $result['updated']++;
        } else {
            $post_id = wp_insert_post([
                'post_title'  => $title,
                'post_type'   => 'client_logo',
                'post_status' => 'publish',
                'menu_order'  => $order,
            ], true);
            if (is_wp_error($post_id)) {
                continue;
            }
            $result['created']++;
        }

        neamob_client_logo_set_thumbnail_from_file((int) $post_id, $file_path, $title);
        $keep_ids[] = (int) $post_id;
    }

    if ($trash_missing && $keep_ids) {
        $all = get_posts([
            'post_type'      => 'client_logo',
            'posts_per_page' => -1,
            'post_status'    => ['publish', 'draft'],
            'fields'         => 'ids',
        ]);
        foreach ($all as $id) {
            if (!in_array((int) $id, $keep_ids, true)) {
                wp_trash_post((int) $id);
                $result['trashed']++;
            }
        }
    }

    // Restore / fill website links from homepage partner map (does not wipe existing).
    neamob_client_logo_apply_known_urls(false);

    return $result;
}

/**
 * One-time / empty-db seed: only if no logos exist yet.
 */
function neamob_seed_client_logos_from_assets(): void
{
    if (get_posts(['post_type' => 'client_logo', 'posts_per_page' => 1, 'post_status' => 'any'])) {
        return;
    }
    neamob_sync_client_logos_from_assets(false);
}
add_action('after_setup_theme', 'neamob_seed_client_logos_from_assets', 25);

/**
 * Tools → Sync Client Logos (for admins after replacing asset files).
 */
function neamob_register_client_logo_sync_tool(): void
{
    add_management_page(
        'Sync Client Logos',
        'Sync Client Logos',
        'manage_options',
        'neamob-sync-client-logos',
        'neamob_render_client_logo_sync_tool'
    );
}
add_action('admin_menu', 'neamob_register_client_logo_sync_tool');

function neamob_render_client_logo_sync_tool(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $done = null;
    if (isset($_POST['neamob_sync_logos']) && check_admin_referer('neamob_sync_client_logos')) {
        $done = neamob_sync_client_logos_from_assets(true);
    }

    echo '<div class="wrap"><h1>Sync Client Logos</h1>';
    echo '<p>Rebuilds logos from theme files <code>assets/logos/client-wall/NN-name.png</code> '
        . '(number = order on the site). Managers should normally edit logos under '
        . '<strong>Client Logos</strong> without using this tool.</p>';
    if ($done) {
        echo '<div class="notice notice-success"><p>Synced. Files: '
            . (int) $done['files'] . ', created: ' . (int) $done['created']
            . ', updated: ' . (int) $done['updated']
            . ', trashed extras: ' . (int) $done['trashed'] . '.</p></div>';
    }
    echo '<form method="post">';
    wp_nonce_field('neamob_sync_client_logos');
    echo '<p><button type="submit" name="neamob_sync_logos" class="button button-primary">Sync from theme assets now</button></p>';
    echo '</form></div>';
}

/**
 * Service card icon config for homepage redesign.
 */
function neamob_get_service_card_icon(string $slug): array
{
    $icons = [
        'creative-design' => [
            'file'  => 'pin.svg',
            'color' => '#8A6AFF',
            'bg'    => 'rgba(138, 106, 255, 0.12)',
        ],
        'media-campaigns' => [
            'file'  => 'monitor.svg',
            'color' => '#00C853',
            'bg'    => 'rgba(0, 200, 83, 0.12)',
        ],
        'data-analytics-insights' => [
            'file'  => 'bar-chart.svg',
            'color' => '#0094FF',
            'bg'    => 'rgba(0, 148, 255, 0.12)',
        ],
        'growth-strategy-planning' => [
            'file'  => 'chart-line.svg',
            'color' => '#FF7A00',
            'bg'    => 'rgba(255, 122, 0, 0.12)',
        ],
    ];

    $base = get_template_directory_uri() . '/assets/icons/redesign/';
    $config = $icons[$slug] ?? [
        'file'  => 'bar-chart.svg',
        'color' => '#0094FF',
        'bg'    => 'rgba(0, 148, 255, 0.12)',
    ];
    $config['url'] = $base . $config['file'];

    return $config;
}

/**
 * Service pages order for redesign homepage grid.
 */
function neamob_get_redesign_service_pages(): array
{
    $slugs = [
        'creative-design',
        'media-campaigns',
        'data-analytics-insights',
        'growth-strategy-planning',
    ];

    $pages = [];
    foreach ($slugs as $slug) {
        $page = get_page_by_path('services/' . $slug);
        if (!$page) {
            $page = get_page_by_path($slug);
        }
        if ($page) {
            $pages[] = $page;
        }
    }

    return $pages;
}

/**
 * Ensure CF7 "Home CTA Short" form exists (redesign homepage).
 */
function neamob_ensure_home_cta_short_form(): void
{
    if (!class_exists('WPCF7_ContactForm')) {
        return;
    }

    $existing = get_posts([
        'post_type'      => 'wpcf7_contact_form',
        'title'          => 'Home CTA Short',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    ]);

    $form_markup = <<<'CF7'
<div class="cta-short-form__row">
<div class="cta-short-form__field">
<label><span class="required">*</span>Full name</label>
[text* full-name placeholder "John Doe"]
</div>
<div class="cta-short-form__field">
<label><span class="required">*</span>Email</label>
[email* your-email placeholder "john@mail.com"]
</div>
<div class="cta-short-form__field">
<label><span class="required">*</span>Interest</label>
[select* your-interest first_as_label "Select..." "Strategy & Planning" "Analytics & Reporting" "Creative & Design" "Media Buying" "Other"]
</div>
<div class="cta-short-form__submit">
[submit "Submit"]
</div>
</div>

[recaptcha]
CF7;

    if (!empty($existing)) {
        update_post_meta($existing[0]->ID, '_form', $form_markup);
        return;
    }

    $form_id = wp_insert_post([
        'post_type'   => 'wpcf7_contact_form',
        'post_title'  => 'Home CTA Short',
        'post_status' => 'publish',
    ], true);

    if (is_wp_error($form_id)) {
        return;
    }

    $mail = [
        'active'             => true,
        'subject'            => 'Home CTA Short — [full-name]',
        'sender'             => 'neamob@twyx.us',
        'recipient'          => 'twyx.us@gmail.com',
        'body'               => "Name: [full-name]\nEmail: [your-email]\nInterest: [your-interest]\n",
        'additional_headers' => 'Reply-To: [your-email]',
        'attachments'        => '',
        'use_html'           => false,
    ];

    update_post_meta($form_id, '_form', $form_markup);
    update_post_meta($form_id, '_mail', $mail);
    update_post_meta($form_id, '_mail_2', ['active' => false]);
    update_post_meta($form_id, '_messages', [
        'mail_sent_ok'     => 'Thank you! Our team will get back to you within 48 hours.',
        'mail_sent_ng'     => 'There was an error. Please try again.',
        'validation_error' => 'Please check the highlighted fields.',
    ]);
}
add_action('init', 'neamob_ensure_home_cta_short_form', 20);

/**
 * CF7 wraps every line in <p>/<br> — breaks redesign label→input gap.
 */
function neamob_cf7_disable_autop($autop)
{
    if ((function_exists('neamob_is_redesign_active') && neamob_is_redesign_active())
        || (function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview())) {
        return false;
    }
    return $autop;
}
add_filter('wpcf7_autop_or_not', 'neamob_cf7_disable_autop');

/**
 * Get Home CTA Short CF7 form ID.
 */
function neamob_get_home_cta_short_form_id(): int
{
    $posts = get_posts([
        'post_type'      => 'wpcf7_contact_form',
        'title'          => 'Home CTA Short',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'fields'         => 'ids',
    ]);

    return !empty($posts) ? (int) $posts[0] : 0;
}
