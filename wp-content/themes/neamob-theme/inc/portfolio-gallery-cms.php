<?php
/**
 * Portfolio gallery (redesign) — editable from WP admin.
 *
 * Storage: page meta `_neamob_portfolio_gallery_v2` = list of
 *   { id: attachment_id, client, title, industry, source_file? }
 *
 * Front falls back to assets/images/portfolio-redesign/gallery-data.json
 * if meta is empty (safety net — never silently wipe the live gallery).
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

const NEAMOB_PG_META = '_neamob_portfolio_gallery_v2';
const NEAMOB_PG_SOURCE_META = '_neamob_pg_source_file';

/**
 * Industry tabs used by portfolio-v2 filters.
 *
 * @return string[]
 */
function neamob_portfolio_gallery_industries() {
    return ['DTC & E-com', 'Health & Wellness', 'Apps & Tech'];
}

/**
 * Absolute path to theme gallery-data.json (read-only source / fallback).
 */
function neamob_portfolio_gallery_json_path() {
    return get_template_directory() . '/assets/images/portfolio-redesign/gallery-data.json';
}

/**
 * Portfolio page IDs that host the gallery metabox.
 *
 * @return int[]
 */
function neamob_portfolio_gallery_page_ids() {
    $ids = [];
    foreach (['portfolio', 'portfolio-redesign'] as $slug) {
        $p = get_page_by_path($slug);
        if ($p) {
            $ids[] = (int) $p->ID;
        }
    }
    return array_values(array_unique(array_filter($ids)));
}

/**
 * Normalize raw meta / JSON rows into front-end item shape.
 *
 * @param array $row
 * @return array|null
 */
function neamob_portfolio_gallery_normalize_item(array $row) {
    $url = isset($row['url']) ? (string) $row['url'] : '';
    $attachment_id = isset($row['id']) ? (int) $row['id'] : 0;

    if ($attachment_id > 0) {
        $mime = get_post_mime_type($attachment_id);
        $is_video = $mime && strpos($mime, 'video/') === 0;
        $att_url = $is_video
            ? wp_get_attachment_url($attachment_id)
            : wp_get_attachment_image_url($attachment_id, 'full');
        if (!$att_url) {
            return null;
        }
        $url = $att_url;
    } elseif ($url === '') {
        return null;
    } else {
        $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?: $url, PATHINFO_EXTENSION));
        $is_video = in_array($ext, ['mp4', 'mov', 'webm'], true);
    }

    $industry = isset($row['industry']) ? (string) $row['industry'] : '';
    $media = isset($row['media']) ? (string) $row['media'] : (isset($row['category']) ? (string) $row['category'] : 'static');
    // Front filter uses sanitized industry as data-category.
    if (in_array($media, ['static', 'video', 'ugc-video'], true) && $industry !== '') {
        // keep media type separately; category for tabs = industry slug
    }

    return [
        'id'          => $attachment_id,
        'url'         => $url,
        'client'      => isset($row['client']) ? (string) $row['client'] : '',
        'title'       => isset($row['title']) ? (string) $row['title'] : '',
        'industry'    => $industry,
        'category'    => sanitize_title($industry !== '' ? $industry : 'all'),
        'media'       => $media,
        'is_video'    => !empty($is_video),
        'source_file' => isset($row['source_file']) ? (string) $row['source_file'] : (isset($row['file']) ? (string) $row['file'] : ''),
    ];
}

/**
 * Items from gallery-data.json (theme assets). Never mutates the file.
 *
 * @return array[]
 */
function neamob_portfolio_gallery_items_from_json() {
    $path = neamob_portfolio_gallery_json_path();
    if (!is_readable($path)) {
        return [];
    }
    $decoded = json_decode((string) file_get_contents($path), true);
    if (!is_array($decoded)) {
        return [];
    }

    $assets_dir = get_template_directory() . '/assets/images/portfolio-redesign';
    $assets_url = get_template_directory_uri() . '/assets/images/portfolio-redesign';
    $items = [];

    foreach ($decoded as $row) {
        if (empty($row['file'])) {
            continue;
        }
        $file = (string) $row['file'];
        $abs = $assets_dir . '/' . $file;
        if (!is_file($abs)) {
            continue;
        }
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $normalized = neamob_portfolio_gallery_normalize_item([
            'url'         => $assets_url . '/' . $file,
            'client'      => $row['client'] ?? '',
            'title'       => $row['title'] ?? '',
            'industry'    => $row['industry'] ?? '',
            'media'       => $row['category'] ?? 'static',
            'source_file' => $file,
            'is_video'    => in_array($ext, ['mp4', 'mov', 'webm'], true),
        ]);
        if ($normalized) {
            $items[] = $normalized;
        }
    }

    return $items;
}

/**
 * Raw CMS rows from page meta (attachment-backed).
 *
 * @param int $post_id
 * @return array[]
 */
function neamob_portfolio_gallery_get_raw($post_id) {
    $raw = get_post_meta((int) $post_id, NEAMOB_PG_META, true);
    if (!is_array($raw)) {
        return [];
    }
    $out = [];
    foreach ($raw as $row) {
        if (!is_array($row)) {
            continue;
        }
        $id = isset($row['id']) ? (int) $row['id'] : 0;
        if ($id <= 0 || get_post_type($id) !== 'attachment') {
            continue;
        }
        $out[] = [
            'id'          => $id,
            'client'      => isset($row['client']) ? (string) $row['client'] : '',
            'title'       => isset($row['title']) ? (string) $row['title'] : '',
            'industry'    => isset($row['industry']) ? (string) $row['industry'] : '',
            'source_file' => isset($row['source_file']) ? (string) $row['source_file'] : '',
        ];
    }
    return $out;
}

/**
 * Front-end gallery items: CMS first, JSON fallback if CMS empty.
 *
 * @param int|null $post_id Portfolio page ID (defaults to current /portfolio/).
 * @return array[]
 */
function neamob_get_portfolio_gallery_v2_items($post_id = null) {
    if (!$post_id) {
        $page = get_page_by_path('portfolio');
        $post_id = $page ? (int) $page->ID : (int) get_the_ID();
    }

    $cms = neamob_portfolio_gallery_get_raw($post_id);
    if (!empty($cms)) {
        $items = [];
        foreach ($cms as $row) {
            $n = neamob_portfolio_gallery_normalize_item($row);
            if ($n) {
                $items[] = $n;
            }
        }
        if (!empty($items)) {
            return $items;
        }
    }

    return neamob_portfolio_gallery_items_from_json();
}

/**
 * Find existing attachment imported from a theme source filename.
 *
 * @param string $filename
 * @return int
 */
function neamob_portfolio_gallery_find_attachment_by_source($filename) {
    $filename = basename((string) $filename);
    if ($filename === '') {
        return 0;
    }
    $q = new WP_Query([
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_key'       => NEAMOB_PG_SOURCE_META,
        'meta_value'     => $filename,
        'no_found_rows'  => true,
    ]);
    return !empty($q->posts[0]) ? (int) $q->posts[0] : 0;
}

/**
 * Copy a theme gallery file into uploads/portfolio-gallery and create attachment.
 *
 * @param string $filename Basename under assets/images/portfolio-redesign/
 * @return int|\WP_Error Attachment ID
 */
function neamob_portfolio_gallery_import_file($filename) {
    $filename = basename((string) $filename);
    $existing = neamob_portfolio_gallery_find_attachment_by_source($filename);
    if ($existing) {
        return $existing;
    }

    $src = get_template_directory() . '/assets/images/portfolio-redesign/' . $filename;
    if (!is_file($src)) {
        return new WP_Error('missing_file', 'Source file not found: ' . $filename);
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $upload = wp_upload_dir();
    if (!empty($upload['error'])) {
        return new WP_Error('upload_dir', $upload['error']);
    }

    $dest_dir = trailingslashit($upload['basedir']) . 'portfolio-gallery';
    if (!wp_mkdir_p($dest_dir)) {
        return new WP_Error('mkdir', 'Cannot create portfolio-gallery upload dir');
    }

    $dest = $dest_dir . '/' . $filename;
    if (!file_exists($dest)) {
        if (!@copy($src, $dest)) {
            return new WP_Error('copy', 'Failed to copy ' . $filename);
        }
    }

    $filetype = wp_check_filetype($filename, null);
    $attachment = [
        'post_mime_type' => $filetype['type'] ?: 'application/octet-stream',
        'post_title'     => preg_replace('/\.[^.]+$/', '', $filename),
        'post_content'   => '',
        'post_status'    => 'inherit',
    ];

    $attach_id = wp_insert_attachment($attachment, $dest);
    if (is_wp_error($attach_id) || !$attach_id) {
        return is_wp_error($attach_id) ? $attach_id : new WP_Error('insert', 'wp_insert_attachment failed');
    }

    $mime = $filetype['type'] ?: '';
    if ($mime && strpos($mime, 'image/') === 0) {
        $meta = wp_generate_attachment_metadata($attach_id, $dest);
        if ($meta) {
            wp_update_attachment_metadata($attach_id, $meta);
        }
    }

    update_post_meta($attach_id, NEAMOB_PG_SOURCE_META, $filename);

    return (int) $attach_id;
}

/**
 * Import gallery-data.json into page meta. Idempotent.
 *
 * @param int  $post_id
 * @param bool $force Re-write meta even if already populated.
 * @return array{ok:bool,count:int,items:array,errors:string[],skipped:bool}
 */
function neamob_portfolio_gallery_import_from_json($post_id, $force = false) {
    $post_id = (int) $post_id;
    $result = [
        'ok'      => false,
        'count'   => 0,
        'items'   => [],
        'errors'  => [],
        'skipped' => false,
    ];

    $existing = neamob_portfolio_gallery_get_raw($post_id);
    if (!$force && !empty($existing)) {
        $result['ok'] = true;
        $result['skipped'] = true;
        $result['count'] = count($existing);
        $result['items'] = $existing;
        return $result;
    }

    $path = neamob_portfolio_gallery_json_path();
    if (!is_readable($path)) {
        $result['errors'][] = 'gallery-data.json not readable';
        return $result;
    }
    $decoded = json_decode((string) file_get_contents($path), true);
    if (!is_array($decoded)) {
        $result['errors'][] = 'gallery-data.json invalid JSON';
        return $result;
    }

    $items = [];
    foreach ($decoded as $row) {
        if (empty($row['file'])) {
            continue;
        }
        $file = (string) $row['file'];
        $attach = neamob_portfolio_gallery_import_file($file);
        if (is_wp_error($attach)) {
            $result['errors'][] = $file . ': ' . $attach->get_error_message();
            continue;
        }
        $items[] = [
            'id'          => (int) $attach,
            'client'      => isset($row['client']) ? (string) $row['client'] : '',
            'title'       => isset($row['title']) ? (string) $row['title'] : '',
            'industry'    => isset($row['industry']) ? (string) $row['industry'] : '',
            'source_file' => $file,
        ];
        update_post_meta((int) $attach, '_wp_attachment_image_alt', isset($row['title']) ? (string) $row['title'] : $file);
    }

    if (count($items) !== count($decoded)) {
        $result['errors'][] = sprintf(
            'Import incomplete: expected %d items, got %d',
            count($decoded),
            count($items)
        );
        // Do not write partial meta — keep JSON fallback on front.
        return $result;
    }

    // Fingerprint: same client+title+source order as JSON.
    foreach ($decoded as $i => $row) {
        if (($items[$i]['client'] ?? '') !== (string) ($row['client'] ?? '')
            || ($items[$i]['title'] ?? '') !== (string) ($row['title'] ?? '')
            || ($items[$i]['source_file'] ?? '') !== (string) ($row['file'] ?? '')
        ) {
            $result['errors'][] = 'Fingerprint mismatch at index ' . $i;
            return $result;
        }
    }

    update_post_meta($post_id, NEAMOB_PG_META, $items);
    $result['ok'] = true;
    $result['count'] = count($items);
    $result['items'] = $items;
    return $result;
}

/**
 * Verify CMS gallery matches JSON fingerprint (client|title|file).
 *
 * @param int $post_id
 * @return array{ok:bool,cms:int,json:int,missing:string[],extra:string[],mismatch:string[]}
 */
function neamob_portfolio_gallery_verify($post_id) {
    $json_items = neamob_portfolio_gallery_items_from_json();
    $cms_raw = neamob_portfolio_gallery_get_raw($post_id);
    $report = [
        'ok'       => false,
        'cms'      => count($cms_raw),
        'json'     => count($json_items),
        'missing'  => [],
        'extra'    => [],
        'mismatch' => [],
    ];

    $json_keys = [];
    foreach ($json_items as $i => $row) {
        $json_keys[$i] = ($row['source_file'] ?? '') . '|' . ($row['client'] ?? '') . '|' . ($row['title'] ?? '');
    }
    $cms_keys = [];
    foreach ($cms_raw as $i => $row) {
        $cms_keys[$i] = ($row['source_file'] ?? '') . '|' . ($row['client'] ?? '') . '|' . ($row['title'] ?? '');
    }

    if (count($json_keys) !== count($cms_keys)) {
        $report['mismatch'][] = 'count differs';
    }
    $n = min(count($json_keys), count($cms_keys));
    for ($i = 0; $i < $n; $i++) {
        if ($json_keys[$i] !== $cms_keys[$i]) {
            $report['mismatch'][] = 'index ' . $i . ': json=' . $json_keys[$i] . ' cms=' . $cms_keys[$i];
        }
    }

    // Also verify every CMS attachment resolves to a URL.
    foreach ($cms_raw as $row) {
        $n = neamob_portfolio_gallery_normalize_item($row);
        if (!$n || empty($n['url'])) {
            $report['missing'][] = 'attachment ' . ($row['id'] ?? '?');
        }
    }

    $report['ok'] = empty($report['mismatch']) && empty($report['missing'])
        && $report['cms'] === $report['json'] && $report['json'] > 0;

    return $report;
}

/* -------------------------------------------------------------------------- */
/* Admin metabox                                                              */
/* -------------------------------------------------------------------------- */

function neamob_portfolio_gallery_register_metabox() {
    global $post;
    if (!$post) {
        return;
    }
    $ids = neamob_portfolio_gallery_page_ids();
    if (!in_array((int) $post->ID, $ids, true)) {
        return;
    }

    add_meta_box(
        'neamob_portfolio_gallery_v2',
        'Portfolio Gallery (slider)',
        'neamob_portfolio_gallery_render_metabox',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_page', 'neamob_portfolio_gallery_register_metabox', 20);

/**
 * Hide legacy Static/Video/UGC boxes on portfolio pages — they do not feed redesign.
 */
function neamob_portfolio_gallery_remove_legacy_metaboxes() {
    foreach (neamob_portfolio_gallery_page_ids() as $pid) {
        remove_meta_box('neamob_portfolio_static', 'page', 'normal');
        remove_meta_box('neamob_portfolio_video', 'page', 'normal');
        remove_meta_box('neamob_portfolio_ugc', 'page', 'normal');
    }
}
add_action('add_meta_boxes_page', 'neamob_portfolio_gallery_remove_legacy_metaboxes', 30);

function neamob_portfolio_gallery_render_metabox($post) {
    $items = neamob_portfolio_gallery_get_raw($post->ID);
    $industries = neamob_portfolio_gallery_industries();
    wp_nonce_field('neamob_portfolio_gallery_v2_save', 'neamob_portfolio_gallery_v2_nonce');

    $json_count = count(neamob_portfolio_gallery_items_from_json());
    $source = !empty($items) ? 'admin (media library)' : 'fallback: gallery-data.json (' . $json_count . ' items — import to edit here)';
    ?>
    <p style="margin:0 0 12px;">
        <strong>Source now:</strong> <?php echo esc_html($source); ?><br>
        <span style="color:#646970;">Add / reorder / edit slides here. Client, title and industry show on the card. Videos open in the lightbox.</span>
    </p>
    <?php if (empty($items) && $json_count > 0): ?>
        <p>
            <button type="button" class="button button-primary" id="neamob-pg-import-json">
                Import current <?php echo (int) $json_count; ?> slides into Media Library
            </button>
            <span class="spinner" id="neamob-pg-import-spinner" style="float:none;margin:0 0 0 8px;"></span>
            <span id="neamob-pg-import-msg" style="margin-left:8px;"></span>
        </p>
    <?php endif; ?>

    <div id="neamob-pg-wrap" data-industries="<?php echo esc_attr(wp_json_encode($industries)); ?>">
        <input type="hidden" name="<?php echo esc_attr(NEAMOB_PG_META); ?>" id="neamob-pg-json" value="<?php echo esc_attr(wp_json_encode($items)); ?>">
        <ul id="neamob-pg-list" class="neamob-pg-list">
            <?php foreach ($items as $item):
                $id = (int) $item['id'];
                $mime = get_post_mime_type($id);
                $is_video = $mime && strpos($mime, 'video/') === 0;
                $thumb = $is_video
                    ? (wp_get_attachment_url($id) ?: '')
                    : (wp_get_attachment_image_url($id, 'thumbnail') ?: wp_get_attachment_url($id));
                if (!$thumb) {
                    continue;
                }
                ?>
                <li class="neamob-pg-item" data-id="<?php echo esc_attr((string) $id); ?>" data-source-file="<?php echo esc_attr($item['source_file'] ?? ''); ?>">
                    <div class="neamob-pg-thumb">
                        <?php if ($is_video): ?>
                            <video src="<?php echo esc_url($thumb); ?>#t=0.5" muted preload="metadata"></video>
                            <span class="neamob-pg-badge">VIDEO</span>
                        <?php else: ?>
                            <img src="<?php echo esc_url($thumb); ?>" alt="">
                        <?php endif; ?>
                    </div>
                    <div class="neamob-pg-fields">
                        <label>Client
                            <input type="text" class="neamob-pg-client widefat" value="<?php echo esc_attr($item['client'] ?? ''); ?>">
                        </label>
                        <label>Title
                            <textarea class="neamob-pg-title widefat" rows="2"><?php echo esc_textarea($item['title'] ?? ''); ?></textarea>
                        </label>
                        <label>Industry
                            <select class="neamob-pg-industry">
                                <?php foreach ($industries as $ind): ?>
                                    <option value="<?php echo esc_attr($ind); ?>" <?php selected($item['industry'] ?? '', $ind); ?>><?php echo esc_html($ind); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <button type="button" class="button-link-delete neamob-pg-remove" aria-label="Remove">&times;</button>
                </li>
            <?php endforeach; ?>
        </ul>
        <p>
            <button type="button" class="button" id="neamob-pg-add">Add media</button>
        </p>
    </div>
    <?php
}

function neamob_portfolio_gallery_save($post_id) {
    if (!isset($_POST['neamob_portfolio_gallery_v2_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['neamob_portfolio_gallery_v2_nonce'])), 'neamob_portfolio_gallery_v2_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (!isset($_POST[NEAMOB_PG_META])) {
        return;
    }

    $raw = wp_unslash($_POST[NEAMOB_PG_META]); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    $decoded = json_decode(is_string($raw) ? $raw : '', true);
    if (!is_array($decoded)) {
        return;
    }

    $industries = neamob_portfolio_gallery_industries();
    $clean = [];
    foreach ($decoded as $row) {
        if (!is_array($row)) {
            continue;
        }
        $id = isset($row['id']) ? (int) $row['id'] : 0;
        if ($id <= 0 || get_post_type($id) !== 'attachment') {
            continue;
        }
        $industry = isset($row['industry']) ? (string) $row['industry'] : '';
        if (!in_array($industry, $industries, true)) {
            $industry = $industries[0];
        }
        $clean[] = [
            'id'          => $id,
            'client'      => sanitize_text_field($row['client'] ?? ''),
            'title'       => sanitize_textarea_field($row['title'] ?? ''),
            'industry'    => $industry,
            'source_file' => sanitize_file_name($row['source_file'] ?? ''),
        ];
    }

    update_post_meta($post_id, NEAMOB_PG_META, $clean);
}
add_action('save_post_page', 'neamob_portfolio_gallery_save');

function neamob_portfolio_gallery_admin_assets($hook) {
    if ($hook !== 'post.php' && $hook !== 'post-new.php') {
        return;
    }
    if (get_post_type() !== 'page') {
        return;
    }
    $post_id = isset($_GET['post']) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ($post_id && !in_array($post_id, neamob_portfolio_gallery_page_ids(), true)) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');

    $css = '
    .neamob-pg-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px}
    .neamob-pg-item{display:flex;gap:12px;align-items:flex-start;padding:12px;border:1px solid #c3c4c7;border-radius:4px;background:#fff;position:relative;cursor:move}
    .neamob-pg-thumb{width:96px;height:96px;flex:0 0 96px;border-radius:4px;overflow:hidden;background:#1d2327;position:relative}
    .neamob-pg-thumb img,.neamob-pg-thumb video{width:100%;height:100%;object-fit:cover;display:block}
    .neamob-pg-badge{position:absolute;bottom:4px;left:4px;background:rgba(0,0,0,.7);color:#fff;font-size:10px;padding:2px 6px;border-radius:3px}
    .neamob-pg-fields{flex:1;display:flex;flex-direction:column;gap:6px;min-width:0}
    .neamob-pg-fields label{display:block;font-weight:600;font-size:12px}
    .neamob-pg-fields input,.neamob-pg-fields textarea,.neamob-pg-fields select{font-weight:400;margin-top:2px}
    .neamob-pg-remove{position:absolute;top:6px;right:8px;font-size:20px;text-decoration:none;color:#b32d2e}
    .neamob-pg-item.ui-sortable-placeholder{border:2px dashed #2271b1;visibility:visible!important;background:#f0f6fc;height:110px}
    ';

    $ajax_url = admin_url('admin-ajax.php');
    $nonce = wp_create_nonce('neamob_pg_import');
    $edit_post_id = isset($_GET['post']) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

    $js = "
    jQuery(function(\$){
        var wrap = \$('#neamob-pg-wrap');
        if (!wrap.length) return;
        var list = \$('#neamob-pg-list');
        var input = \$('#neamob-pg-json');
        var industries = wrap.data('industries') || [];
        var frame = null;
        var editPostId = {$edit_post_id};

        function sync(){
            var rows = [];
            list.find('.neamob-pg-item').each(function(){
                var li = \$(this);
                rows.push({
                    id: parseInt(li.data('id'), 10) || 0,
                    client: li.find('.neamob-pg-client').val() || '',
                    title: li.find('.neamob-pg-title').val() || '',
                    industry: li.find('.neamob-pg-industry').val() || '',
                    source_file: li.attr('data-source-file') || ''
                });
            });
            input.val(JSON.stringify(rows));
        }

        function industryOptions(selected){
            var html = '';
            industries.forEach(function(ind){
                html += '<option value=\"'+ind+'\"'+(ind===selected?' selected':'')+'>'+ind+'</option>';
            });
            return html;
        }

        function addRow(d){
            var isVideo = (d.type === 'video') || (d.mime && String(d.mime).indexOf('video/') === 0);
            var src = isVideo ? d.url : ((d.sizes && d.sizes.thumbnail) ? d.sizes.thumbnail.url : d.url);
            var media = isVideo
                ? '<video src=\"'+src+'#t=0.5\" muted preload=\"metadata\"></video><span class=\"neamob-pg-badge\">VIDEO</span>'
                : '<img src=\"'+src+'\" alt=\"\">';
            var li = \$('<li class=\"neamob-pg-item\" data-id=\"'+d.id+'\" data-source-file=\"\">'+
                '<div class=\"neamob-pg-thumb\">'+media+'</div>'+
                '<div class=\"neamob-pg-fields\">'+
                '<label>Client<input type=\"text\" class=\"neamob-pg-client widefat\" value=\"\"></label>'+
                '<label>Title<textarea class=\"neamob-pg-title widefat\" rows=\"2\"></textarea></label>'+
                '<label>Industry<select class=\"neamob-pg-industry\">'+industryOptions(industries[0])+'</select></label>'+
                '</div>'+
                '<button type=\"button\" class=\"button-link-delete neamob-pg-remove\" aria-label=\"Remove\">&times;</button>'+
                '</li>');
            list.append(li);
            sync();
        }

        list.sortable({placeholder:'ui-sortable-placeholder',tolerance:'pointer',update:sync});
        wrap.on('input change', '.neamob-pg-client, .neamob-pg-title, .neamob-pg-industry', sync);
        wrap.on('click', '.neamob-pg-remove', function(e){
            e.preventDefault();
            \$(this).closest('.neamob-pg-item').remove();
            sync();
        });

        \$('#neamob-pg-add').on('click', function(e){
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({
                title: 'Add to Portfolio Gallery',
                multiple: true,
                library: { type: ['image','video'] },
                button: { text: 'Add slides' }
            });
            frame.on('select', function(){
                frame.state().get('selection').each(function(att){ addRow(att.toJSON()); });
            });
            frame.on('open', function(){ frame.state().get('selection').reset(); });
            frame.open();
        });

        \$('#neamob-pg-import-json').on('click', function(e){
            e.preventDefault();
            var btn = \$(this);
            var spin = \$('#neamob-pg-import-spinner').addClass('is-active');
            var msg = \$('#neamob-pg-import-msg').text('Importing… this can take a few minutes for videos.');
            btn.prop('disabled', true);
            \$.post('{$ajax_url}', {
                action: 'neamob_portfolio_gallery_import',
                nonce: '{$nonce}',
                post_id: editPostId
            }).done(function(resp){
                if (resp && resp.success) {
                    msg.text('Imported ' + resp.data.count + ' slides. Reloading…');
                    window.location.reload();
                } else {
                    msg.text((resp && resp.data && resp.data.message) ? resp.data.message : 'Import failed');
                    btn.prop('disabled', false);
                    spin.removeClass('is-active');
                }
            }).fail(function(){
                msg.text('Import request failed');
                btn.prop('disabled', false);
                spin.removeClass('is-active');
            });
        });

        // Keep hidden JSON in sync before save.
        \$('#post').on('submit', sync);
    });
    ";

    wp_add_inline_style('wp-admin', $css);
    wp_add_inline_script('jquery-ui-sortable', $js);
}
add_action('admin_enqueue_scripts', 'neamob_portfolio_gallery_admin_assets');

function neamob_portfolio_gallery_ajax_import() {
    if (!current_user_can('upload_files') || !current_user_can('edit_pages')) {
        wp_send_json_error(['message' => 'Forbidden'], 403);
    }
    check_ajax_referer('neamob_pg_import', 'nonce');
    $post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
    if (!$post_id || !in_array($post_id, neamob_portfolio_gallery_page_ids(), true)) {
        wp_send_json_error(['message' => 'Invalid portfolio page'], 400);
    }

    // Allow long video copies.
    if (function_exists('set_time_limit')) {
        @set_time_limit(600);
    }

    $result = neamob_portfolio_gallery_import_from_json($post_id, true);
    if (!$result['ok']) {
        wp_send_json_error([
            'message' => 'Import failed: ' . implode('; ', $result['errors']),
            'errors'  => $result['errors'],
        ]);
    }

    $verify = neamob_portfolio_gallery_verify($post_id);
    if (!$verify['ok']) {
        wp_send_json_error([
            'message' => 'Imported but verify failed — meta rolled back not applied? check: ' . wp_json_encode($verify),
            'verify'  => $verify,
        ]);
    }

    wp_send_json_success([
        'count'  => $result['count'],
        'verify' => $verify,
    ]);
}
add_action('wp_ajax_neamob_portfolio_gallery_import', 'neamob_portfolio_gallery_ajax_import');

/* -------------------------------------------------------------------------- */
/* WP-CLI                                                                     */
/* -------------------------------------------------------------------------- */

add_action('cli_init', function () {
    if (!defined('WP_CLI') || !WP_CLI) {
        return;
    }

    WP_CLI::add_command('neamob portfolio-gallery', function ($args, $assoc_args) {
        $action = $args[0] ?? 'status';
        $page = get_page_by_path('portfolio');
        if (!$page) {
            WP_CLI::error('Portfolio page not found');
        }
        $post_id = (int) $page->ID;

        if ($action === 'status') {
            $raw = neamob_portfolio_gallery_get_raw($post_id);
            $json = neamob_portfolio_gallery_items_from_json();
            $front = neamob_get_portfolio_gallery_v2_items($post_id);
            WP_CLI::log('page_id=' . $post_id);
            WP_CLI::log('cms_items=' . count($raw));
            WP_CLI::log('json_items=' . count($json));
            WP_CLI::log('front_items=' . count($front));
            WP_CLI::log('front_source=' . (!empty($raw) ? 'cms' : 'json-fallback'));
            if (!empty($raw)) {
                $v = neamob_portfolio_gallery_verify($post_id);
                WP_CLI::log('verify=' . ($v['ok'] ? 'OK' : 'FAIL') . ' ' . wp_json_encode($v));
            }
            return;
        }

        if ($action === 'import') {
            $force = !empty($assoc_args['force']);
            if (function_exists('set_time_limit')) {
                @set_time_limit(600);
            }
            WP_CLI::log('Importing gallery-data.json → media + page meta…');
            $result = neamob_portfolio_gallery_import_from_json($post_id, $force);
            if (!$result['ok']) {
                WP_CLI::error('Import failed: ' . implode('; ', $result['errors']));
            }
            if ($result['skipped']) {
                WP_CLI::success('Already imported (' . $result['count'] . '). Use --force to re-run.');
                return;
            }
            $v = neamob_portfolio_gallery_verify($post_id);
            if (!$v['ok']) {
                WP_CLI::error('Verify failed after import: ' . wp_json_encode($v));
            }
            WP_CLI::success('Imported ' . $result['count'] . ' slides. Verify OK.');
            return;
        }

        if ($action === 'verify') {
            $v = neamob_portfolio_gallery_verify($post_id);
            WP_CLI::log(wp_json_encode($v));
            if (!$v['ok']) {
                WP_CLI::error('Verify failed');
            }
            WP_CLI::success('OK');
            return;
        }

        WP_CLI::error('Usage: wp neamob portfolio-gallery status|import|verify [--force]');
    });
});
